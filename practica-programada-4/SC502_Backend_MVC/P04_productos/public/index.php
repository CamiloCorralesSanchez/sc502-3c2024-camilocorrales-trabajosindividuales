<?php
declare(strict_types=1);
ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');
require __DIR__.'/../app/views/JsonView.php';
require __DIR__.'/../app/Http.php';
require __DIR__.'/../app/models/Categoria.php';
require __DIR__.'/../app/models/Producto.php';
require __DIR__.'/../app/controllers/CategoriaController.php';
require __DIR__.'/../app/controllers/ProductoController.php';
$config = require __DIR__.'/../config.php';
try {
    $method = $_SERVER['REQUEST_METHOD'];
    cors($config['origins'], ['GET','POST','PUT','DELETE','OPTIONS'], $config['cors']);
    $path = rtrim($_SERVER['PATH_INFO'] ?? '', '/');
    if ($path === '' && $method === 'GET') JsonView::send(200, ['servicio'=>'Categorias y Productos MVC','prototipo'=>4]);
    if (!preg_match('~^/(categorias|productos)(?:/([1-9][0-9]{0,9}))?$~D', $path, $m)) throw new ApiError(404, 'Ruta no encontrada');
    $id = isset($m[2]) ? (int)$m[2] : null;
    if ($m[1] === 'productos') (new ProductoController(new Producto($config)))->handle($method, $id);
    (new CategoriaController(new Categoria($config)))->handle($method, $id);
} catch (ApiError $e) {
    JsonView::send($e->status, ['error'=>$e->getMessage()]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    JsonView::send(500, ['error'=>'Error interno del servidor']);
}
