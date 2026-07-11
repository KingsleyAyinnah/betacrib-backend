<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\KycProfile;
use App\Services\TermiiService;
use App\Services\UploadService;
use Illuminate\Http\Request;

class KycController extends Controller
{
    protected $termiiService;
    protected $uploadService;

    public function __construct(TermiiService $termiiService, UploadService $uploadService)
    {
        $this->termiiService = $termiiService;
        $this->uploadService = $uploadService;
    }

    public function getProfile(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => new UserResource($request->user()),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'full_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'avatar' => ['nullable', 'string'],
        ]);

        $user->update(array_filter($data));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'user' => new UserResource($user),
        ]);
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate(['avatar' => ['required', 'image', 'max:5120']]);
        
        $user = $request->user();
        $upload = $this->uploadService->storeUpload($user, $request->file('avatar'), get_class($user), $user->id);

        $user->update(['avatar' => $upload->file_path]);

        return response()->json([
            'success' => true,
            'message' => 'Avatar updated successfully.',
            'avatar_url' => $upload->file_path,
        ]);
    }

    public function submitKyc(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'legal_name' => ['required', 'string'],
            'nin_number' => ['nullable', 'string', 'size:11'],
            'bvn_number' => ['nullable', 'string', 'size:11'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,png,jpeg', 'max:10240'],
        ]);

        $docPath = null;
        if ($request->hasFile('document')) {
            $upload = $this->uploadService->storeUpload($user, $request->file('document'));
            $docPath = $upload->file_path;
        }

        // Initialize KycProfile
        $kyc = KycProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'legal_name' => $data['legal_name'],
                'email' => $user->email,
                'phone' => $user->phone,
                'nin_number' => $data['nin_number'] ?? null,
                'bvn_number' => $data['bvn_number'] ?? null,
                'document_path' => $docPath,
                'verification_status' => 'pending',
            ]
        );

        // Termii validation (if NIN/BVN provided)
        $verified = false;
        if (!empty($data['bvn_number'])) {
            $result = $this->termiiService->verifyIdentity($data['bvn_number'], 'bvn', $data['legal_name']);
            $verified = $result['verified'];
        } elseif (!empty($data['nin_number'])) {
            $result = $this->termiiService->verifyIdentity($data['nin_number'], 'nin', $data['legal_name']);
            $verified = $result['verified'];
        }

        if ($verified) {
            $kyc->update([
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => $verified ? 'KYC profile verified automatically.' : 'KYC submitted successfully and is pending review.',
            'kyc_status' => $kyc->verification_status,
        ]);
    }

    public function getKycStatus(Request $request)
    {
        $kyc = $request->user()->kycProfile;
        return response()->json([
            'success' => true,
            'kyc_status' => $kyc ? $kyc->verification_status : 'not_started',
            'notes' => $kyc ? $kyc->notes : null,
        ]);
    }
}
