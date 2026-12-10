<?php
require __DIR__ . '/../config.php';
if (isCustomer()) redirect('customer/index.php');
checkCsrf();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (strlen($pass) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($pass !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $q = $pdo->prepare('SELECT id FROM customers WHERE email = ?');
        $q->execute([$email]);
        if ($q->fetch()) $errors[] = 'This email is already registered. Please login.';
    }
    if (!$errors) {
        $pdo->prepare('INSERT INTO customers (name, email, phone, password, address) VALUES (?,?,?,?,?)')
            ->execute([$name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT), $address]);
        $_SESSION['customer_id'] = $pdo->lastInsertId();
        $_SESSION['customer_name'] = $name;
        flash('Welcome to TrackSys, ' . $name . '!');
        redirect('customer/index.php');
    }
}
layoutHeader('Customer Register');
?>
<div class="row justify-content-center"><div class="col-md-6">
<div class="card p-4">
  <h4 class="mb-3"><i class="bi bi-person-plus"></i> Create Customer Account</h4>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrfField() ?>
    <div class="mb-3"><label class="form-label">Full Name *</label><input class="form-control" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Email *</label><input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($_POST['phone'] ?? '') ?>"></div>
    <div class="mb-3"><label class="form-label">Pickup Address</label><textarea class="form-control" name="address" rows="2"><?= e($_POST['address'] ?? '') ?></textarea></div>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Password *</label><input type="password" class="form-control" name="password" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Confirm Password *</label><input type="password" class="form-control" name="confirm" required></div>
    </div>
    <button class="btn btn-primary w-100">Register</button>
  </form>
  <p class="text-center mt-3 mb-0 small">Already have an account? <a href="<?= url('customer/login.php') ?>">Login</a></p>
</div>
</div></div>
<?php layoutFooter(); ?>