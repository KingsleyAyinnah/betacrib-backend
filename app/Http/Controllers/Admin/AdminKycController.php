<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\KycProfile;
use Illuminate\Http\Request;

class AdminKycController extends Controller
{
    public function index(Request $request)
    {
        $query = KycProfile::with('user');

        if ($request->filled('status')) {
            $query->where('verification_status', $request->input('status'));
        } else {
            // Default show pending first, then verified/rejected
            $query->orderByRaw("CASE WHEN verification_status = 'pending' THEN 1 ELSE 2 END");
        }

        $kycProfiles = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.kyc.index', compact('kycProfiles'));
    }

    public function show($id)
    {
        $kyc = KycProfile::with('user')->findOrFail($id);
        return view('admin.kyc.show', compact('kyc'));
    }

    public function approve(Request $request, $id)
    {
        $kyc = KycProfile::findOrFail($id);
        
        $kyc->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'notes' => 'Approved by administrator.',
        ]);

        $adminId = session('admin_id');
        AdminActivityLog::log($adminId, 'kyc_approve', $kyc, [
            'user_id' => $kyc->user_id,
            'legal_name' => $kyc->legal_name
        ]);

        return redirect()->route('admin.kyc.index')->with('success', "KYC Profile for {$kyc->legal_name} has been verified.");
    }

    public function reject(Request $request, $id)
    {
        $kyc = KycProfile::findOrFail($id);
        
        $data = $request->validate([
            'notes' => ['required', 'string', 'max:500'],
        ]);

        $kyc->update([
            'verification_status' => 'rejected',
            'notes' => $data['notes'],
            'verified_at' => null,
        ]);

        $adminId = session('admin_id');
        AdminActivityLog::log($adminId, 'kyc_reject', $kyc, [
            'user_id' => $kyc->user_id,
            'legal_name' => $kyc->legal_name,
            'reason' => $data['notes']
        ]);

        return redirect()->route('admin.kyc.index')->with('success', "KYC Profile for {$kyc->legal_name} has been rejected.");
    }
}
