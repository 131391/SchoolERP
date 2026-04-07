<div class="flex-1 flex flex-col gap-10 w-full px-8 lg:px-12 py-10">
    <!-- Contextual Header Card -->
    <div class="bg-surface-container-lowest rounded-[2rem] p-10 shadow-ambient flex flex-col gap-1 relative overflow-hidden border-b border-surface-tint/5">
        <div class="relative z-10">
            <div class="flex items-center gap-2 text-[10px] font-headline font-black uppercase tracking-[0.2em] text-outline/50 mb-3">
                <span class="text-tertiary">Admin</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Overview</span>
            </div>
            <h1 class="text-5xl font-black font-headline text-on-surface tracking-tighter leading-tight">Welcome back, Super Admin!</h1>
            <p class="text-on-surface-variant font-body text-base mt-2">Here's an overview of your institution's health and activity for today. Your focus on structural excellence drives success.</p>
        </div>
        <!-- Ornamental Blur -->
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Bento Grid - Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Stat Card: Students -->
        <div class="bg-surface-container-lowest p-8 rounded-[1.5rem] shadow-ambient hover:shadow-lg transition-all duration-500 group border-none">
            <div class="flex justify-between items-start mb-8">
                <div class="p-4 bg-primary-container rounded-2xl group-hover:bg-tertiary transition-all duration-500 shadow-sm group-hover:rotate-6">
                    <span class="material-symbols-outlined text-on-primary-container group-hover:text-white transition-colors text-2xl">group</span>
                </div>
                <span class="text-[10px] font-black text-outline/40 uppercase tracking-[0.25em]">Total Students</span>
            </div>
            <div class="flex items-end gap-3">
                <span class="text-5xl font-black font-headline text-on-surface leading-none tracking-tighter">{{ number_format($stats['students'] ?? 0) }}</span>
                <div class="flex items-center text-error/60 mb-1">
                    <span class="material-symbols-outlined text-sm">trending_flat</span>
                    <span class="text-[9px] font-black uppercase tracking-widest ml-1">Stable</span>
                </div>
            </div>
        </div>

        <!-- Stat Card: Teachers -->
        <div class="bg-surface-container-lowest p-8 rounded-[1.5rem] shadow-ambient hover:shadow-lg transition-all duration-500 group border-none">
            <div class="flex justify-between items-start mb-8">
                <div class="p-4 bg-tertiary-container/20 rounded-2xl group-hover:bg-tertiary transition-all duration-500 shadow-sm group-hover:-rotate-6">
                    <span class="material-symbols-outlined text-tertiary group-hover:text-white transition-colors text-2xl">person</span>
                </div>
                <span class="text-[10px] font-black text-outline/40 uppercase tracking-[0.25em]">Total Teachers</span>
            </div>
            <div class="flex items-end gap-3">
                <span class="text-5xl font-black font-headline text-on-surface leading-none tracking-tighter">{{ number_format($stats['teachers'] ?? 0) }}</span>
                <div class="flex items-center text-error/60 mb-1">
                    <span class="material-symbols-outlined text-sm">trending_flat</span>
                    <span class="text-[9px] font-black uppercase tracking-widest ml-1">Stable</span>
                </div>
            </div>
        </div>

        <!-- Stat Card: Users -->
        <div class="bg-surface-container-lowest p-8 rounded-[1.5rem] shadow-ambient hover:shadow-lg transition-all duration-500 group border-none">
            <div class="flex justify-between items-start mb-8">
                <div class="p-4 bg-tertiary/10 rounded-2xl group-hover:bg-tertiary transition-all duration-500 shadow-sm">
                    <span class="material-symbols-outlined text-tertiary group-hover:text-white transition-colors text-2xl">badge</span>
                </div>
                <span class="text-[10px] font-black text-outline/40 uppercase tracking-[0.25em]">Total Users</span>
            </div>
            <div class="flex items-end gap-3">
                <span class="text-5xl font-black font-headline text-on-surface leading-none tracking-tighter">{{ number_format($stats['users'] ?? 1) }}</span>
                <div class="flex items-center text-tertiary mb-1">
                    <span class="material-symbols-outlined text-sm">trending_up</span>
                    <span class="text-[9px] font-black uppercase tracking-widest ml-1">+100%</span>
                </div>
            </div>
        </div>

        <!-- Stat Card: Revenue -->
        <div class="bg-surface-container-lowest p-8 rounded-[1.5rem] shadow-ambient hover:shadow-lg transition-all duration-500 group border-none">
            <div class="flex justify-between items-start mb-8">
                <div class="p-4 bg-surface-container-high rounded-2xl group-hover:bg-slate-900 transition-all duration-500 shadow-sm">
                    <span class="material-symbols-outlined text-on-surface-variant/70 group-hover:text-white transition-colors text-2xl">payments</span>
                </div>
                <span class="text-[10px] font-black text-outline/40 uppercase tracking-[0.25em]">Monthly Revenue</span>
            </div>
            <div class="flex items-end gap-1">
                <span class="text-2xl font-bold font-headline text-on-surface-variant/40 leading-none pb-1">$</span>
                <span class="text-5xl font-black font-headline text-on-surface leading-none tracking-tighter">{{ number_format($stats['revenue_month'] ?? 0, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Asymmetric Secondary Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Main Performance Feed (2/3) -->
        <div class="lg:col-span-2 flex flex-col gap-8">
            <div class="flex items-center justify-between">
                <h2 class="text-3xl font-black font-headline text-on-surface tracking-tight">Recent Performance</h2>
                <div class="flex p-1.5 bg-surface-container-low rounded-xl gap-1">
                    <button class="px-5 py-2 hover:bg-surface-container-highest rounded-lg text-[10px] font-black uppercase tracking-[0.15em] text-on-surface-variant transition-colors">Weekly</button>
                    <button class="px-5 py-2 bg-primary text-on-primary rounded-lg text-[10px] font-black uppercase tracking-[0.15em] shadow-sm">Monthly</button>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-[2.5rem] p-12 min-h-[480px] relative overflow-hidden shadow-ambient border-none group">
                <div class="absolute inset-0 flex items-center justify-center bg-surface/30 backdrop-blur-sm z-10 transition-all group-hover:backdrop-blur-none">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-surface-container-low rounded-2xl flex items-center justify-center  mb-6 shadow-sm">
                            <span class="material-symbols-outlined text-outline/20 text-4xl">monitoring</span>
                        </div>
                        <p class="text-on-surface-variant font-bold text-lg tracking-tight">Analytical Protocol Pending</p>
                        <p class="text-outline/60 text-xs font-sans mt-1 mx-auto">Complete your first operational session to initiate the performance data stream.</p>
                    </div>
                </div>
                <!-- Ornamental Grid Background (Nods to Architectural design) -->
                <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#2c3437 1px, transparent 1px); background-size: 24px 24px;"></div>
                
                <!-- Bottom Decoration (Dynamic Path Mock) -->
                <div class="absolute bottom-0 left-0 right-0 h-40 opacity-10 pointer-events-none">
                    <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100">
                        <path d="M0 100 Q 25 80, 50 90 T 100 70 L 100 100 L 0 100 Z" fill="url(#curatorGrad)"></path>
                        <defs>
                            <linearGradient id="curatorGrad" x1="0%" x2="0%" y1="0%" y2="100%">
                                <stop offset="0%" style="stop-color: #005bc4; stop-opacity: 1" />
                                <stop offset="100%" style="stop-color: #005bc4; stop-opacity: 0" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Sidebar Rail (1/3) -->
        <div class="flex flex-col gap-10">
            <h2 class="text-3xl font-black font-headline text-on-surface tracking-tight">Institutional Events</h2>
            
            <div class="space-y-6">
                <!-- Event Card: Critical -->
                <div class="bg-surface-container-lowest p-8 rounded-[1.5rem] shadow-ambient border-l-8 border-tertiary group hover:-translate-y-1 transition-all">
                    <div class="flex justify-between mb-4">
                        <span class="text-[10px] font-black uppercase text-tertiary tracking-[0.2em]">Academic Council</span>
                        <span class="text-[10px] font-sans font-bold text-outline/40 uppercase">Tomorrow, 10:00 AM</span>
                    </div>
                    <h3 class="text-xl font-bold font-headline text-on-surface mb-2 leading-tight">Quarterly Review Protocol</h3>
                    <p class="text-xs text-on-surface-variant font-body leading-relaxed mb-6">Discussing department performance and structural session scheduling for the next temporal shell.</p>
                    <div class="flex -space-x-3 items-center group-hover:space-x-1 transition-all duration-500">
                        <img alt="User" class="w-8 h-8 rounded-full ring-4 ring-surface" src="https://ui-avatars.com/api/?name=Admin+A&background=f0f4f7">
                        <img alt="User" class="w-8 h-8 rounded-full ring-4 ring-surface" src="https://ui-avatars.com/api/?name=User+B&background=dce4e8">
                        <div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center ring-4 ring-surface text-[10px] font-black text-on-surface-variant">+2</div>
                    </div>
                </div>

                <!-- Event Card: System -->
                <div class="bg-surface-container-lowest p-8 rounded-[1.5rem] shadow-ambient border-l-8 border-outline-variant/30 group hover:-translate-y-1 transition-all">
                    <div class="flex justify-between mb-4">
                        <span class="text-[10px] font-black uppercase text-outline-variant tracking-[0.2em]">Maintenance</span>
                        <span class="text-[10px] font-sans font-bold text-outline/40 uppercase">Sat, 22:00 PM</span>
                    </div>
                    <h3 class="text-xl font-bold font-headline text-on-surface mb-2 leading-tight">Architecture Optimization</h3>
                    <p class="text-xs text-on-surface-variant font-body leading-relaxed">Scheduled system wide synchronization and performance tier cleanup.</p>
                </div>
            </div>

            <!-- Support CTA -->
            <div class="bg-slate-900 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl group active:scale-[0.98] transition-all cursor-pointer">
                <div class="relative z-10">
                    <h3 class="text-2xl font-black font-headline mb-3 tracking-tight">Need assistance?</h3>
                    <p class="text-xs text-slate-400 font-sans leading-relaxed mb-8 max-w-[200px]">Check our curator documentation or engage the development protocol.</p>
                    <button class="w-full py-4 bg-tertiary text-on-primary rounded-2xl text-[10px] font-black uppercase tracking-[0.25em] hover:bg-blue-600 transition-all shadow-lg active:translate-y-0.5">Contact Support</button>
                </div>
                <!-- Ornamental Particles -->
                <div class="absolute -bottom-10 -right-10 w-48 h-48 bg-tertiary/20 rounded-full blur-3xl group-hover:scale-110 transition-transform"></div>
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-primary/20 rounded-full blur-3xl group-hover:scale-110 transition-transform"></div>
            </div>
        </div>
    </div>
</div>
