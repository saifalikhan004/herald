<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM appointments ORDER BY appointment_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<nav>
  <h1>Admin Panel</h1>
  <div>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<section class="section">
  <h2>All Bookings</h2>

  <table border="1" cellpadding="10" style="margin:auto; background:white;">
    <tr>
      <th>Name</th>
      <th>Phone</th>
      <th>Service</th>
      <th>Date</th>
      <th>Time</th>
      <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $row['customer_name']; ?></td>
      <td><?php echo $row['phone']; ?></td>
      <td><?php echo $row['service']; ?></td>
      <td><?php echo $row['appointment_date']; ?></td>
      <td><?php echo $row['appointment_time']; ?></td>
      <td>
        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn">Delete</a>
      </td>
    </tr>
    <?php } ?>

  </table>

</section>

</body>
</html>