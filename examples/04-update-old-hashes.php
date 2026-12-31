<?php

if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
    $db->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
       ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
}
