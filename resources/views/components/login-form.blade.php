<form action="{{ route('login.post') }}" method="POST" class="space-y-5" novalidate>
    @csrf
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email address</label>
        <input type="email" name="email" value="{{ old('email') }}" class="block w-full rounded-xl bg-slate-50/50 border border-slate-200 text-slate-900 shadow-sm focus:bg-white focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3 transition-colors" required autofocus>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
        <input type="password" name="password" class="block w-full rounded-xl bg-slate-50/50 border border-slate-200 text-slate-900 shadow-sm focus:bg-white focus:border-[color:var(--color-accent)]/40 focus:ring-[color:var(--color-accent)]/25 p-3 transition-colors" required>
    </div>
    
    <div class="flex items-center justify-between pt-2 pb-4">
        <div class="flex items-center">
            <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-[color:var(--color-accent)] focus:ring-[color:var(--color-accent)]">
            <label for="remember_me" class="ml-2 block text-sm text-slate-600">
                Remember me
            </label>
        </div>
    </div>

    <button type="submit" class="w-full btn-primary py-3 flex justify-center items-center gap-2">
        <span>Sign in</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
    </button>
</form>
