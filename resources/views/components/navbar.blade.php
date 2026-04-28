<header class="bg-white shadow-sm p-4 flex justify-between items-center px-8">
    <div class="flex items-center">
        <button class="md:hidden text-slate-600 mr-4"><i class="fa-solid fa-bars text-xl"></i></button>
        <h2 class="text-lg font-semibold text-slate-700">RS Delta Surya</h2>
    </div>
    <div class="flex items-center space-x-4">

        {{-- User Dropdown --}}
        <div class="relative inline-block text-left" id="user-dropdown-wrapper">
            <button type="button" id="user-dropdown-button"
                class="inline-flex items-center justify-center rounded-xl bg-white p-1 hover:bg-slate-50 transition-all duration-200 border border-transparent hover:border-slate-200 shadow-sm">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Kasir') }}&background=2563eb&color=fff"
                    class="w-10 h-10 rounded-lg shadow-sm border border-white">
                <i class="fa-solid fa-chevron-down text-[10px] ml-2 mr-1 text-slate-400 group-hover:text-slate-600"></i>
            </button>

            <div id="user-dropdown-menu"
                class="hidden absolute right-0 mt-3 w-64 origin-top-right rounded-2xl bg-white shadow-2xl ring-1 ring-black/5 border border-slate-100 overflow-hidden z-50 transition-all duration-200">

                {{-- User Profile Header --}}
                <div class="px-5 py-4 bg-slate-50/80 border-b border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Informasi Akun</p>
                    <p class="text-sm font-black text-slate-800 truncate">{{ Auth::user()->name ?? 'Kasir RS' }}</p>
                    <p class="text-[11px] text-blue-600 font-bold truncate mt-0.5">
                        {{ Auth::user()->email ?? 'kasir@rsdeltasurya.com' }}</p>
                </div>

                <div class="p-2 bg-white">
                    {{-- Logout Action --}}
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                    <button type="button" onclick="confirmLogout()"
                        class="group flex w-full items-center gap-3 px-4 py-3 text-sm font-bold rounded-xl cursor-pointer hover:bg-rose-50 text-slate-600 hover:text-rose-600 transition-all duration-200">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 group-hover:bg-rose-100 text-slate-400 group-hover:text-rose-600 transition-colors">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </div>
                        <span>Keluar Aplikasi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Dropdown Toggle Logic
    const dropdownBtn = document.getElementById('user-dropdown-button');
    const dropdownMenu = document.getElementById('user-dropdown-menu');

    dropdownBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdownMenu.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!dropdownMenu.contains(e.target) && !dropdownBtn.contains(e.target)) {
            dropdownMenu.classList.add('hidden');
        }
    });

    function confirmLogout() {
        Swal.fire({
            title: 'Keluar Aplikasi?',
            text: "Apakah Anda yakin ingin mengakhiri sesi ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48', // rose-600
            cancelButtonColor: '#64748b', // slate-500
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'rounded-xl px-5 py-2.5 text-sm font-bold',
                cancelButton: 'rounded-xl px-5 py-2.5 text-sm font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        })
    }
</script>
