@extends('admin.layouts.admin')

@section('title', 'Moderate Property - BetaCrib')
@section('page_title')
    Moderate Listing: <span class="brand-gradient-text">{{ $property->title }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <!-- Left Column: Listing Details & Partners -->
    <div class="md:col-span-1 space-y-6">
        
        <!-- Info card -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4 font-sans">Listing Information</h4>
            
            <div class="space-y-3 text-xs font-medium">
                <div class="flex justify-between items-center pb-2 border-b border-light-border dark:border-dark-border">
                    <span class="text-light-muted dark:text-dark-muted">Status:</span>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $property->status === 'active' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($property->status === 'pending' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20') }}">
                        {{ $property->status }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Rent Price:</span>
                    <span class="font-bold">₦{{ number_format($property->rent_amount, 2) }} / yr</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Caution Deposit:</span>
                    <span>₦{{ number_format($property->caution_deposit, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Agent Fee:</span>
                    <span>{{ $property->agent_fee_percent }}%</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Property Type:</span>
                    <span class="capitalize">{{ $property->property_type }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">City/State:</span>
                    <span>{{ $property->city }}, {{ $property->state }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Address:</span>
                    <span>{{ $property->address }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Coordinates:</span>
                    <span class="font-mono">{{ $property->geo_lat }}, {{ $property->geo_lng }}</span>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-light-border dark:border-dark-border text-xs font-medium">
                <span class="block text-light-muted dark:text-dark-muted mb-1">Description:</span>
                <p class="text-[11px] leading-relaxed text-slate-500 dark:text-slate-400">{{ $property->description }}</p>
            </div>
        </div>

        <!-- Partners (Landlord / Agent) -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark space-y-4">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">Partners</h4>
            
            <div class="text-xs space-y-3">
                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Landlord (Owner)</p>
                    @if($property->landlord)
                        <a href="{{ route('admin.users.show', $property->landlord->id) }}" class="font-semibold text-brand-purple hover:underline block">{{ $property->landlord->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">{{ $property->landlord->email }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>

                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Assigned Agent</p>
                    @if($property->agent)
                        <a href="{{ route('admin.users.show', $property->agent->id) }}" class="font-semibold text-brand-purple hover:underline block">{{ $property->agent->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">{{ $property->agent->email }}</p>
                    @else
                        <p class="text-light-muted dark:text-dark-muted italic">Direct listing (No Agent)</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Center & Right: Verification panel, Gallery & Reviews -->
    <div class="md:col-span-2 space-y-6">
        
        <!-- Verification actions -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Moderation Controls</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Status update form -->
                <form action="{{ route('admin.properties.update-status', $property->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Change Listing Status</label>
                        <select name="status" id="status" class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none focus:ring-1 focus:ring-brand-purple">
                            <option value="active" {{ $property->status === 'active' ? 'selected' : '' }}>Active Listing</option>
                            <option value="inactive" {{ $property->status === 'inactive' ? 'selected' : '' }}>Inactive / Hidden</option>
                            <option value="pending" {{ $property->status === 'pending' ? 'selected' : '' }}>Pending Moderation</option>
                            <option value="rented" {{ $property->status === 'rented' ? 'selected' : '' }}>Rented Out</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2 rounded-premium text-xs font-bold text-white brand-gradient-bg hover:opacity-95 transition">
                        Update Status
                    </button>
                </form>

                <!-- Score update form -->
                <form action="{{ route('admin.properties.adjust-score', $property->id) }}" method="POST" class="space-y-3 border-t md:border-t-0 md:border-l border-light-border dark:border-dark-border pt-4 md:pt-0 md:pl-6">
                    @csrf
                    <div>
                        <label for="verified_score" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Verification score (0 - 100%)</label>
                        <div class="flex items-center space-x-2">
                            <input type="number" name="verified_score" id="verified_score" min="0" max="100" required value="{{ $property->verified_score }}"
                                class="flex-1 px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none focus:ring-1 focus:ring-brand-purple">
                            <span class="text-xs font-bold font-mono text-light-muted dark:text-dark-muted">%</span>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2 rounded-premium text-xs font-bold text-white brand-gradient-bg hover:opacity-95 transition">
                        Save Verification Score
                    </button>
                </form>
            </div>
        </div>

        <!-- Property Media Gallery -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Listing Media Gallery</h4>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($property->media as $mediaItem)
                    <div class="group relative rounded-premium overflow-hidden border border-light-border dark:border-dark-border bg-slate-100 dark:bg-black aspect-video">
                        @if($mediaItem->type === 'image')
                            <img src="{{ $mediaItem->file_path }}" alt="Property Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-light-muted dark:text-dark-muted font-bold capitalize">
                                Video file
                            </div>
                        @endif
                        @if($mediaItem->is_primary)
                            <span class="absolute top-2 left-2 bg-brand-purple text-white text-[9px] px-1.5 py-0.5 rounded font-bold uppercase tracking-wider">Cover</span>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full py-6 text-center text-light-muted dark:text-dark-muted text-xs font-medium">
                        No image media uploaded for this property.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Reviews moderator -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Tenant Reviews Mod Console</h4>
            
            <div class="space-y-4">
                @forelse($property->reviews as $review)
                    <div class="p-4 rounded-premium border border-light-border dark:border-dark-border flex items-start justify-between bg-black/[0.01] dark:bg-white/[0.01]">
                        <div class="space-y-2 flex-1">
                            <div class="flex items-center space-x-2">
                                <span class="w-6 h-6 rounded-full bg-brand-purple/10 flex items-center justify-center font-bold text-[10px] text-brand-purple">
                                    {{ strtoupper(substr($review->tenant->full_name ?? 'U', 0, 2)) }}
                                </span>
                                <span class="font-semibold text-xs text-light-text dark:text-dark-text">{{ $review->tenant->full_name ?? 'Anonymous Tenant' }}</span>
                                <span class="text-[10px] text-light-muted dark:text-dark-muted font-mono">{{ $review->created_at->format('M d, Y') }}</span>
                            </div>

                            <!-- Rating parameters -->
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-2 text-[10px]">
                                <div class="bg-black/5 dark:bg-white/5 px-2 py-0.5 rounded flex justify-between">
                                    <span class="text-light-muted dark:text-dark-muted">Overall:</span>
                                    <span class="font-bold text-brand-purple">{{ $review->rating_overall }}/5</span>
                                </div>
                                <div class="bg-black/5 dark:bg-white/5 px-2 py-0.5 rounded flex justify-between">
                                    <span class="text-light-muted dark:text-dark-muted">Power:</span>
                                    <span class="font-bold text-amber-500">{{ $review->rating_light }}/5</span>
                                </div>
                                <div class="bg-black/5 dark:bg-white/5 px-2 py-0.5 rounded flex justify-between">
                                    <span class="text-light-muted dark:text-dark-muted">Water:</span>
                                    <span class="font-bold text-blue-500">{{ $review->rating_water }}/5</span>
                                </div>
                                <div class="bg-black/5 dark:bg-white/5 px-2 py-0.5 rounded flex justify-between">
                                    <span class="text-light-muted dark:text-dark-muted">Security:</span>
                                    <span class="font-bold text-emerald-500">{{ $review->rating_security }}/5</span>
                                </div>
                                <div class="bg-black/5 dark:bg-white/5 px-2 py-0.5 rounded flex justify-between">
                                    <span class="text-light-muted dark:text-dark-muted">Repair:</span>
                                    <span class="font-bold text-purple-500">{{ $review->rating_maintenance }}/5</span>
                                </div>
                            </div>

                            <p class="text-xs text-light-text dark:text-dark-text mt-1 italic">"{{ $review->comment }}"</p>
                        </div>

                        <form action="{{ route('admin.properties.delete-review', $review->id) }}" method="POST" class="ml-4">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 rounded-premium text-[10px] font-bold text-red-500 bg-red-500/10 hover:bg-red-500 hover:text-white transition">
                                Delete Review
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-center text-light-muted dark:text-dark-muted py-6 font-medium">No tenant reviews have been submitted for this property.</p>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
