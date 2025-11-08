<?php
include 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: index.php'); exit; }
$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM cars WHERE id=$id");
$car = $res->fetch_assoc();
if (!$car) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $model = $conn->real_escape_string($_POST['model']);
  $price = (float)$_POST['price'];
  $status = $conn->real_escape_string($_POST['status']);
  $stmt = $conn->prepare("UPDATE cars SET name=?, model=?, price=?, status=? WHERE id=?");
  $stmt->bind_param('sds si', $name, $model, $price, $status, $id);
  // to avoid bind type issues, we will execute using simple query below
  $stmt->close();
  $conn->query("UPDATE cars SET name='$name', model='$model', price=$price, status='$status' WHERE id=$id");
  header('Location: index.php'); exit;
}
?>
<!DOCTYPE html><html><head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Car</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container mt-5" style="max-width:600px;">
  <h3 class="text-warning mb-3">Edit Car</h3>
  <form method="POST" class="bg-white p-4 rounded shadow-sm">
    <input type="text" name="name" value="<?php echo htmlspecialchars($car['name']); ?>" class="form-control mb-2" required>
    <input type="text" name="model" value="<?php echo htmlspecialchars($car['model']); ?>" class="form-control mb-2" required>
    <input type="number" name="price" value="<?php echo (float)$car['price']; ?>" class="form-control mb-2" required>
    <select name="status" class="form-control mb-2">
      <option value="Available" <?php echo $car['status']=='Available'?'selected':''; ?>>Available</option>
      <option value="Booked" <?php echo $car['status']=='Booked'?'selected':''; ?>>Booked</option>
    </select>
    <div class="d-grid gap-2">
      <button class="btn btn-warning">Update Car</button>
      <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
  </form>
</div>
</body></html>
