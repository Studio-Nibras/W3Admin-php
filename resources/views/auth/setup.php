<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Initial setup - W3Admin</title>
<link rel="stylesheet" href="<?= e(rtrim(str_replace('/index.php','',$_SERVER['SCRIPT_NAME'] ?? ''),'/')) ?>/assets/css/app.css"></head>
<body class="grid min-h-screen place-items-center bg-gradient-to-br from-emerald-50 to-lime-50 px-4">
<main class="w-full max-w-md rounded-3xl border border-white/80 bg-white p-8 shadow-2xl">
  <h1 class="text-2xl font-bold">Create initial administrator</h1>
  <p class="mt-2 text-sm text-slate-500">This setup is available only while the admins table is empty.</p>
  <?php if ($error = flash('error')): ?><p class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700"><?= e($error) ?></p><?php endif; ?>
  <form method="post" action="<?= e(baseUrl('setup')) ?>" class="mt-6 space-y-4">
    <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
    <input name="name" required maxlength="100" placeholder="Name" class="w-full rounded-xl border px-4 py-3">
    <input name="email" type="email" required maxlength="255" placeholder="Email" class="w-full rounded-xl border px-4 py-3">
    <input name="password" type="password" required minlength="8" maxlength="72" placeholder="Password (8+ characters)" class="w-full rounded-xl border px-4 py-3">
    <button class="w-full rounded-xl bg-emerald-700 px-4 py-3 font-semibold text-white">Create administrator</button>
  </form>
</main>
</body></html>
