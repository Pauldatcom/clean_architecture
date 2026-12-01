<?php

declare(strict_types=1);

/**
 * Singleton : garantit une instance unique de connexion BD.
 *
 * Le constructeur et __clone / __wakeup sont privés pour empêcher
 * toute création multiple. L'accès se fait via DatabaseConnection::getInstance().
 */
final class DatabaseConnection
{
    private static ?DatabaseConnection $instance = null;
    private PDO $pdo;

    private function __construct(string $dsn, string $user, string $pass, array $options = [])
    {
        $defaultOptions = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $this->pdo = new PDO($dsn, $user, $pass, array_merge($defaultOptions, $options));
    }

    private function __clone(): void
    {
    }

    public function __wakeup(): void
    {
        throw new \Exception('Cannot unserialize a singleton.');
    }

    public static function getInstance(string $dsn, string $user, string $pass, array $options = []): self
    {
        if (self::$instance === null) {
            self::$instance = new self($dsn, $user, $pass, $options);
        }
        return self::$instance;
    }

    public function query(string $sql): PDOStatement
    {
        return $this->pdo->query($sql);
    }

    public function execute(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }
}

//  Exemple d'utilisation 
$db = DatabaseConnection::getInstance(
    'mysql:host=localhost;dbname=testdb;charset=utf8mb4',
    'root',
    ''
);

// Requête préparée (recommandée)
$users = $db->execute('SELECT * FROM users WHERE active = :active', [':active' => 1])->fetchAll();
print_r($users);

// Requête simple
$rows = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
echo "Total users: {$rows}\n";

// Vérifie que l'instance est unique
$db2 = DatabaseConnection::getInstance(
    'mysql:host=localhost;dbname=testdb;charset=utf8mb4',
    'root',
    ''
);
var_dump($db === $db2); // true — même instance