<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign in - W3Admin</title>
  <link rel="stylesheet" href="<?= e(rtrim(str_replace('/index.php','',$_SERVER['SCRIPT_NAME'] ?? ''),'/')) ?>/assets/css/app.css">
</head>
<body class="grid min-h-screen place-items-center bg-gradient-to-br from-emerald-50 via-slate-50 to-lime-50 px-4">
  <main class="w-full max-w-md rounded-3xl border border-white/80 bg-white/85 p-7 shadow-2xl backdrop-blur-xl sm:p-9">
    <div class="mb-7 flex items-center gap-3">
      <span class="grid size-12 place-items-center rounded-2xl bg-gradient-to-br from-emerald-500 to-green-700 text-xl font-bold text-white">W</span>
      <div><h1 class="font-bold">W3Admin</h1><p class="text-sm text-slate-500">Admin workspace</p></div>
    </div>
    <h2 class="text-2xl font-bold">Welcome back</h2>
    <p class="mt-2 text-sm text-slate-500">Sign in to manage your W3Admin workspace.</p>
    <?php if ($error): ?><p class="mt-5 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700"><?= e($error) ?></p><?php endif; ?>
    <?php if ($success = flash('success')): ?><p class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"><?= e($success) ?></p><?php endif; ?>
    <form method="post" action="<?= e(baseUrl('login')) ?>" class="mt-6 space-y-5">
      <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
      <label class="block text-sm font-medium text-slate-700">Email address
        <input name="email" type="email" required autocomplete="username" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
      </label>
      <label class="block text-sm font-medium text-slate-700">Password
        <input name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
      </label>
      <button class="w-full rounded-xl bg-gradient-to-r from-emerald-600 to-green-700 px-4 py-3 text-sm font-semibold text-white">Sign in</button>
    </form>
  </main>
</body>
</html>
