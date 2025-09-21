<?php
require 'config.php';

$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT p.idProducto, p.producto, p.Descripcion, p.precio_costo, p.precio_venta, p.existencia,
               m.marca
        FROM Productos p
        JOIN Marcas m ON p.idMarca = m.idMarca";

$params = [];
if ($busqueda !== '') {
    $sql .= " WHERE p.producto LIKE :q OR m.marca LIKE :q OR p.Descripcion LIKE :q";
    $params[':q'] = "%$busqueda%";
}
$sql .= " ORDER BY p.idProducto DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

include 'header.php';
?>
<form class="search" method="get" action="index.php">
    <input type="text" name="q" placeholder="Buscar por producto, marca o descripción..." value="<?php echo htmlspecialchars($busqueda); ?>">
    <button class="btn" type="submit">Buscar</button>
    <a class="btn" href="create.php">+ Nuevo</a>
</form>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Producto</th>
      <th>Marca</th>
      <th>Descripción</th>
      <th>Costo</th>
      <th>Venta</th>
      <th>Existencia</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php if (!$productos): ?>
      <tr><td colspan="8">Sin resultados.</td></tr>
    <?php else: foreach ($productos as $p): ?>
      <tr>
        <td><?php echo $p['idProducto']; ?></td>
        <td><?php echo htmlspecialchars($p['producto']); ?></td>
        <td><span class="badge"><?php echo htmlspecialchars($p['marca']); ?></span></td>
        <td><?php echo htmlspecialchars($p['Descripcion']); ?></td>
        <td><?php echo number_format($p['precio_costo'], 2); ?></td>
        <td><?php echo number_format($p['precio_venta'], 2); ?></td>
        <td><?php echo (int)$p['existencia']; ?></td>
        <td class="actions">
          <a href="edit.php?id=<?php echo $p['idProducto']; ?>">Editar</a>
          <a href="delete.php?id=<?php echo $p['idProducto']; ?>" onclick="return confirm('¿Borrar este producto?');">Borrar</a>
        </td>
      </tr>
    <?php endforeach; endif; ?>
  </tbody>
</table>
<?php include 'footer.php'; ?>
