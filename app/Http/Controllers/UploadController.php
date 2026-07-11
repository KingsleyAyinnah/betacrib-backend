<?php

namespace App\Http\Controllers;

use App\Models\FileUpload;
use App\Services\UploadService;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    protected $uploadService;

    public function __construct(UploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:20480'], // max 20MB file
        ]);

        $upload = $this->uploadService->storeUpload($request->user(), $request->file('file'));

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully.',
            'upload' => $upload,
        ]);
    }

    public function show($id)
    {
        $upload = FileUpload::findOrFail($id);
        return response()->json([
            'success' => true,
            'upload' => $upload,
        ]);
    }
}
