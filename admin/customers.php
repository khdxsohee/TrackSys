<?php
require __DIR__ . '/../config.php';
requireAdmin();
checkCsrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $pdo->prepare('DELETE FROM customers WHERE id = ?')->execute([(int)$_POST['id']]);
    flash('Customer deleted. Their shipments were kept (unlinked).', 'warning');
    redirect('admin/customers.php');
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT c.*,
        (SELECT COUNT(*) FROM shipments s WHERE s.customer_id = c.id) AS total_shipments,
        (SELECT COALESCE(SUM(shipping_cost),0) FROM shipments s WHERE s.customer_id = c.id AND s.status <> "cancelled") AS total_spent
        FROM customers c WHERE c.name LIKE ? OR c.email LIKE ? ORDER BY c.id DESC');
    $stmt->execute(["%$q%", "%$q%"]);
} else {
    $stmt = $pdo->query('SELECT c.*,
        (SELECT COUNT(*) FROM shipments s WHERE s.customer_id = c.id) AS total_shipments,
        (SELECT COALESCE(SUM(shipping_cost),0) FROM shipments s WHERE s.customer_id = c.id AND s.status <> "cancelled") AS total_spent
        FROM customers c ORDER BY c.id DESC');
}
$customers = $stmt->fetchAll();

layoutHeader('Customers', 'admin');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0"><i class="bi bi-people"></i> Customers (<?= count($customers) ?>)</h3>
  <form class="d-flex gap-2" method="get">
    <input class="form-control" name="q" placeholder="Search name or email..." value="<?= e($q) ?>">
    <button class="btn btn-dark"><i class="bi bi-search"></i></button>
  </form>
</div>
<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
  <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Shipments</th><th>Total Spent</th><th>Joined</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($customers as $c): ?>
    <tr>
      <td class="fw-bold"><?= e($c['name']) ?></td>
      <td><?= e($c['email']) ?></td>
      <td><?= e($c['phone'] ?: '-') ?></td>
      <td><?= (int)$c['total_shipments'] ?></td>
      <td>$<?= e(number_format($c['total_spent'], 2)) ?></td>
      <td class="small text-muted"><?= e(date('d M Y', strtotime($c['created_at']))) ?></td>
      <td>
        <form method="post" class="d-inline" onsubmit="return confirm('Delete this customer?');">
          <?= csrfField() ?>
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $c['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$customers): ?><tr><td colspan="7" class="text-center text-muted py-4">No customers found.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
</div>
<?php layoutFooter(); ?>