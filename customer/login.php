<?php
require __DIR__ . '/../config.php';
if (isCustomer()) redirect('customer/index.php');
checkCsrf();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $pdo->prepare('SELECT * FROM customers WHERE email = ?');
    $q->execute([trim($_POST['email'] ?? '')]);
    $c = $q->fetch();
    if ($c && password_verify($_POST['password'] ?? '', $c['password'])) {
        $_SESSION['customer_id'] = $c['id'];
        $_SESSION['customer_name'] = $c['name'];
        flash('Welcome back, ' . $c['name'] . '!');
        redirect('customer/index.php');
    }
    $error = 'Invalid email or password.';
}
layoutHeader('Customer Login');
?>
<div class="row justify-content-center"><div class="col-md-5">
<div class="card p-4">
  <h4 class="mb-3"><i class="bi bi-box-arrow-in-right"></i> Customer Login</h4>
  <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrfField() ?>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
    <button class="btn btn-primary w-100">Login</button>
  </form>
  <p class="text-center mt-3 mb-0 small">New here? <a href="<?= url('customer/register.php') ?>">Create an account</a></p>
</div>
</div></div>
<?php layoutFooter(); ?>