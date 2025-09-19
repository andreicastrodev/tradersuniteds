<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\userInformation;
use App\Models\verification_file;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FileUploadController extends Controller
{
    public function upload(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->id;
        $directory = "verification_file";
        $datetime = now()->format('YmdHis');
        $userInfo = UserInformation::where('user_id', $user_id)->first();

        if (!$userInfo) {
            return response()->json(['error' => 'User information not found.'], 404);
        }

        // Block certain statuses
        if (in_array($userInfo->verification_status, [0, 2, 3])) {
            return response()->json([
                'error' => 'You are not allowed to upload documents at this stage of verification.'
            ], 403);
        }

        try {
            $request->validate([
                'id_type' => 'required|in:1,2,3,4,5',
                'files.*' => 'required|file|min:1|max:5120', // fix: use min/max instead of size:1,5120
            ], [
                'id_type.required' => 'An ID type must be selected.',
                'id_type.in' => 'The selected ID type is invalid.',
                'files.*.required' => 'Each file is required.',
                'files.*.file' => 'Each upload must be a file.',
                'files.*.min' => 'Each file must not be empty.',
                'files.*.max' => 'Each file must not exceed 5MB.',
            ]);

            if (!$request->hasFile('files')) {
                return response()->json(['error' => 'No files uploaded. Please upload at least one file.'], 400);
            }

            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory, 0755, true);
            }

            $userInfo->verification_status = 2;
            $userInfo->synchronous_flag = 1;
            $userInfo->save();

            $idType = $request->input('id_type');
            $fileIndex = 0;

            foreach ($request->file('files') as $file) {
                $originalFilename = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $newFileName = $this->generateFileName($originalFilename, $extension);
                $file->storeAs($directory, $newFileName, 'public');

                if ($idType == 2) {
                    $fileSide = $fileIndex === 0 ? 0 : 2;
                } else {
                    $fileSide = $fileIndex;
                }

                verification_file::create([
                    'user_id' => $user_id,
                    'original_file_name' => $originalFilename,
                    'file_name' => $newFileName,
                    'file_url' => "/{$directory}/{$newFileName}",
                    'file_upload_date' => Carbon::now('UTC'),
                    'verification_update' => Carbon::now('UTC'),
                    'file_side' => $fileSide,
                    'file_type' => $idType,
                    'verification_status' => 0,
                    'comments' => null,
                ]);

                $fileIndex++;
            }

            return response()->json(['message' => 'Thank you for submitting your documents. You will be notified about the identity verification result within 24-48 business hours.']);
        } catch (ValidationException $e) {
            // 🔴 Return validation errors clearly
            return response()->json([
                'error' => 'Validation failed.',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred. Please refresh the page or try again later.',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    private function generateFileName($originalName, $extension)
    {
        $sanitizedName = preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '_', $originalName));
        $md5Hash = md5($sanitizedName);
        $timestamp = time();
        return $md5Hash . '_' . $timestamp . '.' . $extension;
    }
}