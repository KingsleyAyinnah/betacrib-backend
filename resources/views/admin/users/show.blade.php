@extends('admin.layouts.admin')

@section('title', 'User Profile - BetaCrib')
@section('page_title')
    User Profile: <span class="brand-gradient-text">{{ $user->full_name }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <!-- Box 1: User Profile summary details -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between">
        <div>
            <div class="flex items-center space-x-4 mb-6">
                <div class="w-16 h-16 rounded-full bg-brand-purple/10 border-2 border-brand-purple/20 flex items-center justify-center font-display font-black text-2xl text-brand-purple">
                    {{ strtoupper(substr($user->full_name, 0, 2)) }}
                </div>
                <div>
                    <h3 class="font-display font-bold text-lg leading-tight">{{ $user->full_name }}</h3>
                    <p class="text-xs text-light-muted dark:text-dark-muted font-medium capitalize">{{ $user->role }}</p>
                    <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->status === 'active' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20' }}">
                        {{ $user->status }}
                    </span>
                </div>
            </div>

            <div class="space-y-3 border-t border-light-border dark:border-dark-border pt-4 text-xs font-medium">
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Email Address:</span>
                    <span>{{ $user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Phone Number:</span>
                    <span>{{ $user->phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Phone Verified:</span>
                    <span class="{{ $user->phone_verified_at ? 'text-emerald-500' : 'text-red-500' }}">
                        {{ $user->phone_verified_at ? 'Verified' : 'Unverified' }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Joined Date:</span>
                    <span>{{ $user->created_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>
        
        <div class="mt-6 pt-4 border-t border-light-border dark:border-dark-border">
            <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-premium text-xs font-bold transition {{ $user->status === 'active' ? 'text-red-500 bg-red-500/10 border border-red-500/20 hover:bg-red-500 hover:text-white' : 'text-emerald-500 bg-emerald-500/10 border border-emerald-500/20 hover:bg-emerald-500 hover:text-white' }}">
                    {{ $user->status === 'active' ? 'Suspend Account Session' : 'Activate Account Session' }}
                </button>
            </form>
        </div>
    </div>

    <!-- Box 2: Wallet Details & Adjustment Form -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
        <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Financial Ledger Controls</h4>
        
        <!-- Balances Grid -->
        <div class="grid grid-cols-3 gap-2 mb-6 text-center border-b border-light-border dark:border-dark-border pb-4">
            <div class="bg-black/5 dark:bg-white/5 p-2 rounded-premium">
                <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted">Available</p>
                <p class="text-xs font-black truncate">₦{{ number_format($user->wallet->available_balance ?? 0.00, 0) }}</p>
            </div>
            <div class="bg-black/5 dark:bg-white/5 p-2 rounded-premium">
                <p class="text-[10px] uppercase font-bold text-amber-500">Escrow</p>
                <p class="text-xs font-black text-amber-500 truncate">₦{{ number_format($user->wallet->escrow_balance ?? 0.00, 0) }}</p>
            </div>
            <div class="bg-black/5 dark:bg-white/5 p-2 rounded-premium">
                <p class="text-[10px] uppercase font-bold text-brand-purple">Caution</p>
                <p class="text-xs font-black text-brand-purple truncate">₦{{ number_format($user->wallet->caution_balance ?? 0.00, 0) }}</p>
            </div>
        </div>

        <!-- Adjust form -->
        <form action="{{ route('admin.users.adjust-wallet', $user->id) }}" method="POST" class="space-y-3">
            @csrf
            <h5 class="text-xs font-bold uppercase tracking-wider text-slate-400">Manual Wallet Adjustment</h5>
            
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <select name="type" required class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none">
                        <option value="credit">Credit (+)</option>
                        <option value="debit">Debit (-)</option>
                    </select>
                </div>
                <div>
                    <select name="balance_type" required class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none">
                        <option value="available">Available</option>
                        <option value="escrow">Escrow</option>
                        <option value="caution">Caution</option>
                    </select>
                </div>
            </div>

            <div>
                <input type="number" name="amount" step="0.01" min="0.01" required placeholder="Amount (₦)..."
                    class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none">
            </div>

            <div>
                <input type="text" name="reason" required placeholder="Reason for audit ledger..."
                    class="w-full px-3 py-2 text-xs rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 outline-none">
            </div>

            <button type="submit" class="w-full py-2 rounded-premium text-xs font-bold text-white brand-gradient-bg hover:opacity-95 shadow-md shadow-brand-purple/10">
                Execute Adjustment
            </button>
        </form>
    </div>

    <!-- Box 3: KYC Details -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between">
        <div>
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">KYC Profile Status</h4>
            
            @if($user->kycProfile)
                <div class="space-y-3 text-xs font-medium">
                    <div class="flex justify-between items-center">
                        <span class="text-light-muted dark:text-dark-muted">Status:</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $user->kycProfile->verification_status === 'verified' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($user->kycProfile->verification_status === 'rejected' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                            {{ $user->kycProfile->verification_status }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-light-muted dark:text-dark-muted">Legal Name:</span>
                        <span>{{ $user->kycProfile->legal_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-light-muted dark:text-dark-muted">NIN:</span>
                        <span class="font-mono">{{ $user->kycProfile->nin_number ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-light-muted dark:text-dark-muted">BVN:</span>
                        <span class="font-mono">{{ $user->kycProfile->bvn_number ?? 'N/A' }}</span>
                    </div>
                    
                    @if($user->kycProfile->document_path)
                        <div class="pt-2">
                            <a href="{{ $user->kycProfile->document_path }}" target="_blank" class="text-brand-purple font-semibold hover:underline flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span>Download ID Document</span>
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="py-6 text-center text-light-muted dark:text-dark-muted text-xs font-medium">
                    No KYC registration submitted for this user yet.
                </div>
            @endif
        </div>
        
        @if($user->kycProfile)
            <div class="pt-4 border-t border-light-border dark:border-dark-border flex space-x-2">
                <a href="{{ route('admin.kyc.show', $user->kycProfile->id) }}" class="w-full text-center py-2 rounded-premium text-xs font-bold text-light-text dark:text-dark-text bg-light-bg dark:bg-dark-bg border border-light-border dark:border-dark-border hover:bg-black/5 dark:hover:bg-white/5 transition">
                    View Complete KYC Details
                </a>
            </div>
        @endif
    </div>

</div>

<!-- Lower area: Listings / Leases & Transaction list -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Left column: Listings or Leases -->
    <div class="md:col-span-1 p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
        @if(in_array($user->role, ['landlord', 'agent']))
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Property Listings</h4>
            <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                @forelse($properties as $property)
                    <a href="{{ route('admin.properties.show', $property->id) }}" class="block p-3 rounded-premium border border-light-border dark:border-dark-border hover:bg-black/5 dark:hover:bg-white/5 transition">
                        <p class="font-semibold text-xs truncate">{{ $property->title }}</p>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-1">{{ $property->city }}, {{ $property->state }}</p>
                        <div class="flex justify-between items-center mt-2 text-[10px]">
                            <span class="font-bold">₦{{ number_format($property->rent_amount, 0) }} / yr</span>
                            <span class="px-1.5 py-0.5 rounded capitalize bg-slate-100 dark:bg-black text-slate-500 font-bold">{{ $property->status }}</span>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-center text-light-muted dark:text-dark-muted py-8 font-medium">No property listings found.</p>
                @endforelse
            </div>
        @else
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Lease Agreements</h4>
            <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                @forelse($leases as $lease)
                    <a href="{{ route('admin.leases.show', $lease->id) }}" class="block p-3 rounded-premium border border-light-border dark:border-dark-border hover:bg-black/5 dark:hover:bg-white/5 transition">
                        <p class="font-semibold text-xs truncate">{{ $lease->property->title ?? 'Apartment Listing' }}</p>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-1">Lease #{{ $lease->id }} | {{ $lease->start_date ? $lease->start_date->format('M Y') : 'N/A' }} - {{ $lease->end_date ? $lease->end_date->format('M Y') : 'N/A' }}</p>
                        <div class="flex justify-between items-center mt-2 text-[10px]">
                            <span class="font-bold">₦{{ number_format($lease->rent_amount, 0) }} / yr</span>
                            <span class="px-1.5 py-0.5 rounded capitalize bg-slate-100 dark:bg-black text-slate-500 font-bold">{{ $lease->status }}</span>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-center text-light-muted dark:text-dark-muted py-8 font-medium">No leases recorded.</p>
                @endforelse
            </div>
        @endif
    </div>

    <!-- Right column: Transactions logs -->
    <div class="md:col-span-2 p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
        <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Recent Transactions Log</h4>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-light-border dark:border-dark-border font-bold text-light-muted dark:text-dark-muted pb-2">
                        <th class="py-2">Reference</th>
                        <th class="py-2">Category</th>
                        <th class="py-2">Type</th>
                        <th class="py-2">Amount</th>
                        <th class="py-2">Date</th>
                        <th class="py-2 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-border dark:divide-dark-border">
                    @forelse($transactions as $tx)
                        <tr>
                            <td class="py-3 font-mono font-bold">{{ $tx->reference }}</td>
                            <td class="py-3 capitalize">{{ $tx->category }}</td>
                            <td class="py-3">
                                <span class="px-1.5 py-0.5 rounded font-bold uppercase text-[9px] {{ $tx->type === 'credit' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-red-500/10 text-red-500' }}">
                                    {{ $tx->type }}
                                </span>
                            </td>
                            <td class="py-3 font-bold">₦{{ number_format($tx->amount, 2) }}</td>
                            <td class="py-3 text-light-muted dark:text-dark-muted">{{ $tx->created_at->format('d M H:i') }}</td>
                            <td class="py-3 text-right">
                                <span class="px-1.5 py-0.5 rounded uppercase font-bold text-[9px] {{ $tx->status === 'completed' ? 'bg-emerald-500/15 text-emerald-500 border border-emerald-500/20' : 'bg-red-500/15 text-red-500 border border-red-500/20' }}">
                                    {{ $tx->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-light-muted dark:text-dark-muted font-medium">No transactions logged for this user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
