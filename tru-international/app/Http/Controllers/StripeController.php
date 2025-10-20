<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Stripe\Stripe;
        use Stripe\Checkout\Session;
        use Stripe\Exception\ApiErrorException;
        use App\Models\User;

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

            return response()->json([
                'checkout_url' => $checkout_session->url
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
                
                // Update user subscription status
                $this->updateUserSubscription($user, $metadata);
                
                // Fetch community info
                $communityInfo = $this->getCommunityInfo($user);
                
                return view('pages.payment.success', [
                    'title' => 'Payment Successful - TradersUnited',
                    'session' => $session,
                    'plan' => $metadata['plan'],
                    'duration' => $metadata['duration'],
                    'communityInfo' => $communityInfo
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

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response('Invalid signature', 400);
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
        // Add your subscription logic here
        // This could involve updating a subscriptions table or user model
        $user->update([
            'subscription_plan' => $metadata['plan'],
            'subscription_duration' => $metadata['duration'],
            'subscription_status' => 'active',
            'subscription_started_at' => now(),
        ]);
    }

    /**
     * Handle checkout session completed
     */
    private function handleCheckoutCompleted($session)
    {
        // Additional logic for when checkout is completed
        // This runs after the webhook is received
    }

    /**
     * Handle successful recurring payment
     */
    private function handlePaymentSucceeded($invoice)
    {
        // Handle successful recurring payments
    }

    /**
     * Handle failed payment
     */
    private function handlePaymentFailed($invoice)
    {
        // Handle failed payments
    }

    /**
     * Handle subscription cancellation
     */
    private function handleSubscriptionCancelled($subscription)
    {
        // Handle subscription cancellations
    }
}
