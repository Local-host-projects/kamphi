@extends('layout.auth')
@section('title')
    Sign-in
@endsection
@section('main')
    <div class="w-full max-w-[420px] animate-in fade-in zoom-in duration-500">
        
        <div class="flex flex-col items-center mb-10">
            <div class="w-16 h-16 bg-black rounded-[20px] flex items-center justify-center text-white shadow-2xl mb-6">
                <span class="font-serif font-bold text-3xl italic">K</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Welcome back</h1>
            <p class="text-slate-500 text-sm mt-2">Enter your credentials to access your stream</p>
        </div>

        <div class="glass-panel rounded-[36px] p-8 md:p-10">
            <form action="#" method="POST" class="space-y-6">
                
                <div>
                    @if($error->has('username'))
                        <p>
                            {{ $error->first('username') }}
                        </p>
                    @endif
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2 px-1">Username</label>
                    <div class="relative">
                        <i class="ph-bold ph-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text"
                                name="username"
                                value="{{ old('username') }}"
                               placeholder="Your name, Afolabi, Sam ...." 
                               class="input-field w-full h-14 pl-12 pr-4 rounded-2xl border border-white/80 text-[15px] font-medium">
                    </div>
                </div>
                <div>
                    @if($error->has('email'))
                        <p>
                            {{ $error->first('email') }}
                        </p>
                    @endif
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2 px-1">Email Address</label>
                    <div class="relative">
                        <i class="ph-bold ph-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="email"
                                name="email"
                                value='{{old('email')}}'
                               placeholder="name@example.com" 
                               class="input-field w-full h-14 pl-12 pr-4 rounded-2xl border border-white/80 text-[15px] font-medium">
                    </div>
                </div>

                <div>
                    @if($error->has('password'))
                        <p>
                            {{ $error->first('password') }}
                        </p>
                    @endif
                    <div class="flex justify-between items-center mb-2 px-1">
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500">Password</label>
                        <a href="#" class="text-[10px] font-bold uppercase tracking-widest text-blue-600 hover:text-blue-700">Forgot?</a>
                    </div>
                    <div class="relative">
                        <i class="ph-bold ph-lock-simple absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="password"
                            name="password"
                            value='{{old('password')}}'
                               placeholder="••••••••" 
                               class="input-field w-full h-14 pl-12 pr-4 rounded-2xl border border-white/80 text-[15px] font-medium">
                    </div>
                </div>

                <label class="flex items-center gap-3 cursor-pointer group px-1">
                    <div class="relative flex items-center">
                        <input type="checkbox" class="peer appearance-none w-5 h-5 border border-slate-300 rounded-md checked:bg-black checked:border-black transition-all">
                        <i class="ph-bold ph-check absolute text-white text-xs left-1 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                    </div>
                    <span class="text-sm text-slate-600 group-hover:text-slate-900 transition-colors">Keep me signed in</span>
                </label>

                <button type="submit" class="btn-primary w-full h-14 bg-black text-white rounded-2xl font-bold shadow-xl shadow-black/10 hover:bg-slate-800 flex items-center justify-center gap-2 mt-4">
                    Sign Up
                    <i class="ph-bold ph-arrow-right text-lg"></i>
                </button>
            </form>
        </div>

        <p class="text-center mt-8 text-sm text-slate-500">
            Already have an account.
            <a href="#" class="font-bold text-slate-900 hover:underline">Sign In</a>
        </p>

    </div>
@endsection