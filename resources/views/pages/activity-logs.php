<?php
ob_start();
$success=flash('success'); $error=flash('error');
?>
<section class="space-y-6">
  <header><h1 class="text-2xl font-semibold">Activity Logs</h1><p class="mt-2 text-sm text-slate-600">Review administrative actions recorded by W3Admin.</p></header>
  <?php if($error): ?><p class="rounded-xl bg-red-50 p-3 text-sm text-red-700"><?=e($error)?></p><?php endif; ?>
  <form method="get" class="flex gap-3"><select name="action" class="rounded-xl border bg-white px-3 py-2"><option value="">All actions</option><?php foreach(['CREATE','UPDATE','DELETE','LOGIN','LOGOUT','ACCOUNT_UPDATE'] as $option): ?><option value="<?=$option?>" <?=($action??'')==$option?'selected':''?>><?=e(str_replace('_',' ',ucwords(strtolower($option))))?></option><?php endforeach;?></select><button class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white">Filter</button></form>
  <div class="overflow-x-auto rounded-2xl border border-white/80 bg-white/75 shadow-sm">
    <table class="w-full text-left text-sm"><thead class="border-b text-xs uppercase text-slate-400"><tr><th class="p-4">Date & time</th><th class="p-4">Admin</th><th class="p-4">Action</th><th class="p-4">Resource</th><th class="p-4">Description</th></tr></thead><tbody>
    <?php foreach($logs as $log): ?><tr class="border-b border-slate-100"><td class="p-4 text-slate-500"><?=e($log['createdAt'])?></td><td class="p-4 font-medium"><?=e($log['actorName'] ?: 'Unknown admin')?></td><td class="p-4"><?=e(str_replace('_',' ',$log['action']))?></td><td class="p-4"><?=e($log['entityType'])?><?= $log['entityId']!==null?' #'.e($log['entityId']):''?></td><td class="p-4"><?=e($log['description'])?></td></tr><?php endforeach;?>
    <?php if(!$logs): ?><tr><td colspan="5" class="p-8 text-center text-slate-500">No activity logs found.</td></tr><?php endif;?>
    </tbody></table>
  </div>
  <?php $basePath=rtrim(str_replace('/index.php','',$_SERVER['SCRIPT_NAME']??''),'/'); require __DIR__.'/../components/pagination.php'; ?>
</section>
<?php $content=ob_get_clean(); $title='Activity Logs - W3Admin'; require __DIR__.'/../layouts/app.php';
