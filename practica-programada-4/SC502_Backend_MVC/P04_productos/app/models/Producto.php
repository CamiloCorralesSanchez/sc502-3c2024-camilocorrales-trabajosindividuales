<?php
declare(strict_types=1);
final class Producto {
    private PDO $pdo;
    private string $select = 'SELECT p.id, p.nombre, p.precio, p.existencias, p.categoria_id, c.nombre AS categoria
                              FROM productos p JOIN categorias c ON c.id = p.categoria_id';
    public function __construct(array $config) {
        $this->pdo = new PDO($config['dsn'], $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    public function listar(): array {
        return $this->pdo->query($this->select.' ORDER BY p.id')->fetchAll();
    }
    public function buscar(int $id): ?array {
        $q = $this->pdo->prepare($this->select.' WHERE p.id = ?');
        $q->execute([$id]); return $q->fetch() ?: null;
    }
    public function categoriaExiste(int $id): bool {
        $q = $this->pdo->prepare('SELECT id FROM categorias WHERE id = ?');
        $q->execute([$id]); return (bool)$q->fetch();
    }
    public function crear(array $data): array {
        $q = $this->pdo->prepare('INSERT INTO productos (nombre, precio, existencias, categoria_id) VALUES (?, ?, ?, ?)');
        $q->execute([$data['nombre'], $data['precio'], $data['existencias'], $data['categoria_id']]);
        return $this->buscar((int)$this->pdo->lastInsertId());
    }
    public function actualizar(int $id, array $data): ?array {
        if (!$this->buscar($id)) return null;
        $q = $this->pdo->prepare('UPDATE productos SET nombre = ?, precio = ?, existencias = ?, categoria_id = ? WHERE id = ?');
        $q->execute([$data['nombre'], $data['precio'], $data['existencias'], $data['categoria_id'], $id]);
        return $this->buscar($id);
    }
    public function eliminar(int $id): bool {
        $q = $this->pdo->prepare('DELETE FROM productos WHERE id = ?');
        $q->execute([$id]); return $q->rowCount() > 0;
    }
}
