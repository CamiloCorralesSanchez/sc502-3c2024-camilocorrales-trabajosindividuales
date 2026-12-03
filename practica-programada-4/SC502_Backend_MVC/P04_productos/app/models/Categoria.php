<?php
declare(strict_types=1);
final class Categoria {
    private PDO $pdo;
    public function __construct(array $config) {
        $this->pdo = new PDO($config['dsn'], $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    public function listar(): array {
        return $this->pdo->query('SELECT id, nombre, descripcion FROM categorias ORDER BY id')->fetchAll();
    }
    public function buscar(int $id): ?array {
        $q = $this->pdo->prepare('SELECT id, nombre, descripcion FROM categorias WHERE id = ?');
        $q->execute([$id]); return $q->fetch() ?: null;
    }
    private function duplicate(PDOException $e): never {
        if (($e->errorInfo[1] ?? null) === 1062) throw new ApiError(409, 'El nombre ya existe');
        throw $e;
    }
    public function crear(array $data): array {
        try {
            $q = $this->pdo->prepare('INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)');
            $q->execute([$data['nombre'], $data['descripcion']]);
        } catch (PDOException $e) { $this->duplicate($e); }
        return ['id'=>(int)$this->pdo->lastInsertId()] + $data;
    }
    public function actualizar(int $id, array $data): ?array {
        if (!$this->buscar($id)) return null;
        try {
            $q = $this->pdo->prepare('UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?');
            $q->execute([$data['nombre'], $data['descripcion'], $id]);
        } catch (PDOException $e) { $this->duplicate($e); }
        return $this->buscar($id);
    }
    public function eliminar(int $id): bool {
        try {
            $q = $this->pdo->prepare('DELETE FROM categorias WHERE id = ?');
            $q->execute([$id]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) throw new ApiError(409, 'La categoria tiene productos asociados');
            throw $e;
        }
        return $q->rowCount() > 0;
    }
}
