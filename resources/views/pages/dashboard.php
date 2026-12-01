<?php
ob_start();
?>
<section class="space-y-7">
  <header>
    <p class="mb-3 inline-flex rounded-full border border-emerald-200 bg-white/70 px-3 py-1.5 text-xs font-semibold text-emerald-800">OVERVIEW</p>
    <h1 class="text-2xl font-semibold">Business Overview</h1>
    <p class="mt-2 text-sm text-slate-600">Monitor your products, customers, orders, and sales in one place.</p>
  </header>
  <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ([['Total Products',$summary['totalProducts'],'Products in catalog'],['Total Customers',$summary['totalCustomers'],'Registered customers'],['Total Orders',$summary['totalOrders'],'Orders recorded'],['Total Sales',number_format($summary['totalSales'],2),'Sales value']] as [$label,$value,$desc]): ?>
      <article class="rounded-2xl border border-white/80 bg-white/75 p-5 shadow-sm"><p class="text-sm text-slate-500"><?= e($label) ?></p><p class="mt-3 text-3xl font-bold text-slate-900"><?= e($value) ?></p><p class="mt-2 text-xs text-slate-400"><?= e($desc) ?></p></article>
    <?php endforeach; ?>
  </div>
  <div class="grid gap-5 xl:grid-cols-5">
    <section class="rounded-2xl border border-white/80 bg-white/75 p-6 shadow-sm xl:col-span-3">
      <h2 class="font-semibold">Sales Overview</h2><p class="mt-1 text-sm text-slate-500">Monthly sales performance.</p>
      <?php if (!$salesRows): ?><p class="mt-10 text-center text-sm text-slate-500">No sales data available.</p>
      <?php else: ?>
      <div class="mt-6">
        <svg id="salesChart" viewBox="0 0 700 260" class="h-64 w-full" role="img" aria-label="Monthly sales chart"></svg>
      </div>
      <script>
        const sales = <?= json_encode($salesRows, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const svg=document.getElementById('salesChart'), W=700,H=260,p=35;
        const max=Math.max(...sales.map(x=>Number(x.sales)||0),1);
        for(let i=0;i<5;i++){const y=p+i*(H-p*2)/4;const line=document.createElementNS('http://www.w3.org/2000/svg','line');line.setAttribute('x1',p);line.setAttribute('x2',W-p);line.setAttribute('y1',y);line.setAttribute('y2',y);line.setAttribute('stroke','#dceae2');svg.appendChild(line);}
        const pts=sales.map((x,i)=>{const xPos=p+i*(W-p*2)/Math.max(sales.length-1,1);const yPos=H-p-(Number(x.sales)/max)*(H-p*2);return [xPos,yPos];});
        const poly=document.createElementNS('http://www.w3.org/2000/svg','polyline');poly.setAttribute('points',pts.map(p=>p.join(',')).join(' '));poly.setAttribute('fill','none');poly.setAttribute('stroke','#059669');poly.setAttribute('stroke-width','3');svg.appendChild(poly);
        pts.forEach((pt,i)=>{const c=document.createElementNS('http://www.w3.org/2000/svg','circle');c.setAttribute('cx',pt[0]);c.setAttribute('cy',pt[1]);c.setAttribute('r','4');c.setAttribute('fill','#059669');svg.appendChild(c);const t=document.createElementNS('http://www.w3.org/2000/svg','text');t.setAttribute('x',pt[0]);t.setAttribute('y',H-8);t.setAttribute('text-anchor','middle');t.setAttribute('font-size','11');t.setAttribute('fill','#64748b');t.textContent=sales[i].period;svg.appendChild(t);});
      </script>
      <?php endif; ?>
    </section>
    <section class="rounded-2xl border border-white/80 bg-white/75 p-6 shadow-sm xl:col-span-2">
      <h2 class="font-semibold">Recent Orders</h2>
      <div class="mt-5 space-y-3">
        <?php if (!$recentOrders): ?><p class="text-sm text-slate-500">No recent orders.</p><?php endif; ?>
        <?php foreach ($recentOrders as $order): ?>
          <div class="flex items-center justify-between rounded-xl border border-slate-100 p-3"><div><p class="font-medium">Order #<?= e($order['id']) ?></p><p class="text-xs text-slate-500"><?= e($order['customerName'] ?: 'No customer') ?></p></div><strong class="text-sm"><?= e(number_format((float)$order['total'],2)) ?></strong></div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</section>
<?php
$content = ob_get_clean();
$title = 'Dashboard - W3Admin';
require __DIR__ . '/../layouts/app.php';
