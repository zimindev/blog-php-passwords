# PHP Passwords: password_hash, Login and Reset Links 🔑

![PHP Passwords: password_hash, Login and Reset Links](cover.png)

> How to store passwords in PHP with password_hash, check them at login, slow down guessing and send a safe password reset link.

📖 Read on the blog: [blog.zimin.dev/php-password-hash-verify-login-example](https://blog.zimin.dev/php-password-hash-verify-login-example/)

▶️ Live demo: [zimindev.github.io/blog-php-passwords](https://zimindev.github.io/blog-php-passwords/)

Hi, friends! If a database leaks, MD5 passwords are read in minutes. PHP has two functions that solve the problem, and there is no reason to invent your own.

```php
<?php
$password = 'correct horse battery staple';

$first = password_hash($password, PASSWORD_DEFAULT);
$second = password_hash($password, PASSWORD_DEFAULT);

echo $first, "\n", $second, "\n\n";
echo 'The same hashes? ', $first === $second ? 'yes' : 'no', "\n";

foreach ([$password, 'qwerty'] as $try) {
    echo str_pad($try, 30), password_verify($try, $first) ? '✅' : '❌', "\n";
}
```

The hashes are different, although the password is the same: a random salt is added to each one. It is stored inside the hash, so you do not need a separate column.

## Why not md5 or sha256

They are fast. For a file checksum it is a plus, for a password it is a disaster: a video card tries billions of variants per second. `password_hash` is slow on purpose.

## Registration

```php
$password = $_POST['password'] ?? '';

if (!is_string($password) || strlen($password) < 12) {
    $errors['password'] = 'At least 12 characters';
} elseif (strlen($password) > 72) {
    $errors['password'] = 'At most 72 bytes';
} else {
    $db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)')
       ->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
}
```

The bcrypt algorithm looks only at the first 72 bytes, hence the upper limit. Make the column `VARCHAR(255)`: future algorithms can be longer. Do not trim a password and do not forbid spaces.

## Login

```php
$query = $db->prepare('SELECT id, password_hash FROM users WHERE email = ?');
$query->execute([$email]);
$user = $query->fetch();

// a hash of nothing, so that the time is the same for unknown emails
$hash = $user['password_hash'] ?? DUMMY_HASH;

if (!password_verify($password, $hash) || !$user) {
    exit('Wrong email or password');
}

session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
```

Create `DUMMY_HASH` once with `password_hash()` and put it into the settings. The message is the same for both cases: do not tell anyone which emails are registered.

## Update old hashes

```php
if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
    $db->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
       ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
}
```

Login is the only moment when you see the password itself, so do it right after a successful check.

## Slow down guessing

```php
$query = $db->prepare(
    'SELECT COUNT(*) FROM login_attempts
     WHERE ip = ? AND created_at > ?'
);
$query->execute([
    $_SERVER['REMOTE_ADDR'],
    gmdate('Y-m-d H:i:s', time() - 900),
]);

if ($query->fetchColumn() >= 10) {
    http_response_code(429);
    exit('Too many attempts. Try again in 15 minutes.');
}
```

## A reset link

```php
$token = bin2hex(random_bytes(32));

$db->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)')
   ->execute([$userId, hash('sha256', $token), gmdate('Y-m-d H:i:s', time() + 3600)]);

$link = 'https://example.com/reset.php?token=' . $token;
```

- The database holds only the hash of the token.
- The link works for an hour and only once.
- Never send the password itself by email.

A fast `sha256` is fine here: the token is random and long, it cannot be guessed.

Read more: [password_hash in the PHP manual](https://www.php.net/manual/en/function.password-hash.php).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs real PHP in the browser with [php-wasm](https://github.com/seanmorris/php-wasm). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-registration.php](examples/02-registration.php)
- [03-login.php](examples/03-login.php)
- [04-update-old-hashes.php](examples/04-update-old-hashes.php)
- [05-slow-down-guessing.php](examples/05-slow-down-guessing.php)
- [06-a-reset-link.php](examples/06-a-reset-link.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
