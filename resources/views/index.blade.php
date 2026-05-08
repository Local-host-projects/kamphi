@extends('layout.main')
@section('main')
    <main class="flex-1 relative h-full w-full overflow-hidden flex flex-col items-center">
        
        <header class="md:hidden w-full px-6 py-5 flex items-center justify-between z-40 bg-white/40 backdrop-blur-xl border-b border-white/40 sticky top-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-black rounded-xl flex items-center justify-center text-white shadow-md">
                    <span class="font-serif italic font-bold text-lg">K</span>
                </div>
                <h1 class="font-bold text-lg tracking-tight">Stream</h1>
            </div>
            <div class="px-4 py-2 rounded-full bg-white/80 border border-white flex items-center gap-2 shadow-sm">
                <i class="ph-fill ph-user-focus text-blue-500 text-xs"></i>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Football Mode</span>
            </div>
        </header>

        <div class="flex-1 w-full max-w-sm md:max-w-md h-full relative flex flex-col justify-center px-6 md:px-0">
            
            <div id="card-stack" class="relative w-full aspect-[3/4.8] md:aspect-[3/4.2] max-h-[75vh] -mt-10 md:-mt-0">
                
                <div class="snippet-card absolute top-0 left-0 w-full h-full rounded-[36px] flex flex-col overflow-hidden bg-white"
                     data-id="1" 
                     data-source="Griffiths_Ch1.pdf">
                    
                    <div class="p-6 sm:p-8 pb-4 flex justify-between items-start z-20 bg-gradient-to-b from-white via-white to-transparent">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-[14px] bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                                <i class="ph-fill ph-file-pdf text-2xl"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 opacity-70 mb-0.5">
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Physics</p>
                                    <i class="ph-bold ph-caret-right text-[9px] text-slate-400"></i>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 truncate">Quantum Mech</p>
                                </div>
                                <p class="text-sm font-bold text-slate-900 truncate">Griffiths_Ch1.pdf</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 px-6 sm:px-8 py-2 flex flex-col justify-center relative z-10">
                        <div class="mb-5 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-slate-900 text-white text-[10px] font-bold uppercase tracking-widest self-start shadow-sm">
                            <i class="ph-fill ph-soccer-ball text-sm"></i> Football Analogy
                        </div>
                        
                        <h2 class="text-2xl md:text-[28px] font-bold leading-tight mb-5 text-slate-900 font-serif tracking-tight">
                            Superposition is like a Hail Mary Pass
                        </h2>
                        
                        <div class="prose text-[15px] leading-relaxed">
                            <p>Until the receiver catches the ball (measurement), the play exists in a state of both 'Touchdown' and 'Incomplete' simultaneously. The observation collapses the probability wave.</p>
                        </div>
                    </div>

                    <div class="h-12 w-full bg-gradient-to-t from-white to-transparent z-10"></div>

                    <div class="absolute top-10 left-8 border-[3px] border-green-500 text-green-500 rounded-xl px-5 py-2 text-2xl font-black uppercase -rotate-12 opacity-0 like-badge z-30 bg-white/90 backdrop-blur-sm shadow-xl">Saved</div>
                    <div class="absolute top-10 right-8 border-[3px] border-red-500 text-red-500 rounded-xl px-5 py-2 text-2xl font-black uppercase rotate-12 opacity-0 pass-badge z-30 bg-white/90 backdrop-blur-sm shadow-xl">Next</div>
                </div>

                <div class="snippet-card absolute top-0 left-0 w-full h-full rounded-[36px] flex flex-col overflow-hidden bg-white"
                     data-id="2" 
                     data-source="Lecture_Week4_Inflation.mp3">
                    
                    <div class="p-6 sm:p-8 pb-4 flex justify-between items-start z-20 bg-gradient-to-b from-white via-white to-transparent">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-[14px] bg-green-50 border border-green-100 flex items-center justify-center text-green-600 shrink-0">
                                <i class="ph-fill ph-headphones text-2xl"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 opacity-70 mb-0.5">
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Economics</p>
                                    <i class="ph-bold ph-caret-right text-[9px] text-slate-400"></i>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 truncate">Macro 101</p>
                                </div>
                                <p class="text-sm font-bold text-slate-900 truncate">Lecture_Week4.mp3</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 px-6 sm:px-8 py-2 flex flex-col justify-center relative z-10">
                        <div class="mb-5 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-slate-900 text-white text-[10px] font-bold uppercase tracking-widest self-start shadow-sm">
                            <i class="ph-fill ph-soccer-ball text-sm"></i> Sports Mgmt Analogy
                        </div>
                        
                        <h2 class="text-2xl md:text-[28px] font-bold leading-tight mb-5 text-slate-900 font-serif tracking-tight">
                            Inflation & The Salary Cap
                        </h2>
                        
                        <div class="prose text-[15px] leading-relaxed">
                            <p>If the league increases the salary cap (money supply) but the talent pool (goods) stays the same, player contracts (prices) just get more expensive without the team getting any better.</p>
                        </div>
                    </div>

                    <div class="h-12 w-full bg-gradient-to-t from-white to-transparent z-10"></div>

                    <div class="absolute top-10 left-8 border-[3px] border-green-500 text-green-500 rounded-xl px-5 py-2 text-2xl font-black uppercase -rotate-12 opacity-0 like-badge z-30 bg-white/90 backdrop-blur-sm shadow-xl">Saved</div>
                    <div class="absolute top-10 right-8 border-[3px] border-red-500 text-red-500 rounded-xl px-5 py-2 text-2xl font-black uppercase rotate-12 opacity-0 pass-badge z-30 bg-white/90 backdrop-blur-sm shadow-xl">Next</div>
                </div>
                
                <div id="empty-state" class="absolute inset-0 flex flex-col items-center justify-center text-center p-8 hidden z-0">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-xl mb-6 animate-bounce border border-slate-100">
                        <i class="ph-duotone ph-check-circle text-5xl text-green-500"></i>
                    </div>
                    <h2 class="text-3xl font-bold mb-3 tracking-tight">You're Caught Up!</h2>
                    <p class="text-slate-500 mb-8 max-w-xs text-sm leading-relaxed">Session complete. Let's save your interactions to your library.</p>
                    <button id="finish-session-btn" class="px-8 py-4 bg-black text-white rounded-2xl font-bold shadow-xl shadow-black/20 hover:-translate-y-1 hover:shadow-2xl transition-all flex items-center gap-3">
                        Complete Session <i class="ph-bold ph-arrow-right text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="absolute bottom-28 md:bottom-12 left-0 w-full flex justify-center gap-10 z-50 pointer-events-none">
                <button id="btn-pass" class="pointer-events-auto w-16 h-16 rounded-full glass-panel flex items-center justify-center text-slate-400 hover:text-red-500 hover:scale-110 hover:border-red-200 hover:bg-white transition-all shadow-[0_8px_30px_rgb(0,0,0,0.08)] backdrop-blur-xl">
                    <i class="ph-bold ph-x text-2xl"></i>
                </button>
                <button id="btn-save" class="pointer-events-auto w-16 h-16 rounded-full bg-black text-white flex items-center justify-center shadow-[0_10px_40px_rgba(0,0,0,0.3)] hover:scale-110 hover:bg-slate-800 transition-all">
                    <i class="ph-fill ph-bookmark-simple text-2xl"></i>
                </button>
            </div>
        </div>
    </main>
