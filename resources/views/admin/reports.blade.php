@extends('admin.layouts.admin')

@section('title', 'Reports & Exports - BetaCrib')
@section('page_title', 'Platform Reports & Analytics')

@section('content')
<!-- Filter Console -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.reports') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Start Date</label>
            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
        </div>

        <div>
            <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">End Date</label>
            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
        </div>

        <div>
            <label for="type" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Report Category</label>
            <select name="type" id="type" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                <option value="transactions" {{ $type === 'transactions' ? 'selected' : '' }}>Transactions Log</option>
                <option value="revenue" {{ $type === 'revenue' ? 'selected' : '' }}>Platform Revenue (Commissions)</option>
                <option value="escrow" {{ $type === 'escrow' ? 'selected' : '' }}>Escrow Locking Summary</option>
                <option value="commissions" {{ $type === 'commissions' ? 'selected' : '' }}>Agent Commissions Payouts</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="flex-1 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Generate Report
            </button>
            <a href="{{ route('admin.reports.export') }}?start_date={{ $startDate }}&end_date={{ $endDate }}&type={{ $type }}" class="px-4 py-2.5 rounded-premium border border-brand-purple text-brand-purple text-xs font-bold hover:bg-brand-purple hover:text-white transition flex items-center justify-center">
                Export CSV
            </a>
        </div>
    </form>
</div>

<!-- Summary statistics Bento block -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark hover:scale-[1.01] transition-transform duration-200">
        <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Total Volume Value</span>
        <h3 class="font-display font-black text-3xl mt-2 mb-1 brand-gradient-text">₦{{ number_format($totals['volume'], 2) }}</h3>
        <p class="text-[10px] text-light-muted dark:text-dark-muted font-medium">Aggregated total cash value for the selected filters</p>
    </div>

    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark hover:scale-[1.01] transition-transform duration-200">
        <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Record Count</span>
        <h3 class="font-display font-black text-3xl mt-2 mb-1">{{ number_format($totals['count']) }}</h3>
        <p class="text-[10px] text-light-muted dark:text-dark-muted font-medium">Total log entries generated for the selected filters</p>
    </div>
</div>

<!-- Report Data Table -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="p-6 border-b border-light-border dark:border-dark-border">
        <h4 class="font-display font-bold text-sm uppercase tracking-wider">Report Log List (Showing up to 100 entries)</h4>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-xs">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-[10px] font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    @if($type === 'transactions')
                        <th class="px-6 py-4">Reference</th>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                    @elseif($type === 'revenue')
                        <th class="px-6 py-4">Reference</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                    @elseif($type === 'escrow')
                        <th class="px-6 py-4">Lease ID</th>
                        <th class="px-6 py-4">Tenant</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">PIN</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Released On</th>
                        <th class="px-6 py-4">Date Locked</th>
                    @elseif($type === 'commissions')
                        <th class="px-6 py-4">Agent Name</th>
                        <th class="px-6 py-4">Lease ID</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($data as $row)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        @if($type === 'transactions')
                            <td class="px-6 py-4 font-mono font-bold">{{ $row->reference }}</td>
                            <td class="px-6 py-4">
                                @if($row->user)
                                    <p class="font-semibold">{{ $row->user->full_name }}</p>
                                    <p class="text-[9px] text-slate-400">{{ $row->user->role }}</p>
                                @else
                                    <span class="text-slate-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 capitalize">{{ $row->category }}</td>
                            <td class="px-6 py-4 capitalize font-semibold">{{ $row->type }}</td>
                            <td class="px-6 py-4 font-bold">₦{{ number_format($row->amount, 2) }}</td>
                            <td class="px-6 py-4 capitalize font-bold">{{ $row->status }}</td>
                            <td class="px-6 py-4 text-light-muted dark:text-dark-muted">{{ $row->created_at->format('M d, Y H:i') }}</td>
                        
                        @elseif($type === 'revenue')
                            <td class="px-6 py-4 font-mono font-bold">{{ $row->reference }}</td>
                            <td class="px-6 py-4 font-medium">{{ $row->description }}</td>
                            <td class="px-6 py-4 font-bold text-brand-purple">₦{{ number_format($row->amount, 2) }}</td>
                            <td class="px-6 py-4 capitalize font-bold text-emerald-500">{{ $row->status }}</td>
                            <td class="px-6 py-4 text-light-muted dark:text-dark-muted">{{ $row->created_at->format('M d, Y H:i') }}</td>

                        @elseif($type === 'escrow')
                            <td class="px-6 py-4 font-mono font-bold">#{{ $row->lease_id }}</td>
                            <td class="px-6 py-4">
                                @if($row->lease && $row->lease->tenant)
                                    <span class="font-semibold">{{ $row->lease->tenant->full_name }}</span>
                                @else
                                    <span class="text-slate-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold">₦{{ number_format($row->amount, 2) }}</td>
                            <td class="px-6 py-4 font-mono font-bold">{{ $row->release_pin }}</td>
                            <td class="px-6 py-4 capitalize font-bold">{{ $row->status }}</td>
                            <td class="px-6 py-4 text-light-muted dark:text-dark-muted">
                                {{ $row->released_at ? $row->released_at->format('M d, Y H:i') : 'Unreleased' }}
                            </td>
                            <td class="px-6 py-4 text-light-muted dark:text-dark-muted">{{ $row->created_at->format('M d, Y H:i') }}</td>

                        @elseif($type === 'commissions')
                            <td class="px-6 py-4 font-semibold">
                                {{ $row->agent->full_name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 font-mono">#{{ $row->lease_id }}</td>
                            <td class="px-6 py-4 capitalize">{{ $row->type }}</td>
                            <td class="px-6 py-4 font-bold text-emerald-500">₦{{ number_format($row->amount, 2) }}</td>
                            <td class="px-6 py-4 capitalize font-bold">{{ $row->status }}</td>
                            <td class="px-6 py-4 text-light-muted dark:text-dark-muted">{{ $row->created_at->format('M d, Y H:i') }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No records found matching the specified parameters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
