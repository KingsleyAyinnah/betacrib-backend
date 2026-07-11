@extends('admin.layouts.admin')

@section('title', 'Properties Registry - BetaCrib')
@section('page_title', 'Properties Registry')

@section('content')
<!-- Filter Console -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.properties.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label for="search" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Search Listing</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Title, Address, City..."
                class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
        </div>

        <div>
            <label for="type" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Property Type</label>
            <select name="type" id="type" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Types</option>
                <option value="apartment" {{ request('type') === 'apartment' ? 'selected' : '' }}>Apartment</option>
                <option value="house" {{ request('type') === 'house' ? 'selected' : '' }}>House</option>
                <option value="studio" {{ request('type') === 'studio' ? 'selected' : '' }}>Studio</option>
                <option value="penthouse" {{ request('type') === 'penthouse' ? 'selected' : '' }}>Penthouse</option>
            </select>
        </div>

        <div>
            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Listing Status</label>
            <select name="status" id="status" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Moderation</option>
                <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Rented</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="flex-1 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Apply Filters
            </button>
            <a href="{{ route('admin.properties.index') }}" class="px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition flex items-center justify-center">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Properties Table -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">Title / Address</th>
                    <th class="px-6 py-4">Landlord</th>
                    <th class="px-6 py-4">Rent Amount</th>
                    <th class="px-6 py-4">Type</th>
                    <th class="px-6 py-4">Score</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($properties as $property)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-light-text dark:text-dark-text">{{ $property->title }}</p>
                            <p class="text-xs text-light-muted dark:text-dark-muted">{{ $property->address }}, {{ $property->city }}, {{ $property->state }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($property->landlord)
                                <p class="font-semibold text-xs">{{ $property->landlord->full_name }}</p>
                                <p class="text-[10px] text-light-muted dark:text-dark-muted">{{ $property->landlord->email }}</p>
                            @else
                                <p class="text-xs text-red-500 font-semibold">Orphaned Listing</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-bold">₦{{ number_format($property->rent_amount, 2) }} <span class="text-[10px] font-normal text-slate-400">/yr</span></td>
                        <td class="px-6 py-4 capitalize font-semibold text-xs text-light-muted dark:text-dark-muted">{{ $property->property_type }}</td>
                        <td class="px-6 py-4 font-mono font-bold">
                            <span class="px-2 py-0.5 rounded text-xs {{ $property->verified_score >= 80 ? 'text-emerald-500 bg-emerald-500/10' : ($property->verified_score >= 50 ? 'text-amber-500 bg-amber-500/10' : 'text-red-500 bg-red-500/10') }}">
                                {{ $property->verified_score }}%
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $property->status === 'active' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($property->status === 'pending' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20') }}">
                                {{ $property->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.properties.show', $property->id) }}" class="inline-block px-3 py-1.5 text-xs font-bold text-white brand-gradient-bg rounded-premium hover:opacity-95 shadow-sm transition">
                                Moderate Listing
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No property listings found matching your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($properties->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $properties->links() }}
        </div>
    @endif
</div>
@endsection
