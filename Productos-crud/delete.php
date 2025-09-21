<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

// Opcional: verificar existencia
$stmt = $pdo->prepare("SELECT producto FROM Productos WHERE idProducto = :id");
$stmt->execute([':id' => $id]);
$prod = $stmt->fetch();

if (!$prod) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'si') {
        $del = $pdo->prepare("DELETE FROM Productos WHERE idProducto = :id");
        $del->execute([':id' => $id]);
        header('Location: index.php?ok=1');
        exit;
    } else {
        header('Location: index.php');
        exit;
    }
}

include 'header.php';
?>
<h2>Borrar Producto</h2>
<p>¿Seguro que quieres eliminar <strong><?php echo htmlspecialchars($prod['producto']); ?></strong> (ID <?php echo $id; ?>)?</p>
<form method="post">
  <div class="actions">
    <button class="btn" name="confirm" value="si" type="submit">Sí, borrar</button>
    <a class="btn" href="index.php">Cancelar</a>
  </div>
</form>
<?php include 'footer.php'; ?>
