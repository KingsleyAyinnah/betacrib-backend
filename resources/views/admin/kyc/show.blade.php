@extends('admin.layouts.admin')

@section('title', 'Moderate KYC - BetaCrib')
@section('page_title')
    Moderate KYC Profile: <span class="brand-gradient-text">{{ $kyc->legal_name }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Left column: KYC Application and User Details -->
    <div class="md:col-span-1 space-y-6">
        
        <!-- Application details -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Verification Details</h4>
            
            <div class="space-y-3 text-xs font-medium">
                <div class="flex justify-between items-center pb-2 border-b border-light-border dark:border-dark-border">
                    <span class="text-light-muted dark:text-dark-muted">Status:</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $kyc->verification_status === 'verified' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($kyc->verification_status === 'rejected' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                        {{ $kyc->verification_status }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Legal Name:</span>
                    <span class="font-semibold">{{ $kyc->legal_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Email:</span>
                    <span>{{ $kyc->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Phone:</span>
                    <span>{{ $kyc->phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">NIN:</span>
                    <span class="font-mono">{{ $kyc->nin_number ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">BVN:</span>
                    <span class="font-mono">{{ $kyc->bvn_number ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Submitted:</span>
                    <span>{{ $kyc->created_at->format('M d, Y H:i') }}</span>
                </div>
                @if($kyc->verified_at)
                    <div class="flex justify-between">
                        <span class="text-light-muted dark:text-dark-muted">Reviewed Date:</span>
                        <span>{{ $kyc->verified_at->format('M d, Y H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Associated User account info -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Platform Account</h4>
            @if($kyc->user)
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-brand-purple/10 border border-brand-purple/20 flex items-center justify-center font-bold text-brand-purple">
                        {{ strtoupper(substr($kyc->user->full_name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-xs leading-tight">{{ $kyc->user->full_name }}</p>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted capitalize">{{ $kyc->user->role }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $kyc->user->id) }}" class="block text-center py-2 rounded-premium text-xs font-bold text-brand-purple bg-brand-purple/10 hover:bg-brand-purple hover:text-white transition">
                    View Registry Profile
                </a>
            @else
                <p class="text-xs text-red-500 font-medium">No associated user account exists.</p>
            @endif
        </div>

    </div>

    <!-- Right column: ID document display & Moderation Console -->
    <div class="md:col-span-2 space-y-6">
        
        <!-- Document display -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Uploaded Identification Document</h4>
            
            @if($kyc->document_path)
                <div class="mb-4">
                    <a href="{{ $kyc->document_path }}" target="_blank" class="inline-flex items-center space-x-2 text-xs font-bold text-brand-purple hover:underline bg-brand-purple/10 px-3 py-2 rounded-premium border border-brand-purple/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Download Document File</span>
                    </a>
                </div>
                <div class="border border-light-border dark:border-dark-border rounded-premium overflow-hidden bg-slate-100 dark:bg-black/40 h-80 flex items-center justify-center relative">
                    <!-- Check file extension for simple rendering -->
                    @if(preg_match('/\.(jpg|jpeg|png|gif)$/i', $kyc->document_path))
                        <img src="{{ $kyc->document_path }}" alt="ID Document" class="max-h-full max-w-full object-contain">
                    @else
                        <div class="text-center p-6">
                            <svg class="w-16 h-16 mx-auto text-light-muted dark:text-dark-muted mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="text-xs font-semibold">Document loaded (PDF / non-image file)</p>
                            <p class="text-[10px] text-light-muted dark:text-dark-muted mt-1">Please use the download button to view the file.</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="py-12 text-center text-light-muted dark:text-dark-muted text-xs font-medium">
                    No physical identification document file uploaded.
                </div>
            @endif
        </div>

        <!-- Moderation Action Panel -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Auditor Action Console</h4>
            
            @if($kyc->verification_status === 'pending')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    
                    <!-- Approve form -->
                    <div class="space-y-4">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-emerald-500">Approve Profile</h5>
                        <p class="text-xs text-light-muted dark:text-dark-muted leading-relaxed font-medium">
                            Verify that the NIN/BVN numbers match the legal name and document photo. Once approved, the user's status will be set to Verified.
                        </p>
                        <form action="{{ route('admin.kyc.approve', $kyc->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2.5 rounded-premium text-xs font-bold text-white bg-emerald-500 hover:bg-emerald-600 transition shadow-md shadow-emerald-500/10">
                                Approve Verification
                            </button>
                        </form>
                    </div>

                    <!-- Reject form -->
                    <div class="space-y-4 border-t md:border-t-0 md:border-l border-light-border dark:border-dark-border pt-4 md:pt-0 md:pl-6">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-red-500">Reject Application</h5>
                        <p class="text-xs text-light-muted dark:text-dark-muted leading-relaxed font-medium">
                            If documents are blurred, mismatched, or invalid, reject the application. You must provide a rejection reason notes.
                        </p>
                        <form action="{{ route('admin.kyc.reject', $kyc->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <textarea name="notes" rows="3" required placeholder="Provide reason for rejection (will be sent to user)..."
                                    class="w-full p-3 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none focus:ring-1 focus:ring-brand-purple"></textarea>
                            </div>
                            <button type="submit" class="w-full py-2.5 rounded-premium text-xs font-bold text-white bg-red-500 hover:bg-red-600 transition shadow-md shadow-red-500/10">
                                Reject & Send Notes
                            </button>
                        </form>
                    </div>

                </div>
            @else
                <div class="p-4 rounded-premium bg-black/5 dark:bg-white/5 text-xs font-medium">
                    <p>This KYC profile has already been processed and marked as <strong class="capitalize">{{ $kyc->verification_status }}</strong>.</p>
                    @if($kyc->notes)
                        <p class="mt-2 text-light-muted dark:text-dark-muted font-normal italic">Audit Notes: "{{ $kyc->notes }}"</p>
                    @endif
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
