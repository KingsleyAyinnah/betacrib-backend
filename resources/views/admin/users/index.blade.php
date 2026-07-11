@extends('admin.layouts.admin')

@section('title', 'Users Registry - BetaCrib')
@section('page_title', 'Users Registry')

@section('content')
<!-- Filter Console (Bento box look) -->
<div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark mb-6">
    <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label for="search" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Search User</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Name, Email, or Phone..."
                class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
        </div>

        <div>
            <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Platform Role</label>
            <select name="role" id="role" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Roles</option>
                <option value="tenant" {{ request('role') === 'tenant' ? 'selected' : '' }}>Tenant</option>
                <option value="agent" {{ request('role') === 'agent' ? 'selected' : '' }}>Agent</option>
                <option value="landlord" {{ request('role') === 'landlord' ? 'selected' : '' }}>Landlord</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <div>
            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Account Status</label>
            <select name="status" id="status" class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm focus:ring-1 focus:ring-brand-purple outline-none">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="flex-1 py-2.5 rounded-premium text-white font-semibold brand-gradient-bg hover:opacity-95 text-sm transition shadow-md shadow-brand-purple/20">
                Apply Filters
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition flex items-center justify-center">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Users Table (Bento Box container) -->
<div class="rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20 text-xs font-bold uppercase tracking-wider text-light-muted dark:text-dark-muted">
                    <th class="px-6 py-4">User Details</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Phone Number</th>
                    <th class="px-6 py-4">KYC Status</th>
                    <th class="px-6 py-4">Wallet Balance</th>
                    <th class="px-6 py-4">Account Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-border dark:divide-dark-border">
                @forelse($users as $user)
                    <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-brand-purple/10 border border-brand-purple/20 flex items-center justify-center font-bold text-brand-purple">
                                {{ strtoupper(substr($user->full_name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-light-text dark:text-dark-text">{{ $user->full_name }}</p>
                                <p class="text-xs text-light-muted dark:text-dark-muted">{{ $user->email }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium capitalize">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $user->role === 'tenant' ? 'bg-blue-500/10 text-blue-500 border border-blue-500/20' : ($user->role === 'landlord' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($user->role === 'agent' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'bg-brand-purple/10 text-brand-purple border border-brand-purple/20')) }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $user->phone }}</td>
                        <td class="px-6 py-4">
                            @if($user->kycProfile)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $user->kycProfile->verification_status === 'verified' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($user->kycProfile->verification_status === 'rejected' ? 'bg-red-500/10 text-red-500 border border-red-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20') }}">
                                    {{ $user->kycProfile->verification_status }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-500/10 text-slate-500 border border-slate-500/20">
                                    No Profile
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-bold text-light-text dark:text-dark-text">
                            ₦{{ number_format($user->wallet->available_balance ?? 0.00, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $user->status === 'active' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20' }}">
                                {{ $user->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="inline-block px-3 py-1.5 text-xs font-bold text-brand-purple bg-brand-purple/10 rounded-premium hover:bg-brand-purple hover:text-white transition">
                                Manage
                            </a>
                            
                            <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-premium transition {{ $user->status === 'active' ? 'text-red-500 bg-red-500/10 hover:bg-red-500 hover:text-white' : 'text-emerald-500 bg-emerald-500/10 hover:bg-emerald-500 hover:text-white' }}">
                                    {{ $user->status === 'active' ? 'Freeze' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-light-muted dark:text-dark-muted font-medium">
                            No users registered matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if($users->hasPages())
        <div class="px-6 py-4 border-t border-light-border dark:border-dark-border bg-slate-50/50 dark:bg-black/20">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
