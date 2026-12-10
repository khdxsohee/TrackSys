<?php
require __DIR__ . '/../config.php';
requireAdmin();
checkCsrf();

$customers = $pdo->query('SELECT id, name, email, phone, address FROM customers ORDER BY name')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid      = (int)($_POST['customer_id'] ?? 0) ?: null;
    $sender   = trim($_POST['sender_name'] ?? '');
    $sphone   = trim($_POST['sender_phone'] ?? '');
    $saddress = trim($_POST['sender_address'] ?? '');
    $receiver = trim($_POST['receiver_name'] ?? '');
    $rphone   = trim($_POST['receiver_phone'] ?? '');
    $raddress = trim($_POST['receiver_address'] ?? '');
    $origin   = trim($_POST['origin_city'] ?? '');
    $dest     = trim($_POST['destination_city'] ?? '');
    $weight   = max(0.5, (float)($_POST['weight_kg'] ?? 0.5));
    $service  = in_array($_POST['service_type'] ?? '', ['standard','express','overnight']) ? $_POST['service_type'] : 'standard';
    $cost     = ($_POST['shipping_cost'] ?? '') !== '' ? (float)$_POST['shipping_cost'] : shippingCost($weight, $service);
    $notes    = trim($_POST['notes'] ?? '');

    if ($sender === '' || $receiver === '' || $raddress === '' || $origin === '' || $dest === '')
        $errors[] = 'Sender name, receiver name, receiver address and both cities are required.';

    if (!$errors) {
        $tn  = newTrackingNumber($pdo);
        $eta = date('Y-m-d', strtotime('+' . etaDays($service) . ' days'));
        $pdo->prepare('INSERT INTO shipments (tracking_number, customer_id, sender_name, sender_phone, sender_address,
            receiver_name, receiver_phone, receiver_address, origin_city, destination_city, weight_kg, service_type,
            shipping_cost, status, current_location, estimated_delivery, notes)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,"pending",?,?,?)')
            ->execute([$tn, $cid, $sender, $sphone, $saddress, $receiver, $rphone, $raddress, $origin, $dest,
                       $weight, $service, $cost, $origin, $eta, $notes]);
        addEvent($pdo, $pdo->lastInsertId(), 'pending', $origin, 'Shipment created and awaiting pickup');
        flash('Shipment created! Tracking number: ' . $tn);
        redirect('admin/shipment_view.php?id=' . $pdo->lastInsertId());
    }
}
layoutHeader('New Shipment', 'admin');
?>
<div class="row justify-content-center"><div class="col-lg-9">
<div class="card p-4">
  <h4 class="mb-3"><i class="bi bi-plus-circle"></i> Create New Shipment</h4>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrfField() ?>
    <div class="mb-3"><label class="form-label">Link to Customer (optional)</label>
      <select class="form-select" name="customer_id" id="customer">
        <option value="">- Walk-in / No account -</option>
        <?php foreach ($customers as $c): ?>
          <option value="<?= $c['id'] ?>" data-name="<?= e($c['name']) ?>" data-phone="<?= e($c['phone']) ?>" data-address="<?= e($c['address']) ?>"><?= e($c['name']) ?> (<?= e($c['email']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <h6 class="text-primary">Sender</h6>
    <div class="row">
      <div class="col-md-4 mb-3"><label class="form-label">Name *</label><input class="form-control" name="sender_name" id="sname" required></div>
      <div class="col-md-4 mb-3"><label class="form-label">Phone</label><input class="form-control" name="sender_phone" id="sphone"></div>
      <div class="col-md-4 mb-3"><label class="form-label">Address</label><input class="form-control" name="sender_address" id="saddress"></div>
    </div>
    <h6 class="text-primary">Receiver</h6>
    <div class="row">
      <div class="col-md-4 mb-3"><label class="form-label">Name *</label><input class="form-control" name="receiver_name" required></div>
      <div class="col-md-4 mb-3"><label class="form-label">Phone</label><input class="form-control" name="receiver_phone"></div>
      <div class="col-md-4 mb-3"><label class="form-label">Address *</label><input class="form-control" name="receiver_address" required></div>
    </div>
    <h6 class="text-primary">Shipment</h6>
    <div class="row">
      <div class="col-md-3 mb-3"><label class="form-label">Origin City *</label><input class="form-control" name="origin_city" required></div>
      <div class="col-md-3 mb-3"><label class="form-label">Destination City *</label><input class="form-control" name="destination_city" required></div>
      <div class="col-md-2 mb-3"><label class="form-label">Weight (kg)</label><input type="number" step="0.1" min="0.5" class="form-control" name="weight_kg" id="weight" value="1"></div>
      <div class="col-md-2 mb-3"><label class="form-label">Service</label>
        <select class="form-select" name="service_type" id="service"><option value="standard">Standard</option><option value="express">Express</option><option value="overnight">Overnight</option></select>
      </div>
      <div class="col-md-2 mb-3"><label class="form-label">Cost ($)</label><input type="number" step="0.01" class="form-control" name="shipping_cost" id="cost" placeholder="auto"></div>
    </div>
    <div class="mb-3"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2"></textarea></div>
    <button class="btn btn-primary w-100"><i class="bi bi-check2-circle"></i> Create Shipment</button>
  </form>
</div>
</div></div>
<script>
const cust=document.getElementById('customer');
cust.addEventListener('change',()=>{const o=cust.selectedOptions[0];
document.getElementById('sname').value=o.dataset.name||'';
document.getElementById('sphone').value=o.dataset.phone||'';
document.getElementById('saddress').value=o.dataset.address||'';});
function calc(){const r={standard:3,express:5.5,overnight:9}[document.getElementById('service').value];
const w=Math.max(0.5,parseFloat(document.getElementById('weight').value)||0.5);
document.getElementById('cost').value=(5+w*r).toFixed(2);}
document.getElementById('service').addEventListener('change',calc);
document.getElementById('weight').addEventListener('input',calc);calc();
</script>
<?php layoutFooter(); ?>