<?php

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
