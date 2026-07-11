<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePropertyRequest;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use App\Models\PropertyMedia;
use App\Models\PropertyReview;
use App\Services\UploadService;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    protected $uploadService;

    public function __construct(UploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    public function index(Request $request)
    {
        $properties = Property::with(['media', 'reviews'])
            ->where('status', 'active')
            ->paginate(15);

        return PropertyResource::collection($properties);
    }

    public function show($id)
    {
        $property = Property::with(['media', 'reviews.tenant'])->findOrFail($id);
        return new PropertyResource($property);
    }

    public function store(CreatePropertyRequest $request)
    {
        $user = $request->user();
        
        if (!$user->isLandlord() && !$user->isAgent()) {
            return response()->json(['message' => 'Unauthorized action.'], 403);
        }

        $data = $request->validated();
        $data['landlord_id'] = $user->isLandlord() ? $user->id : $request->input('landlord_id', $user->id);
        if ($user->isAgent()) {
            $data['agent_id'] = $user->id;
        }

        $property = Property::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Property created successfully.',
            'property' => new PropertyResource($property),
        ], 201);
    }

    public function update(CreatePropertyRequest $request, $id)
    {
        $property = Property::findOrFail($id);
        $user = $request->user();

        if ($property->landlord_id !== $user->id && $property->agent_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $property->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Property details updated.',
            'property' => new PropertyResource($property),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        $user = $request->user();

        if ($property->landlord_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $property->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property removed.',
        ]);
    }

    public function uploadMedia(Request $request, $id)
    {
        $request->validate([
            'media' => ['required', 'file', 'mimes:jpg,jpeg,png,mp4', 'max:20480'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $property = Property::findOrFail($id);
        $user = $request->user();

        if ($property->landlord_id !== $user->id && $property->agent_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $mediaFile = $request->file('media');
        $mime = $mediaFile->getMimeType();
        $type = str_contains($mime, 'video') ? 'video' : 'image';

        $upload = $this->uploadService->storeUpload($user, $mediaFile, get_class($property), $property->id);

        // If marked as primary, reset other media for this property
        $isPrimary = $request->boolean('is_primary', false);
        if ($isPrimary) {
            PropertyMedia::where('property_id', $property->id)->update(['is_primary' => false]);
        }

        $propertyMedia = PropertyMedia::create([
            'property_id' => $property->id,
            'type' => $type,
            'file_path' => $upload->file_path,
            'thumbnail_path' => null,
            'is_primary' => $isPrimary,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Media file uploaded.',
            'media' => $propertyMedia,
        ]);
    }

    public function getReviews($id)
    {
        $reviews = PropertyReview::where('property_id', $id)
            ->with('tenant')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
        ]);
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating_overall' => ['required', 'integer', 'min:1', 'max:5'],
            'rating_light' => ['required', 'integer', 'min:1', 'max:5'],
            'rating_water' => ['required', 'integer', 'min:1', 'max:5'],
            'rating_security' => ['required', 'integer', 'min:1', 'max:5'],
            'rating_maintenance' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        if (!$user->isTenant()) {
            return response()->json(['message' => 'Only tenants can write reviews.'], 403);
        }

        // Verify if tenant has leased this property before
        $hasLease = \App\Models\Lease::where('property_id', $id)
            ->where('tenant_id', $user->id)
            ->exists();

        $review = PropertyReview::create([
            'property_id' => $id,
            'tenant_id' => $user->id,
            'rating_overall' => $request->input('rating_overall'),
            'rating_light' => $request->input('rating_light'),
            'rating_water' => $request->input('rating_water'),
            'rating_security' => $request->input('rating_security'),
            'rating_maintenance' => $request->input('rating_maintenance'),
            'comment' => $request->input('comment'),
            'is_verified' => $hasLease,
        ]);

        // Recalculate property truth score
        $property = Property::findOrFail($id);
        $avg = PropertyReview::where('property_id', $id)->avg('rating_overall');
        $property->update([
            'verified_score' => (int) ($avg * 20), // Scale to 100
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review logged successfully.',
            'review' => $review,
        ]);
    }

    public function search(Request $request)
    {
        $query = Property::query()->with('media');

        if ($request->has('city')) {
            $query->where('city', 'like', '%' . $request->input('city') . '%');
        }

        if ($request->has('min_price')) {
            $query->where('rent_amount', '>=', $request->input('min_price'));
        }

        if ($request->has('max_price')) {
            $query->where('rent_amount', '<=', $request->input('max_price'));
        }

        if ($request->has('type')) {
            $query->where('property_type', $request->input('type'));
        }

        return PropertyResource::collection($query->get());
    }

    public function map(Request $request)
    {
        $properties = Property::select('id', 'title', 'geo_lat', 'geo_lng', 'rent_amount')
            ->where('status', 'active')
            ->get();

        return response()->json([
            'success' => true,
            'properties' => $properties,
        ]);
    }
}