@endsection
@push('js')
     <script>
        class FeedStack {
            constructor() {
                this.stack = document.getElementById('card-stack');
                this.cards = Array.from(this.stack.querySelectorAll('.snippet-card'));
                this.sessionInteractions = []; 
                this.init();
            }

            init() {
                this.renderStack();
                this.attachButtons();
            }

            renderStack() {
                if(this.cards.length === 0) {
                    document.getElementById('empty-state').classList.remove('hidden');
                    return;
                }

                this.cards.forEach((card, index) => {
                    card.style.zIndex = this.cards.length - index;
                    card.style.transform = `scale(${1 - index * 0.04}) translateY(${index * 12}px)`;
                    card.style.opacity = index > 2 ? 0 : 1;
                    
                    this.removeDrag(card);
                    if(index === 0) {
                        this.initDrag(card);
                    }
                });
            }

            removeDrag(card) {
                card.onmousedown = null;
                card.ontouchstart = null;
            }

            initDrag(card) {
                let isDragging = false;
                let startX = 0;
                let currentX = 0;

                const onStart = (e) => {
                    isDragging = true;
                    startX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
                    card.style.transition = 'none'; 
                };

                const onMove = (e) => {
                    if (!isDragging) return;
                    e.preventDefault();
                    
                    const clientX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
                    currentX = clientX - startX;
                    const rotate = currentX * 0.05;

                    card.style.transform = `translateX(${currentX}px) rotate(${rotate}deg)`;

                    const likeBadge = card.querySelector('.like-badge');
                    const passBadge = card.querySelector('.pass-badge');
                    
                    if (currentX > 0) {
                        likeBadge.style.opacity = Math.min(currentX / 100, 1);
                        passBadge.style.opacity = 0;
                    } else {
                        passBadge.style.opacity = Math.min(Math.abs(currentX) / 100, 1);
                        likeBadge.style.opacity = 0;
                    }
                };

                const onEnd = () => {
                    isDragging = false;
                    const threshold = 100;

                    if (currentX > threshold) {
                        this.dismiss(card, 'right');
                    } else if (currentX < -threshold) {
                        this.dismiss(card, 'left');
                    } else {
                        card.style.transition = 'transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1)';
                        card.style.transform = 'scale(1) translateY(0) rotate(0)';
                        card.querySelector('.like-badge').style.opacity = 0;
                        card.querySelector('.pass-badge').style.opacity = 0;
                    }
                    currentX = 0; 
                };

                card.addEventListener('mousedown', onStart);
                document.addEventListener('mousemove', onMove);
                document.addEventListener('mouseup', onEnd);
                
                card.addEventListener('touchstart', onStart);
                card.addEventListener('touchmove', onMove, { passive: false });
                card.addEventListener('touchend', onEnd);
            }

            dismiss(card, direction) {
                const cardId = card.dataset.id;
                const action = direction === 'right' ? 'like' : 'pass';
                
                this.sessionInteractions.push({ id: cardId, action: action });

                const moveX = direction === 'right' ? window.innerWidth : -window.innerWidth;
                card.style.transition = 'transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1)';
                card.style.transform = `translateX(${moveX}px) rotate(${direction === 'right' ? 15 : -15}deg)`;
                
                setTimeout(() => {
                    card.remove();
                    this.cards.shift();
                    this.renderStack(); 
                }, 300);
            }

            attachButtons() {
                document.getElementById('btn-save').onclick = () => {
                    const card = this.cards[0];
                    if(card) this.dismiss(card, 'right');
                };
                
                document.getElementById('btn-pass').onclick = () => {
                    const card = this.cards[0];
                    if(card) this.dismiss(card, 'left');
                };

                document.getElementById('finish-session-btn').onclick = () => {
                    this.completeSession();
                };
            }

            completeSession() {
                const urlParams = new URLSearchParams();
                
                this.sessionInteractions.forEach(interaction => {
                    urlParams.append(`swipes[${interaction.id}]`, interaction.action);
                });

                const endpointUrl = `/api/your-endpoint-here?${urlParams.toString()}`;

                fetch(endpointUrl, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if(response.ok) {
                        window.location.reload();
                    } else {
                        console.error('Session update failed');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            new FeedStack();
        });
    </script>
@endpush
@push('css')
    <style>
        
        /* The Snippet Card - High End Finish */
        .snippet-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 
                0 30px 60px -15px rgba(0,0,0,0.08), 
                0 0 0 1px rgba(255,255,255,0.5) inset;
            will-change: transform, opacity;
            transition: transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
            cursor: grab;
            user-select: none;
        }
        .snippet-card:active { cursor: grabbing; }

        /* Typography */
        .prose { font-family: 'Merriweather', serif; color: #475569; } /* Softer slate for body */
        
        /* Hide Scrollbar */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Animations */
        .like-badge, .pass-badge { pointer-events: none; transition: opacity 0.1s; }
    </style>
@endpush