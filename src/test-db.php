<?php
echo "Hola mundo!";

$host = 'db';
$db   = 'app';
$user = 'user';
$pass = 'user';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    echo "<h1>Apache + PHP + MariaDB</h1>";
    echo "<p>Conexión a MariaDB correcta.</p>";

} catch (PDOException $e) {
    echo "<h1>Error de conexión</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
