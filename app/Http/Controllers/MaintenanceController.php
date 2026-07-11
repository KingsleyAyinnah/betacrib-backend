<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\MaintenanceTicket;
use App\Services\UploadService;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    protected $uploadService;

    public function __construct(UploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = MaintenanceTicket::query();

        if ($user->isTenant()) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->isLandlord()) {
            $query->where('landlord_id', $user->id);
        }

        return response()->json([
            'success' => true,
            'tickets' => $query->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'string', 'in:low,medium,high,urgent'],
            'attachment' => ['nullable', 'file', 'max:10240'],
        ]);

        $user = $request->user();
        $lease = Lease::findOrFail($request->input('lease_id'));

        if ($lease->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $upload = $this->uploadService->storeUpload($user, $request->file('attachment'));
            $filePath = $upload->file_path;
        }

        $ticket = MaintenanceTicket::create([
            'lease_id' => $lease->id,
            'tenant_id' => $user->id,
            'landlord_id' => $lease->landlord_id,
            'subject' => $request->input('subject'),
            'description' => $request->input('description'),
            'priority' => $request->input('priority'),
            'status' => 'pending',
            'attachment_path' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Maintenance ticket filed.',
            'ticket' => $ticket,
        ], 201);
    }

    public function show($id)
    {
        $ticket = MaintenanceTicket::findOrFail($id);
        return response()->json([
            'success' => true,
            'ticket' => $ticket,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'string', 'in:pending,in_progress,resolved,closed'],
        ]);

        $ticket = MaintenanceTicket::findOrFail($id);
        $user = $request->user();

        // Landlord or Tenant can close, Landlord updates progress
        if ($ticket->landlord_id !== $user->id && $ticket->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $ticket->update([
            'status' => $request->input('status'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ticket status updated.',
            'ticket' => $ticket,
        ]);
    }
}
