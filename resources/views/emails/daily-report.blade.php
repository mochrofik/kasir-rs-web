<x-mail::message>
    # Laporan Transaksi Harian

    Halo,

    Berikut terlampir laporan transaksi harian RS Delta Surya untuk periode **{{ now()->subDay()->format('d F Y') }}**
    (Kemarin).

    Laporan ini mencakup ringkasan seluruh data invoice yang telah diproses, lengkap dengan status pembayaran dan
    rincian kasir. Silakan unduh lampiran Excel di bawah ini untuk melihat detail lengkap transaksi.


    Terima kasih,<br>
    Sistem Kasir **{{ config('app.name') }}**
</x-mail::message>
