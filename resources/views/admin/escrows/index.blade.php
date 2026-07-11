@extends('admin.layouts.admin')

@section('title', 'Escrow Splits - BetaCrib')
@section('page_title', 'Escrow Vault Splits')

@section('content')
<!-- Filter Console -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.escrows.index') }}" method="GET" class="flex flex-col md:flex-row md:items-end space-y-4 md:space-y-0 md:space-x-4">
        <div class="flex-1">
            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Escrow State</label>
            <select name="status" id="status" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All States</option>
                <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Locked in Vault</option>
                <option value="released" {{ request('status') === 'released' ? 'selected' : '' }}>Released splits payout</option>
                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded / Reversed</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="px-6 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Filter Splits
            </button>
            <a href="{{ route('admin.escrows.index') }}" class="px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition flex items-center justify-center">
                Clear
            </a>
        </div>
    </form>
</div>

<!-- Escrows Table -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">Escrow ID</th>
                    <th class="px-6 py-4">Lease</th>
                    <th class="px-6 py-4">Tenant (Source)</th>
                    <th class="px-6 py-4">Landlord (Beneficiary)</th>
                    <th class="px-6 py-4">Locked Amount</th>
                    <th class="px-6 py-4">Release Pin</th>
                    <th class="px-6 py-4">Escrow State</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($escrows as $escrow)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 font-mono font-bold">#{{ $escrow->id }}</td>
                        <td class="px-6 py-4">
                            @if($escrow->lease)
                                <a href="{{ route('admin.leases.show', $escrow->lease->id) }}" class="font-bold text-brand-purple hover:underline text-xs">Lease #{{ $escrow->lease->id }}</a>
                            @else
                                <span class="text-red-500 font-semibold">Orphaned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($escrow->lease && $escrow->lease->tenant)
                                <p class="font-semibold text-xs text-light-text dark:text-dark-text">{{ $escrow->lease->tenant->full_name }}</p>
                            @else
                                <span class="text-light-muted dark:text-dark-muted italic">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($escrow->lease && $escrow->lease->landlord)
                                <p class="font-semibold text-xs text-light-text dark:text-dark-text">{{ $escrow->lease->landlord->full_name }}</p>
                            @else
                                <span class="text-light-muted dark:text-dark-muted italic">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-bold text-brand-purple">₦{{ number_format($escrow->amount, 2) }}</td>
                        <td class="px-6 py-4 font-mono font-bold text-xs">{{ $escrow->release_pin }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $escrow->status === 'released' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($escrow->status === 'refunded' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                                {{ $escrow->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-y-1">
                            @if($escrow->status === 'locked')
                                <form action="{{ route('admin.escrows.release', $escrow->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 text-xs font-bold text-white bg-emerald-500 rounded-premium hover:bg-emerald-600 shadow-sm transition">
                                        Release
                                    </button>
                                </form>
                                <form action="{{ route('admin.escrows.reverse', $escrow->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 text-xs font-bold text-red-500 bg-red-500/10 border border-red-500/20 hover:bg-red-500 hover:text-white rounded-premium transition">
                                        Reverse
                                    </button>
                                </form>
                            @else
                                <span class="text-light-muted dark:text-dark-muted text-xs italic font-medium">Processed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No escrow splits records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($escrows->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $escrows->links() }}
        </div>
    @endif
</div>
@endsection
