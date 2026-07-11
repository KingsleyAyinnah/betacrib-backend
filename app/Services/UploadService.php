<?php

namespace App\Services;

use App\Models\FileUpload;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadService
{
    /**
     * Store file upload and return DB record.
     */
    public function storeUpload(User $user, UploadedFile $file, ?string $relatedType = null, ?int $relatedId = null): FileUpload
    {
        // Define directory based on type
        $directory = 'uploads';
        if ($relatedType) {
            $directory = strtolower(class_basename($relatedType)) . 's';
        }

        $path = $file->store("public/{$directory}");
        $url = Storage::url($path);

        return FileUpload::create([
            'user_id' => $user->id,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
            'file_path' => $url,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
    }
}
