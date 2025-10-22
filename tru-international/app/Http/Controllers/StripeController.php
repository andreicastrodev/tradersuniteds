<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\Invoice;
use Stripe\InvoiceItem;
use App\Models\User;
use App\Models\Transaction;

class StripeController extends Controller
{
    public function __construct()
    {
        // Set API key in methods instead of constructor to avoid autoload issues
    }

    /**
     * Create Stripe checkout session
     */
    public function createCheckoutSession(Request $request)
    {
        try {
            // Set API key
            Stripe::setApiKey(config('services.stripe.secret'));
            
            $request->validate([
                'plan' => 'required|string|in:standard,prime,pro',
                'duration' => 'required|string|in:annual,two_year',
                'price' => 'required|numeric|min:0'
            ]);

            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            // Define plan details
            $planDetails = $this->getPlanDetails($request->plan, $request->duration);
            
                    $sessionParams = [
                        'payment_method_types' => ['card'],
                        'line_items' => [[
                            'price_data' => [
                                'currency' => 'usd',
                                'product_data' => [
                                    'name' => $planDetails['name'],
                                    'description' => $planDetails['description'],
                                    'images' => ['https://your-domain.com/assets/images/logo.png'], // Add your logo
                                ],
                                'unit_amount' => $planDetails['price'] * 100, // Convert to cents
                                'recurring' => [
                                    'interval' => 'year',
                                    // Bill every year. For two-year plans we charge the discounted
                                    // annual price and can auto-cancel after 2 cycles via webhook.
                                    'interval_count' => 1,
                                ],
                            ],
                            'quantity' => 1,
                        ]],
                        'mode' => 'subscription',
                        'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                        'cancel_url' => route('payment.cancel'),
                        'customer_email' => $user->email,
                        'billing_address_collection' => 'required', // Collect billing address
                        'allow_promotion_codes' => true, // Allow discount codes
                        'metadata' => [
                            'user_id' => $user->id,
                            'plan' => $request->plan,
                            'duration' => $request->duration,
                        ],
                    ];

                    $checkout_session = Session::create($sessionParams);

            // Create transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'stripe_session_id' => $checkout_session->id,
                'plan_name' => $request->plan,
                'plan_duration' => $request->duration,
                'amount' => $request->price,
                'currency' => 'usd',
                'status' => 'pending',
                'payment_method' => 'card',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'stripe_metadata' => [
                    'plan_details' => $planDetails,
                    'user_email' => $user->email,
                ]
            ]);

