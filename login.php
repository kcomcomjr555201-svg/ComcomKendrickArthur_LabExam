<?php
require 'config.php';
$errors = [];
$email = '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(post('email')));
    $password = post('password');

    if (!valid_token()) $errors['form'] = 'Your session expired. Submit the form again.';
    if ($email === '') $errors['email'] = 'Enter your email.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email, like name@example.com.';
    if ($password === '') $errors['password'] = 'Enter your password.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        }
        $errors['form'] = 'Incorrect email or password.';
    }
}

page_top('Log in');
?>
<h1>Log in</h1>
<?php if ($success): ?><p class="alert good"><?= e($success) ?></p><?php endif; ?>
<?php if (isset($errors['form'])): ?><p class="alert bad"><?= e($errors['form']) ?></p><?php endif; ?>
<form method="post" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <?php
    field('email', 'Email', 'email', $errors, $email);
    field('password', 'Password', 'password', $errors);
    ?>
    <label class="show"><input type="checkbox" id="toggle"> Show password</label>
    <button type="submit">Log in</button>
</form>
<p class="switch">New here? <a href="register.php">Create an account</a></p>
<?php page_bottom();
