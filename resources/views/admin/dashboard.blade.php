@extends('admin.layouts.admin')

@section('title', 'BetaCrib Admin Dashboard')
@section('page_title', 'Executive Platform Overview')

@section('content')
<!-- Bento Box Grid Layout -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    
    <!-- Card 1: Users Core (Brand Accent Border) -->
    <div class="md:col-span-2 p-6 rounded-premium bg-light-card dark:bg-dark-card border-t-4 border-brand-purple shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between hover:scale-[1.01] transition-transform duration-200">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Platform Registry</span>
                <span class="p-2 rounded-full bg-brand-purple/10 text-brand-purple">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </span>
            </div>
            <h3 class="font-display font-black text-4xl mb-2">{{ number_format($usersCount) }}</h3>
            <p class="text-xs text-light-muted dark:text-dark-muted font-medium">Registered Active Users & Partners</p>
        </div>
        <div class="grid grid-cols-3 gap-2 mt-6 pt-4 border-t border-light-border dark:border-dark-border text-center">
            <div>
                <p class="text-lg font-bold">{{ $tenantsCount }}</p>
                <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted">Tenants</p>
            </div>
            <div class="border-x border-light-border dark:border-dark-border">
                <p class="text-lg font-bold">{{ $landlordsCount }}</p>
                <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted">Landlords</p>
            </div>
            <div>
                <p class="text-lg font-bold">{{ $agentsCount }}</p>
                <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted">Agents</p>
            </div>
        </div>
    </div>

    <!-- Card 2: Wallet Balances (Available / Escrow / Caution) -->
    <div class="md:col-span-2 p-6 rounded-premium bg-light-card dark:bg-dark-card border-t-4 border-brand-pink shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between hover:scale-[1.01] transition-transform duration-200">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Aggregated Wallets Vault</span>
                <span class="p-2 rounded-full bg-brand-pink/10 text-brand-pink">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1m-4-6h8m-8-4h8m-8 8h8"></path></svg>
                </span>
            </div>
            <h3 class="font-display font-black text-3xl mb-2">₦{{ number_format($availableSum + $escrowSum + $cautionSum, 2) }}</h3>
            <p class="text-xs text-light-muted dark:text-dark-muted font-medium">Total assets under management</p>
        </div>
        <div class="grid grid-cols-3 gap-2 mt-6 pt-4 border-t border-light-border dark:border-dark-border text-center">
            <div>
                <p class="text-sm font-bold truncate">₦{{ number_format($availableSum, 0) }}</p>
                <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted">Available</p>
            </div>
            <div class="border-x border-light-border dark:border-dark-border">
                <p class="text-sm font-bold text-amber-500 truncate">₦{{ number_format($escrowSum, 0) }}</p>
                <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted">Escrow</p>
            </div>
            <div>
                <p class="text-sm font-bold text-brand-purple truncate">₦{{ number_format($cautionSum, 0) }}</p>
                <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted">Caution</p>
            </div>
        </div>
    </div>

    <!-- Card 3: Properties Stats -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between hover:scale-[1.01] transition-transform duration-200">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Properties</span>
            <h3 class="font-display font-black text-3xl mt-2 mb-1">{{ $propertiesCount }}</h3>
            <span class="text-[11px] font-semibold text-amber-500 bg-amber-500/10 px-2 py-0.5 rounded-full border border-amber-500/20 inline-block">
                {{ $propertiesPending }} Moderation pending
            </span>
        </div>
        <a href="{{ route('admin.properties.index') }}" class="text-xs font-bold text-brand-purple flex items-center space-x-1 mt-6 hover:underline">
            <span>Manage listings</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>

    <!-- Card 4: Leases Stats -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between hover:scale-[1.01] transition-transform duration-200">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Leases</span>
            <h3 class="font-display font-black text-3xl mt-2 mb-1">{{ $leasesCount }}</h3>
            <span class="text-[11px] font-semibold text-emerald-500 bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20 inline-block">
                {{ $activeLeases }} Active Leases
            </span>
        </div>
        <a href="{{ route('admin.leases.index') }}" class="text-xs font-bold text-brand-purple flex items-center space-x-1 mt-6 hover:underline">
            <span>Manage leases</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>

    <!-- Card 5: Platform Revenue -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between hover:scale-[1.01] transition-transform duration-200">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Commissions Revenue</span>
            <h3 class="font-display font-black text-3xl mt-2 mb-1">₦{{ number_format($platformRevenue, 2) }}</h3>
            <p class="text-[11px] font-medium text-light-muted dark:text-dark-muted">Total platform intake</p>
        </div>
        <a href="{{ route('admin.reports') }}?type=revenue" class="text-xs font-bold text-brand-purple flex items-center space-x-1 mt-6 hover:underline">
            <span>Revenue statements</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>

    <!-- Card 6: Transaction Volume -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between hover:scale-[1.01] transition-transform duration-200">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">Transaction Volume</span>
            <h3 class="font-display font-black text-3xl mt-2 mb-1">₦{{ number_format($totalTransactionVolume, 0) }}</h3>
            <p class="text-[11px] font-medium text-light-muted dark:text-dark-muted">Total payment flow value</p>
        </div>
        <a href="{{ route('admin.reports') }}" class="text-xs font-bold text-brand-purple flex items-center space-x-1 mt-6 hover:underline">
            <span>Audit transactions</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>

</div>

