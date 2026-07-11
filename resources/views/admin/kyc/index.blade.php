@extends('admin.layouts.admin')

@section('title', 'KYC Verification Registry - BetaCrib')
@section('page_title', 'KYC Verification Queue')

@section('content')
<!-- Filter Console -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.kyc.index') }}" method="GET" class="flex flex-col md:flex-row md:items-end space-y-4 md:space-y-0 md:space-x-4">
        <div class="flex-1">
            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5 font-sans">Verification Status</label>
            <select name="status" id="status" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Applications (Pending first)</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified Profiles</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected Applications</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="px-6 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Filter Queue
            </button>
            <a href="{{ route('admin.kyc.index') }}" class="px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition flex items-center justify-center">
                Clear
            </a>
        </div>
    </form>
</div>

<!-- KYC Applications Table -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">Applicant</th>
                    <th class="px-6 py-4">Legal Name</th>
                    <th class="px-6 py-4">NIN Number</th>
                    <th class="px-6 py-4">BVN Number</th>
                    <th class="px-6 py-4">Submission Date</th>
                    <th class="px-6 py-4">Verification Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($kycProfiles as $profile)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4">
                            @if($profile->user)
                                <p class="font-semibold text-light-text dark:text-dark-text">{{ $profile->user->full_name }}</p>
                                <p class="text-xs text-light-muted dark:text-dark-muted">{{ $profile->user->email }} ({{ $profile->user->role }})</p>
                            @else
                                <p class="font-semibold text-red-500">Orphaned Profile</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $profile->legal_name }}</td>
                        <td class="px-6 py-4 font-mono text-xs">{{ $profile->nin_number ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-mono text-xs">{{ $profile->bvn_number ?? 'N/A' }}</td>
                        <td class="px-6 py-4">{{ $profile->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $profile->verification_status === 'verified' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($profile->verification_status === 'rejected' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                                {{ $profile->verification_status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.kyc.show', $profile->id) }}" class="inline-block px-3 py-1.5 text-xs font-bold text-white brand-gradient-bg rounded-premium hover:opacity-95 shadow-sm transition">
                                Moderate
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No KYC verification applications pending review.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kycProfiles->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $kycProfiles->links() }}
        </div>
    @endif
</div>
@endsection
