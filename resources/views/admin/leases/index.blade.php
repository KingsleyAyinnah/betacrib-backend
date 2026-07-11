@extends('admin.layouts.admin')

@section('title', 'Leases Registry - BetaCrib')
@section('page_title', 'Leases Registry')

@section('content')
<!-- Filter Console -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.leases.index') }}" method="GET" class="flex flex-col md:flex-row md:items-end space-y-4 md:space-y-0 md:space-x-4">
        <div class="flex-1">
            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Lease Status</label>
            <select name="status" id="status" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Agreements</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="pending_funding" {{ request('status') === 'pending_funding' ? 'selected' : '' }}>Pending Funding</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active (Funded)</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="terminated" {{ request('status') === 'terminated' ? 'selected' : '' }}>Terminated</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="px-6 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Filter Leases
            </button>
            <a href="{{ route('admin.leases.index') }}" class="px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition flex items-center justify-center">
                Clear
            </a>
        </div>
    </form>
</div>

<!-- Leases Table -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">Lease ID</th>
                    <th class="px-6 py-4">Property</th>
                    <th class="px-6 py-4">Tenant</th>
                    <th class="px-6 py-4">Landlord</th>
                    <th class="px-6 py-4">Rent Amount</th>
                    <th class="px-6 py-4">Lease Term</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($leases as $lease)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 font-mono font-bold">#{{ $lease->id }}</td>
                        <td class="px-6 py-4">
                            @if($lease->property)
                                <p class="font-semibold text-xs text-light-text dark:text-dark-text truncate max-w-xs">{{ $lease->property->title }}</p>
                                <p class="text-[10px] text-light-muted dark:text-dark-muted">{{ $lease->property->city }}, {{ $lease->property->state }}</p>
                            @else
                                <p class="text-xs text-red-500 font-semibold">Deleted Listing</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($lease->tenant)
                                <a href="{{ route('admin.users.show', $lease->tenant->id) }}" class="font-semibold text-brand-purple hover:underline">{{ $lease->tenant->full_name }}</a>
                                <p class="text-[10px] text-light-muted dark:text-dark-muted">{{ $lease->tenant->phone }}</p>
                            @else
                                <p class="text-xs text-red-500">Deleted User</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($lease->landlord)
                                <a href="{{ route('admin.users.show', $lease->landlord->id) }}" class="font-semibold text-brand-purple hover:underline">{{ $lease->landlord->full_name }}</a>
                                <p class="text-[10px] text-light-muted dark:text-dark-muted">{{ $lease->landlord->phone }}</p>
                            @else
                                <p class="text-xs text-red-500">Deleted User</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-bold text-light-text dark:text-dark-text">₦{{ number_format($lease->rent_amount, 2) }}</td>
                        <td class="px-6 py-4 text-xs font-medium">
                            @if($lease->start_date && $lease->end_date)
                                <span>{{ $lease->start_date->format('M d, Y') }}</span>
                                <span class="text-slate-400 px-1">→</span>
                                <span>{{ $lease->end_date->format('M d, Y') }}</span>
                            @else
                                <span class="text-light-muted dark:text-dark-muted">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $lease->status === 'active' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($lease->status === 'pending_funding' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20') }}">
                                {{ str_replace('_', ' ', $lease->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.leases.show', $lease->id) }}" class="inline-block px-3 py-1.5 text-xs font-bold text-brand-purple bg-brand-purple/10 rounded-premium hover:bg-brand-purple hover:text-white transition">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No lease contracts recorded matching your status filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($leases->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $leases->links() }}
        </div>
    @endif
</div>
@endsection
