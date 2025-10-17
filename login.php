<?php
require_once __DIR__ . '/config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare("SELECT id,password FROM users WHERE username=?");
    $stmt->bind_param('s',$username);
    $stmt->execute();
    $user=$stmt->get_result()->fetch_assoc();
    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id']=$user['id'];
        header('Location:index.php'); exit;
    } else $errors[]='Invalid username or password.';
}
require_once __DIR__ . '/header.php';
?>
<h2>Login</h2>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Username</label>
    <input class="form-control" type="text" name="username">
  </div>
  <div class="mb-3"><label class="form-label">Password</label>
    <input class="form-control" type="password" name="password">
  </div>
  <button class="btn btn-primary" type="submit">Login</button>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>
