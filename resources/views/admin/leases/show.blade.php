@extends('admin.layouts.admin')

@section('title', 'Lease Agreement Detail - BetaCrib')
@section('page_title')
    Lease Agreement: <span class="brand-gradient-text">#{{ $lease->id }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <!-- Left Column: Contract Terms & Stats -->
    <div class="md:col-span-1 space-y-6">
        
        <!-- Terms box -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Contract Terms</h4>
            
            <div class="space-y-3 text-xs font-medium">
                <div class="flex justify-between items-center pb-2 border-b border-light-border dark:border-dark-border">
                    <span class="text-light-muted dark:text-dark-muted">Status:</span>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $lease->status === 'active' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($lease->status === 'pending_funding' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20') }}">
                        {{ str_replace('_', ' ', $lease->status) }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Rent Amount:</span>
                    <span class="font-bold">₦{{ number_format($lease->rent_amount, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Caution Deposit:</span>
                    <span>₦{{ number_format($lease->caution_deposit, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Service Charge:</span>
                    <span>₦{{ number_format($lease->service_charge, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Start Date:</span>
                    <span>{{ $lease->start_date ? $lease->start_date->format('M d, Y') : 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">End Date:</span>
                    <span>{{ $lease->end_date ? $lease->end_date->format('M d, Y') : 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-light-muted dark:text-dark-muted">Signed On:</span>
                    <span>{{ $lease->created_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Property details -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Listing Property</h4>
            @if($lease->property)
                <div class="text-xs space-y-2">
                    <a href="{{ route('admin.properties.show', $lease->property->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm leading-tight">{{ $lease->property->title }}</a>
                    <p class="text-light-muted dark:text-dark-muted">{{ $lease->property->address }}, {{ $lease->property->city }}, {{ $lease->property->state }}</p>
                </div>
            @else
                <p class="text-xs text-red-500 font-semibold">Orphaned Lease (Property details deleted)</p>
            @endif
        </div>

    </div>

    <!-- Center Column: Parties Registry -->
    <div class="md:col-span-1 space-y-6">
        
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark space-y-4">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider">Parties & Contracts</h4>
            
            <div class="text-xs space-y-3">
                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Tenant (Renter)</p>
                    @if($lease->tenant)
                        <a href="{{ route('admin.users.show', $lease->tenant->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">{{ $lease->tenant->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">{{ $lease->tenant->phone }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>

                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Landlord (Beneficiary)</p>
                    @if($lease->landlord)
                        <a href="{{ route('admin.users.show', $lease->landlord->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">{{ $lease->landlord->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">{{ $lease->landlord->phone }}</p>
                    @else
                        <p class="text-red-500 font-semibold">Unknown</p>
                    @endif
                </div>

                <div class="p-3 rounded-premium bg-black/5 dark:bg-white/5">
                    <p class="text-[10px] uppercase font-bold text-light-muted dark:text-dark-muted mb-1">Agent (Verification partner)</p>
                    @if($lease->agent)
                        <a href="{{ route('admin.users.show', $lease->agent->id) }}" class="font-semibold text-brand-purple hover:underline block text-sm">{{ $lease->agent->full_name }}</a>
                        <p class="text-[10px] text-light-muted dark:text-dark-muted mt-0.5">{{ $lease->agent->phone }}</p>
                    @else
                        <p class="text-light-muted dark:text-dark-muted italic">Direct lease (No Agent)</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Right Column: Escrow Accounts Controls -->
    <div class="md:col-span-1 space-y-6">
        
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark flex flex-col justify-between">
            <div>
                <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-4">Lease Escrow Vault</h4>
                
                @if($lease->escrow)
                    <div class="space-y-3 text-xs font-medium pb-4 border-b border-light-border dark:border-dark-border">
                        <div class="flex justify-between items-center">
                            <span class="text-light-muted dark:text-dark-muted">Escrow Status:</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $lease->escrow->status === 'released' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($lease->escrow->status === 'refunded' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                                {{ $lease->escrow->status }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-light-muted dark:text-dark-muted">Locked Amount:</span>
                            <span class="font-bold text-brand-purple">₦{{ number_format($lease->escrow->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-light-muted dark:text-dark-muted">Release Pin:</span>
                            <span class="font-mono font-bold">{{ $lease->escrow->release_pin }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-light-muted dark:text-dark-muted">Payout split:</span>
                            <span>{{ $lease->escrow->release_percent }}%</span>
                        </div>
                        @if($lease->escrow->released_at)
                            <div class="flex justify-between">
                                <span class="text-light-muted dark:text-dark-muted">Released On:</span>
                                <span>{{ $lease->escrow->released_at->format('M d, Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="py-6 text-center text-light-muted dark:text-dark-muted text-xs font-medium">
                        No active escrow wallet initialized for this lease agreement contract.
                    </div>
                @endif
            </div>
            
            @if($lease->escrow && $lease->escrow->status === 'locked')
                <div class="mt-6 space-y-2 pt-4">
                    <form action="{{ route('admin.escrows.release', $lease->escrow->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-premium text-xs font-bold text-white bg-emerald-500 hover:bg-emerald-600 transition shadow-md shadow-emerald-500/10">
                            Force Manual Release
                        </button>
                    </form>
                    <form action="{{ route('admin.escrows.reverse', $lease->escrow->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-premium text-xs font-bold text-red-500 bg-red-500/10 border border-red-500/20 hover:bg-red-500 hover:text-white transition">
                            Force Manual Reversal
                        </button>
                    </form>
                </div>
            @endif
        </div>

    </div>

</div>

<!-- Lower Section: Geolocation Inspections timeline -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-8">
    <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-6">Inspection booking logs</h4>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border font-bold text-light-muted dark:text-dark-muted pb-2 uppercase tracking-wider text-[10px]">
                    <th class="py-2">Inspection ID</th>
                    <th class="py-2">Scheduled Date</th>
                    <th class="py-2">Agent Checked-In</th>
                    <th class="py-2">Geo coordinates</th>
                    <th class="py-2">Check-in proof</th>
                    <th class="py-2 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($lease->inspections as $ins)
                    <tr>
                        <td class="py-3 font-mono font-bold">#{{ $ins->id }}</td>
                        <td class="py-3 font-medium">{{ $ins->scheduled_date ? $ins->scheduled_date->format('M d, Y H:i') : 'N/A' }}</td>
                        <td class="py-3 font-semibold">{{ $ins->checked_in_at ? $ins->checked_in_at->format('M d, Y H:i') : 'Not Checked In' }}</td>
                        <td class="py-3">
                            @if($ins->geo_lat && $ins->geo_lng)
                                <span class="font-mono bg-black/5 dark:bg-white/5 px-2 py-0.5 rounded text-[10px]">
                                    {{ $ins->geo_lat }}, {{ $ins->geo_lng }}
                                </span>
                            @else
                                <span class="text-light-muted dark:text-dark-muted italic">N/A</span>
                            @endif
                        </td>
                        <td class="py-3">
                            @if($ins->verification_proof_path)
                                <a href="{{ $ins->verification_proof_path }}" target="_blank" class="text-brand-purple font-semibold hover:underline flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span>View Proof photo</span>
                                </a>
                            @else
                                <span class="text-light-muted dark:text-dark-muted italic">No proof uploaded</span>
                            @endif
                        </td>
                        <td class="py-3 text-right">
                            <span class="px-2 py-0.5 rounded uppercase font-bold text-[9px] {{ $ins->status === 'completed' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($ins->status === 'scheduled' ? 'bg-blue-500/10 text-blue-500 border border-blue-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20') }}">
                                {{ $ins->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-light-muted dark:text-dark-muted font-medium">No inspections logged for this lease agreement contract.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
