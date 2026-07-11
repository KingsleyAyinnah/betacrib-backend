@extends('admin.layouts.admin')

@section('title', 'Disputes Console - BetaCrib')
@section('page_title', 'Disputes Console')

@section('content')
<!-- Filter Console -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.disputes.index') }}" method="GET" class="flex flex-col md:flex-row md:items-end space-y-4 md:space-y-0 md:space-x-4">
        <div class="flex-1">
            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Dispute Status</label>
            <select name="status" id="status" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Disputes</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open conflicts</option>
                <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="escalated" {{ request('status') === 'escalated' ? 'selected' : '' }}>Escalated</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="px-6 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Apply Filter
            </button>
            <a href="{{ route('admin.disputes.index') }}" class="px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition flex items-center justify-center">
                Clear
            </a>
        </div>
    </form>
</div>

<!-- Disputes Table -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">Dispute ID</th>
                    <th class="px-6 py-4">Subject</th>
                    <th class="px-6 py-4">Associated Lease</th>
                    <th class="px-6 py-4">Reporter</th>
                    <th class="px-6 py-4">Date Opened</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($disputes as $dispute)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 font-mono font-bold">#{{ $dispute->id }}</td>
                        <td class="px-6 py-4 font-semibold text-xs text-light-text dark:text-dark-text">{{ $dispute->subject }}</td>
                        <td class="px-6 py-4">
                            @if($dispute->lease)
                                <a href="{{ route('admin.leases.show', $dispute->lease->id) }}" class="font-bold text-brand-purple hover:underline text-xs">Lease #{{ $dispute->lease->id }}</a>
                            @else
                                <span class="text-red-500 font-semibold">Orphaned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($dispute->user)
                                <a href="{{ route('admin.users.show', $dispute->user->id) }}" class="font-semibold text-brand-purple hover:underline text-xs">{{ $dispute->user->full_name }}</a>
                                <p class="text-[10px] text-light-muted dark:text-dark-muted">{{ $dispute->user->role }}</p>
                            @else
                                <span class="text-light-muted dark:text-dark-muted italic">Unknown</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs font-medium">{{ $dispute->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $dispute->status === 'resolved' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($dispute->status === 'open' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20') }}">
                                {{ $dispute->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.disputes.show', $dispute->id) }}" class="inline-block px-3 py-1.5 text-xs font-bold text-white brand-gradient-bg rounded-premium hover:opacity-95 shadow-sm transition">
                                Moderate Dispute
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No disputes filed matching your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($disputes->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $disputes->links() }}
        </div>
    @endif
</div>
@endsection
