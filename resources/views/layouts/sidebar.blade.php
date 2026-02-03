<aside class="w-[280px] bg-white border-r-2 border-border flex flex-col">

    <!-- LOGO -->
    <div class="px-6 py-7 pb-5">
        <a href="{{ url('/dashboard') }}" class="font-medium text-xl tracking-logo text-[#1e1e1e]">
            CALCERA
        </a>
    </div>

    <!-- MENU -->
    <nav class="px-4 flex-1">

        <!-- MAIN -->
        <div class="mb-6">
            <p class="text-[11px] tracking-wider mb-2.5 text-[#1e1e1e] opacity-60">MAIN</p>
            <a href="{{ url('/dashboard') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/dashboard-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Dashboard" />
                <img src="{{ asset('assets/icons/sidebar/dashboard-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Dashboard" />
                <span class="menu-text">Dashboard</span>
            </a>
        </div>

        <!-- LEARNING ACTIVITY -->
        <div class="mb-6">
            <p class="text-[11px] tracking-wider mb-2.5 text-[#1e1e1e] opacity-60">LEARNING ACTIVITY</p>

            <a href="{{ url('/dashboard/mapel') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/mapel-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Mata Pelajaran" />
                <img src="{{ asset('assets/icons/sidebar/mapel-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Mata Pelajaran" />
                <span class="menu-text">Mata Pelajaran</span>
            </a>

            <a href="{{ url('/dashboard/tugas') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/tugas-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Tugas" />
                <img src="{{ asset('assets/icons/sidebar/tugas-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Tugas" />
                <span class="menu-text">Tugas</span>
            </a>

            <a href="{{ url('/dashboard/evaluasi') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/evaluasi-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Evaluasi" />
                <img src="{{ asset('assets/icons/sidebar/evaluasi-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Evaluasi" />
                <span class="menu-text">Evaluasi</span>
            </a>

            <a href="{{ url('/dashboard/progress') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/progress-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Progress" />
                <img src="{{ asset('assets/icons/sidebar/progress-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Progress" />
                <span class="menu-text">Progress</span>
            </a>

            <a href="{{ url('/dashboard/riwayat') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/riwayat-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Riwayat" />
                <img src="{{ asset('assets/icons/sidebar/riwayat-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Riwayat" />
                <span class="menu-text">Riwayat Belajar</span>
            </a>
        </div>

        <!-- TOOLS -->
        <div class="mb-6">
            <p class="text-[11px] tracking-wider mb-2.5 text-[#1e1e1e] opacity-60">TOOLS</p>

            <a href="{{ url('/dashboard/kalender') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/kalender-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Kalender" />
                <img src="{{ asset('assets/icons/sidebar/kalender-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Kalender" />
                <span class="menu-text">Kalender</span>
            </a>

            <a href="{{ url('/dashboard/setelan') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/setelan-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Setelan" />
                <img src="{{ asset('assets/icons/sidebar/setelan-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Setelan" />
                <span class="menu-text">Setelan</span>
            </a>

            <a href="{{ url('/dashboard/help') }}" class="menu-item flex items-center gap-3 h-11 px-3 rounded-xl text-base font-normal text-[rgba(30,30,30,0.5)] cursor-pointer transition-all duration-200 hover:bg-gray-50">
                <img src="{{ asset('assets/icons/sidebar/support-outline.svg') }}" class="icon outline w-[15px] h-auto opacity-50" alt="Support" />
                <img src="{{ asset('assets/icons/sidebar/support-fill.svg') }}" class="icon fill w-[15px] h-auto opacity-100 hidden" alt="Support" />
                <span class="menu-text">Help and support</span>
            </a>
        </div>

    </nav>

    <!-- USER PROFILE CARD -->
    <div class="m-4 w-[calc(100%-32px)] border border-border rounded-[18px] bg-white overflow-hidden">

        <!-- WELCOME PART -->
        <div class="p-4 border-b border-border">
            <p class="text-[15px] font-semibold text-[#1E1E1E] mb-1.5 leading-[1.4]">
                Selamat datang di Calcera! 👋
            </p>
            <p class="text-[13px] text-gray-500 leading-relaxed mb-4">
                Akun kamu sudah siap. Yuk mulai belajar Matematika dan PKN.
            </p>

            <div class="flex gap-3">
                <a href="{{ url('/dashboard/mapel') }}" class="h-[34px] px-4 text-[13px] rounded-full bg-primary text-white border-none cursor-pointer hover:bg-primary/90 transition-colors flex items-center justify-center">
                    Mulai Belajar
                </a>
                <a href="{{ url('/dashboard/help') }}" class="h-[34px] px-4 text-[13px] rounded-full bg-transparent border border-border cursor-pointer hover:bg-gray-50 transition-colors flex items-center justify-center">
                    Panduan
                </a>
            </div>
        </div>

        <!-- USER PART -->
        <div class="p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200">
                    @if(Auth::check() && Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name ?? 'User' }}" class="w-full h-full object-cover" />
                    @else
                        <img src="{{ asset('AKU1.jpeg') }}" alt="User" class="w-full h-full object-cover" />
                    @endif
                </div>

                <div class="flex-1">
                    <p class="text-sm font-semibold">{{ Auth::user()->name ?? 'Zulfiqar Ahnaf, S.Pd' }}</p>
                    <p class="text-xs text-gray-400">{{ Auth::user()->email ?? 'zulfiqar14@gmail.com' }}</p>
                </div>

                @if(Auth::check())
                    <form action="{{ route('logout') }}" method="POST" class="ml-auto">
                        @csrf
                        <button type="submit" class="text-lg cursor-pointer hover:opacity-70 transition-opacity" title="Logout">
                            ⤴
                        </button>
                    </form>
                @else
                    <div class="ml-auto text-lg cursor-pointer hover:opacity-70 transition-opacity" title="Settings">⤴</div>
                @endif
            </div>
        </div>

    </div>

</aside>