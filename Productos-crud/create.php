<?php
require 'config.php';

$marcas = obtenerMarcas($pdo);
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto     = trim($_POST['producto'] ?? '');
    $idMarca      = (int)($_POST['idMarca'] ?? 0);
    $descripcion  = trim($_POST['Descripcion'] ?? '');
    $precio_costo = $_POST['precio_costo'] ?? '';
    $precio_venta = $_POST['precio_venta'] ?? '';
    $existencia   = (int)($_POST['existencia'] ?? 0);

    // Validaciones simples
    $errores = [];
    if ($producto === '') $errores[] = 'El nombre del producto es obligatorio.';
    if ($idMarca <= 0)    $errores[] = 'Seleccione una marca.';
    if ($precio_costo === '' || !is_numeric($precio_costo)) $errores[] = 'Precio costo inválido.';
    if ($precio_venta === '' || !is_numeric($precio_venta)) $errores[] = 'Precio venta inválido.';
    if ($existencia < 0) $errores[] = 'La existencia no puede ser negativa.';

    if (!$errores) {
        $stmt = $pdo->prepare("INSERT INTO Productos (producto, idMarca, Descripcion, precio_costo, precio_venta, existencia)
                               VALUES (:producto, :idMarca, :Descripcion, :precio_costo, :precio_venta, :existencia)");
        $stmt->execute([
            ':producto' => $producto,
            ':idMarca' => $idMarca,
            ':Descripcion' => $descripcion,
            ':precio_costo' => $precio_costo,
            ':precio_venta' => $precio_venta,
            ':existencia' => $existencia,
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
<h2>Nuevo Producto</h2>
<form method="post">
  <div class="row">
    <div>
      <label>Producto</label>
      <input name="producto" required>
    </div>
    <div>
      <label>Marca</label>
      <select name="idMarca" required>
        <option value="">-- Seleccione --</option>
        <?php foreach ($marcas as $m): ?>
          <option value="<?php echo $m['idMarca']; ?>"><?php echo htmlspecialchars($m['marca']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label>Precio Costo</label>
      <input name="precio_costo" type="number" step="0.01" min="0" required>
    </div>
    <div>
      <label>Precio Venta</label>
      <input name="precio_venta" type="number" step="0.01" min="0" required>
    </div>
    <div>
      <label>Existencia</label>
      <input name="existencia" type="number" step="1" min="0" required>
    </div>
    <div>
      <label>Descripción</label>
      <textarea name="Descripcion" rows="3"></textarea>
    </div>
  </div>
  <div class="actions">
    <button class="btn" type="submit">Guardar</button>
    <a class="btn" href="index.php">Cancelar</a>
  </div>
</form>
<?php include 'footer.php'; ?>
