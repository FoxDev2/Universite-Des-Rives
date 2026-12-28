<?php
try {
    $envFile = dirname(__DIR__) . '/.env';
    if (is_file($envFile)) {
        $environment = parse_ini_file($envFile, false, INI_SCANNER_RAW);
        if ($environment === false) {
            throw new RuntimeException('Le fichier .env est invalide.');
        }

        foreach ($environment as $key => $value) {
            if (getenv($key) === false) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }

    $host = getenv('DB_HOST');
    $port = getenv('DB_PORT') ?: '3306';
    $username = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    $database = getenv('DB_NAME');

    if ($host === false || $username === false || $password === false || $database === false) {
        throw new RuntimeException('Configuration de base de données incomplète.');
    }


    $caPath = '/etc/ssl/cert.pem';

    if (!is_readable($caPath)) {
        throw new RuntimeException('Certificat CA introuvable ou inaccessible.');
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        Pdo\Mysql::ATTR_SSL_CA => $caPath,
        Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT => true,
    ];

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        $options
    );

    // $pdo = new PDO(
    //     "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
    //     $username,
    //     $password
    // );
    // $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Throwable $e) {
    error_log($e->getMessage());
    die("Erreur de connexion à la base de données.");
}
