<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Khamphi - Your Stream</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:ital,wght@0,300;0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,0) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,0.1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,0.1) 0, transparent 50%);
            overflow: hidden; 
        }

        /* Glassmorphism System - Softened for cleaner look */
        .glass-panel {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

    </style>
    @stack('css')
</head>
<body class="text-slate-900 h-dvh w-screen flex flex-col md:flex-row">

    <aside class="hidden md:flex flex-col w-72 h-full glass-panel z-50 p-8 justify-between border-r border-white/60">
        <div>
            <div class="flex items-center gap-4 mb-12 px-2">
                <div class="w-10 h-10 bg-black rounded-xl flex items-center justify-center text-white shadow-lg">
                    <span class="font-serif font-bold text-2xl italic">K</span>
                </div>
                <div>
                    <h1 class="font-bold text-xl tracking-tight leading-none">Khamphi</h1>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Knowledge OS</p>
                </div>
            </div>

            <nav class="space-y-3">
                <a href="#" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl bg-black text-white shadow-xl shadow-black/10 transition-transform hover:scale-[1.02]">
                    <i class="ph-fill ph-cards text-xl"></i>
                    <span class="font-medium">Stream</span>
                </a>
                <a href="#" class="flex items-center gap-4 px-5 py-3.5 rounded-2xl hover:bg-white/60 transition-colors text-slate-500 hover:text-slate-900">
                    <i class="ph-bold ph-books text-xl"></i>
                    <span class="font-medium">Shelves</span>
                </a>
            </nav>
        </div>
    </aside>

    @yield('main')

    <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 p-4 pb-6 pointer-events-none">
        <div class="glass-panel pointer-events-auto rounded-[28px] flex justify-around items-center h-[72px] px-2 shadow-2xl bg-white/70">
            <a href="#" class="flex flex-col items-center justify-center w-12 h-12 text-black transition-transform hover:scale-105">
                <i class="ph-fill ph-cards text-2xl"></i>
            </a>
            <a href="#" class="flex flex-col items-center justify-center w-12 h-12 text-slate-400 hover:text-black transition-colors">
                <i class="ph-bold ph-books text-2xl"></i>
            </a>
            <div class="w-14 h-14 -mt-10 bg-black rounded-full flex items-center justify-center shadow-[0_10px_30px_rgba(0,0,0,0.2)] border-[5px] border-[#f0f2f5] hover:-translate-y-1 transition-transform cursor-pointer">
                <i class="ph-bold ph-plus text-white text-xl"></i>
            </div>
            <a href="#" class="flex flex-col items-center justify-center w-12 h-12 text-slate-400 hover:text-black transition-colors">
                <i class="ph-bold ph-magnifying-glass text-2xl"></i>
            </a>
            <a href="#" class="flex flex-col items-center justify-center w-12 h-12 text-slate-400 hover:text-black transition-colors">
                <i class="ph-bold ph-user text-2xl"></i>
            </a>
        </div>
    </nav>
@stack('js')
</body>
</html>