<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Stripe Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Stripe products and prices used in Customer Portal
    |
    */

    'product_id' => env('STRIPE_PRODUCT_ID', 'prod_THsrSMy05VlEXQ'),
    
    'price_ids' => [
        'standard_annual' => env('STRIPE_PRICE_STANDARD_ANNUAL', 'price_1SLKEQFLhFpBXSHOJS42wxtV'),
        'standard_two_year' => env('STRIPE_PRICE_STANDARD_TWO_YEAR', 'price_1SLKERFLhFpBXSHOBzhYjgK1'),
        'prime_annual' => env('STRIPE_PRICE_PRIME_ANNUAL', 'price_1SLKESFLhFpBXSHO09CzaJ1S'),
        'prime_two_year' => env('STRIPE_PRICE_PRIME_TWO_YEAR', 'price_1SLKETFLhFpBXSHOPDCmNQJA'),
        'pro_annual' => env('STRIPE_PRICE_PRO_ANNUAL', 'price_1SLKETFLhFpBXSHOF9EZ0DIG'),
        'pro_two_year' => env('STRIPE_PRICE_PRO_TWO_YEAR', 'price_1SLKEUFLhFpBXSHOnSWtvMoN'),
    ],
];
