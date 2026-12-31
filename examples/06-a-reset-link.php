<?php

$token = bin2hex(random_bytes(32));

$db->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)')
   ->execute([$userId, hash('sha256', $token), gmdate('Y-m-d H:i:s', time() + 3600)]);

$link = 'https://example.com/reset.php?token=' . $token;
