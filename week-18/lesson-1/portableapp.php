<?php
declare(strict_types=1);

// Portable OOP database and config wrapper for Windows and Linux environments
class portableApp {
    private array $config;
    private PDO $pdo;

    // Applies debug settings and initializes PDO using relative, portable config
    public function __construct(array $config) {
        $this->config = $config;
        $this->applyDebugFlag();
        $dsn = "mysql:host={$config['dbHost']};dbname={$config['dbName']};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $config['dbUser'], $config['dbPass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    // Hides browser errors when debug is false while logging to local app-error.log
    private function applyDebugFlag(): void {
        $isDebug = !empty($this->config['debug']);
        ini_set('display_errors', $isDebug ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', __DIR__ . '/app-error.log');
        error_reporting(E_ALL);
    }

    // Builds relative URLs cleanly without hardcoded hostnames
    public function url(string $path): string {
        return rtrim($this->config['baseUrl'], '/') . '/' . ltrim($path, '/');
    }

    // Single LEFT JOIN query returning all hardware entries and categories
    public function listJoinedEntries(): array {
        $sql = 'SELECT e.id, e.title, e.status, c.name AS category_name
                FROM w18_entries e
                LEFT JOIN w18_categories c ON c.id = e.category_id
                ORDER BY e.id ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function isDebug(): bool {
        return !empty($this->config['debug']);
    }

    public function activeDb(): string {
        return (string)$this->config['dbName'];
    }
}
