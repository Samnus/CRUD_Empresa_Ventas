<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$marcas = obtenerMarcas($pdo);

// Obtener producto
$stmt = $pdo->prepare("SELECT * FROM Productos WHERE idProducto = :id");
$stmt->execute([':id' => $id]);
$prod = $stmt->fetch();
if (!$prod) { header('Location: index.php'); exit; }

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto     = trim($_POST['producto'] ?? '');
    $idMarca      = (int)($_POST['idMarca'] ?? 0);
    $descripcion  = trim($_POST['Descripcion'] ?? '');
    $precio_costo = $_POST['precio_costo'] ?? '';
    $precio_venta = $_POST['precio_venta'] ?? '';
    $existencia   = (int)($_POST['existencia'] ?? 0);

    $errores = [];
    if ($producto === '') $errores[] = 'El nombre del producto es obligatorio.';
    if ($idMarca <= 0)    $errores[] = 'Seleccione una marca.';
    if ($precio_costo === '' || !is_numeric($precio_costo)) $errores[] = 'Precio costo inválido.';
    if ($precio_venta === '' || !is_numeric($precio_venta)) $errores[] = 'Precio venta inválido.';
    if ($existencia < 0) $errores[] = 'La existencia no puede ser negativa.';

    if (!$errores) {
        $stmt = $pdo->prepare("UPDATE Productos
                               SET producto=:producto, idMarca=:idMarca, Descripcion=:Descripcion,
                                   precio_costo=:precio_costo, precio_venta=:precio_venta, existencia=:existencia
                               WHERE idProducto=:id");
        $stmt->execute([
            ':producto' => $producto,
            ':idMarca' => $idMarca,
            ':Descripcion' => $descripcion,
            ':precio_costo' => $precio_costo,
            ':precio_venta' => $precio_venta,
            ':existencia' => $existencia,
            ':id' => $id
        ]);
        header('Location: index.php?ok=1');
        exit;
    } else {
        $mensaje = '<div class="alert">'.implode('<br>', array_map('htmlspecialchars', $errores)).'</div>';
    }
}

include 'header.php';
echo $mensaje;
?>
<h2>Editar Producto #<?php echo $prod['idProducto']; ?></h2>
<form method="post">
  <div class="row">
    <div>
      <label>Producto</label>
      <input name="producto" value="<?php echo htmlspecialchars($prod['producto']); ?>" required>
    </div>
    <div>
      <label>Marca</label>
      <select name="idMarca" required>
        <option value="">-- Seleccione --</option>
        <?php foreach ($marcas as $m): ?>
          <option value="<?php echo $m['idMarca']; ?>" <?php if ($m['idMarca']==$prod['idMarca']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($m['marca']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label>Precio Costo</label>
      <input name="precio_costo" type="number" step="0.01" min="0" value="<?php echo htmlspecialchars($prod['precio_costo']); ?>" required>
    </div>
    <div>
      <label>Precio Venta</label>
      <input name="precio_venta" type="number" step="0.01" min="0" value="<?php echo htmlspecialchars($prod['precio_venta']); ?>" required>
    </div>
    <div>
      <label>Existencia</label>
      <input name="existencia" type="number" step="1" min="0" value="<?php echo htmlspecialchars($prod['existencia']); ?>" required>
    </div>
    <div>
      <label>Descripción</label>
      <textarea name="Descripcion" rows="3"><?php echo htmlspecialchars($prod['Descripcion']); ?></textarea>
    </div>
  </div>
  <div class="actions">
    <button class="btn" type="submit">Actualizar</button>
    <a class="btn" href="index.php">Cancelar</a>
  </div>
</form>
<?php include 'footer.php'; ?>
