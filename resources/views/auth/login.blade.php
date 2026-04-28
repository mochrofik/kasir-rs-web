<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir | RS Sehat Sejahtera</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 font-sans text-slate-900">

    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-100">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
            <div class="bg-blue-600 p-8 text-center text-white">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full mb-4 shadow-inner">
                    <i class="fa-solid fa-hospital-user text-blue-600 text-3xl"></i>
                </div>
                <h1 class="text-2xl font-bold tracking-tight">RS DELTA SURYA</h1>
                <p class="text-blue-100 text-sm mt-1 italic">Sistem Kasir</p>
            </div>

            <div class="p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-slate-800">Selamat Datang Kembali</h2>
                    <p class="text-slate-500 text-sm">Silahkan masuk ke akun petugas Anda.</p>
                </div>

                <form action="{{ route('proses-login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username / ID Pegawai</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" id="username" name="username" required
                                class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" id="password" name="password" required
                                class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                placeholder="••••••••">
                        </div>
                    </div>


                    <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 transform active:scale-[0.98] shadow-lg shadow-blue-200">
                        Masuk ke Sistem
                    </button>
                </form>
            </div>

            <div class="bg-slate-50 p-6 border-t border-slate-100 text-center">
               
                <p class="text-[10px] text-slate-400 mt-1">Pastikan koneksi aman sebelum melakukan transaksi keuangan.</p>
            </div>
        </div>
    </div>

</body>
</html>