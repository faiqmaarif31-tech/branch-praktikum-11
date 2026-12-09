<?php
declare(strict_types=1);

class Database
{
    protected mysqli $conn;

    public function __construct(?string $databaseName = null)
    {
        $config = require __DIR__ . '/../config.php';
        $dbName = $databaseName ?? $config['db_name'];
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($config['host'], $config['username'], $config['password'], $dbName);
        $this->conn->set_charset('utf8mb4');
    }

    public function getConnection(): mysqli { return $this->conn; }
    public function query(string $sql): mysqli_result|bool { return $this->conn->query($sql); }

    public function getAllUsers(): array
    {
        $result = $this->conn->query('SELECT id, nama, email FROM users ORDER BY id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser(string $nama, string $email): bool
    {
        $stmt = $this->conn->prepare('INSERT INTO users (nama, email) VALUES (?, ?)');
        $stmt->bind_param('ss', $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare('SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = 'user'; // Role publik selalu user; admin hanya diatur oleh pengelola database.
        $stmt = $this->conn->prepare('INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    private function identifier(string $name): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name)) throw new InvalidArgumentException('Nama tabel/kolom tidak valid.');
        return '`' . $name . '`';
    }

    public function fetchAll(string $table, string $orderBy = 'id'): array
    {
        $tableSql = $this->identifier($table); $orderSql = $this->identifier($orderBy);
        return $this->conn->query("SELECT * FROM {$tableSql} ORDER BY {$orderSql} DESC")->fetch_all(MYSQLI_ASSOC);
    }

    public function fetchOne(string $table, string $idColumn, int $id): ?array
    {
        $tableSql = $this->identifier($table); $idSql = $this->identifier($idColumn);
        $stmt = $this->conn->prepare("SELECT * FROM {$tableSql} WHERE {$idSql} = ? LIMIT 1");
        $stmt->bind_param('i', $id); $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc(); return $row ?: null;
    }

    public function insert(string $table, array $data): bool
    {
        if (!$data) return false;
        $tableSql = $this->identifier($table);
        $columns = array_map(fn($key) => $this->identifier((string)$key), array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->conn->prepare("INSERT INTO {$tableSql} (" . implode(', ', $columns) . ") VALUES ({$placeholders})");
        $values = array_values($data); $types = '';
        foreach ($values as $value) $types .= is_int($value) ? 'i' : (is_float($value) ? 'd' : 's');
        $bind = [$types]; foreach ($values as $key => &$value) $bind[] = &$value;
        call_user_func_array([$stmt, 'bind_param'], $bind); return $stmt->execute();
    }

    public function update(string $table, string $idColumn, int $id, array $data): bool
    {
        if (!$data) return false;
        $tableSql = $this->identifier($table); $idSql = $this->identifier($idColumn); $sets = [];
        foreach (array_keys($data) as $key) $sets[] = $this->identifier((string)$key) . ' = ?';
        $stmt = $this->conn->prepare("UPDATE {$tableSql} SET " . implode(', ', $sets) . " WHERE {$idSql} = ?");
        $values = array_values($data); $values[] = $id; $types = '';
        foreach ($values as $value) $types .= is_int($value) ? 'i' : (is_float($value) ? 'd' : 's');
        $bind = [$types]; foreach ($values as $key => &$value) $bind[] = &$value;
        call_user_func_array([$stmt, 'bind_param'], $bind); return $stmt->execute();
    }

    public function delete(string $table, string $idColumn, int $id): bool
    {
        $tableSql = $this->identifier($table); $idSql = $this->identifier($idColumn);
        $stmt = $this->conn->prepare("DELETE FROM {$tableSql} WHERE {$idSql} = ?");
        $stmt->bind_param('i', $id); return $stmt->execute();
    }

    public function close(): void { $this->conn->close(); }
}
