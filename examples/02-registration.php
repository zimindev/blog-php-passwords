<?php

$password = $_POST['password'] ?? '';

if (!is_string($password) || strlen($password) < 12) {
    $errors['password'] = 'At least 12 characters';
} elseif (strlen($password) > 72) {
    $errors['password'] = 'At most 72 bytes';
} else {
    $db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)')
       ->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
}
