<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\Escrow;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class SearchReportController extends Controller
{
    public function searchProperties(Request $request)
    {
        $q = $request->input('q');
        $properties = Property::where('title', 'like', "%{$q}%")
            ->orWhere('city', 'like', "%{$q}%")
            ->orWhere('state', 'like', "%{$q}%")
            ->get();

        return response()->json([
            'success' => true,
            'results' => $properties,
        ]);
    }

    public function searchTenants(Request $request)
    {
        $q = $request->input('q');
        $tenants = User::where('role', 'tenant')
            ->where(function($query) use ($q) {
                $query->where('full_name', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->get();

        return response()->json([
            'success' => true,
            'results' => $tenants,
        ]);
    }

    public function searchLeases(Request $request)
    {
        $q = $request->input('q');
        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', function($query) use ($q) {
                $query->where('title', 'like', "%{$q}%");
            })
            ->orWhereHas('tenant', function($query) use ($q) {
                $query->where('full_name', 'like', "%{$q}%");
            })
            ->get();

        return response()->json([
            'success' => true,
            'results' => $leases,
        ]);
    }

    public function reportsDashboard(Request $request)
    {
        $totalEscrow = Escrow::where('status', 'locked')->sum('amount');
        $totalCommission = Commission::where('status', 'paid')->sum('amount');
        
        $totalRevenue = Transaction::where('category', 'fee')
            ->where('status', 'completed')
            ->sum('amount');

        return response()->json([
            'success' => true,
            'reports' => [
                'total_escrow_locked' => (float) $totalEscrow,
                'total_commissions_paid' => (float) $totalCommission,
                'total_platform_revenue' => (float) $totalRevenue,
            ]
        ]);
    }

    public function reportsRevenue(Request $request)
    {
        $revenue = Transaction::where('category', 'fee')
            ->where('status', 'completed')
            ->selectRaw('DATE(created_at) as date, SUM(amount) as amount')
            ->groupBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'revenue_by_date' => $revenue,
        ]);
    }

    public function reportsEscrow(Request $request)
    {
        $escrows = Escrow::with('lease.property')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'escrow_logs' => $escrows,
        ]);
    }

    public function reportsCommissions(Request $request)
    {
        $commissions = Commission::with(['agent', 'lease'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'commissions_logs' => $commissions,
        ]);
    }
}
