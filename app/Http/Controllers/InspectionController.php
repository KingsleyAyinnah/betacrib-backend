<?php

namespace App\Http\Controllers;

use App\Http\Resources\InspectionResource;
use App\Models\Inspection;
use App\Services\InspectionService;
use App\Services\UploadService;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    protected $inspectionService;
    protected $uploadService;

    public function __construct(InspectionService $inspectionService, UploadService $uploadService)
    {
        $this->inspectionService = $inspectionService;
        $this->uploadService = $uploadService;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
        ]);

        $inspection = $this->inspectionService->schedule($data);

        return response()->json([
            'success' => true,
            'message' => 'Inspection scheduled successfully.',
            'inspection' => new InspectionResource($inspection),
        ], 201);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Inspection::with(['lease', 'property', 'tenant', 'agent']);

        if ($user->isTenant()) {
            $query->where('tenant_id', $user->id);
        } elseif ($user->isAgent()) {
            $query->where('agent_id', $user->id);
        }

        return InspectionResource::collection($query->get());
    }

    public function show($id)
    {
        $inspection = Inspection::with(['lease', 'property', 'tenant', 'agent'])->findOrFail($id);
        return new InspectionResource($inspection);
    }

    public function checkIn(Request $request, $id)
    {
        $request->validate([
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
        ]);

        $inspection = Inspection::findOrFail($id);

        if ($inspection->agent_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized check-in.'], 403);
        }

        $inspection = $this->inspectionService->checkIn(
            $inspection,
            $request->input('lat'),
            $request->input('lng')
        );

        return response()->json([
            'success' => true,
            'message' => 'Checked in successfully at property coordinates.',
            'inspection' => new InspectionResource($inspection),
        ]);
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'proof' => ['required', 'image', 'max:10240'],
        ]);

        $inspection = Inspection::findOrFail($id);
        if ($inspection->agent_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $upload = $this->uploadService->storeUpload($request->user(), $request->file('proof'), get_class($inspection), $inspection->id);

        $inspection->update([
            'proof_media_path' => $upload->file_path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Proof image uploaded successfully.',
            'proof_path' => $upload->file_path,
        ]);
    }

    public function verifyPin(Request $request, $id)
    {
        $request->validate([
            'pin' => ['required', 'string', 'size:6'],
        ]);

        $inspection = Inspection::findOrFail($id);
        if ($inspection->agent_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $result = $this->inspectionService->verifyPinAndComplete($inspection, $request->input('pin'));

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'inspection' => new InspectionResource($result['inspection']),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 400);
    }
}
