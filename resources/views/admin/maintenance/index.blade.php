@extends('admin.layouts.admin')

@section('title', 'Maintenance Tickets - BetaCrib')
@section('page_title', 'Maintenance Work Tickets')

@section('content')
<!-- Filter Console -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.maintenance.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Ticket Status</label>
            <select name="status" id="status" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Statuses</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <div>
            <label for="priority" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Ticket Priority</label>
            <select name="priority" id="priority" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Priorities</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                <option value="emergency" {{ request('priority') === 'emergency' ? 'selected' : '' }}>Emergency</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="flex-1 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Apply Filters
            </button>
            <a href="{{ route('admin.maintenance.index') }}" class="px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition flex items-center justify-center">
                Clear
            </a>
        </div>
    </form>
</div>

<!-- Maintenance Table -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">Ticket ID</th>
                    <th class="px-6 py-4">Subject</th>
                    <th class="px-6 py-4">Tenant</th>
                    <th class="px-6 py-4">Landlord</th>
                    <th class="px-6 py-4">Priority</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($tickets as $ticket)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 font-mono font-bold">#{{ $ticket->id }}</td>
                        <td class="px-6 py-4 font-semibold text-xs text-light-text dark:text-dark-text">{{ $ticket->subject }}</td>
                        <td class="px-6 py-4">
                            @if($ticket->tenant)
                                <a href="{{ route('admin.users.show', $ticket->tenant->id) }}" class="font-semibold text-brand-purple hover:underline text-xs">{{ $ticket->tenant->full_name }}</a>
                            @else
                                <span class="text-light-muted dark:text-dark-muted italic">Unknown</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($ticket->landlord)
                                <a href="{{ route('admin.users.show', $ticket->landlord->id) }}" class="font-semibold text-brand-purple hover:underline text-xs">{{ $ticket->landlord->full_name }}</a>
                            @else
                                <span class="text-light-muted dark:text-dark-muted italic">Unknown</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $ticket->priority === 'emergency' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : ($ticket->priority === 'high' ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : ($ticket->priority === 'medium' ? 'bg-blue-500/10 text-blue-500 border border-blue-500/20' : 'bg-slate-500/10 text-slate-500 border border-slate-500/20')) }}">
                                {{ $ticket->priority }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $ticket->status === 'resolved' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($ticket->status === 'cancelled' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                                {{ str_replace('_', ' ', $ticket->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.maintenance.show', $ticket->id) }}" class="inline-block px-3 py-1.5 text-xs font-bold text-white brand-gradient-bg rounded-premium hover:opacity-95 shadow-sm transition">
                                Moderate Ticket
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No repair tickets logged matching your status/priority filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tickets->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
@endsection
