@extends('layouts.app')

@section('title', 'Login to CreatorBoost')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <div class="mx-auto mb-4 w-16 h-16 rounded-full bg-cb-red/10 flex items-center justify-center text-cb-red text-3xl font-bold">G</div>
            <h1 class="text-2xl font-bold text-cb-text">Sign in with Google</h1>
            <p class="text-sm text-cb-muted mt-2">Connect your YouTube channel and start analyzing videos.</p>
        </div>

        <div class="cb-card p-6 space-y-5">
            <div class="space-y-3">
                <p class="text-sm text-cb-text">Use your Gmail account to sign in and grant access to YouTube channel data.</p>
                <a href="{{ route('auth.google.redirect') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-white border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-slate-50 transition">
                    <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google" class="w-5 h-5" />
                    Continue with Google
                </a>
                <form method="POST" action="{{ route('login.demo') }}" class="space-y-2.5">
                    @csrf
                    <input type="hidden" name="role" id="demo-role" value="user" />
                    <button type="submit" onclick="document.getElementById('demo-role').value='user'" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-cb-red text-white px-4 py-3 text-sm font-semibold shadow-sm hover:bg-cb-red-dark transition cursor-pointer">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Continue as Demo User
                    </button>
                    <button type="submit" onclick="document.getElementById('demo-role').value='admin'" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-cb-accent to-cb-purple text-white px-4 py-3 text-sm font-semibold shadow-sm hover:opacity-95 hover:shadow-lg transition cursor-pointer">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Continue as Super Admin
                    </button>
                </form>
            </div>

            <div class="rounded-3xl bg-cb-surface-2 p-4 border border-cb-border text-xs text-cb-muted">
                <p class="font-semibold text-cb-text mb-2">Why Google login?</p>
                <ul class="space-y-2 list-disc list-inside">
                    <li>Secure Gmail authentication</li>
                    <li>Fetch YouTube channel and video metadata</li>
                    <li>Skip manual login/password flow</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
