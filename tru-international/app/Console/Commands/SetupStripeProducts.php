<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stripe\Stripe;
use Stripe\Product;
use Stripe\Price;

class SetupStripeProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stripe:setup-products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set up Stripe products and prices for TradersUnited membership plans';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $this->info('Setting up Stripe products and prices for TradersUnited...');

        try {
            // Create separate products for each plan and duration combination
            $products = [
                [
                    'name' => 'TradersUnited - Standard Annual',
                    'description' => 'Standard membership with 30% profit share and premium features (Annual)',
                    'price' => 1200,
                    'nickname' => 'standard_annual'
                ],
                [
                    'name' => 'TradersUnited - Standard Two Year',
                    'description' => 'Standard membership with 30% profit share and premium features (Two Year)',
                    'price' => 1000,
                    'nickname' => 'standard_two_year'
                ],
                [
                    'name' => 'TradersUnited - Prime Annual',
                    'description' => 'Prime membership with exclusive content and expert consultations (Annual)',
                    'price' => 4200,
                    'nickname' => 'prime_annual'
                ],
                [
                    'name' => 'TradersUnited - Prime Two Year',
                    'description' => 'Prime membership with exclusive content and expert consultations (Two Year)',
                    'price' => 3900,
                    'nickname' => 'prime_two_year'
                ],
                [
                    'name' => 'TradersUnited - Pro Annual',
                    'description' => 'Pro membership with leader access and top priority support (Annual)',
                    'price' => 6200,
                    'nickname' => 'pro_annual'
                ],
                [
                    'name' => 'TradersUnited - Pro Two Year',
                    'description' => 'Pro membership with leader access and top priority support (Two Year)',
                    'price' => 5500,
                    'nickname' => 'pro_two_year'
                ],
            ];

            $allPriceIds = [];

            foreach ($products as $productData) {
                // Create the product
                $product = Product::create([
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'type' => 'service',
                ]);

                $this->info("✅ Created product: {$product->id} - {$productData['name']}");

                // Create price for this product
                $price = Price::create([
                    'product' => $product->id,
                    'unit_amount' => $productData['price'], // Price in cents
                    'currency' => 'usd',
                    'recurring' => [
                        'interval' => 'year',
                    ],
                    'nickname' => $productData['nickname'],
                ]);

                $allPriceIds[] = $price->id;
                $this->info("✅ Created price: {$price->id} - {$productData['name']} (\$" . ($productData['price']/100) . ")");
            }

            $this->newLine();
            $this->info('🎉 Setup complete!');
            $this->newLine();
            $this->info('📋 Next steps:');
            $this->info('1. Configure Customer Portal in Stripe Dashboard:');
            $this->info('   - Go to Settings > Billing > Customer Portal');
            $this->info('   - Enable "Subscription management"');
            $this->info('   - Enable "Plan changes"');
            $this->info('   - Add ALL SIX products to the portal');
            $this->info('   - Each product will have only one price option');
            $this->newLine();
            $this->info('📝 Note: Each plan and duration now has its own separate product');
            $this->info('   This allows you to add all products to Customer Portal without conflicts');

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Error setting up Stripe products: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}