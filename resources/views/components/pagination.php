<?php if (($pagination['totalPages'] ?? 0) > 1): ?>
<nav class="mt-4 flex justify-between text-sm">
  <?php $query=$_GET; $query['page']=max(1,$pagination['page']-1); ?><a class="<?= $pagination['page']<=1?'pointer-events-none opacity-40':'' ?> rounded-lg border bg-white px-3 py-2" href="?<?= e(http_build_query($query)) ?>">Previous</a>
  <span class="py-2 text-slate-500">Page <?=e($pagination['page'])?> of <?=e($pagination['totalPages'])?></span>
  <?php $query=$_GET; $query['page']=min($pagination['totalPages'],$pagination['page']+1); ?><a class="<?= $pagination['page']>=$pagination['totalPages']?'pointer-events-none opacity-40':'' ?> rounded-lg border bg-white px-3 py-2" href="?<?= e(http_build_query($query)) ?>">Next</a>
</nav>
<?php endif;?>
