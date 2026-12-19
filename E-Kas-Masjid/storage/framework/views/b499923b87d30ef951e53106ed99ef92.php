<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-md py-8">
  <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="mb-6 text-center">
      <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-violet-700">✉</div>
      <h1 class="text-xl font-bold text-slate-900 dark:text-white">Verifikasi OTP Administrator</h1>
      <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Kode 6 digit dikirim ke <?php echo e($email); ?>. OTP berlaku 5 menit.</p>
    </div>
    <?php if(session('status')): ?> <p class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700"><?php echo e(session('status')); ?></p> <?php endif; ?>
    <form method="POST" action="<?php echo e(route('admin.otp.verify')); ?>" class="space-y-4"><?php echo csrf_field(); ?>
      <label for="code" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Kode OTP</label>
      <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus class="w-full rounded-xl border border-slate-300 px-4 py-3 text-center font-mono text-2xl tracking-[.5em] dark:border-slate-700 dark:bg-slate-800 dark:text-white" placeholder="000000">
      <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <button class="w-full rounded-xl bg-violet-700 px-4 py-3 text-sm font-semibold text-white hover:bg-violet-800">Verifikasi dan Masuk</button>
    </form>
    <form method="POST" action="<?php echo e(route('admin.otp.resend')); ?>" class="mt-3"><?php echo csrf_field(); ?><button class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold dark:border-slate-700 dark:text-white">Kirim Ulang OTP</button></form>
    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-3"><?php echo csrf_field(); ?><button class="w-full px-4 py-2 text-sm text-slate-500">Batalkan dan keluar</button></form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', ['title' => 'Verifikasi OTP Administrator'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/auth/admin-email-otp.blade.php ENDPATH**/ ?>