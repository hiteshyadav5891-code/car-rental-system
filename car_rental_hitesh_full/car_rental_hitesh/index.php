<?php
include 'db.php';
if (!isset($_SESSION['user'])) {
  header('Location: login.php'); exit;
}
$user = $_SESSION['user'];
$cars = $conn->query("SELECT * FROM cars");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Car Rental Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-primary">Welcome, <?php echo htmlspecialchars($user['name']); ?></h4>
    <div>
      <?php if ($user['role'] === 'admin') { ?>
        <a href="add_car.php" class="btn btn-success btn-sm">+ Add Car</a>
        <a href="bookings.php" class="btn btn-warning btn-sm">All Bookings</a>
      <?php } else { ?>
        <a href="my_bookings.php" class="btn btn-info btn-sm">My Bookings</a>
      <?php } ?>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>

  <div class="row">
    <?php while ($car = $cars->fetch_assoc()) { ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex flex-column">
            <h5><?php echo htmlspecialchars($car['name']); ?></h5>
            <p class="mb-1">Model: <?php echo htmlspecialchars($car['model']); ?></p>
            <p class="mb-1">Price: ₹<?php echo number_format($car['price'],0); ?> / day</p>
            <p class="mb-2">Status: <span class="badge bg-<?php echo $car['status']=='Available'?'success':'danger'; ?>"><?php echo $car['status']; ?></span></p>

            <div class="mt-auto">
              <?php if ($user['role'] === 'admin') { ?>
                <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-warning w-100 mb-1">Edit</a>
                <a href="delete_car.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-danger w-100 mb-1" onclick="return confirm('Delete this car?')">Delete</a>
              <?php } ?>
              <?php if ($user['role'] === 'customer' && $car['status'] === 'Available') { ?>
                <a href="book_car.php?id=<?php echo $car['id']; ?>" class="btn btn-primary w-100">Book Now</a>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>
</body>
</html>
