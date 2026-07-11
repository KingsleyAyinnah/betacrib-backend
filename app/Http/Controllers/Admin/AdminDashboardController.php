<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Dispute;
use App\Models\Escrow;
use App\Models\KycProfile;
use App\Models\Lease;
use App\Models\MaintenanceTicket;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Totals
        $usersCount = User::count();
        $tenantsCount = User::where('role', 'tenant')->count();
        $landlordsCount = User::where('role', 'landlord')->count();
        $agentsCount = User::where('role', 'agent')->count();

        $propertiesCount = Property::count();
        $propertiesPending = Property::where('verified_score', '<', 50)->count(); // Lower verification scores require moderation
        
        $leasesCount = Lease::count();
        $activeLeases = Lease::where('status', 'active')->count();

        // Wallet Sums
        $availableSum = Wallet::sum('available_balance');
        $escrowSum = Wallet::sum('escrow_balance');
        $cautionSum = Wallet::sum('caution_balance');

        // Commissions and Platform Fees volume
        $platformRevenue = Transaction::where('status', 'completed')
            ->where('category', 'commission')
            ->sum('amount');

        $totalTransactionVolume = Transaction::where('status', 'completed')->sum('amount');

        // Pending queues
        $pendingKycCount = KycProfile::where('verification_status', 'pending')->count();
        $activeDisputesCount = Dispute::where('status', 'open')->count();
        $openMaintenanceCount = MaintenanceTicket::whereIn('status', ['open', 'in_progress'])->count();

        // Recent Audit logs
        $recentLogs = AdminActivityLog::with('admin')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Recent Transactions
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Monthly stats for chart representation (mock grouped by month for 2026/2025)
        $monthlyRevenues = Transaction::select(
                DB::raw("TO_CHAR(created_at, 'Mon') as month"),
                DB::raw("SUM(amount) as total")
            )
            ->where('status', 'completed')
            ->groupBy(DB::raw("TO_CHAR(created_at, 'Mon')"), DB::raw("EXTRACT(MONTH FROM created_at)"))
            ->orderBy(DB::raw("EXTRACT(MONTH FROM created_at)"))
            ->limit(6)
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        return view('admin.dashboard', compact(
            'usersCount', 'tenantsCount', 'landlordsCount', 'agentsCount',
            'propertiesCount', 'propertiesPending', 'leasesCount', 'activeLeases',
            'availableSum', 'escrowSum', 'cautionSum', 'platformRevenue', 'totalTransactionVolume',
            'pendingKycCount', 'activeDisputesCount', 'openMaintenanceCount',
            'recentLogs', 'recentTransactions', 'monthlyRevenues'
        ));
    }
}
