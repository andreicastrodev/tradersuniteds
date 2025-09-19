<?php

namespace App\Http\Controllers\Documents;

use App\Http\Controllers\Controller; // Import the base Controller class
use Illuminate\Http\Request;
use App\Models\documents;
use Illuminate\Support\Carbon; // Import Carbon


class DocumentsController extends Controller
{
    public function page($slug)
    {
        $Documents = documents::where('document_slug', $slug)
                            ->where('delete_flg', 0)
                            ->select('id', 'document_name', 'document_slug', 'document_content') // Select only necessary columns
                            ->get();

        $hashedDocuments = $Documents->map(function ($document) {
            return [
                'id' => numhash($document->id),
                'document_title' => $document->document_name,
                'document_url' => $document->document_slug,
                'document_content' => $document->document_content,
            ];
        });

        return response()->json($hashedDocuments);
    }



   
}



