@extends('admin.layouts.admin')

@section('title', 'System Settings - BetaCrib')
@section('page_title', 'System Configurations')

@section('content')
<div class="max-w-4xl">
    
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        
        <!-- Bento Block 1: Third-Party API Keys -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-6 flex items-center space-x-2">
                <svg class="w-5 h-5 text-brand-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m0 0a2 2 0 01-2 2m2-2a2 2 0 00-2-2m2 2a2 2 0 00-2 2m0 0a2 2 0 01-2-2m0 0a2 2 0 012-2m-2 2a2 2 0 002-2m-2 2a2 2 0 002 2m0 0V5a2 2 0 00-2-2h-2a2 2 0 00-2 2v2m0 0h4m-4 0a2 2 0 00-2-2h-2a2 2 0 00-2 2v2m0 0h4m-4 0a2 2 0 00-2-2h-2a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"></path></svg>
                <span>Third-Party API Credentials</span>
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="google_maps_key" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Google Maps Key</label>
                    <input type="password" name="settings[google_maps_key]" id="google_maps_key" 
                        value="{{ $settings['google_maps_key']->value ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                    <p class="text-[10px] text-slate-400 mt-1">Used for geolocations, mapping widgets, and distance inspections.</p>
                </div>

                <div>
                    <label for="paystack_secret_key" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Paystack Secret Key</label>
                    <input type="password" name="settings[paystack_secret_key]" id="paystack_secret_key" 
                        value="{{ $settings['paystack_secret_key']->value ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                    <p class="text-[10px] text-slate-400 mt-1">Paystack API integration secret key for card collections.</p>
                </div>

                <div>
                    <label for="termii_api_key" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Termii API Key</label>
                    <input type="password" name="settings[termii_api_key]" id="termii_api_key" 
                        value="{{ $settings['termii_api_key']->value ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                    <p class="text-[10px] text-slate-400 mt-1">Termii identification key for sending SMS/WhatsApp OTPs.</p>
                </div>

                <div>
                    <label for="termii_sender_id" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Termii Sender ID</label>
                    <input type="text" name="settings[termii_sender_id]" id="termii_sender_id" 
                        value="{{ $settings['termii_sender_id']->value ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                    <p class="text-[10px] text-slate-400 mt-1">Sender ID alphanumeric title approved on Termii dashboard.</p>
                </div>
            </div>
        </div>

        <!-- Bento Block 2: Financial Rules & Commissions -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-6 flex items-center space-x-2">
                <svg class="w-5 h-5 text-brand-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1m-4-6h8m-8-4h8m-8 8h8"></path></svg>
                <span>Financial Policies & Fees</span>
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="commission_percent" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Platform commission (%)</label>
                    <div class="flex items-center space-x-2">
                        <input type="number" step="0.1" name="settings[commission_percent]" id="commission_percent" 
                            value="{{ $settings['commission_percent']->value ?? '5' }}"
                            class="flex-1 px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                        <span class="text-sm font-bold">%</span>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Platform percentage charged on rental escrow release payouts.</p>
                </div>

                <div>
                    <label for="withdrawal_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Withdrawal Fee (₦)</label>
                    <div class="flex items-center space-x-2">
                        <input type="number" step="1" name="settings[withdrawal_fee]" id="withdrawal_fee" 
                            value="{{ $settings['withdrawal_fee']->value ?? '100' }}"
                            class="flex-1 px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                        <span class="text-sm font-bold">₦</span>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Flat charge deducted during wallet withdrawals to bank accounts.</p>
                </div>

                <div>
                    <label for="caution_escrow_holding_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Caution holding fee (%)</label>
                    <div class="flex items-center space-x-2">
                        <input type="number" step="0.1" name="settings[caution_escrow_holding_fee]" id="caution_escrow_holding_fee" 
                            value="{{ $settings['caution_escrow_holding_fee']->value ?? '0' }}"
                            class="flex-1 px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                        <span class="text-sm font-bold">%</span>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Platform service fee charged on caution deposit resolutions.</p>
                </div>
            </div>
        </div>

        <!-- Bento Block 3: Tenant Trust Score Weightings -->
        <div class="p-6 rounded-premium bg-light-card dark:bg-dark-card border border-light-border dark:border-dark-border shadow-sm bento-shadow-light dark:bento-shadow-dark">
            <h4 class="font-display font-bold text-sm uppercase tracking-wider mb-6 flex items-center space-x-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span>Trust Score Calculation Weights</span>
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="trust_score_punctuality_weight" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Payment Punctuality</label>
                    <div class="flex items-center space-x-2">
                        <input type="number" step="0.01" name="settings[trust_score_punctuality_weight]" id="trust_score_punctuality_weight" 
                            value="{{ $settings['trust_score_punctuality_weight']->value ?? '0.40' }}"
                            class="flex-1 px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Weight for rent payment punctuality (e.g. 0.40 for 40%).</p>
                </div>

                <div>
                    <label for="trust_score_property_care_weight" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Property Care Score</label>
                    <div class="flex items-center space-x-2">
                        <input type="number" step="0.01" name="settings[trust_score_property_care_weight]" id="trust_score_property_care_weight" 
                            value="{{ $settings['trust_score_property_care_weight']->value ?? '0.35' }}"
                            class="flex-1 px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Weight for property care and inspection comments (e.g. 0.35).</p>
                </div>

                <div>
                    <label for="trust_score_conduct_weight" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Overall Conduct Score</label>
                    <div class="flex items-center space-x-2">
                        <input type="number" step="0.01" name="settings[trust_score_conduct_weight]" id="trust_score_conduct_weight" 
                            value="{{ $settings['trust_score_conduct_weight']->value ?? '0.25' }}"
                            class="flex-1 px-4 py-2.5 rounded-premium border border-light-border dark:border-dark-border bg-slate-50 dark:bg-black/10 text-sm outline-none focus:ring-1 focus:ring-brand-purple">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Weight for overall tenant disputes or landlord reviews (e.g. 0.25).</p>
                </div>
            </div>
            
            <div class="mt-4 p-4 rounded-premium bg-slate-50 dark:bg-black/10 border border-light-border dark:border-dark-border text-[11px] text-slate-400 leading-relaxed font-semibold">
                IMPORTANT: The sum of payment punctuality, property care, and overall conduct weights must equal exactly 1.00 (100%) to maintain calculation integrity.
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="px-8 py-3 rounded-premium text-sm font-semibold text-white brand-gradient-bg hover:opacity-95 shadow-md shadow-brand-purple/20 transition">
                Save System Configurations
            </button>
        </div>
    </form>

</div>
@endsection
