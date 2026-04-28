<aside
    class="w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white hidden md:flex flex-col shadow-2xl relative overflow-hidden">
    <!-- Decorative element -->
    <div
        class="absolute top-0 left-0 w-full h-32 bg-white opacity-5 rounded-b-full transform -translate-y-16 scale-150 pointer-events-none">
    </div>

    <div class="p-6 text-center z-10 mt-2">
        <div
            class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-500 to-blue-300 shadow-lg mb-4 transform hover:scale-105 transition duration-300">
            <i class="fa-solid fa-hospital-user text-3xl text-white"></i>
        </div>
        <h1
            class="text-xl font-extrabold tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-white to-blue-200">
            DELTA SURYA</h1>
        <p class="text-blue-300 text-[10px] mt-1 uppercase tracking-widest font-semibold">Sistem Informasi</p>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto z-10 border-t border-blue-700/50">
        <p class="px-3 text-[10px] font-bold text-blue-400/80 uppercase tracking-wider mb-3 mt-2">Menu Utama</p>

        <a href="{{ route('dashboard') }}"
            class="group flex items-center space-x-3 p-3 rounded-xl transition-all duration-200 {{ Request::is('dashboard') ? 'bg-blue-600/40 border border-blue-500/30 text-white shadow-lg backdrop-blur-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
            <div
                class="flex items-center justify-center w-8 h-8 rounded-lg transition-colors {{ Request::is('dashboard') ? 'bg-blue-500 text-white shadow-sm' : 'bg-blue-800/50 group-hover:bg-blue-500 text-blue-300 group-hover:text-white' }}">
                <i class="fa-solid fa-gauge-high"></i>
            </div>
            <span class="font-medium text-sm">Dashboard</span>
        </a>

        @if (Auth::check() && Auth::user()->role == 'kasir')
            <a href="{{ route('billings.index') }}"
                class="group flex items-center space-x-3 p-3 rounded-xl transition-all duration-200 {{ Request::is('billings*') ? 'bg-blue-600/40 border border-blue-500/30 text-white shadow-lg backdrop-blur-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <div
                    class="flex items-center justify-center w-8 h-8 rounded-lg transition-colors {{ Request::is('billings*') ? 'bg-blue-500 text-white shadow-sm' : 'bg-blue-800/50 group-hover:bg-blue-500 text-blue-300 group-hover:text-white' }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <span class="font-medium text-sm">Transaksi</span>
            </a>
            <a href="{{ route('history-billings.index') }}"
                class="group flex items-center space-x-3 p-3 rounded-xl transition-all duration-200 {{ Request::is('history-billings*') ? 'bg-blue-600/40 border border-blue-500/30 text-white shadow-lg backdrop-blur-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <div
                    class="flex items-center justify-center w-8 h-8 rounded-lg transition-colors {{ Request::is('history-billings*') ? 'bg-blue-500 text-white shadow-sm' : 'bg-blue-800/50 group-hover:bg-blue-500 text-blue-300 group-hover:text-white' }}">
                    <i class="fa-solid fa-notes-medical"></i>
                </div>
                <span class="font-medium text-sm">Riwayat Transaksi</span>
            </a>
        @endif

        @if (Auth::check() && Auth::user()->role == 'marketing')
            <a href="{{ route('vouchers.index') }}"
                class="group flex items-center space-x-3 p-3 rounded-xl transition-all duration-200 {{ Request::is('vouchers*') ? 'bg-blue-600/40 border border-blue-500/30 text-white shadow-lg backdrop-blur-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <div
                    class="flex items-center justify-center w-8 h-8 rounded-lg transition-colors {{ Request::is('vouchers*') ? 'bg-blue-500 text-white shadow-sm' : 'bg-blue-800/50 group-hover:bg-blue-500 text-blue-300 group-hover:text-white' }}">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <span class="font-medium text-sm">Voucher</span>
            </a>
        @endif

        <a href="{{ route('logs.index') }}"
            class="group flex items-center space-x-3 p-3 rounded-xl transition-all duration-200 {{ Request::is('logs*') ? 'bg-blue-600/40 border border-blue-500/30 text-white shadow-lg backdrop-blur-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
            <div
                class="flex items-center justify-center w-8 h-8 rounded-lg transition-colors {{ Request::is('logs*') ? 'bg-blue-500 text-white shadow-sm' : 'bg-blue-800/50 group-hover:bg-blue-500 text-blue-300 group-hover:text-white' }}">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <span class="font-medium text-sm">Log Aktivitas</span>
        </a>
    </nav>

    <div class="p-4 border-t border-blue-700/50 z-10 bg-blue-900/30">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                class="group flex items-center w-full p-3 rounded-xl text-blue-100 hover:bg-red-500/90 hover:text-white transition-all shadow-sm">
                <div
                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-800/50 group-hover:bg-red-600 transition-colors mr-3">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </div>
                <span class="font-medium text-sm">Keluar</span>
            </button>
        </form>
    </div>
</aside>
