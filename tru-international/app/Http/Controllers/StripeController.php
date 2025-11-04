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
            
            // Get the correct price ID for this plan and duration
            try {
                $priceId = $this->getPriceId($request->plan, $request->duration);
                Log::info('Price ID found', ['plan' => $request->plan, 'duration' => $request->duration, 'price_id' => $priceId]);
            } catch (\Exception $e) {
                Log::error('Price ID lookup failed', ['plan' => $request->plan, 'duration' => $request->duration, 'error' => $e->getMessage()]);
                return response()->json(['error' => 'Invalid plan or duration selected'], 400);
            }
            
            // Prepare session parameters
            $sessionParams = [
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price' => $priceId, // Use the actual Stripe price ID
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.cancel'),
                'billing_address_collection' => 'required', // Collect billing address
                'allow_promotion_codes' => true, // Allow discount codes
                'metadata' => [
                    'user_id' => $user->id,
                    'plan' => $request->plan,
                    'duration' => $request->duration,
                ],
            ];

            // Use existing customer ID if available, otherwise use email
            if ($user->stripe_customer_id) {
                $sessionParams['customer'] = $user->stripe_customer_id;
            } else {
                $sessionParams['customer_email'] = $user->email;
            }

            Log::info('Creating Stripe checkout session', ['session_params' => $sessionParams]);
            
            try {
                $checkout_session = Session::create($sessionParams);
                Log::info('Stripe checkout session created successfully', ['session_id' => $checkout_session->id]);
            } catch (\Stripe\Exception\InvalidRequestException $e) {
                Log::error('Stripe checkout session creation failed', ['error' => $e->getMessage()]);
                return response()->json(['error' => 'Failed to create checkout session: ' . $e->getMessage()], 400);
            }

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
                $metadata = $session->metadata;
                
                // Find user by customer ID or user_id from metadata
                $user = null;
                if (isset($metadata['user_id'])) {
                    $user = User::find($metadata['user_id']);
                } elseif ($session->customer) {
                    $user = User::where('stripe_customer_id', $session->customer)->first();
                }
                
                // Find and update transaction
                $transaction = Transaction::where('stripe_session_id', $sessionId)->first();
                if ($transaction) {
                    // Get the actual invoice amount from Stripe (if available)
                    $actualAmount = $transaction->amount; // Default to stored amount
                    $invoice = null;
                    
                    if ($session->invoice) {
                        try {
                            $invoice = \Stripe\Invoice::retrieve($session->invoice);
                            
                            // Use the actual amount paid from the invoice
                            // Handle $0 invoices (when credits offset the charge)
                            if (isset($invoice->amount_paid) && $invoice->amount_paid !== null && is_numeric($invoice->amount_paid)) {
                                $actualAmount = $invoice->amount_paid / 100;
                            } elseif (isset($invoice->total) && $invoice->total !== null && is_numeric($invoice->total)) {
                                $actualAmount = $invoice->total / 100;
                            }
                        } catch (\Exception $e) {
                            Log::warning('Could not retrieve invoice in payment success, using original amount', [
                                'invoice_id' => $session->invoice,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }
                    
                    $updateData = [
                        'status' => 'completed',
                        'payment_date' => now(),
                        'stripe_customer_id' => $session->customer,
                        'stripe_subscription_id' => $session->subscription,
                        'subscription_start' => now(),
                        'subscription_end' => $this->calculateSubscriptionEnd($metadata['duration']),
                    ];
                    
                    // Only update amount if it differs from the original
                    if ($actualAmount != $transaction->amount) {
                        $updateData['amount'] = $actualAmount;
                        
                        // Update metadata to include actual amount charged
                        $transactionMetadata = $transaction->stripe_metadata ?? [];
                        $transactionMetadata['actual_amount_charged'] = $actualAmount;
                        $transactionMetadata['original_requested_amount'] = $transaction->amount;
                        if ($invoice && $invoice->id) {
                            $transactionMetadata['invoice_id'] = $invoice->id;
                        }
                        $updateData['stripe_metadata'] = $transactionMetadata;
                    }
                    
                    $transaction->update($updateData);
                }
                
                // Store Stripe customer ID for future reference and update user subscription
                if ($user && $session->customer) {
                    $user->update(['stripe_customer_id' => $session->customer]);
                    
                    // Get the actual subscription from Stripe to use real end date
                    $stripeSubscription = null;
                    if ($session->subscription) {
                        try {
                            $stripeSubscription = \Stripe\Subscription::retrieve($session->subscription);
                            Log::info('Retrieved Stripe subscription for payment success', [
                                'subscription_id' => $session->subscription,
                                'current_period_end' => $stripeSubscription->current_period_end ?? 'not_available'
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Failed to retrieve Stripe subscription in payment success', ['error' => $e->getMessage()]);
                        }
                    }
                    
                    // Update user subscription status with Stripe data
                    $this->updateUserSubscription($user, $metadata, $stripeSubscription);
                }
                
                // Fetch community info if user exists
                $communityInfo = $user ? $this->getCommunityInfo($user) : null;
                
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
        Log::info('Webhook received', ['headers' => $request->headers->all()]);
        
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        // If no webhook secret is configured, skip signature verification for testing
        if (!$endpointSecret || empty($endpointSecret)) {
            Log::info('Skipping webhook signature verification for testing');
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
            default:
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
    private function updateUserSubscription($user, $metadata, $stripeSubscription = null)
    {
        Log::info('Updating user subscription', ['user_id' => $user->id, 'metadata' => $metadata]);
        
        // Calculate subscription end date based on plan type
        $subscriptionEnd = null;
        
        if ($metadata['duration'] === 'two_year') {
            // For two-year plans, calculate total 2-year commitment end date
            if ($stripeSubscription && isset($stripeSubscription->created)) {
                // Use Stripe subscription start date + 2 years
                $subscriptionStart = \Carbon\Carbon::createFromTimestamp($stripeSubscription->created);
                $subscriptionEnd = $subscriptionStart->addYears(2);
                Log::info('Two-year plan: Using Stripe start date + 2 years', [
                    'stripe_start' => $subscriptionStart,
                    'total_end_date' => $subscriptionEnd
                ]);
            } else {
                // Fallback: calculate 2 years from now
                $subscriptionEnd = now()->addYears(2);
                Log::info('Two-year plan: Using calculated 2 years from now', ['calculated_end_date' => $subscriptionEnd]);
            }
        } else {
            // For annual plans, use current billing period end
            if ($stripeSubscription && isset($stripeSubscription->current_period_end)) {
                $subscriptionEnd = \Carbon\Carbon::createFromTimestamp($stripeSubscription->current_period_end);
                Log::info('Annual plan: Using Stripe current period end', ['stripe_end_date' => $subscriptionEnd]);
            } else {
        $subscriptionEnd = $this->calculateSubscriptionEnd($metadata['duration']);
                Log::info('Annual plan: Using calculated subscription end date', ['calculated_end_date' => $subscriptionEnd]);
            }
        }
        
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
        
        Log::info('User subscription updated', [
            'user_id' => $user->id,
            'membership_type' => $membershipType,
            'membership_end' => $subscriptionEnd,
            'plan' => $metadata['plan'],
            'duration' => $metadata['duration']
        ]);
    }

    /**
     * Calculate subscription end date based on duration
     */
    private function calculateSubscriptionEnd($duration)
    {
        Log::info('Calculating subscription end date', ['duration' => $duration]);
        
        if ($duration === 'two_year') {
            $endDate = now()->addYears(2);
            Log::info('Two-year subscription calculated', ['end_date' => $endDate]);
            return $endDate;
        }
        
        $endDate = now()->addYear();
        Log::info('Annual subscription calculated', ['end_date' => $endDate]);
        return $endDate;
    }

    /**
     * Get Stripe product ID for TradersUnited
     */
    private function getStripeProductId()
    {
        return config('stripe.product_id');
    }

    /**
     * Get available price IDs for all plans
     */
    private function getAvailablePriceIds()
    {
        return array_values(config('stripe.price_ids'));
    }

    /**
     * Get the correct Stripe price ID for a plan and duration
     */
    private function getPriceId($plan, $duration)
    {
        $priceIds = config('stripe.price_ids');
        
        $key = $plan . '_' . $duration;
        
        if (!isset($priceIds[$key])) {
            throw new \Exception("Price ID not found for plan: {$plan}, duration: {$duration}");
        }
        
        return $priceIds[$key];
    }

    /**
     * Get plan and duration information from a Stripe price ID
     */
    private function getPlanFromPriceId($priceId)
    {
        $priceIds = config('stripe.price_ids');
        
        // Reverse lookup: find the key that matches this price ID
        foreach ($priceIds as $key => $id) {
            if ($id === $priceId) {
                // Split the key to get plan and duration
                $parts = explode('_', $key);
                if (count($parts) >= 2) {
                    $plan = $parts[0];
                    $duration = $parts[1] . (isset($parts[2]) ? '_' . $parts[2] : '');
                    return [
                        'plan' => $plan,
                        'duration' => $duration
                    ];
                }
            }
        }
        
        return null;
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
            
            // Get the actual invoice amount from Stripe (if available)
            $actualAmount = $transaction->amount; // Default to stored amount
            $invoice = null;
            
            if ($session->invoice) {
                try {
                    Stripe::setApiKey(config('services.stripe.secret'));
                    $invoice = \Stripe\Invoice::retrieve($session->invoice);
                    
                    // Use the actual amount paid from the invoice
                    // Handle $0 invoices (when credits offset the charge)
                    if (isset($invoice->amount_paid) && $invoice->amount_paid !== null && is_numeric($invoice->amount_paid)) {
                        $actualAmount = $invoice->amount_paid / 100;
                        Log::info('Using invoice amount_paid for initial transaction', [
                            'invoice_amount' => $actualAmount,
                            'original_amount' => $transaction->amount,
                            'invoice_id' => $invoice->id
                        ]);
                    } elseif (isset($invoice->total) && $invoice->total !== null && is_numeric($invoice->total)) {
                        $actualAmount = $invoice->total / 100;
                        Log::info('Using invoice total for initial transaction', [
                            'invoice_total' => $actualAmount,
                            'original_amount' => $transaction->amount,
                            'invoice_id' => $invoice->id
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::warning('Could not retrieve invoice for checkout, using original amount', [
                        'invoice_id' => $session->invoice,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            // Update transaction status and actual amount paid
            $updateData = [
                'status' => 'completed',
                'payment_date' => now(),
                'stripe_customer_id' => $session->customer,
                'stripe_subscription_id' => $session->subscription,
                'subscription_start' => now(),
                'subscription_end' => $this->calculateSubscriptionEnd($session->metadata['duration']),
            ];
            
            // Only update amount if it differs from the original (to avoid unnecessary updates)
            if ($actualAmount != $transaction->amount) {
                $updateData['amount'] = $actualAmount;
                
                // Update metadata to include actual amount charged
                $metadata = $transaction->stripe_metadata ?? [];
                $metadata['actual_amount_charged'] = $actualAmount;
                $metadata['original_requested_amount'] = $transaction->amount;
                if ($invoice && $invoice->id) {
                    $metadata['invoice_id'] = $invoice->id;
                }
                $updateData['stripe_metadata'] = $metadata;
                
                Log::info('Updated transaction amount with actual invoice amount', [
                    'transaction_id' => $transaction->id,
                    'original_amount' => $transaction->amount,
                    'actual_amount' => $actualAmount
                ]);
            }
            
            $transaction->update($updateData);
            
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
                if ($session->customer) {
                    $user->update(['stripe_customer_id' => $session->customer]);
                }
                
                // Get the actual subscription from Stripe to use real end date
                $stripeSubscription = null;
                if ($session->subscription) {
                    try {
                        Stripe::setApiKey(config('services.stripe.secret'));
                        $stripeSubscription = \Stripe\Subscription::retrieve($session->subscription);
                        Log::info('Retrieved Stripe subscription for checkout completion', [
                            'subscription_id' => $session->subscription,
                            'current_period_end' => $stripeSubscription->current_period_end ?? 'not_available'
                        ]);
                    } catch (\Exception $e) {
                        Log::error('Failed to retrieve Stripe subscription', ['error' => $e->getMessage()]);
                    }
                }
                
                // Update user subscription status with Stripe data
                $this->updateUserSubscription($user, $session->metadata, $stripeSubscription);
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
                ->where('stripe_customer_id', $invoice->customer)
                ->where('status', 'pending')
                ->update(['status' => 'completed']);
            
            // For recurring subscription payments, extend membership end date
            // Only process if this is a subscription invoice (not a one-time payment)
            // billing_reason helps identify subscription-related invoices
            $isSubscriptionInvoice = isset($invoice->subscription) && $invoice->subscription;
            // billing_reason: 'subscription_cycle' = recurring payment, 'subscription_create' = initial, etc.
            // If billing_reason is 'manual' or empty, it's likely a one-time payment
            $isRecurringPayment = !isset($invoice->billing_reason) || 
                                  $invoice->billing_reason !== 'manual';
            
            if ($isSubscriptionInvoice && $isRecurringPayment) {
                try {
                    Stripe::setApiKey(config('services.stripe.secret'));
                    $subscription = \Stripe\Subscription::retrieve($invoice->subscription);
                    
                    // Update membership end date based on subscription's current period end
                    if (isset($subscription->current_period_end)) {
                        $membershipEnd = \Carbon\Carbon::createFromTimestamp($subscription->current_period_end);
                        
                        $user->update([
                            'membership_end' => $membershipEnd,
                            'updated_date' => now(),
                            'updated_user' => $user->id
                        ]);
                    }
                } catch (\Exception $e) {
                    // If we can't retrieve subscription, customer.subscription.updated webhook will handle it
                    Log::error('Failed to extend membership on recurring payment: ' . $e->getMessage());
                }
            }
            
            // Note: customer.subscription.updated also updates membership_end as backup/primary source
            // Both handlers updating is safe since they set the same value (current_period_end)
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
                ->where('stripe_customer_id', $invoice->customer)
                ->where('status', 'pending')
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
        Log::info('Handling subscription updated webhook', ['subscription_id' => $subscription->id, 'customer_id' => $subscription->customer]);
        
        // Find the user by customer ID
        $user = User::where('stripe_customer_id', $subscription->customer)->first();
        
        if ($user && $subscription->status === 'active') {
            // Get plan information from the subscription's price ID
            $priceId = $subscription->items->data[0]->price->id;
            $planInfo = $this->getPlanFromPriceId($priceId);
            
            if ($planInfo) {
                    // Store the original membership type BEFORE updating (for plan change detection)
                    $originalMembershipType = $user->membership_type;
                    
                    // Calculate subscription end date based on plan type
                    $subscriptionEnd = null;
                    
                    if ($planInfo['duration'] === 'two_year') {
                        // For two-year plans, calculate total 2-year commitment end date
                        $subscriptionStart = \Carbon\Carbon::createFromTimestamp($subscription->created);
                        $subscriptionEnd = $subscriptionStart->addYears(2);
                        Log::info('Webhook: Two-year plan total end date calculated', [
                            'stripe_start' => $subscriptionStart,
                            'total_end_date' => $subscriptionEnd
                        ]);
                    } else {
                        // For annual plans, use current billing period end
                        if (isset($subscription->current_period_end)) {
                            $subscriptionEnd = \Carbon\Carbon::createFromTimestamp($subscription->current_period_end);
                            Log::info('Webhook: Annual plan using current period end', [
                                'stripe_end_date' => $subscriptionEnd
                            ]);
                        } else {
                            // Fallback: calculate 1 year from now
                            $subscriptionEnd = now()->addYear();
                            Log::warning('Webhook: current_period_end not available, using calculated fallback', [
                                'subscription_id' => $subscription->id ?? 'unknown',
                                'calculated_end_date' => $subscriptionEnd
                            ]);
                        }
                    }
                    
                $planMapping = [
                    'standard' => 2,
                    'prime' => 3,
                    'pro' => 4
                ];
                
                $membershipType = $planMapping[$planInfo['plan']] ?? 2; // Default to standard
                
                $user->update([
                    'membership_type' => $membershipType,
                        'membership_end' => $subscriptionEnd,
                    'updated_date' => now(),
                    'updated_user' => 0
                ]);
                
                    Log::info('User subscription updated via webhook', [
                        'user_id' => $user->id,
                        'plan' => $planInfo['plan'],
                        'duration' => $planInfo['duration'],
                        'membership_type' => $membershipType,
                        'subscription_end' => $subscriptionEnd
                    ]);
                
                // Check if this is a plan change or recurring payment by examining the latest invoice
                // Get the most recent invoice to determine billing_reason
                try {
                    Stripe::setApiKey(config('services.stripe.secret'));
                    $invoices = \Stripe\Invoice::all([
                        'subscription' => $subscription->id,
                        'limit' => 1
                    ]);
                    
                    $latestInvoice = null;
                    if (!empty($invoices->data)) {
                        $latestInvoice = $invoices->data[0];
                    }
                    
                    // Determine if this is a plan change based on invoice billing_reason
                    // billing_reason: 'subscription_update' = plan change, 'subscription_cycle' = renewal
                    $isPlanChange = false;
                    if ($latestInvoice && isset($latestInvoice->billing_reason)) {
                        $isPlanChange = $latestInvoice->billing_reason === 'subscription_update';
                        Log::info('Determined transaction type from invoice billing_reason', [
                            'billing_reason' => $latestInvoice->billing_reason,
                            'is_plan_change' => $isPlanChange
                        ]);
                    } else {
                        // Fallback: Check if membership type changed (plan change detection)
                        // Get membership type before update by checking if there's a previous transaction with different plan
                        $previousTransaction = Transaction::where('user_id', $user->id)
                            ->where('status', 'completed')
                            ->orderBy('created_at', 'desc')
                            ->first();
                        
                        if ($previousTransaction && $previousTransaction->plan_name !== $planInfo['plan']) {
                            $isPlanChange = true;
                            Log::info('Detected plan change by comparing with previous transaction', [
                                'previous_plan' => $previousTransaction->plan_name,
                                'new_plan' => $planInfo['plan']
                            ]);
                        } else {
                            // Use the original membership type stored before update
                            $isPlanChange = isset($originalMembershipType) && $originalMembershipType !== $membershipType;
                            Log::info('Detected plan change by membership type comparison', [
                                'original_type' => $originalMembershipType ?? 'unknown',
                                'new_type' => $membershipType,
                                'is_plan_change' => $isPlanChange
                            ]);
                        }
                    }
                    
                    if ($isPlanChange) {
                // Create a new transaction record for the plan change
                        $this->createPlanChangeTransaction($user, $subscription, $planInfo, $latestInvoice);
                    } else {
                        // For recurring payments (billing cycle renewals), create a transaction with proper notes
                        // Only create if this is actually a renewal (not a duplicate initial payment)
                        $recentTransaction = Transaction::where('user_id', $user->id)
                            ->where('stripe_subscription_id', $subscription->id)
                            ->where('plan_name', $planInfo['plan'])
                            ->where('plan_duration', $planInfo['duration'])
                            ->where('status', 'completed')
                            ->where('created_at', '>', now()->subHours(1))
                            ->first();
                        
                        if (!$recentTransaction) {
                            $this->createRecurringPaymentTransaction($user, $subscription, $planInfo);
                        } else {
                            Log::info('Skipping recurring payment transaction - recent transaction already exists', [
                                'transaction_id' => $recentTransaction->id
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Error determining transaction type: ' . $e->getMessage());
                    // Fallback: treat as plan change if membership type changed
                    if (isset($originalMembershipType) && $originalMembershipType !== $membershipType) {
                $this->createPlanChangeTransaction($user, $subscription, $planInfo);
                    }
                }
                
                Log::info('User subscription updated via webhook', [
                    'user_id' => $user->id,
                    'plan' => $planInfo['plan'],
                    'duration' => $planInfo['duration'],
                    'membership_type' => $membershipType
                ]);
            }
        }
    }
    
    /**
     * Create a new transaction record for plan changes
     */
    private function createPlanChangeTransaction($user, $subscription, $planInfo, $latestInvoice = null)
    {
        try {
            // Set API key for Stripe operations
            Stripe::setApiKey(config('services.stripe.secret'));
            
            // Get the price details from Stripe
            $price = \Stripe\Price::retrieve($subscription->items->data[0]->price->id);
            
            // Get the latest invoice for this subscription (the proration invoice) if not provided
            if (!$latestInvoice) {
            $invoices = \Stripe\Invoice::all([
                'subscription' => $subscription->id,
                'limit' => 1
            ]);
            
            if (!empty($invoices->data)) {
                $latestInvoice = $invoices->data[0];
                }
            }
            
            // Calculate the new subscription end date
            $subscriptionEnd = $this->calculateSubscriptionEnd($planInfo['duration']);
            
            // Always use the invoice amount (proration amount) - this is the actual amount charged
            // If no invoice available, fallback to price, but log a warning
            $basePlanPrice = $price->unit_amount / 100;
            $transactionAmount = $basePlanPrice; // Default fallback
            $hasProration = false;
            
            if ($latestInvoice) {
                // Prefer amount_paid (actual amount charged), then total, then subtotal
                // Handle $0 invoices (when proration credits fully offset the charge)
                if (isset($latestInvoice->amount_paid) && $latestInvoice->amount_paid !== null && is_numeric($latestInvoice->amount_paid)) {
                    $transactionAmount = $latestInvoice->amount_paid / 100;
                    $hasProration = $transactionAmount !== $basePlanPrice;
                    Log::info('Using invoice amount_paid for transaction', [
                        'amount_paid' => $transactionAmount,
                        'base_price' => $basePlanPrice,
                        'is_prorated' => $hasProration,
                        'is_zero_amount' => $transactionAmount == 0,
                        'invoice_id' => $latestInvoice->id,
                        'note' => $transactionAmount == 0 ? 'Proration credits fully offset the charge' : null
                    ]);
                } elseif (isset($latestInvoice->total) && $latestInvoice->total !== null && is_numeric($latestInvoice->total)) {
                    $transactionAmount = $latestInvoice->total / 100;
                    $hasProration = $transactionAmount !== $basePlanPrice;
                    Log::info('Using invoice total for transaction', [
                        'total' => $transactionAmount,
                        'base_price' => $basePlanPrice,
                        'is_prorated' => $hasProration,
                        'is_zero_amount' => $transactionAmount == 0,
                        'invoice_id' => $latestInvoice->id,
                        'note' => $transactionAmount == 0 ? 'Proration credits fully offset the charge' : null
                    ]);
                } elseif (isset($latestInvoice->subtotal) && $latestInvoice->subtotal !== null && is_numeric($latestInvoice->subtotal)) {
                    $transactionAmount = $latestInvoice->subtotal / 100;
                    $hasProration = $transactionAmount !== $basePlanPrice;
                    Log::info('Using invoice subtotal for transaction', [
                        'subtotal' => $transactionAmount,
                        'base_price' => $basePlanPrice,
                        'is_prorated' => $hasProration,
                        'is_zero_amount' => $transactionAmount == 0,
                        'invoice_id' => $latestInvoice->id,
                        'note' => $transactionAmount == 0 ? 'Proration credits fully offset the charge' : null
                    ]);
                } else {
                    Log::warning('Invoice exists but no valid amount found, using base plan price', [
                        'invoice_id' => $latestInvoice->id,
                        'amount_paid' => $latestInvoice->amount_paid ?? 'not_set',
                        'total' => $latestInvoice->total ?? 'not_set',
                        'subtotal' => $latestInvoice->subtotal ?? 'not_set'
                    ]);
                }
            } else {
                Log::warning('No invoice available for plan change, using base plan price', [
                    'subscription_id' => $subscription->id,
                    'plan' => $planInfo['plan']
                ]);
            }
            
            // Create new transaction record
            Transaction::create([
                'user_id' => $user->id,
                'stripe_session_id' => 'plan_change_' . $subscription->id . '_' . time(), // Add timestamp for uniqueness
                'stripe_customer_id' => $subscription->customer,
                'stripe_subscription_id' => $subscription->id,
                'plan_name' => $planInfo['plan'],
                'plan_duration' => $planInfo['duration'],
                'amount' => $transactionAmount, // Use actual invoice/proration amount charged
                'currency' => $price->currency,
                'status' => 'completed',
                'payment_method' => 'card', // Use same as regular payments
                'payment_date' => $latestInvoice ? \Carbon\Carbon::createFromTimestamp($latestInvoice->created) : now(),
                'subscription_start' => now(),
                'subscription_end' => $subscriptionEnd,
                'stripe_metadata' => [
                    'change_type' => 'plan_change',
                    'payment_type' => 'subscription_update',
                    'invoice_id' => $latestInvoice ? $latestInvoice->id : null,
                    'billing_reason' => ($latestInvoice && isset($latestInvoice->billing_reason)) ? $latestInvoice->billing_reason : 'subscription_update',
                    'is_prorated' => $hasProration,
                    'base_plan_price' => $basePlanPrice, // Store base plan price for reference
                    'actual_amount_charged' => $transactionAmount, // Store actual amount charged
                    'plan_details' => [
                        'name' => ucfirst($planInfo['plan']) . ' Plan - ' . ucfirst(str_replace('_', ' ', $planInfo['duration'])),
                        'base_price' => $basePlanPrice, // Base plan price
                        'price' => $transactionAmount, // Actual prorated amount charged
                        'description' => $transactionAmount == 0 
                            ? 'Plan change - Subscription update (Proration credits fully offset charge)' 
                            : ($hasProration ? 'Plan change - Subscription update (Prorated)' : 'Plan change - Subscription update')
                    ]
                ],
                'notes' => $transactionAmount == 0 
                    ? 'Plan changed - Subscription update (Proration credits fully offset charge: $0.00)'
                    : ($hasProration ? 'Plan changed - Subscription update (Prorated amount: $' . number_format($transactionAmount, 2) . ')' : 'Plan changed - Subscription update'),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
            
            Log::info('Plan change transaction created', [
                'user_id' => $user->id,
                'plan' => $planInfo['plan'],
                'duration' => $planInfo['duration'],
                'base_plan_price' => $basePlanPrice,
                'actual_amount_charged' => $transactionAmount,
                'is_prorated' => $hasProration,
                'invoice_id' => $latestInvoice ? $latestInvoice->id : 'none'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to create plan change transaction', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Create a transaction record for recurring payments (billing cycle renewals)
     */
    private function createRecurringPaymentTransaction($user, $subscription, $planInfo)
    {
        try {
            // Set API key for Stripe operations
            Stripe::setApiKey(config('services.stripe.secret'));
            
            // Get the price details from Stripe
            $price = \Stripe\Price::retrieve($subscription->items->data[0]->price->id);
            
            // Get the latest invoice for this subscription (the recurring payment invoice)
            $invoices = \Stripe\Invoice::all([
                'subscription' => $subscription->id,
                'limit' => 1
            ]);
            
            $latestInvoice = null;
            if (!empty($invoices->data)) {
                $latestInvoice = $invoices->data[0];
            }
            
            // Calculate subscription end date
            $subscriptionEnd = null;
            if ($planInfo['duration'] === 'two_year') {
                $subscriptionStart = \Carbon\Carbon::createFromTimestamp($subscription->created);
                $subscriptionEnd = $subscriptionStart->addYears(2);
            } else {
                if (isset($subscription->current_period_end)) {
                    $subscriptionEnd = \Carbon\Carbon::createFromTimestamp($subscription->current_period_end);
                } else {
                    $subscriptionEnd = $this->calculateSubscriptionEnd($planInfo['duration']);
                }
            }
            
            // Create transaction record for recurring payment
            Transaction::create([
                'user_id' => $user->id,
                'stripe_session_id' => 'recurring_' . $subscription->id . '_' . time(),
                'stripe_customer_id' => $subscription->customer,
                'stripe_subscription_id' => $subscription->id,
                'plan_name' => $planInfo['plan'],
                'plan_duration' => $planInfo['duration'],
                'amount' => $price->unit_amount / 100,
                'currency' => $price->currency,
                'status' => 'completed',
                'payment_method' => 'card',
                'payment_date' => now(),
                'subscription_start' => now(),
                'subscription_end' => $subscriptionEnd,
                'stripe_metadata' => [
                    'payment_type' => 'recurring',
                    'invoice_id' => $latestInvoice ? $latestInvoice->id : null,
                    'billing_reason' => ($latestInvoice && isset($latestInvoice->billing_reason)) ? $latestInvoice->billing_reason : 'subscription_cycle',
                    'plan_details' => [
                        'name' => ucfirst($planInfo['plan']) . ' Plan - ' . ucfirst(str_replace('_', ' ', $planInfo['duration'])),
                        'price' => $price->unit_amount / 100,
                        'description' => 'Recurring subscription payment'
                    ]
                ],
                'notes' => 'Recurring payment - Subscription renewal',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
            
            Log::info('Recurring payment transaction created', [
                'user_id' => $user->id,
                'plan' => $planInfo['plan'],
                'duration' => $planInfo['duration'],
                'amount' => $price->unit_amount / 100,
                'invoice_id' => $latestInvoice ? $latestInvoice->id : 'none'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to create recurring payment transaction', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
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
            
            // Create customer portal session (simplified version)
            try {
                $session = \Stripe\BillingPortal\Session::create([
                    'customer' => $customer->id,
                    'return_url' => route('dashboard'),
                ]);
            } catch (\Stripe\Exception\InvalidRequestException $e) {
                // Log the full error for debugging
                Log::error('Customer Portal Error', [
                    'error' => $e->getMessage(),
                    'customer_id' => $customer->id,
                    'user_id' => $user->id,
                ]);
                
                // If no default configuration exists, try to create a basic one
                if (strpos($e->getMessage(), 'No configuration provided') !== false) {
                    return response()->json([
                        'error' => 'Customer Portal not configured',
                        'details' => 'Please activate Customer Portal in Stripe Dashboard: Settings > Billing > Customer Portal'
                    ], 400);
                }
                
                // Return more specific error information
                return response()->json([
                    'error' => 'Failed to create customer portal session',
                    'details' => $e->getMessage()
                ], 400);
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
     * Debug endpoint to see transaction and invoice data
     */
    public function debugInvoices(Request $request)
    {
        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            
            $user = Auth::user();
            $planChangeTransactions = Transaction::where('user_id', $user->id)
                ->where('stripe_session_id', 'like', 'plan_change_%')
                ->orderBy('created_at', 'asc')
                ->get();
            
            $debugData = [];
            
            foreach ($planChangeTransactions as $index => $transaction) {
                $subscription = \Stripe\Subscription::retrieve($transaction->stripe_subscription_id);
                $invoices = \Stripe\Invoice::all([
                    'subscription' => $subscription->id,
                    'limit' => 20
                ]);
                
                $paidInvoices = array_filter($invoices->data, function($invoice) {
                    return $invoice->status === 'paid';
                });
                
                $paidInvoices = array_reverse(array_values($paidInvoices));
                
                $debugData[] = [
                    'transaction_id' => $transaction->id,
                    'transaction_created_at' => $transaction->created_at,
                    'plan_name' => $transaction->plan_name,
                    'amount' => $transaction->amount,
                    'position' => $index,
                    'total_invoices' => count($paidInvoices),
                    'invoices' => array_map(function($invoice) {
                        return [
                            'id' => $invoice->id,
                            'created' => date('Y-m-d H:i:s', $invoice->created),
                            'amount_paid' => $invoice->amount_paid,
                            'status' => $invoice->status
                        ];
                    }, $paidInvoices)
                ];
            }
            
            return response()->json($debugData);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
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
            
            // Debug logging
            Log::info('Invoice generation debug', [
                'transaction_id' => $transaction->id,
                'stripe_session_id' => $transaction->stripe_session_id,
                'is_plan_change' => strpos($transaction->stripe_session_id, 'plan_change_') === 0
            ]);
            
            // For plan change transactions, handle differently
            if (strpos($transaction->stripe_session_id, 'plan_change_') === 0) {
                Log::info('Using plan change invoice method');
                return $this->generatePlanChangeInvoice($transaction);
            }
            
            // For regular transactions, get the subscription invoice
            Log::info('Using subscription invoice method');
            return $this->generateSubscriptionInvoice($transaction);
            
        } catch (\Exception $e) {
            Log::error('Invoice generation error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to generate invoice'], 500);
        }
    }
    
    /**
     * Generate invoice for plan change transactions
     */
    private function generatePlanChangeInvoice($transaction)
    {
        try {
            // Check if we have the invoice ID stored in metadata
            $metadata = $transaction->stripe_metadata ?? [];
            $invoiceId = $metadata['invoice_id'] ?? null;
            
            if ($invoiceId) {
                // Use the stored invoice ID
                $invoice = \Stripe\Invoice::retrieve($invoiceId);
                
                Log::info('Using stored invoice ID', [
                    'transaction_id' => $transaction->id,
                    'invoice_id' => $invoiceId
                ]);
                
                return response()->json([
                    'success' => true,
                    'invoice_url' => $invoice->hosted_invoice_url,
                    'invoice_pdf' => $invoice->invoice_pdf,
                    'invoice_type' => 'plan_change',
                    'invoice_id' => $invoice->id
                ]);
            }
            
            // For existing transactions without stored invoice ID, use transaction order approach
            Log::info('No stored invoice ID, using transaction order approach', [
                'transaction_id' => $transaction->id,
                'transaction_created_at' => $transaction->created_at
            ]);
            
            // Get all plan change transactions for this user, ordered by creation time
            $planChangeTransactions = Transaction::where('user_id', $transaction->user_id)
                ->where('stripe_session_id', 'like', 'plan_change_%')
                ->orderBy('created_at', 'asc')
                ->get();
            
            // Find the position of this transaction in the sequence
            $transactionPosition = 0;
            foreach ($planChangeTransactions as $index => $t) {
                if ($t->id === $transaction->id) {
                    $transactionPosition = $index;
                    break;
                }
            }
            
            Log::info('Transaction position in sequence', [
                'transaction_id' => $transaction->id,
                'position' => $transactionPosition,
                'total_plan_changes' => $planChangeTransactions->count()
            ]);
            
            // Get the subscription to find proration invoices
            $subscription = \Stripe\Subscription::retrieve($transaction->stripe_subscription_id);
            
            // Get all invoices for this subscription, ordered by date (newest first)
            $invoices = \Stripe\Invoice::all([
                'subscription' => $subscription->id,
                'limit' => 20
            ]);
            
            // Filter to only paid invoices
            $paidInvoices = array_filter($invoices->data, function($invoice) {
                return $invoice->status === 'paid';
            });
            
            // Convert to array - Stripe returns newest first, so we need oldest first
            $paidInvoices = array_values($paidInvoices);
            // Reverse to get oldest first (original subscription invoice first, then proration invoices)
            $paidInvoices = array_reverse($paidInvoices);
            
            Log::info('Found paid invoices', [
                'total_paid_invoices' => count($paidInvoices),
                'transaction_position' => $transactionPosition
            ]);
            
            // For plan changes, we want the PRORATION invoice (the one with proration billing_reason)
            $targetInvoice = null;
            
            Log::info('Looking for proration invoice', [
                'transaction_id' => $transaction->id,
                'plan_name' => $transaction->plan_name,
                'total_invoices' => count($paidInvoices)
            ]);
            
            foreach ($paidInvoices as $invoice) {
                Log::info('Checking invoice details', [
                    'invoice_id' => $invoice->id,
                    'billing_reason' => $invoice->billing_reason ?? 'unknown',
                    'amount_paid' => $invoice->amount_paid,
                    'created' => date('Y-m-d H:i:s', $invoice->created)
                ]);
                
                // Look for proration invoices (subscription_update billing_reason)
                if (isset($invoice->billing_reason) && $invoice->billing_reason === 'subscription_update') {
                    $targetInvoice = $invoice;
                    Log::info('Found proration invoice', ['invoice_id' => $invoice->id]);
                    break;
                }
            }
            
            // If no proration invoice found, get the most recent one (should be the proration)
            if (!$targetInvoice && !empty($paidInvoices)) {
                $targetInvoice = $paidInvoices[count($paidInvoices) - 1]; // Last one (most recent)
                Log::info('Using most recent invoice as fallback', ['invoice_id' => $targetInvoice->id]);
            }
            
            if ($targetInvoice) {
                Log::info('Selected invoice for plan change', [
                    'transaction_id' => $transaction->id,
                    'invoice_id' => $targetInvoice->id,
                    'billing_reason' => $targetInvoice->billing_reason ?? 'unknown',
                    'amount_paid' => $targetInvoice->amount_paid
                ]);
                
                return response()->json([
                    'success' => true,
                    'invoice_url' => $targetInvoice->hosted_invoice_url,
                    'invoice_pdf' => $targetInvoice->invoice_pdf,
                    'invoice_type' => 'plan_change',
                    'invoice_id' => $targetInvoice->id
                ]);
            }
            
            // Fallback: return the most recent paid invoice
            if (!empty($paidInvoices)) {
                $targetInvoice = end($paidInvoices);
                Log::info('Using fallback invoice', ['invoice_id' => $targetInvoice->id]);
                
                return response()->json([
                    'success' => true,
                    'invoice_url' => $targetInvoice->hosted_invoice_url,
                    'invoice_pdf' => $targetInvoice->invoice_pdf,
                    'invoice_type' => 'plan_change',
                    'invoice_id' => $targetInvoice->id
                ]);
            }
            
            return response()->json(['error' => 'No invoice found for this plan change'], 400);
            
        } catch (\Exception $e) {
            Log::error('Failed to generate plan change invoice: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to generate plan change invoice'], 500);
        }
    }
    
    /**
     * Generate invoice for regular subscription transactions
     */
    private function generateSubscriptionInvoice($transaction)
    {
        try {
            // Get the original Stripe checkout session
            if (empty($transaction->stripe_session_id)) {
                Log::error('No stripe_session_id for transaction', ['transaction_id' => $transaction->id]);
                return response()->json(['error' => 'No payment session found for this transaction'], 400);
            }
            
            $sessionId = $transaction->stripe_session_id;
            $session = null;
            $invoice = null;
            $subscription = null;
            
            // Check if this is actually a checkout session ID or something else (subscription/invoice ID)
            // Checkout sessions start with "cs_" or "cs_test_" or "cs_live_"
            if (strpos($sessionId, 'cs_') === 0) {
                // It's a checkout session ID
                try {
                    $session = Session::retrieve($sessionId);
            
            if (!$session || $session->payment_status !== 'paid') {
                        Log::warning('Session not paid or not found', [
                            'session_id' => $sessionId,
                            'payment_status' => $session ? ($session->payment_status ?? 'unknown') : 'session_not_found'
                        ]);
                return response()->json(['error' => 'Payment session not found or not paid'], 400);
            }
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    if (strpos($e->getMessage(), 'No such checkout.session') !== false) {
                        Log::warning('Checkout session not found, may be subscription or invoice ID', [
                            'session_id' => $sessionId,
                            'error' => $e->getMessage()
                        ]);
                        $session = null; // Will fall through to subscription/invoice handling
                    } else {
                        throw $e;
                    }
                }
            } else {
                // Not a checkout session ID - might be a subscription ID or invoice ID
                Log::info('stripe_session_id is not a checkout session, checking if subscription or invoice', [
                    'id' => $sessionId
                ]);
                
                // Try as subscription ID first (subscriptions start with "sub_")
                if (strpos($sessionId, 'sub_') === 0 || strpos($sessionId, 'recurring_sub_') === 0) {
                    $actualSubscriptionId = str_replace('recurring_sub_', '', $sessionId);
                    // Remove timestamp suffix if present (e.g., "_1761826984")
                    if (preg_match('/^(.+?)_\d+$/', $actualSubscriptionId, $matches)) {
                        $actualSubscriptionId = $matches[1];
                    }
                    
                    try {
                        $subscription = \Stripe\Subscription::retrieve($actualSubscriptionId);
                        Log::info('Found subscription from stripe_session_id', ['subscription_id' => $actualSubscriptionId]);
                    } catch (\Stripe\Exception\InvalidRequestException $e) {
                        Log::warning('Not a valid subscription ID', ['id' => $actualSubscriptionId]);
                    }
                }
                
                // Try as invoice ID (invoices start with "in_")
                if (!$subscription && strpos($sessionId, 'in_') === 0) {
                    try {
                        $invoice = \Stripe\Invoice::retrieve($sessionId);
                        Log::info('Found invoice directly from stripe_session_id', ['invoice_id' => $sessionId]);
                    } catch (\Stripe\Exception\InvalidRequestException $e) {
                        Log::warning('Not a valid invoice ID', ['id' => $sessionId]);
                    }
                }
            }
            
            // Handle different scenarios:
            // 1. If we already have an invoice (from direct invoice ID lookup), use it
            // 2. If we have a session with an invoice, use that
            // 3. If we have a session with a subscription, find the matching invoice
            // 4. If we have a subscription directly (from subscription ID lookup), find the matching invoice
            
            if ($invoice) {
                // We already have the invoice from direct lookup
                Log::info('Using invoice from direct lookup', ['invoice_id' => $invoice->id]);
            } elseif ($session && !empty($session->invoice)) {
                // Prefer the invoice that belongs to THIS checkout session (initial invoice)
                // This ensures we get the correct $12 invoice for the initial transaction,
                // not the $43 proration invoice from later upgrades
                Log::info('Using session invoice', ['invoice_id' => $session->invoice]);
                try {
                    $invoice = \Stripe\Invoice::retrieve($session->invoice);
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    Log::error('Failed to retrieve session invoice: ' . $e->getMessage(), ['invoice_id' => $session->invoice]);
                    throw $e;
                }
            } elseif ($subscription) {
                // We have a subscription directly, find the oldest invoice for this transaction
                Log::info('Using subscription to find invoice', ['subscription_id' => $subscription->id]);
                
                try {
                    // List invoices for this subscription
                    $invoices = \Stripe\Invoice::all([
                        'subscription' => $subscription->id,
                        'limit' => 100,
                        'status' => 'paid'
                    ]);
                    
                    // Try to find the invoice that matches the transaction's payment date
                    $targetInvoice = null;
                    if ($transaction->payment_date) {
                        $transactionDate = $transaction->payment_date->timestamp;
                        $smallestDiff = PHP_INT_MAX;
                        
                        foreach ($invoices->data as $inv) {
                            if ($inv->status === 'paid') {
                                $timeDiff = abs($inv->created - $transactionDate);
                                if ($timeDiff < $smallestDiff) {
                                    $smallestDiff = $timeDiff;
                                    $targetInvoice = $inv;
                                }
                            }
                        }
                        
                        if ($targetInvoice && $smallestDiff < 86400) { // Within 24 hours
                            Log::info('Found matching invoice from transaction date', [
                                'invoice_id' => $targetInvoice->id,
                                'time_diff' => $smallestDiff
                            ]);
                            $invoice = $targetInvoice;
                        }
                    }
                    
                    // If no match found, use the oldest invoice from the subscription
                    if (!$invoice) {
                        // Stripe returns invoices in reverse chronological order (newest first)
                        // So we want the last one in the array (oldest)
                        if (!empty($invoices->data)) {
                            // Filter only paid invoices
                            $paidInvoices = array_filter($invoices->data, function($inv) {
                                return $inv->status === 'paid';
                            });
                            
                            if (!empty($paidInvoices)) {
                                // Get the oldest (last) paid invoice
                                $invoice = end($paidInvoices);
                                Log::info('Using oldest paid invoice from subscription', ['invoice_id' => $invoice->id]);
                            } else {
                                Log::error('No paid invoices found for subscription', ['subscription_id' => $subscription->id]);
                                return response()->json(['error' => 'No paid invoice found for this transaction'], 404);
                            }
                        } else {
                            Log::error('No invoices found for subscription', ['subscription_id' => $subscription->id]);
                            return response()->json(['error' => 'No invoice found for this transaction'], 404);
                        }
                    }
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    Log::error('Stripe API error: ' . $e->getMessage(), [
                        'subscription_id' => $subscription->id ?? 'none',
                        'stripe_error' => $e->getStripeCode()
                    ]);
                    return response()->json(['error' => 'Unable to retrieve invoice: ' . $e->getMessage()], 404);
                }
            } elseif ($session && !empty($session->subscription)) {
                // Fallback: get the subscription from the session and find the initial invoice
                Log::info('Session has subscription, checking for invoice', ['subscription_id' => $session->subscription]);
                
                try {
            $subscription = \Stripe\Subscription::retrieve($session->subscription);
            
                    // List invoices for this subscription
                    $invoices = \Stripe\Invoice::all([
                        'subscription' => $subscription->id,
                        'limit' => 100,
                        'status' => 'paid'
                    ]);
                    
                    // Find the invoice created around the same time as the checkout session
                    $sessionCreated = $session->created;
                    $targetInvoice = null;
                    $smallestDiff = PHP_INT_MAX;
                    
                    foreach ($invoices->data as $inv) {
                        if ($inv->status === 'paid') {
                            $timeDiff = abs($inv->created - $sessionCreated);
                            if ($timeDiff < $smallestDiff) {
                                $smallestDiff = $timeDiff;
                                $targetInvoice = $inv;
                            }
                        }
                    }
                    
                    if ($targetInvoice && $smallestDiff < 3600) { // Within 1 hour
                        Log::info('Found matching invoice from subscription history', [
                            'invoice_id' => $targetInvoice->id,
                            'time_diff' => $smallestDiff
                        ]);
                        $invoice = $targetInvoice;
                    } else {
                        // Last resort: use the oldest invoice from the subscription
                        if (!empty($invoices->data)) {
                            $paidInvoices = array_filter($invoices->data, function($inv) {
                                return $inv->status === 'paid';
                            });
                            
                            if (!empty($paidInvoices)) {
                                $invoice = end($paidInvoices);
                                Log::info('Using oldest paid invoice from subscription', ['invoice_id' => $invoice->id]);
                            } else {
                                Log::error('No paid invoices found for subscription', ['subscription_id' => $subscription->id]);
                                return response()->json(['error' => 'No paid invoice found for this transaction'], 404);
                            }
                        } else {
                            Log::error('No invoices found for subscription', ['subscription_id' => $subscription->id]);
                            return response()->json(['error' => 'No invoice found for this transaction'], 404);
                        }
                    }
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    Log::error('Stripe API error: ' . $e->getMessage(), [
                        'subscription_id' => $session->subscription ?? 'none',
                        'stripe_error' => $e->getStripeCode()
                    ]);
                    return response()->json(['error' => 'Unable to retrieve invoice: ' . $e->getMessage()], 404);
                }
            } else {
                Log::error('Cannot determine invoice - no session, subscription, or invoice found', [
                    'stripe_session_id' => $sessionId
                ]);
                return response()->json(['error' => 'No invoice, subscription, or session found for this transaction'], 404);
            }
            
            if (empty($invoice)) {
                Log::error('Invoice is empty after retrieval');
                return response()->json(['error' => 'Invoice not available'], 404);
            }
            
            // Validate invoice has hosted URL
            if (empty($invoice->hosted_invoice_url)) {
                Log::warning('Invoice has no hosted URL', ['invoice_id' => $invoice->id]);
                return response()->json(['error' => 'Invoice URL not available'], 404);
            }
            
            // Return hosted invoice links
            return response()->json([
                'success' => true,
                'invoice_url' => $invoice->hosted_invoice_url,
                'invoice_pdf' => $invoice->invoice_pdf ?? null,
                'invoice_type' => 'subscription',
                'invoice_id' => $invoice->id
            ]);
            
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            Log::error('Stripe API error in generateSubscriptionInvoice: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'stripe_error' => $e->getStripeCode(),
                'stripe_message' => $e->getMessage()
            ]);
            return response()->json([
                'error' => 'Stripe API error: ' . $e->getMessage(),
                'success' => false
            ], 400);
        } catch (\Exception $e) {
            Log::error('Failed to generate subscription invoice: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to generate invoice: ' . $e->getMessage(),
                'success' => false
            ], 500);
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

