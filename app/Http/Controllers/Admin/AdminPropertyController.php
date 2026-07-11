<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Property;
use App\Models\PropertyReview;
use Illuminate\Http\Request;

class AdminPropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['landlord', 'agent']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('state', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('type')) {
            $query->where('property_type', $request->input('type'));
        }

        $properties = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.properties.index', compact('properties'));
    }

    public function show($id)
    {
        $property = Property::with(['landlord', 'agent', 'media', 'reviews.tenant'])->findOrFail($id);
        return view('admin.properties.show', compact('property'));
    }

    public function updateStatus(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        
        $data = $request->validate([
            'status' => ['required', 'string', 'in:active,inactive,pending,rented'],
        ]);

        $oldStatus = $property->status;
        $property->update(['status' => $data['status']]);

        $adminId = session('admin_id');
        AdminActivityLog::log($adminId, 'property_status_update', $property, [
            'old_status' => $oldStatus,
            'new_status' => $data['status']
        ]);

        return back()->with('success', "Property listing status changed to {$data['status']} successfully.");
    }

    public function adjustScore(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $data = $request->validate([
            'verified_score' => ['required', 'integer', 'between:0,100'],
        ]);

        $oldScore = $property->verified_score;
        $property->update(['verified_score' => $data['verified_score']]);

        $adminId = session('admin_id');
        AdminActivityLog::log($adminId, 'property_score_update', $property, [
            'old_score' => $oldScore,
            'new_score' => $data['verified_score']
        ]);

        return back()->with('success', "Property verification score updated to {$data['verified_score']}% successfully.");
    }

    public function deleteReview(Request $request, $id)
    {
        $review = PropertyReview::findOrFail($id);
        $propertyId = $review->property_id;
        
        $adminId = session('admin_id');
        AdminActivityLog::log($adminId, 'property_review_delete', $review->property, [
            'review_id' => $review->id,
            'tenant' => $review->tenant ? $review->tenant->full_name : 'Unknown',
            'comment' => $review->comment
        ]);

        $review->delete();

        return back()->with('success', "Review moderated and removed successfully.");
    }
}
