<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/bootstrap.php';
$password = bin2hex(random_bytes(12));
putSetting('admin_hash', password_hash($password,PASSWORD_DEFAULT));
echo "Nova senha do painel: ".$password.PHP_EOL;

