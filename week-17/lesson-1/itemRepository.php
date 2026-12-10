<?php
declare(strict_types=1);

// Handles database queries for the Obsidian Desk & Tech Studio catalog
class itemRepository {
    private PDO $pdo;

    // Opens a safe PDO connection using the provided config array
    public function __construct(array $config) {
        $dsn = "mysql:host={$config['dbHost']};dbname={$config['dbName']};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $config['dbUser'], $config['dbPass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    // Returns all items, or filters by category using a prepared statement
    public function listAll(string $category = 'All'): array {
        if ($category === 'All' || $category === '') {
            $stmt = $this->pdo->query('SELECT * FROM studio_items ORDER BY id ASC');
            return $stmt->fetchAll();
        }
        $stmt = $this->pdo->prepare('SELECT * FROM studio_items WHERE category = ? ORDER BY id ASC');
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }

    // Returns distinct hardware categories sorted alphabetically
    public function listCategories(): array {
        $stmt = $this->pdo->query('SELECT DISTINCT category FROM studio_items ORDER BY category ASC');
        return array_column($stmt->fetchAll(), 'category');
    }
}
