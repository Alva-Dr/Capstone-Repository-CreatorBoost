@extends('layouts.app')

@section('title', 'Login to CreatorBoost')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-gradient-to-br from-cb-primary to-cb-sage flex items-center justify-center shadow-lg shadow-cb-primary/20">
                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.2 8.2 0 0 0 4.8 1.54V6.78a4.85 4.85 0 0 1-1.03-.09z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-cb-text">Welcome to CreatorBoost</h1>
            <p class="text-sm text-cb-muted mt-2">Your calm, focused workspace for YouTube SEO.</p>
        </div>

        <div class="cb-card p-6 space-y-5">
            <div class="space-y-3">
                <p class="text-sm text-cb-muted leading-relaxed">Google and YouTube connection will be added when OAuth credentials are configured. For now, use a demo account to explore the creator workspace or the platform admin console.</p>
                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <button type="submit" class="btn-primary w-full py-3 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Continue as demo creator
                    </button>
                </form>
                <form method="POST" action="{{ route('demo.admin.login') }}">
                    @csrf
                    <button type="submit" class="btn-secondary w-full py-3 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Continue as demo admin
                    </button>
                </form>
            </div>

            <div class="rounded-2xl bg-cb-surface-2 p-4 border border-cb-border text-xs text-cb-muted">
                <p class="font-semibold text-cb-text mb-2">Two demo experiences</p>
                <ul class="space-y-2 list-disc list-inside">
                    <li>Creator demo opens the SEO dashboard, upload flow, and AI tools</li>
                    <li>Admin demo opens the platform operations console</li>
                    <li>Connect Google later when OAuth is ready</li>
                </ul>
            </div>
        </div>

        <p class="text-center text-[11px] text-cb-muted">CreatorBoost · YouTube SEO Platform</p>
    </div>
</div>
@endsection
