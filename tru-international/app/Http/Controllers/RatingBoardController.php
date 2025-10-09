<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\rating_board_companies;
use App\Models\rating_board_companies_details;
use Illuminate\Support\Carbon;

class RatingBoardController extends Controller
{
    // public function addCompany(Request $request)
    // {
    //     // 1. Validate input
    //     $request->validate([
    //         'company_website' => 'required|url|max:255',
    //     ], [
    //         'company_website.required' => 'Website is required.',
    //         'company_website.url' => 'Please provide a valid URL.',
    //     ]);

    //     // 2. Parse the full URL
    //     $fullUrl = $request->company_website;
    //     $parsedUrl = parse_url($fullUrl);
    //     $originalHost = $parsedUrl['host'] ?? $parsedUrl['path']; // fallback

    //     // 3. company_directory → always remove www.
    //     $companyDirectory = preg_replace('/^www\./i', '', $originalHost);

    //     // 4. Assume www. for naming logic if only domain exists (no subdomain)
    //     $hostParts = explode('.', $originalHost);
    //     $namingHost = count($hostParts) === 2 ? 'www.' . $originalHost : $originalHost;
    //     $namingParts = explode('.', $namingHost);

    //     // 5. Prepare company name (e.g. LP Ava-stocks)
    //     $subdomain = null;
    //     $domainRaw = null;

    //     if (strtolower($namingParts[0]) === 'www' && count($namingParts) >= 3) {
    //         $domainRaw = $namingParts[1];
    //     } elseif (count($namingParts) >= 3) {
    //         $subdomain = strtoupper($namingParts[0]);
    //         $domainRaw = $namingParts[1];
    //     } else {
    //         $domainRaw = $namingParts[0];
    //     }

    //     $domainParts = explode('-', $domainRaw);
    //     $domainFormatted = implode('-', array_map('ucfirst', $domainParts));
    //     $companyName = $subdomain ? $subdomain . ' ' . $domainFormatted : $domainFormatted;

    //     // 6. Final normalized company_website (URL without www.)
    //     $normalizedHost = preg_replace('/^www\./i', '', $namingHost);
    //     $finalUrl = 'https://' . $normalizedHost . '/';

    //     // 7. Duplicate check (ignores www.)
    //     $duplicate = rating_board_companies::whereRaw(
    //         "REPLACE(company_website, 'www.', '') = REPLACE(?, 'www.', '')",
    //         [$finalUrl]
    //     )->exists();

    //     if ($duplicate) {
    //         return response()->json([
    //             'message' => 'This company is already listed.'
    //         ], 409);
    //     }

    //     // 8. Save to database
    //     $company = rating_board_companies::create([
    //         'company_name' => $companyName,
    //         'company_website' => $finalUrl,
    //         'company_directory' => $companyDirectory,
    //         'created_date' => Carbon::now('UTC'),
    //     ]);

    //     // 9. Return response
    //     return response()->json([
    //         'message' => 'Company added successfully.',
    //         'data' => [
    //             'company_name' => $companyName,
    //             'company_website' => $finalUrl,
    //             'company_directory' => $companyDirectory
    //         ]
    //     ], 201);
    // }

    public function addCompany(Request $request)
    {
        $fullUrl = $request->company_website;
        $parsedUrl = parse_url($fullUrl);
        $originalHost = $parsedUrl['host'] ?? $parsedUrl['path'];
        $companyDirectory = preg_replace('/^www\./i', '', $originalHost);
        $hostParts = explode('.', $originalHost);
        $namingHost = count($hostParts) === 2 ? 'www.' . $originalHost : $originalHost;
        $namingParts = explode('.', $namingHost);
        $subdomain = null;
        $domainRaw = null;
        if (strtolower($namingParts[0]) === 'www' && count($namingParts) >= 3) {
            $domainRaw = $namingParts[1];
        } elseif (count($namingParts) >= 3) {
            $subdomain = strtoupper($namingParts[0]);
            $domainRaw = $namingParts[1];
        } else {
            $domainRaw = $namingParts[0];
        }
        $domainParts = explode('-', $domainRaw);
        $domainFormatted = implode('-', array_map('ucfirst', $domainParts));
        $companyName = $subdomain ? $subdomain . ' ' . $domainFormatted : $domainFormatted;
        $normalizedHost = preg_replace('/^www\./i', '', $namingHost);
        $finalUrl = 'https://' . $normalizedHost . '/';
        $duplicate = rating_board_companies::whereRaw(
            "REPLACE(company_website, 'www.', '') = REPLACE(?, 'www.', '')",
            [$finalUrl]
        )->exists();
        if ($duplicate) {
            return response()->json([
                'message' => 'This company is already listed.'
            ], 409);
        }
        $company = rating_board_companies::create([
            'company_name'    => $companyName,
            'company_website' => $finalUrl,
            'company_directory' => $companyDirectory,
            'created_date'    => Carbon::now('UTC'),
            'updated_date'   => Carbon::now('UTC')
        ]);
        rating_board_companies_details::create([
            'company_id'   => $company->id,
            'name'         => $companyName,
            'created_date'   => Carbon::now('UTC'),
            'updated_date'   => Carbon::now('UTC')
        ]);
        return response()->json([
            'message' => 'Company added successfully.',
            'data' => [
                'id'               => $company->id,
                'company_name'     => $companyName,
                'company_website'  => $finalUrl,
                'company_directory'=> $companyDirectory
            ]
        ], 201);
    }

    public function getCompany(Request $request)
    {
        $companies = rating_board_companies::orderBy('created_date', 'desc')->get();

        $companies = $companies->map(function ($company) {
            $company->id = numHash($company->id);
            return $company;
        });

        return response()->json([
            'data' => $companies
        ]);
    }
}