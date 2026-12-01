<?php
ob_start();
$singular = rtrim($resource, 's');
$titleName = ucfirst($resource);
$search = trim((string) ($_GET['search'] ?? ''));
$success = flash('success');
$error = flash('error');
?>
<section class="space-y-6">
  <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div><p class="mb-3 inline-flex rounded-full border border-emerald-200 bg-white/70 px-3 py-1.5 text-xs font-semibold text-emerald-800"><?=e(strtoupper($titleName))?></p><h1 class="text-2xl font-semibold"><?=e($titleName)?></h1></div>
  </header>
  <?php if($success): ?><p class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700"><?=e($success)?></p><?php endif;?>
  <?php if($error): ?><p class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700"><?=e($error)?></p><?php endif;?>
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="get" class="flex gap-2"><input name="search" value="<?=e($search)?>" placeholder="Search <?=e($resource)?>..." class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm sm:w-72"><button class="rounded-xl border bg-white px-4 py-2.5 text-sm">Search</button></form>
    <button type="button" onclick="openCreate()" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">Add <?=e($singular)?></button>
  </div>
  <div class="overflow-x-auto rounded-2xl border border-white/80 bg-white/75 shadow-sm">
    <table class="w-full text-left text-sm">
      <thead class="border-b text-xs uppercase text-slate-400"><tr>
        <th class="p-4">ID</th>
        <?php if($resource==='products'): ?><th class="p-4">Product</th><th class="p-4">Supplier</th><th class="p-4">Category</th><th class="p-4">Unit</th><th class="p-4">Price</th>
        <?php elseif($resource==='categories'): ?><th class="p-4">Category</th><th class="p-4">Description</th>
        <?php elseif($resource==='customers'): ?><th class="p-4">Customer</th><th class="p-4">Contact</th><th class="p-4">City</th><th class="p-4">Country</th>
        <?php else: ?><th class="p-4">Supplier</th><th class="p-4">Contact</th><th class="p-4">City</th><th class="p-4">Phone</th><?php endif;?>
        <th class="p-4 text-right">Actions</th>
      </tr></thead><tbody>
      <?php foreach($items as $item): ?>
        <tr class="border-b border-slate-100">
          <td class="p-4 text-slate-500">#<?=e($item['id'])?></td>
          <?php if($resource==='products'): ?>
            <td class="p-4 font-medium"><?=e($item['name'])?></td>
            <td class="p-4"><?=e($suppliers[array_search($item['supplierId'], array_column($suppliers,'id'), true)]['name'] ?? $item['supplierId'])?></td>
            <td class="p-4"><?=e($categories[array_search($item['categoryId'], array_column($categories,'id'), true)]['name'] ?? $item['categoryId'])?></td>
            <td class="p-4"><?=e($item['unit'])?></td><td class="p-4"><?=e(number_format((float)$item['price'],2))?></td>
          <?php elseif($resource==='categories'): ?><td class="p-4 font-medium"><?=e($item['name'])?></td><td class="p-4"><?=e($item['description'])?></td>
          <?php elseif($resource==='customers'): ?><td class="p-4 font-medium"><?=e($item['name'])?></td><td class="p-4"><?=e($item['contactName'])?></td><td class="p-4"><?=e($item['city'])?></td><td class="p-4"><?=e($item['country'])?></td>
          <?php else: ?><td class="p-4 font-medium"><?=e($item['name'])?></td><td class="p-4"><?=e($item['contactName'])?></td><td class="p-4"><?=e($item['city'])?></td><td class="p-4"><?=e($item['phone'])?></td><?php endif;?>
          <td class="p-4 text-right">
            <button type="button" class="rounded-lg px-2 py-1 text-emerald-700 hover:bg-emerald-50" onclick='openEdit(<?=json_encode($item, JSON_HEX_APOS | JSON_HEX_QUOT)?>)'>Edit</button>
            <form method="post" action="<?=e(baseUrl($resource.'/'.$item['id']))?>" class="inline" onsubmit="return confirm('Delete this <?=e($singular)?>?')">
              <input type="hidden" name="_csrf" value="<?=e(csrfToken())?>"><input type="hidden" name="_method" value="DELETE"><button class="rounded-lg px-2 py-1 text-red-600 hover:bg-red-50">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach;?>
      <?php if(!$items): ?><tr><td colspan="7" class="p-8 text-center text-slate-500">No <?=e($resource)?> found.</td></tr><?php endif;?>
      </tbody>
    </table>
  </div>
  <?php require __DIR__.'/../components/pagination.php'; ?>

  <div id="formModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/30 p-4 backdrop-blur-sm">
    <form id="resourceForm" method="post" action="<?=e(baseUrl($resource))?>" class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
      <input type="hidden" name="_csrf" value="<?=e(csrfToken())?>">
      <input id="methodField" type="hidden" name="_method" value="">
      <div class="flex items-center justify-between"><h2 id="modalTitle" class="text-lg font-semibold">Add <?=e($singular)?></h2><button type="button" onclick="closeModal()" class="text-slate-400">Close</button></div>
      <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <?php if($resource==='products'): ?>
          <label class="text-sm sm:col-span-2">Name<input name="name" required class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
          <label class="text-sm">Supplier<select name="supplierId" required class="mt-2 w-full rounded-xl border px-3 py-2.5"><option value="">Select supplier</option><?php foreach($suppliers as $s):?><option value="<?=e($s['id'])?>"><?=e($s['name'])?></option><?php endforeach;?></select></label>
          <label class="text-sm">Category<select name="categoryId" required class="mt-2 w-full rounded-xl border px-3 py-2.5"><option value="">Select category</option><?php foreach($categories as $c):?><option value="<?=e($c['id'])?>"><?=e($c['name'])?></option><?php endforeach;?></select></label>
          <label class="text-sm">Unit<input name="unit" required class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
          <label class="text-sm">Price<input name="price" type="number" min="0" step="0.01" required class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
        <?php elseif($resource==='categories'): ?>
          <label class="text-sm sm:col-span-2">Name<input name="name" required class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
          <label class="text-sm sm:col-span-2">Description<textarea name="description" rows="3" class="mt-2 w-full rounded-xl border px-3 py-2.5"></textarea></label>
        <?php else: ?>
          <label class="text-sm sm:col-span-2">Name<input name="name" required class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
          <?php if($resource==='customers'): ?>
            <label class="text-sm">Contact name<input name="contactName" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
            <label class="text-sm">Address<input name="address" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
            <label class="text-sm">City<input name="city" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label><label class="text-sm">Postal code<input name="postalCode" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
            <label class="text-sm sm:col-span-2">Country<input name="country" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
          <?php else: ?>
            <label class="text-sm">Contact name<input name="contactName" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label><label class="text-sm">Address<input name="address" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
            <label class="text-sm">City<input name="city" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label><label class="text-sm">Postal code<input name="postalCode" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
            <label class="text-sm">Country<input name="country" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label><label class="text-sm">Phone<input name="phone" class="mt-2 w-full rounded-xl border px-3 py-2.5"></label>
          <?php endif;?>
        <?php endif;?>
      </div>
      <div class="mt-6 flex justify-end gap-2"><button type="button" onclick="closeModal()" class="rounded-xl border px-4 py-2.5">Cancel</button><button class="rounded-xl bg-emerald-700 px-4 py-2.5 font-semibold text-white">Save</button></div>
    </form>
  </div>
</section>
<script>
const modal=document.getElementById('formModal'),form=document.getElementById('resourceForm'),methodField=document.getElementById('methodField'),title=document.getElementById('modalTitle');
function openCreate(){form.reset();methodField.value='';form.action="<?=e(baseUrl($resource))?>";title.textContent="Add <?=e($singular)?>";modal.classList.remove('hidden');modal.classList.add('flex');}
function openEdit(item){form.reset();methodField.value='PUT';form.action="<?=e(baseUrl($resource))?>/"+item.id;title.textContent="Edit <?=e($singular)?>";Object.entries(item).forEach(([key,value])=>{const field=form.elements.namedItem(key);if(field)field.value=value??'';});modal.classList.remove('hidden');modal.classList.add('flex');}
function closeModal(){modal.classList.add('hidden');modal.classList.remove('flex');}
</script>
<?php
$content=ob_get_clean();
$title=$titleName.' - W3Admin';
require __DIR__.'/../layouts/app.php';
