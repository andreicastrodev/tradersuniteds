<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        // Validate input
        $request->validate([
            'query' => 'required|string|min:1',
        ]);

        $searchTerm = $request->input('query');
        $apiUrl = "https://blog.tradersunited.org/search/unified_search.php";

        // Send API request using Laravel's HTTP Client
        $response = Http::post($apiUrl, [
            "query" => $searchTerm
        ]);

        // Check if API request was successful
        if ($response->failed()) {
            return response()->json(['status' => 'error', 'message' => 'Error fetching data'], 500);
        }

        return response()->json($response->json());
    }
}