<!-- Queues & Action Centers -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <!-- Queue 1: KYC Queue Alert Box -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark hover:shadow-md transition duration-200">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">KYC Auditing</h4>
            <span class="w-2.5 h-2.5 rounded-full {{ $pendingKycCount > 0 ? 'bg-amber-500 animate-pulse' : 'bg-slate-300' }}"></span>
        </div>
        <p class="text-xs text-light-muted dark:text-dark-muted mb-4 font-medium leading-relaxed">
            There are currently <strong class="text-light-text dark:text-dark-text font-bold">{{ $pendingKycCount }}</strong> user profile verifications waiting for manual verification check.
        </p>
        <a href="{{ route('admin.kyc.index') }}" class="inline-block px-4 py-2 text-xs font-bold text-white brand-gradient-bg rounded-premium shadow-md shadow-brand-purple/20 hover:opacity-95">
            Resolve KYC Queue
        </a>
    </div>

    <!-- Queue 2: Disputes Queue -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark hover:shadow-md transition duration-200">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">Disputes Management</h4>
            <span class="w-2.5 h-2.5 rounded-full {{ $activeDisputesCount > 0 ? 'bg-red-500 animate-pulse' : 'bg-slate-300' }}"></span>
        </div>
        <p class="text-xs text-light-muted dark:text-dark-muted mb-4 font-medium leading-relaxed">
            There are currently <strong class="text-light-text dark:text-dark-text font-bold">{{ $activeDisputesCount }}</strong> unresolved tenant-landlord escrow disputes requiring admin settlement.
        </p>
        <a href="{{ route('admin.disputes.index') }}" class="inline-block px-4 py-2 text-xs font-bold text-white bg-red-500 rounded-premium hover:bg-red-600 transition">
            Open Disputes Console
        </a>
    </div>

    <!-- Queue 3: Maintenance tickets -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark hover:shadow-md transition duration-200">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">Maintenance Requests</h4>
            <span class="w-2.5 h-2.5 rounded-full {{ $openMaintenanceCount > 0 ? 'bg-brand-purple animate-pulse' : 'bg-slate-300' }}"></span>
        </div>
        <p class="text-xs text-light-muted dark:text-dark-muted mb-4 font-medium leading-relaxed">
            There are <strong class="text-light-text dark:text-dark-text font-bold">{{ $openMaintenanceCount }}</strong> active repair work tickets currently assigned to maintenance contractors.
        </p>
        <a href="{{ route('admin.maintenance.index') }}" class="inline-block px-4 py-2 text-xs font-bold text-light-text dark:text-dark-text bg-light-bg dark:bg-dark-bg border border-light-border dark:border-dark-border rounded-premium hover:bg-black/5 dark:hover:bg-white/5 transition">
            Review Repair Tickets
        </a>
    </div>

</div>

<!-- Lower grid: Visual charts representation & activity logs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Bento Chart Box -->
    <div class="md:col-span-2 p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
        <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-6">Revenue Growth (Last 6 Months)</h4>
        
        <!-- Premium SVG / HTML-based Revenue Chart -->
        <div class="flex flex-col justify-between h-64">
            <div class="flex items-end justify-between h-48 border-b border-light-border dark:border-dark-border pb-2 px-4 space-x-4">
                @php
                    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
                    $maxVal = max(array_merge([1000], array_values($monthlyRevenues)));
                @endphp
                @foreach($months as $m)
                    @php
                        $val = $monthlyRevenues[$m] ?? 0;
                        $percentHeight = $maxVal > 0 ? ($val / $maxVal) * 100 : 0;
                        if($percentHeight < 5) $percentHeight = 5; // Minimum size for visibility
                    @endphp
                    <div class="flex-1 flex flex-col items-center group relative h-full justify-end">
                        <!-- Tooltip indicator -->
                        <div class="absolute -top-8 bg-black text-white text-[10px] px-2 py-1 rounded shadow opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none duration-250 z-10 whitespace-nowrap">
                            ₦{{ number_format($val, 0) }}
                        </div>
                        
                        <!-- Chart Bar -->
                        <div class="w-full brand-gradient-bg rounded-t-lg transition-all duration-500" style="height: {{ $percentHeight }}%;"></div>
                        <span class="text-[10px] font-bold text-light-muted dark:text-dark-muted mt-2">{{ $m }}</span>
                    </div>
                @endforeach
            </div>
            
            <div class="flex justify-between items-center text-xs text-light-muted dark:text-dark-muted pt-4">
                <span>Base Currency: NGN (₦)</span>
                <span class="flex items-center space-x-1.5">
                    <span class="w-2.5 h-2.5 rounded-full brand-gradient-bg"></span>
                    <span class="font-bold">Total Platform Volume</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Audits Log Timeline -->
    <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
        <div class="flex items-center justify-between mb-6">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">Console Audit logs</h4>
            <a href="{{ route('admin.audit-logs') }}" class="text-[11px] text-brand-purple font-semibold hover:underline">View All</a>
        </div>

        <div class="space-y-4 max-h-64 overflow-y-auto pr-2">
            @forelse($recentLogs as $log)
                <div class="flex items-start space-x-3 text-xs">
                    <div class="w-1.5 h-1.5 rounded-full bg-brand-purple mt-1.5 flex-shrink-0"></div>
                    <div class="flex-1">
                        <p class="font-medium text-light-text dark:text-dark-text">
                            <strong>{{ $log->admin->full_name ?? 'Admin' }}</strong>: 
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">{{ $log->action }}</span>
                        </p>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted">{{ $log->created_at->diffForHumans() }} ({{ $log->ip_address }})</p>
                    </div>
                </div>
            @empty
                <p class="text-xs text-center text-light-muted dark:text-dark-muted py-8 font-medium">No activity log entries found.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
