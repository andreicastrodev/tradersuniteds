<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookTestController extends Controller
{
    /**
     * Test webhook endpoint
     */
    public function testWebhook(Request $request)
    {
        Log::info('Webhook test received', [
            'headers' => $request->headers->all(),
            'body' => $request->all()
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Webhook endpoint is working',
            'timestamp' => now()
        ]);
    }
}