            return response()->json([
                'checkout_url' => $checkout_session->url,
                'session_id' => $checkout_session->id,
                'transaction_id' => $transaction->id
            ]);

        } catch (ApiErrorException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred'], 500);
        }
    }

    /**
     * Fetch community info for authenticated user
     */
    private function getCommunityInfo($user)
    {
        try {
            $user_communitrade_id = $user->communitrade_id;
            $public_uid = $user->public_uid;
            
            if (!$user_communitrade_id || !$public_uid) {
                return null;
            }

            $cookies = "__cf_bm=I4DXu7jsj4ekJy_6lbLj1g8AYgL.XChg.nb8laaoDvE-1740660302-1.0.1.1-Q2TDzOPMUFFW6LuC8M7x0wfwWYMaDW44UQc7gULfLd76gtrJZMY09uTpeb7o30wkIWZnpWAi7POncwzWDrRKFg; _cfuvid=gby2ZIHK.FlOn_CdMrM0dKakUwMjGXEm4MdyQYqLQio-1740648215244-0.0.1.1-604800000";
            
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            return $responseCommunity->successful() ? $responseCommunity->json() : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Handle successful payment
     */
    public function paymentSuccess(Request $request)
    {
        try {
            // Set API key
            Stripe::setApiKey(config('services.stripe.secret'));
            
            $sessionId = $request->get('session_id');
            $session = Session::retrieve($sessionId);
            
            if ($session->payment_status === 'paid') {
                $user = Auth::user();
                $metadata = $session->metadata;
                
                // Find and update transaction
                $transaction = Transaction::where('stripe_session_id', $sessionId)->first();
                if ($transaction) {
                    $transaction->update([
                        'status' => 'completed',
                        'payment_date' => now(),
                        'stripe_customer_id' => $session->customer,
                        'stripe_subscription_id' => $session->subscription,
                        'stripe_payment_intent_id' => $session->payment_intent,
                        'subscription_start' => now(),
                        'subscription_end' => $this->calculateSubscriptionEnd($metadata['duration']),
                    ]);
                }
                
                // Store Stripe customer ID for future reference
                if ($session->customer && !$user->stripe_customer_id) {
                    $user->update(['stripe_customer_id' => $session->customer]);
                }
                
                // Update user subscription status
                $this->updateUserSubscription($user, $metadata);
                
                // Fetch community info
                $communityInfo = $this->getCommunityInfo($user);
                
                return view('pages.payment.success', [
                    'title' => 'Payment Successful - TradersUnited',
                    'session' => $session,
                    'plan' => $metadata['plan'],
                    'duration' => $metadata['duration'],
                    'communityInfo' => $communityInfo,
                    'transaction' => $transaction
                ]);
            }
            
            return redirect()->route('payment.cancel');
            
        } catch (\Exception $e) {
            return redirect()->route('payment.cancel');
        }
    }

    /**
     * Handle cancelled payment
     */
    public function paymentCancel()
    {
        return redirect('/membership-plans')->with('message', 'Payment was cancelled. You can try again anytime.');
    }

    /**
     * Handle Stripe webhooks
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        // If no webhook secret is configured, skip signature verification for testing
        if (!$endpointSecret) {
            $event = json_decode($payload, true);
            $event = (object) $event; // Convert to object for compatibility
        } else {
            try {
                $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
            } catch (\UnexpectedValueException $e) {
                Log::error('Invalid webhook payload: ' . $e->getMessage());
                return response('Invalid payload', 400);
            } catch (\Stripe\Exception\SignatureVerificationException $e) {
                Log::error('Invalid webhook signature: ' . $e->getMessage());
                return response('Invalid signature', 400);
            }
        }

        // Handle the event
        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->handleCheckoutCompleted($session);
                break;
            case 'invoice.payment_succeeded':
                $invoice = $event->data->object;
                $this->handlePaymentSucceeded($invoice);
                break;
            case 'invoice.payment_failed':
                $invoice = $event->data->object;
                $this->handlePaymentFailed($invoice);
                break;
            case 'customer.subscription.deleted':
                $subscription = $event->data->object;
                $this->handleSubscriptionCancelled($subscription);
                break;
            case 'customer.subscription.updated':
                $subscription = $event->data->object;
                $this->handleSubscriptionUpdated($subscription);
                break;
            case 'customer.subscription.paused':
                $subscription = $event->data->object;
                $this->handleSubscriptionPaused($subscription);
                break;
        }

        return response('OK', 200);
    }

    /**
     * Get plan details based on plan and duration
     */
    private function getPlanDetails($plan, $duration)
    {
        $plans = [
            'standard' => [
                'annual' => [
                    'name' => 'Standard Plan - Annual',
                    'description' => 'Get 30% share of company profit, high-priority dispute resolution with live agent assistance, premium TradeGeek courses, full welcome bonus from TRU broker-members, and 20% discount on educational events.',
                    'price' => 12
                ],
                'two_year' => [
                    'name' => 'Standard Plan - Two Year',
                    'description' => 'Get 30% share of company profit, high-priority dispute resolution with live agent assistance, premium TradeGeek courses, full welcome bonus from TRU broker-members, and 20% discount on educational events.',
                    'price' => 10
                ]
            ],
            'prime' => [
                'annual' => [
                    'name' => 'Prime Plan - Annual',
                    'description' => 'High-priority dispute resolution, exclusive premium TradeGeek content, first-in-line admission to exclusive seminars, 2x TRU Reward points, and 35% discount on educational events.',
                    'price' => 42
                ],
                'two_year' => [
                    'name' => 'Prime Plan - Two Year',
                    'description' => 'Get personalized trading strategies, 1-on-1 expert consultations, advanced risk management tools, and exclusive market alerts. Designed for traders ready to take their game to the next level.',
                    'price' => 39
                ]
            ],
            'pro' => [
                'annual' => [
                    'name' => 'Pro Plan - Annual',
                    'description' => 'Leader access in CommuniTrade, top priority dispute resolution, access to all exclusive TradeGeek content, 3x TRU Reward points, and 50% discount on educational events.',
                    'price' => 62
                ],
                'two_year' => [
                    'name' => 'Pro Plan - Two Year',
                    'description' => 'Leader access in CommuniTrade, top priority dispute resolution, access to all exclusive TradeGeek content, 3x TRU Reward points, and 50% discount on educational events.',
                    'price' => 55
                ]
            ]
        ];

        return $plans[$plan][$duration];
    }

    /**
     * Update user subscription status
     */
    private function updateUserSubscription($user, $metadata)
    {
        $subscriptionEnd = $this->calculateSubscriptionEnd($metadata['duration']);
        
        // Map plan names to numeric codes
        $planMapping = [
            'free' => 1,
            'standard' => 2,
            'prime' => 3,
            'pro' => 4,
        ];
        
        $membershipType = $planMapping[$metadata['plan']] ?? 1; // Default to free if unknown
        
        $user->update([
            'membership_type' => $membershipType,
            'membership_created' => now(),
            'membership_end' => $subscriptionEnd,
            'updated_date' => now(),
            'updated_user' => $user->id,
        ]);
    }

    /**
     * Calculate subscription end date based on duration
     */
    private function calculateSubscriptionEnd($duration)
    {
        if ($duration === 'two_year') {
            return now()->addYears(2);
        }
        return now()->addYear();
    }

    /**
     * Handle checkout session completed via webhook
     */
    private function handleCheckoutCompleted($session)
    {
        try {
            // Find the transaction by session ID
            $transaction = Transaction::where('stripe_session_id', $session->id)->first();
            
            if (!$transaction) {
                return;
            }
            
            // Update transaction status
            $transaction->update([
                'status' => 'completed',
                'payment_date' => now(),
                'stripe_customer_id' => $session->customer,
                'stripe_payment_intent_id' => $session->payment_intent,
                'subscription_start' => now(),
                'subscription_end' => $this->calculateSubscriptionEnd($session->metadata['duration']),
            ]);
            
            // Find user by session metadata (user_id is more reliable)
            $user = null;
            if (isset($session->metadata['user_id'])) {
                $user = User::find($session->metadata['user_id']);
            }
            
            // Fallback: try to find by customer ID if user_id not available
            if (!$user && $session->customer) {
                $user = User::where('stripe_customer_id', $session->customer)->first();
            }
            
            if ($user) {
                // Store Stripe customer ID for future reference
                if ($session->customer && !$user->stripe_customer_id) {
                    $user->update(['stripe_customer_id' => $session->customer]);
                }
                
                // Update user subscription status
                $this->updateUserSubscription($user, $session->metadata);
            }
            
        } catch (\Exception $e) {
            Log::error('Error handling checkout completed webhook: ' . $e->getMessage());
        }
    }

    /**
     * Handle successful recurring payment
     */
    private function handlePaymentSucceeded($invoice)
    {
        // Find the user by customer ID
        $user = User::where('stripe_customer_id', $invoice->customer)->first();
        
        if ($user) {
            // Update transaction status to completed
            Transaction::where('user_id', $user->id)
                ->where('stripe_payment_intent_id', $invoice->payment_intent)
                ->update(['status' => 'completed']);
        }
    }

    /**
     * Handle failed payment
     */
    private function handlePaymentFailed($invoice)
    {
        // Find the user by customer ID
        $user = User::where('stripe_customer_id', $invoice->customer)->first();
        
        if ($user) {
            // Update transaction status to failed
            Transaction::where('user_id', $user->id)
                ->where('stripe_payment_intent_id', $invoice->payment_intent)
                ->update(['status' => 'failed']);
        }
    }

    /**
     * Handle subscription cancellation
     */
    private function handleSubscriptionCancelled($subscription)
    {
        // Find the user by customer ID
        $user = User::where('stripe_customer_id', $subscription->customer)->first();
        
        if ($user) {
            // Update user's membership to free (1)
            $user->update([
                'membership_type' => 1, // Free
                'membership_end' => now(),
                'updated_date' => now(),
                'updated_user' => 0
            ]);
            
            // Update the transaction status to cancelled
            $updated = Transaction::where('user_id', $user->id)
                ->where('stripe_subscription_id', $subscription->id)
                ->update(['status' => 'cancelled']);
            
            // If no transaction found by subscription ID, try to find the most recent completed transaction
            if ($updated === 0) {
                Transaction::where('user_id', $user->id)
                    ->where('status', 'completed')
                    ->orderBy('created_at', 'desc')
                    ->limit(1)
                    ->update(['status' => 'cancelled']);
            }
        }
    }
    
    /**
     * Handle subscription updates (plan changes, etc.)
     */
    private function handleSubscriptionUpdated($subscription)
    {
        // Find the user by customer ID
        $user = User::where('stripe_customer_id', $subscription->customer)->first();
        
        if ($user && $subscription->status === 'active') {
            // Update user's membership based on the new plan
            $planMapping = [
                'standard' => 2,
                'prime' => 3,
                'pro' => 4
            ];
            
            $planName = strtolower($subscription->metadata->plan ?? 'standard');
            $membershipType = $planMapping[$planName] ?? 2; // Default to standard
            
            $user->update([
                'membership_type' => $membershipType,
                'membership_end' => $this->calculateSubscriptionEnd($subscription->metadata->duration ?? 'monthly'),
                'updated_date' => now(),
                'updated_user' => 0
            ]);
        }
    }
    
    /**
     * Handle subscription pauses
     */
    private function handleSubscriptionPaused($subscription)
    {
        // Find the user by customer ID
        $user = User::where('stripe_customer_id', $subscription->customer)->first();
        
        if ($user) {
            // Keep current membership but log the pause
            Transaction::where('user_id', $user->id)
                ->where('stripe_subscription_id', $subscription->id)
                ->update(['status' => 'paused']);
        }
    }
    
    /**
     * Create Stripe Customer Portal session for subscription management
     */
    public function createCustomerPortalSession(Request $request)
    {
        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }
            
            // Get the customer ID from the most recent completed transaction
            $latestTransaction = Transaction::where('user_id', $user->id)
                ->where('status', 'completed')
                ->whereNotNull('stripe_customer_id')
                ->orderBy('created_at', 'desc')
                ->first();
            
            if (!$latestTransaction || !$latestTransaction->stripe_customer_id) {
                return response()->json([
                    'error' => 'No active subscription found',
                    'details' => 'Please complete a subscription first.'
                ], 400);
            }
            
            // Use the customer from the actual payment transaction
            $customer = \Stripe\Customer::retrieve($latestTransaction->stripe_customer_id);
            
            // Create customer portal session
            try {
                $session = \Stripe\BillingPortal\Session::create([
                    'customer' => $customer->id,
                    'return_url' => route('dashboard'),
                ]);
            } catch (\Stripe\Exception\InvalidRequestException $e) {
                // If no default configuration exists, try to create a basic one
                if (strpos($e->getMessage(), 'No configuration provided') !== false) {
                    Log::warning('No Stripe Customer Portal configuration found. Please set up Customer Portal in Stripe Dashboard.');
                    return response()->json([
                        'error' => 'Customer Portal not configured. Please contact support.',
                        'details' => 'Customer Portal needs to be configured in Stripe Dashboard first.'
                    ], 400);
                }
                throw $e;
            }
            
            return response()->json([
                'success' => true,
                'url' => $session->url,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Customer portal session error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create customer portal session'], 500);
        }
    }

    /**
     * Generate invoice using Stripe API
     */
    public function generateInvoice(Request $request)
    {
        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            
            $transactionId = $request->input('transaction_id');
            $transaction = Transaction::where('id', $transactionId)
                ->where('user_id', Auth::id())
                ->first();
            
            if (!$transaction) {
                return response()->json(['error' => 'Transaction not found'], 404);
            }
            
            // Check if transaction is completed or cancelled (both can generate invoices)
            if (!in_array($transaction->status, ['completed', 'cancelled'])) {
                return response()->json(['error' => 'Invoice not available for this transaction status'], 400);
            }
            
            // Get the original Stripe checkout session
            $session = Session::retrieve($transaction->stripe_session_id);
            
            if (!$session || $session->payment_status !== 'paid') {
                return response()->json(['error' => 'Payment session not found or not paid'], 400);
            }
            
            // Get the subscription from the session
            $subscription = \Stripe\Subscription::retrieve($session->subscription);
            
            // Get the latest invoice from the subscription
            $invoice = Invoice::retrieve($subscription->latest_invoice);
            
            // Return the invoice URL
            return response()->json([
                'success' => true,
                'invoice_url' => $invoice->hosted_invoice_url,
                'invoice_pdf' => $invoice->invoice_pdf,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Invoice generation error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to generate invoice'], 500);
        }
    }
    
    /**
     * Get or create Stripe customer
     */
    private function getOrCreateStripeCustomer($user)
    {
        try {
            if ($user->stripe_customer_id) {
                try {
                    // Try to retrieve the existing customer
                    return \Stripe\Customer::retrieve($user->stripe_customer_id);
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    // Customer doesn't exist, create a new one
                    Log::warning('Stripe customer not found, creating new one: ' . $user->stripe_customer_id);
                    $user->stripe_customer_id = null; // Clear the invalid ID
                }
            }
            
            // Create new customer
            $customer = \Stripe\Customer::create([
                'email' => $user->email,
                'name' => $user->CommuniTrade_Name ?? $user->email,
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ]);
            
            // Save customer ID to user
            $user->stripe_customer_id = $customer->id;
            $user->save();
            
            return $customer;
            
        } catch (\Exception $e) {
            Log::error('Customer creation error: ' . $e->getMessage());
            throw $e;
        }
    }
}

