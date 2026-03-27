<?php
if (!isset($_GET['name'])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Booking Confirmation</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
  <h1>House of Barber</h1>
</nav>

<section class="section">
  <h2>Appointment Confirmed ✅</h2>

  <div class="cards">
    <div class="card">
      <p><strong>Name:</strong> <?php echo $_GET['name']; ?></p>
      <p><strong>Phone:</strong> <?php echo $_GET['phone']; ?></p>
      <p><strong>Service:</strong> <?php echo $_GET['service']; ?></p>
      <p><strong>Date:</strong> <?php echo $_GET['date']; ?></p>
      <p><strong>Time:</strong> <?php echo $_GET['time']; ?></p>
    </div>
  </div>

  <br>
  <a href="index.html" class="btn">Back to Home</a>
  <button onclick="window.print()" class="btn">Download / Print</button>

</section>

<footer>© 2026 House of Barber</footer>

</body>
</html>