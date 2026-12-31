<?php
$password = 'correct horse battery staple';

$first = password_hash($password, PASSWORD_DEFAULT);
$second = password_hash($password, PASSWORD_DEFAULT);

echo $first, "\n", $second, "\n\n";
echo 'The same hashes? ', $first === $second ? 'yes' : 'no', "\n";

foreach ([$password, 'qwerty'] as $try) {
    echo str_pad($try, 30), password_verify($try, $first) ? '✅' : '❌', "\n";
}
