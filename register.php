<?php
require 'config.php';
$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(post('name'));
    $email = strtolower(trim(post('email')));
    $password = post('password');
    $confirm = post('confirm');

    if (!valid_token()) $errors['form'] = 'Your session expired. Submit the form again.';

    if ($name === '') $errors['name'] = 'Enter your full name.';
    elseif (!preg_match("/^[\p{L} .'-]{2,60}$/u", $name)) $errors['name'] = 'Use 2 to 60 letters, spaces, periods, hyphens or apostrophes.';

    if ($email === '') $errors['email'] = 'Enter your email.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $errors['email'] = 'Enter a valid email, like name@example.com.';

    if ($password === '') $errors['password'] = 'Create a password.';
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,72}$/', $password)) $errors['password'] = 'Use 8 to 72 characters with an uppercase letter, a lowercase letter and a number.';

    if ($confirm === '') $errors['confirm'] = 'Confirm your password.';
    elseif ($confirm !== $password) $errors['confirm'] = 'Passwords do not match.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['success'] = 'Account created. You can now log in.';
            header('Location: login.php');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $errors['email'] = 'This email is already registered.';
        }
    }
}

page_top('Create account');
?>
<h1>Create account</h1>
<?php if (isset($errors['form'])): ?><p class="alert bad"><?= e($errors['form']) ?></p><?php endif; ?>
<form method="post" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <?php
    field('name', 'Full name', 'text', $errors, $name);
    field('email', 'Email', 'email', $errors, $email);
    field('password', 'Password', 'password', $errors);
    field('confirm', 'Confirm password', 'password', $errors);
    ?>
    <label class="show"><input type="checkbox" id="toggle"> Show password</label>
    <button type="submit">Create account</button>
</form>
<p class="switch">Already have an account? <a href="login.php">Log in</a></p>
<?php page_bottom();
