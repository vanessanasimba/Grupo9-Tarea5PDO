<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/ProductoServicio.php';

// CSRF
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
function csrf_ok(?string $t): bool { return isset($t) && hash_equals($_SESSION['csrf'], $t); }
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function money(float $n): string { return number_format($n, 2, '.', ','); }

$svc = new ProductoService();
$action = $_POST['action'] ?? $_GET['action'] ?? null;
$message = $error = null;
$edit = null;

try {
    // Crear
    if ($action === 'create' && csrf_ok($_POST['csrf'] ?? null)) {
        $p = new Producto(
            null,
            (string)($_POST['nombre'] ?? ''),
            ($_POST['descripcion'] ?? null) !== '' ? (string)$_POST['descripcion'] : null,
            (float)($_POST['precio'] ?? 0)
        );
        $id = $svc->crear($p);
        $message = "Producto creado (#$id).";
    }

    // Update
    if ($action === 'update' && csrf_ok($_POST['csrf'] ?? null)) {
        $id = (int)($_POST['id'] ?? 0);
        $p = new Producto(
            $id,
            (string)($_POST['nombre'] ?? ''),
            ($_POST['descripcion'] ?? null) !== '' ? (string)$_POST['descripcion'] : null,
            (float)($_POST['precio'] ?? 0)
        );
        $svc->actualizar($id, $p);
        $message = "Producto actualizado (#$id).";
    }

    // Delete
    if ($action === 'delete' && csrf_ok($_POST['csrf'] ?? null)) {
        $id = (int)($_POST['id'] ?? 0);
        $svc->eliminar($id);
        $message = "Producto eliminado (#$id).";
    }

    // Edit mode (GET)
    if ($action === 'edit' && isset($_GET['id'])) {
        $edit = $svc->obtenerPorId((int)$_GET['id']);
        if (!$edit) { throw new RuntimeException("No existe el producto solicitado."); }
    }

} catch (Throwable $ex) {
    $error = $ex->getMessage();
}

// Listado
$productos = $svc->listar();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>CRUD Productos — PHP 8 + PDO (PostgreSQL)</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h1 class="mb-4">Productos</h1>

  <?php if ($message): ?>
    <div class="alert alert-success"><?= e($message) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
  <?php endif; ?>

  <!-- Formulario Crear/Editar -->
  <div class="card mb-4">
    <div class="card-header"><?= $edit ? "Editar producto #".e((string)$edit->getId()) : "Crear producto" ?></div>
    <div class="card-body">
      <form method="post" class="row g-3">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <?php if ($edit): ?>
          <input type="hidden" name="id" value="<?= (int)$edit->getId() ?>">
        <?php endif; ?>

        <div class="col-md-6">
          <label class="form-label">Nombre</label>
          <input name="nombre" class="form-control" required
                 value="<?= e($edit ? $edit->getNombre() : '') ?>">
        </div>

        <div class="col-md-3">
          <label class="form-label">Precio</label>
          <input type="number" step="0.01" min="0" name="precio" class="form-control" required
                 value="<?= e($edit ? (string)$edit->getPrecio() : '0.00') ?>">
        </div>

        <div class="col-12">
          <label class="form-label">Descripción</label>
          <textarea name="descripcion" class="form-control" rows="2"><?= e($edit ? ($edit->getDescripcion() ?? '') : '') ?></textarea>
        </div>

        <div class="col-12">
          <?php if ($edit): ?>
            <button class="btn btn-primary" name="action" value="update">Guardar cambios</button>
            <a class="btn btn-secondary" href="index.php">Cancelar</a>
          <?php else: ?>
            <button class="btn btn-success" name="action" value="create">Crear</button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabla -->
  <div class="card">
    <div class="card-header">Listado</div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Precio</th>
              <th>Creado</th>
              <th style="width:190px;">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$productos): ?>
              <tr><td colspan="6" class="text-center py-4">Sin datos</td></tr>
            <?php else: foreach ($productos as $p): ?>
              <tr>
                <td><?= (int)$p->getId() ?></td>
                <td><?= e($p->getNombre()) ?></td>
                <td>$<?= money($p->getPrecio()) ?></td>
                <td>
                    <?php if ($p->getCreado()): ?>
                        <?= (new DateTime($p->getCreado()))->format('d/m/Y H:i') ?>
                    <?php endif; ?>
                </td>
                <td>
                  <a class="btn btn-sm btn-primary" href="?action=edit&id=<?= (int)$p->getId() ?>">Editar</a>
                  <form method="post" style="display:inline-block"
                        onsubmit="return confirm('¿Eliminar el producto #<?= (int)$p->getId() ?>?')">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="id" value="<?= (int)$p->getId() ?>">
                    <button class="btn btn-sm btn-danger" name="action" value="delete">Eliminar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>
