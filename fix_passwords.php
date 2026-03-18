<?php
// fix_passwords.php – TEMPORAL: actualizar hashes de contraseñas
// ELIMINAR después de usar: rm /opt/lampp/htdocs/libreria/fix_passwords.php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';

header('Content-Type: text/plain');

$db = Database::getConnection();

$updates = [
    ['email' => 'admin@libreria.com',    'password' => 'Admin1234!'],
    ['email' => 'juan@libreria.com',     'password' => 'cliente123'],
    ['email' => 'vendedor@libreria.com', 'password' => 'cliente123'],
];

foreach ($updates as $u) {
    $hash = password_hash($u['password'], PASSWORD_BCRYPT);
    $stmt = $db->prepare("UPDATE usuarios SET password_hash = ? WHERE email = ?");
    $ok   = $stmt->execute([$hash, $u['email']]);
    echo ($ok ? "✅ OK" : "❌ FAIL") . " – {$u['email']}\n";
}

echo "\nVerificacion:\n";
$rows = $db->query("SELECT email, rol, activo FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo "  {$r['email']} ({$r['rol']}) activo={$r['activo']}\n";
}

echo "\nHecho. Eliminar este archivo.\n";
