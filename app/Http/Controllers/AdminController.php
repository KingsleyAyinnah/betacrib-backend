<?php

namespace App\Http\Controllers;

use App\Models\AdminSetting;
use App\Models\Dispute;
use App\Models\Escrow;
use App\Models\KycProfile;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function overview(Request $request)
    {
        $usersCount = User::count();
        $propertiesCount = Property::count();
        $leasesCount = Lease::count();
        
        $totalEscrow = Escrow::where('status', 'locked')->sum('amount');
        $totalTransactions = Transaction::where('status', 'completed')->sum('amount');

        return response()->json([
            'success' => true,
            'overview' => [
                'total_users' => $usersCount,
                'total_properties' => $propertiesCount,
                'total_leases' => $leasesCount,
                'total_funds_in_escrow' => (float) $totalEscrow,
                'total_transaction_volume' => (float) $totalTransactions,
            ]
        ]);
    }

    public function users(Request $request)
    {
        return response()->json([
            'success' => true,
            'users' => User::with('kycProfile')->paginate(30),
        ]);
    }

    public function properties(Request $request)
    {
        return response()->json([
            'success' => true,
            'properties' => Property::with(['landlord', 'agent'])->paginate(30),
        ]);
    }

    public function leases(Request $request)
    {
        return response()->json([
            'success' => true,
            'leases' => Lease::with(['property', 'tenant', 'landlord'])->paginate(30),
        ]);
    }

    public function transactions(Request $request)
    {
        return response()->json([
            'success' => true,
            'transactions' => Transaction::with('user')->orderBy('created_at', 'desc')->paginate(30),
        ]);
    }

    public function disputes(Request $request)
    {
        return response()->json([
            'success' => true,
            'disputes' => Dispute::with(['lease', 'user'])->paginate(30),
        ]);
    }

    public function kycRequests(Request $request)
    {
        return response()->json([
            'success' => true,
            'kyc_requests' => KycProfile::with('user')->orderBy('created_at', 'desc')->paginate(30),
        ]);
    }

    public function approveKyc(Request $request, $id)
    {
        $kyc = KycProfile::findOrFail($id);
        $kyc->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'KYC profile approved.',
        ]);
    }

    public function rejectKyc(Request $request, $id)
    {
        $request->validate(['notes' => ['required', 'string']]);

        $kyc = KycProfile::findOrFail($id);
        $kyc->update([
            'verification_status' => 'rejected',
            'notes' => $request->input('notes'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'KYC profile rejected with notes.',
        ]);
    }

    public function getSettings(Request $request)
    {
        return response()->json([
            'success' => true,
            'settings' => AdminSetting::all(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.key' => ['required', 'string'],
            'settings.*.value' => ['nullable', 'string'],
        ]);

        foreach ($request->input('settings') as $item) {
            AdminSetting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value']]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'System API configurations updated successfully.',
        ]);
    }
}
