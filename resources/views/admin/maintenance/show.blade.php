@extends('admin.layouts.admin')

@section('title', 'Moderate Maintenance Ticket - BetaCrib')
@section('page_title')
    Moderate Ticket: <span class="brand-gradient-text">#{{ $ticket->id }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Left Column: Ticket description -->
    <div class="md:col-span-1 space-y-6">
        
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Ticket details</h4>
            
            <div class="space-y-3 text-xs font-medium">
                <div class="flex justify-between items-center pb-2 border-b border-light-border dark:border-dark-border">
                    <span class="text-light-muted dark:text-dark-muted">Status:</span>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $ticket->status === 'resolved' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($ticket->status === 'cancelled' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                        {{ str_replace('_', ' ', $ticket->status) }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-light-muted dark:text-dark-muted">Priority:</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $ticket->priority === 'emergency' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : ($ticket->priority === 'high' ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : 'bg-slate-500/10 text-slate-500 border border-slate-500/20') }}">
                        {{ $ticket->priority }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Subject:</span>
                    <span class="font-semibold">{{ $ticket->subject }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Date Opened:</span>
                    <span>{{ $ticket->created_at->format('M d, Y H:i') }}</span>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-light-border dark:border-dark-border text-xs font-medium">
                <span class="block text-light-muted dark:text-dark-muted mb-1">Description:</span>
                <p class="text-[11px] leading-relaxed text-slate-500 dark:text-slate-400 font-normal bg-black/5 dark:bg-white/5 p-3 rounded-premium">{{ $ticket->description }}</p>
            </div>
        </div>

    </div>

    <!-- Center Column: Related Context -->
    <div class="md:col-span-1 space-y-6">
        
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark space-y-4">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">Related Context</h4>
            
            <div class="text-xs space-y-3">
                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Tenant (Renter)</p>
                    @if($ticket->tenant)
                        <a href="{{ route('admin.users.show', $ticket->tenant->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">{{ $ticket->tenant->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">{{ $ticket->tenant->phone }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>

                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Landlord (Property Owner)</p>
                    @if($ticket->landlord)
                        <a href="{{ route('admin.users.show', $ticket->landlord->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">{{ $ticket->landlord->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">{{ $ticket->landlord->phone }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>

                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Lease Agreement</p>
                    @if($ticket->lease)
                        <a href="{{ route('admin.leases.show', $ticket->lease->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">Lease #{{ $ticket->lease->id }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">Rent: ₦{{ number_format($ticket->lease->rent_amount, 0) }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Right Column: Attachment files & Console forms -->
    <div class="md:col-span-1 space-y-6">
        
        <!-- Attachment -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Attachment File</h4>
            
            @if($ticket->attachment_path)
                <div class="mb-4">
                    <a href="{{ $ticket->attachment_path }}" target="_blank" class="inline-flex items-center space-x-2 text-xs font-bold text-brand-purple hover:underline bg-brand-purple/10 px-3 py-2 rounded-premium border border-brand-purple/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Download Attachment</span>
                    </a>
                </div>
                <div class="border border-light-border dark:border-dark-border rounded-premium overflow-hidden bg-slate-100 dark:bg-black/40 aspect-video flex items-center justify-center relative">
                    @if(preg_match('/\.(jpg|jpeg|png|gif)$/i', $ticket->attachment_path))
                        <img src="{{ $ticket->attachment_path }}" alt="Ticket Attachment" class="max-h-full max-w-full object-contain">
                    @else
                        <div class="text-center p-3">
                            <p class="text-[10px] font-semibold text-light-muted dark:text-dark-muted">Non-image file format</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="py-6 text-center text-light-muted dark:text-dark-muted text-xs font-medium">
                    No attachments uploaded.
                </div>
            @endif
        </div>

        <!-- Update form -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4 font-sans">Moderate Console</h4>
            
            <form action="{{ route('admin.maintenance.update', $ticket->id) }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Ticket Status</label>
                    <select name="status" id="status" required class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none focus:ring-1 focus:ring-brand-purple">
                        <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="cancelled" {{ $ticket->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Ticket Priority</label>
                    <select name="priority" id="priority" required class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none focus:ring-1 focus:ring-brand-purple">
                        <option value="low" {{ $ticket->priority === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ $ticket->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ $ticket->priority === 'high' ? 'selected' : '' }}>High</option>
                        <option value="emergency" {{ $ticket->priority === 'emergency' ? 'selected' : '' }}>Emergency</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-premium text-xs font-bold text-white brand-gradient-bg hover:opacity-95 shadow-md shadow-brand-purple/20 transition">
                    Update Ticket Status
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
