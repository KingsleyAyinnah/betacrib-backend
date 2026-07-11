<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Commission;
use App\Models\Escrow;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $type = $request->input('type', 'transactions');

        $data = [];
        $totals = [
            'volume' => 0,
            'count' => 0
        ];

        if ($type === 'transactions') {
            $query = Transaction::with('user')
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            
            $totals['count'] = $query->count();
            $totals['volume'] = $query->sum('amount');
            $data = $query->orderBy('created_at', 'desc')->limit(100)->get();

        } elseif ($type === 'revenue') {
            // Platform revenue from transaction commissions
            $query = Transaction::where('category', 'commission')
                ->where('status', 'completed')
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

            $totals['count'] = $query->count();
            $totals['volume'] = $query->sum('amount');
            $data = $query->orderBy('created_at', 'desc')->limit(100)->get();

        } elseif ($type === 'escrow') {
            $query = Escrow::with('lease.tenant')
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

            $totals['count'] = $query->count();
            $totals['volume'] = $query->sum('amount');
            $data = $query->orderBy('created_at', 'desc')->limit(100)->get();

        } elseif ($type === 'commissions') {
            $query = Commission::with(['agent', 'lease'])
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

            $totals['count'] = $query->count();
            $totals['volume'] = $query->sum('amount');
            $data = $query->orderBy('created_at', 'desc')->limit(100)->get();
        }

        return view('admin.reports', compact('data', 'totals', 'startDate', 'endDate', 'type'));
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $type = $request->input('type', 'transactions');

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=betacrib_report_{$type}_{$startDate}_to_{$endDate}.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($type, $startDate, $endDate) {
            $file = fopen('php://output', 'w');

            if ($type === 'transactions') {
                fputcsv($file, ['ID', 'UUID', 'User', 'Wallet ID', 'Type', 'Category', 'Amount', 'Reference', 'Status', 'Description', 'Date']);
                $records = Transaction::with('user')
                    ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->orderBy('created_at', 'desc')->get();

                foreach ($records as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->uuid,
                        $row->user ? $row->user->full_name : 'N/A',
                        $row->wallet_id,
                        $row->type,
                        $row->category,
                        $row->amount,
                        $row->reference,
                        $row->status,
                        $row->description,
                        $row->created_at
                    ]);
                }
            } elseif ($type === 'revenue') {
                fputcsv($file, ['ID', 'Category', 'Amount', 'Reference', 'Status', 'Description', 'Date']);
                $records = Transaction::where('category', 'commission')
                    ->where('status', 'completed')
                    ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->orderBy('created_at', 'desc')->get();

                foreach ($records as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->category,
                        $row->amount,
                        $row->reference,
                        $row->status,
                        $row->description,
                        $row->created_at
                    ]);
                }
            } elseif ($type === 'escrow') {
                fputcsv($file, ['ID', 'Lease ID', 'Tenant', 'Amount', 'Status', 'Release Pin', 'Inspected At', 'Released At', 'Date Locked']);
                $records = Escrow::with('lease.tenant')
                    ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->orderBy('created_at', 'desc')->get();

                foreach ($records as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->lease_id,
                        ($row->lease && $row->lease->tenant) ? $row->lease->tenant->full_name : 'N/A',
                        $row->amount,
                        $row->status,
                        $row->release_pin,
                        $row->inspected_at,
                        $row->released_at,
                        $row->created_at
                    ]);
                }
            } elseif ($type === 'commissions') {
                fputcsv($file, ['ID', 'Agent', 'Lease ID', 'Type', 'Amount', 'Status', 'Paid Date']);
                $records = Commission::with('agent')
                    ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->orderBy('created_at', 'desc')->get();

                foreach ($records as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->agent ? $row->agent->full_name : 'N/A',
                        $row->lease_id,
                        $row->type,
                        $row->amount,
                        $row->status,
                        $row->created_at
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function auditLogs(Request $request)
    {
        $query = AdminActivityLog::with('admin');

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->input('admin_id'));
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.audit-logs', compact('logs'));
    }
}
