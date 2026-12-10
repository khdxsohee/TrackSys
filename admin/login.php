<?php
require __DIR__ . '/../config.php';
if (isAdmin()) redirect('admin/index.php');
checkCsrf();
$error = '';

// Auto-create default admin on first run (admin / admin123)
try {
    if ((int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() === 0) {
        $pdo->prepare('INSERT INTO admins (username, password, full_name) VALUES (?,?,?)')
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator']);
    }
} catch (PDOException $e) {
    die('Admin table missing. Please import admin_table.sql first.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
    $q->execute([trim($_POST['username'] ?? '')]);
    $a = $q->fetch();
    if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['admin_name'] = $a['full_name'] ?: $a['username'];
        flash('Welcome back, ' . $_SESSION['admin_name'] . '!');
        redirect('admin/index.php');
    }
    $error = 'Invalid username or password.';
}
layoutHeader('Admin Login');
?>
<div class="row justify-content-center"><div class="col-md-5">
<div class="card p-4">
  <h4 class="mb-3"><i class="bi bi-shield-lock"></i> Admin Login</h4>
  <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrfField() ?>
    <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
    <button class="btn btn-dark w-100">Login</button>
  </form>
  <div class="alert alert-info small mt-3 mb-0"><i class="bi bi-info-circle"></i> Default login: <strong>admin / admin123</strong> (change it after first login).</div>
</div>
</div></div>
<?php layoutFooter(); ?>