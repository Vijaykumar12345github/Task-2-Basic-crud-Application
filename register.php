<?php
require_once __DIR__ . '/config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (strlen($username) < 3) $errors[] = 'Username ≥ 3 chars.';
    if (strlen($password) < 6) $errors[] = 'Password ≥ 6 chars.';
    if (!$errors) {
        $check = $mysqli->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param('s',$username);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) $errors[]='Username taken.';
        else {
            $hash=password_hash($password,PASSWORD_DEFAULT);
            $ins=$mysqli->prepare("INSERT INTO users(username,password) VALUES(?,?)");
            $ins->bind_param('ss',$username,$hash);
            if($ins->execute()){ $_SESSION['user_id']=$ins->insert_id; header('Location:index.php'); exit; }
            else $errors[]='DB error.';
        }
    }
}
require_once __DIR__ . '/header.php';
?>
<h2>Register</h2>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Username</label>
    <input class="form-control" type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>">
  </div>
  <div class="mb-3"><label class="form-label">Password</label>
    <input class="form-control" type="password" name="password">
  </div>
  <button class="btn btn-primary" type="submit">Register</button>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>
