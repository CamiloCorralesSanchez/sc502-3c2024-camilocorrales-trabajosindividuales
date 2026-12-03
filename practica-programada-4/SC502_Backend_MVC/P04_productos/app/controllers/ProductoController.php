<?php
declare(strict_types=1);
final class ProductoController {
    public function __construct(private Producto $model) {}
    public function handle(string $method, ?int $id): never {
        if ($method === 'GET') {
            if ($id === null) JsonView::send(200, ['data'=>$this->model->listar()]);
            $row = $this->model->buscar($id);
            if (!$row) throw new ApiError(404, 'Producto no encontrado');
            JsonView::send(200, ['data'=>$row]);
        }
        if ($method === 'POST' && $id === null) {
            $row = $this->model->crear($this->validate(jsonBody()));
            JsonView::send(201, ['data'=>$row]);
        }
        if ($method === 'PUT' && $id !== null) {
            $row = $this->model->actualizar($id, $this->validate(jsonBody()));
            if (!$row) throw new ApiError(404, 'Producto no encontrado');
            JsonView::send(200, ['data'=>$row]);
        }
        if ($method === 'DELETE' && $id !== null) {
            if (!$this->model->eliminar($id)) throw new ApiError(404, 'Producto no encontrado');
            JsonView::send(204);
        }
        header('Allow: '.($id === null ? 'GET, POST, OPTIONS' : 'GET, PUT, DELETE, OPTIONS'));
        throw new ApiError(405, 'Metodo no permitido para este recurso');
    }
    private function validate(array $input): array {
        $name = is_string($input['nombre'] ?? null) ? trim($input['nombre']) : '';
        if (!preg_match('/^.{1,100}$/us', $name)) throw new ApiError(422, 'Nombre requerido (1-100 caracteres)');
        $price = trim((string)($input['precio'] ?? ''));
        if (!preg_match('/^[0-9]{1,10}(\.[0-9]{1,2})?$/D', $price)) {
            throw new ApiError(422, 'Precio invalido: numero no negativo con hasta 2 decimales');
        }
        $stock = filter_var($input['existencias'] ?? null, FILTER_VALIDATE_INT);
        if ($stock === false || $stock < 0) throw new ApiError(422, 'Existencias invalidas: entero no negativo');
        $cat = filter_var($input['categoria_id'] ?? null, FILTER_VALIDATE_INT);
        if ($cat === false || !$this->model->categoriaExiste($cat)) throw new ApiError(422, 'La categoria no existe');
        return ['nombre'=>$name, 'precio'=>$price, 'existencias'=>$stock, 'categoria_id'=>$cat];
    }
}
