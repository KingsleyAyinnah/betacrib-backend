@extends('admin.layouts.admin')

@section('title', 'Console Audits - BetaCrib')
@section('page_title', 'Operator Activity Audits')

@section('content')
<!-- Table showing logs (Bento box look) -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">Audit ID</th>
                    <th class="px-6 py-4">Operator</th>
                    <th class="px-6 py-4">Action</th>
                    <th class="px-6 py-4">IP Address</th>
                    <th class="px-6 py-4">Target Type & ID</th>
                    <th class="px-6 py-4">Payload parameters</th>
                    <th class="px-6 py-4">Timestamp</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($logs as $log)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-xs">
                        <td class="px-6 py-4 font-mono font-bold">#{{ $log->id }}</td>
                        <td class="px-6 py-4">
                            @if($log->admin)
                                <p class="font-semibold text-light-text dark:text-dark-text">{{ $log->admin->full_name }}</p>
                                <p class="text-[10px] text-light-muted dark:text-dark-muted capitalize font-medium">{{ $log->admin->role->name ?? 'Staff' }}</p>
                            @else
                                <span class="text-red-500 font-semibold">Unknown Operator</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-semibold font-mono text-[11px] text-brand-purple">{{ $log->action }}</td>
                        <td class="px-6 py-4 font-mono">{{ $log->ip_address ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-mono text-[10px]">
                            @if($log->target_type)
                                <p class="truncate max-w-xs">{{ class_basename($log->target_type) }}</p>
                                <p class="text-light-muted dark:text-dark-muted font-bold mt-0.5">ID: #{{ $log->target_id }}</p>
                            @else
                                <span class="text-slate-400">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($log->payload)
                                <pre class="bg-black/5 dark:bg-white/5 font-mono text-[10px] p-2 rounded-premium max-w-xs max-h-24 overflow-auto">{{ json_encode($log->payload, JSON_PRETTY_PRINT) }}</pre>
                            @else
                                <span class="text-slate-400">Empty</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-light-muted dark:text-dark-muted">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No admin activity log records generated yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
