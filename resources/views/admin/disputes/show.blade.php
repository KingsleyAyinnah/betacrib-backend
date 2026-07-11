@extends('admin.layouts.admin')

@section('title', 'Moderate Dispute - BetaCrib')
@section('page_title')
    Moderate Dispute: <span class="brand-gradient-text">#{{ $dispute->id }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Left Column: Dispute & Reporter Info -->
    <div class="md:col-span-1 space-y-6">
        
        <!-- Dispute Message card -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Dispute Message</h4>
            
            <div class="space-y-3 text-xs font-medium">
                <div class="flex justify-between items-center pb-2 border-b border-light-border dark:border-dark-border">
                    <span class="text-light-muted dark:text-dark-muted">Status:</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $dispute->status === 'resolved' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($dispute->status === 'open' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20') }}">
                        {{ $dispute->status }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Subject:</span>
                    <span class="font-semibold">{{ $dispute->subject }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Dispute Type:</span>
                    <span class="capitalize">{{ $dispute->type ?? 'General' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Date Filed:</span>
                    <span>{{ $dispute->created_at->format('M d, Y H:i') }}</span>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-light-border dark:border-dark-border text-xs font-medium">
                <span class="block text-light-muted dark:text-dark-muted mb-1">Reporter Statement:</span>
                <p class="text-[11px] leading-relaxed text-slate-500 dark:text-slate-400 font-normal italic bg-black/5 dark:bg-white/5 p-3 rounded-premium">"{{ $dispute->message }}"</p>
            </div>
        </div>

        <!-- Reporter & Contract Details -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark space-y-4">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">Related Context</h4>
            
            <div class="text-xs space-y-3">
                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Reporter</p>
                    @if($dispute->user)
                        <a href="{{ route('admin.users.show', $dispute->user->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">{{ $dispute->user->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5 capitalize">{{ $dispute->user->role }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>

                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Lease Agreement</p>
                    @if($dispute->lease)
                        <a href="{{ route('admin.leases.show', $dispute->lease->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">Lease #{{ $dispute->lease->id }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">Rent: ₦{{ number_format($dispute->lease->rent_amount, 0) }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Center/Right Column: Proof Documents & Resolution Form -->
    <div class="md:col-span-2 space-y-6">
        
        <!-- Proof image upload -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Conflict Proof Media</h4>
            
            @if($dispute->proof_media_path)
                <div class="mb-4">
                    <a href="{{ $dispute->proof_media_path }}" target="_blank" class="inline-flex items-center space-x-2 text-xs font-bold text-brand-purple hover:underline bg-brand-purple/10 px-3 py-2 rounded-premium border border-brand-purple/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Download Proof Document</span>
                    </a>
                </div>
                <div class="border border-light-border dark:border-dark-border rounded-premium overflow-hidden bg-slate-100 dark:bg-black/40 h-80 flex items-center justify-center relative">
                    @if(preg_match('/\.(jpg|jpeg|png|gif)$/i', $dispute->proof_media_path))
                        <img src="{{ $dispute->proof_media_path }}" alt="Dispute Proof" class="max-h-full max-w-full object-contain">
                    @else
                        <div class="text-center p-6">
                            <svg class="w-16 h-16 mx-auto text-light-muted dark:text-dark-muted mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="text-xs font-semibold">Proof document loaded (Non-image file format)</p>
                            <p class="text-[10px] text-light-muted dark:text-dark-muted mt-1">Please use the download button to view the file.</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="py-12 text-center text-light-muted dark:text-dark-muted text-xs font-medium">
                    No physical conflict proof attachments uploaded.
                </div>
            @endif
        </div>

        <!-- Resolution Box -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4 font-sans">Arbitration Resolution</h4>
            
            @if($dispute->status === 'open')
                <form action="{{ route('admin.disputes.resolve', $dispute->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-1">
                            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Resolution Decision</label>
                            <select name="status" id="status" required class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none focus:ring-1 focus:ring-brand-purple">
                                <option value="resolved">Mark as Resolved</option>
                                <option value="escalated">Escalate Dispute</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="official_response" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Official Response (Audit details)</label>
                        <textarea name="official_response" id="official_response" rows="5" required placeholder="Write official arbitrated response decision..."
                            class="w-full p-3 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none focus:ring-1 focus:ring-brand-purple"></textarea>
                    </div>

                    <button type="submit" class="px-6 py-2.5 rounded-premium text-xs font-bold text-white brand-gradient-bg hover:opacity-95 shadow-md shadow-brand-purple/20 transition">
                        Submit Arbitration Decision
                    </button>
                </form>
            @else
                <div class="space-y-3 text-xs font-medium">
                    <div class="p-4 rounded-premium bg-black/5 dark:bg-white/5">
                        <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Official Arbitrated response</p>
                        <p class="text-xs text-light-text dark:text-dark-text leading-relaxed font-normal italic">"{{ $dispute->official_response }}"</p>
                    </div>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
