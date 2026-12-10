<?php
declare(strict_types=1);

// Handles PDO search queries for Week 17b Lesson 1
class itemRepository {
    private PDO $pdo;

    // Initializes PDO connection with exception mode enabled
    public function __construct(array $config) {
        $dsn = "mysql:host={$config['dbHost']};dbname={$config['dbName']};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $config['dbUser'], $config['dbPass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    // Searches items safely using a parameterized LIKE query
    public function searchItems(string $query = ''): array {
        $cleanQuery = trim($query);
        if ($cleanQuery === '') {
            $stmt = $this->pdo->query('SELECT * FROM studio_items ORDER BY id ASC');
            return $stmt->fetchAll();
        }
        $pattern = '%' . $cleanQuery . '%';
        $stmt = $this->pdo->prepare(
            'SELECT * FROM studio_items WHERE title LIKE ? OR category LIKE ? OR item_code LIKE ? ORDER BY id ASC'
        );
        $stmt->execute([$pattern, $pattern, $pattern]);
        return $stmt->fetchAll();
    }
}
