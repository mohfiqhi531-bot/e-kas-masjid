@extends(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Kategori Kas', 'pageTitle' => 'Manajemen Kategori Transaksi'])

@section('content')
<div class="space-y-6">
    <!-- Tambah Kategori -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('categories.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Nama Kategori *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Infaq Jumat"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Jenis *</label>
                <select name="type" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Deskripsi</label>
                <input type="text" name="description" value="{{ old('description') }}" placeholder="Keterangan singkat..."
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Kategori Pemasukan & Pengeluaran -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        @foreach(['Kategori Pemasukan' => $incomeCategories, 'Kategori Pengeluaran' => $expenseCategories] as $heading => $list)
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
                <div class="border-b border-slate-200 dark:border-slate-800 px-5 py-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $heading }} ({{ $list->count() }})</h3>
                </div>
                <div class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($list as $cat)
                        <div class="p-4 space-y-2">
                            <form method="POST" action="{{ route('categories.update', $cat) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $cat->name }}" required
                                       class="flex-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs font-semibold">
                                <input type="text" name="description" value="{{ $cat->description }}" placeholder="Deskripsi..."
                                       class="flex-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs">
                                <button type="submit" class="rounded-lg bg-slate-800 dark:bg-slate-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">
                                    Simpan
                                </button>
                            </form>
                            <div class="flex items-center justify-between text-xs">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-500 dark:bg-slate-800' }}">
                                    {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <form method="POST" action="{{ route('categories.toggle', $cat) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-semibold {{ $cat->is_active ? 'text-rose-600 hover:underline' : 'text-emerald-700 hover:underline' }}">
                                        {{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6"><x-empty-state title="Belum ada kategori" /></div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
