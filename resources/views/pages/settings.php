<?php
ob_start();
$success=flash('success'); $error=flash('error');
?>
<section class="mx-auto max-w-4xl space-y-6">
  <header><h1 class="text-2xl font-semibold">Settings</h1><p class="mt-2 text-sm text-slate-600">Manage your administrator profile and account security.</p></header>
  <?php if($success): ?><p class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700"><?=e($success)?></p><?php endif; ?>
  <?php if($error): ?><p class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700"><?=e($error)?></p><?php endif; ?>
  <form method="post" action="<?=e(baseUrl('settings/profile'))?>" class="grid gap-4 rounded-2xl border border-white/80 bg-white/75 p-6 shadow-sm sm:grid-cols-2">
    <input type="hidden" name="_csrf" value="<?=e(csrfToken())?>">
    <label class="text-sm">Name<input name="name" required maxlength="100" value="<?=e($account['name'])?>" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
    <label class="text-sm">Email<input name="email" type="email" required maxlength="255" value="<?=e($account['email'])?>" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
    <div class="sm:col-span-2"><button class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">Save profile</button></div>
  </form>
  <form method="post" action="<?=e(baseUrl('settings/password'))?>" class="grid gap-4 rounded-2xl border border-white/80 bg-white/75 p-6 shadow-sm sm:grid-cols-3">
    <input type="hidden" name="_csrf" value="<?=e(csrfToken())?>">
    <label class="text-sm">Current password<input name="currentPassword" type="password" required class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
    <label class="text-sm">New password<input name="newPassword" type="password" required minlength="8" maxlength="72" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
    <label class="text-sm">Confirm password<input name="confirmPassword" type="password" required minlength="8" maxlength="72" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
    <div class="sm:col-span-3"><button class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white">Change password</button></div>
  </form>
</section>
<?php $content=ob_get_clean(); $title='Settings - W3Admin'; require __DIR__.'/../layouts/app.php';
