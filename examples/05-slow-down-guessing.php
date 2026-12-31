<?php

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
