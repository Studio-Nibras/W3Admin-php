<?php
$base = rtrim(str_replace('/index.php', '', $_SERVER['SCRIPT_NAME'] ?? ''), '/');
if (str_ends_with($base, '/public')) $base = substr($base, 0, -7);
$css = $base . '/assets/css/app.css';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'W3Admin') ?></title>
  <link rel="stylesheet" href="<?= e($css) ?>">
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-slate-50 to-lime-50 text-slate-900">
  <div class="flex min-h-screen">
    <aside class="fixed inset-y-3 left-3 z-40 hidden w-64 flex-col rounded-3xl border border-white/80 bg-white/75 p-4 shadow-xl backdrop-blur-xl lg:flex">
      <a href="<?= e($base) ?>/dashboard" class="flex items-center gap-3 px-2 py-2">
        <span class="grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-emerald-500 to-green-700 text-lg font-bold text-white shadow-lg">W</span>
        <span><strong class="block">W3Admin</strong><small class="text-slate-500">Admin Workspace</small></span>
      </a>
      <?php $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH); ?>
      <nav class="mt-6 space-y-1.5">
        <?php foreach ([
          ['/dashboard','Dashboard'], ['/products','Products'], ['/customers','Customers'],
          ['/categories','Categories'], ['/suppliers','Suppliers'], ['/activity-logs','Activity Log']
        ] as [$href,$label]): ?>
          <?php $active = str_contains($path, $href); ?>
          <a href="<?= e($base . $href) ?>" class="flex rounded-xl px-3 py-3 text-sm font-medium <?= $active ? 'bg-gradient-to-r from-emerald-600 to-green-700 text-white shadow-md' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-800' ?>">
            <?= e($label) ?>
          </a>
        <?php endforeach; ?>
      </nav>
      <div class="mt-auto border-t border-slate-100 pt-4">
        <a href="<?= e($base) ?>/settings" class="block rounded-xl px-3 py-2.5 text-sm text-slate-700 hover:bg-emerald-50"><?= e($_SESSION['admin']['name'] ?? 'Administrator') ?></a>
        <form method="post" action="<?= e($base) ?>/logout">
          <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
          <button class="w-full rounded-xl px-3 py-2.5 text-left text-sm text-red-600 hover:bg-red-50">Sign out</button>
        </form>
      </div>
    </aside>
    <main class="w-full px-4 py-6 lg:ml-64 lg:px-8">
      <?= $content ?>
    </main>
  </div>
</body>
</html>
