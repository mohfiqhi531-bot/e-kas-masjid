<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Formulir Pencatatan Transaksi</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Transaksi baru akan berstatus Pending hingga disetujui oleh Administrator.</p>
        </div>
        <a href="<?php echo e(route('transactions.index')); ?>" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
            Kembali
        </a>
    </div>

    <form method="POST" action="<?php echo e(route('transactions.store')); ?>" enctype="multipart/form-data"
          class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-5">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Jenis Transaksi <span class="text-rose-500">*</span></label>
                <select name="type" id="tx-type" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="pemasukan" <?php if(old('type', 'pemasukan') === 'pemasukan'): echo 'selected'; endif; ?>>Pemasukan</option>
                    <option value="pengeluaran" <?php if(old('type') === 'pengeluaran'): echo 'selected'; endif; ?>>Pengeluaran</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                <select name="category_id" id="tx-category" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" data-type="<?php echo e($category->type); ?>" <?php if((string) old('category_id') === (string) $category->id): echo 'selected'; endif; ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Nominal (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" name="amount" value="<?php echo e(old('amount')); ?>" min="100" step="0.01" required placeholder="Contoh: 500000"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                <input type="date" name="transaction_date" value="<?php echo e(old('transaction_date', now()->toDateString())); ?>" max="<?php echo e(now()->toDateString()); ?>" required
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Keterangan / Uraian <span class="text-rose-500">*</span></label>
            <textarea name="description" rows="3" required minlength="5" placeholder="Tuliskan uraian transaksi secara jelas..."
                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none"><?php echo e(old('description')); ?></textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Bukti Transaksi (Opsional — JPG, PNG, PDF maks. 2 MB)</label>
            <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf"
                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 rounded-xl bg-slate-50 dark:bg-slate-800/50 p-4 border border-slate-200 dark:border-slate-800">
            <label class="inline-flex items-start gap-2.5 text-xs text-slate-700 dark:text-slate-300 cursor-pointer">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" <?php if(old('is_published', true)): echo 'checked'; endif; ?> class="mt-0.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                <span>
                    <strong class="block font-semibold text-slate-900 dark:text-white">Publikasikan ke Jamaah</strong>
                    Tampilkan di halaman transparansi publik setelah disetujui.
                </span>
            </label>

            <label class="inline-flex items-start gap-2.5 text-xs text-slate-700 dark:text-slate-300 cursor-pointer">
                <input type="hidden" name="is_proof_public" value="0">
                <input type="checkbox" name="is_proof_public" value="1" <?php if(old('is_proof_public', false)): echo 'checked'; endif; ?> class="mt-0.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                <span>
                    <strong class="block font-semibold text-slate-900 dark:text-white">Bukti Dapat Diakses Publik</strong>
                    Izinkan jamaah melihat/mengunduh lampiran bukti transaksi.
                </span>
            </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="<?php echo e(route('transactions.index')); ?>" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2.5 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                Batal
            </a>
            <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const typeSelect = document.getElementById('tx-type');
        const categorySelect = document.getElementById('tx-category');
        if (!typeSelect || !categorySelect) return;

        function filterCategories() {
            const selectedType = typeSelect.value;
            let currentValid = false;

            Array.from(categorySelect.options).forEach((opt) => {
                if (!opt.value) return;
                const matches = opt.dataset.type === selectedType;
                opt.hidden = !matches;
                opt.disabled = !matches;
                if (matches && opt.selected) currentValid = true;
            });

            if (!currentValid) {
                categorySelect.value = '';
            }
        }

        typeSelect.addEventListener('change', filterCategories);
        filterCategories();
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Catat Transaksi', 'pageTitle' => 'Catat Transaksi Baru'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/transactions/create.blade.php ENDPATH**/ ?>