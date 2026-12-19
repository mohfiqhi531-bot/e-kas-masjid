@extends('layouts.public', ['title' => 'Kebijakan Privasi'])

@section('content')
<div class="mx-auto max-w-3xl space-y-6 py-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Kebijakan Privasi</h1>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            E-Kas Masjid mengelola data keuangan masjid untuk keperluan transparansi dan akuntabilitas.
        </p>

        <div class="mt-6 space-y-5 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
            <section>
                <h2 class="font-bold text-slate-900 dark:text-white">Data yang Kami Simpan</h2>
                <p class="mt-1">
                    Nama, email, nomor HP (opsional), role pengguna, serta catatan transaksi dan bukti transaksi
                    yang diunggah oleh bendahara atau administrator.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900 dark:text-white">Penggunaan Data</h2>
                <p class="mt-1">
                    Data digunakan untuk autentikasi, otorisasi, pencatatan kas, pelaporan keuangan,
                    dan audit aktivitas penting. Data tidak dijual atau dibagikan kepada pihak ketiga.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900 dark:text-white">Akses dan Pembatasan</h2>
                <p class="mt-1">
                    Data sensitif seperti email, nomor HP, dan bukti transaksi hanya dapat diakses oleh pengguna
                    yang berhak. Informasi publik dibatasi pada ringkasan dan transaksi yang telah disetujui
                    serta dipublikasikan.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900 dark:text-white">Keamanan</h2>
                <p class="mt-1">
                    Kata sandi disimpan dalam bentuk hash. Sesi memiliki batas waktu, percobaan login dibatasi,
                    dan aktivitas penting dicatat dalam audit trail.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900 dark:text-white">Hak Pengguna</h2>
                <p class="mt-1">
                    Anda dapat meminta pembaruan atau penghapusan data dengan menghubungi Administrator masjid.
                    Penghapusan data transaksi dapat dibatasi oleh kewajiban audit dan pencatatan keuangan.
                </p>
            </section>
        </div>

        <p class="mt-7 text-xs text-slate-500 dark:text-slate-400">
            Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}
        </p>
    </div>
</div>
@endsection
