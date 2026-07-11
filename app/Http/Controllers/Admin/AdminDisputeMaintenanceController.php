<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Dispute;
use App\Models\MaintenanceTicket;
use Illuminate\Http\Request;

class AdminDisputeMaintenanceController extends Controller
{
    public function disputes(Request $request)
    {
        $query = Dispute::with(['lease.tenant', 'lease.landlord', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $disputes = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.disputes.index', compact('disputes'));
    }

    public function showDispute($id)
    {
        $dispute = Dispute::with(['lease.tenant', 'lease.landlord', 'user'])->findOrFail($id);
        return view('admin.disputes.show', compact('dispute'));
    }

    public function resolveDispute(Request $request, $id)
    {
        $dispute = Dispute::findOrFail($id);
        
        $data = $request->validate([
            'status' => ['required', 'string', 'in:resolved,escalated'],
            'official_response' => ['required', 'string', 'max:2000'],
        ]);

        $dispute->update([
            'status' => $data['status'],
            'official_response' => $data['official_response'],
        ]);

        $adminId = session('admin_id');
        AdminActivityLog::log($adminId, 'dispute_resolve', $dispute, [
            'status' => $data['status'],
            'official_response' => substr($data['official_response'], 0, 100)
        ]);

        return redirect()->route('admin.disputes.index')->with('success', "Dispute has been marked as {$data['status']}.");
    }

    public function maintenance(Request $request)
    {
        $query = MaintenanceTicket::with(['lease', 'tenant', 'landlord']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.maintenance.index', compact('tickets'));
    }

    public function showMaintenance($id)
    {
        $ticket = MaintenanceTicket::with(['lease.property', 'tenant', 'landlord'])->findOrFail($id);
        return view('admin.maintenance.show', compact('ticket'));
    }

    public function updateMaintenance(Request $request, $id)
    {
        $ticket = MaintenanceTicket::findOrFail($id);

        $data = $request->validate([
            'status' => ['required', 'string', 'in:open,in_progress,resolved,cancelled'],
            'priority' => ['required', 'string', 'in:low,medium,high,emergency'],
        ]);

        $oldStatus = $ticket->status;
        $oldPriority = $ticket->priority;

        $ticket->update([
            'status' => $data['status'],
            'priority' => $data['priority'],
        ]);

        $adminId = session('admin_id');
        AdminActivityLog::log($adminId, 'maintenance_update', $ticket, [
            'old_status' => $oldStatus,
            'new_status' => $data['status'],
            'old_priority' => $oldPriority,
            'new_priority' => $data['priority'],
        ]);

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance ticket status and priority updated successfully.');
    }
}
