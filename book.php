<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Validation
    if (strlen($phone) != 10) {
        echo "<script>alert('Invalid phone number'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO appointments 
            (customer_name, phone, service, appointment_date, appointment_time)
            VALUES 
            ('$name', '$phone', '$service', '$date', '$time')";

    // Check if slot already booked
    $check = "SELECT * FROM appointments WHERE appointment_date='$date' AND appointment_time='$time'";
    $result = mysqli_query($conn, $check);
    if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('❌ This slot is already booked! Please select another time.'); window.location='book.html';</script>";
    } else {

        $sql = "INSERT INTO appointments 
        (customer_name, phone, service, appointment_date, appointment_time)
                VALUES ('$name', '$phone', '$service', '$date', '$time')";

        if (mysqli_query($conn, $sql)) {

         header("Location: confirmation.php?name=$name&phone=$phone&service=$service&date=$date&time=$time");
          exit();
          }
        else {
            echo "Error: " . mysqli_error($conn);
        }
    }
?>



<?php
} else {
    echo "Error: " . mysqli_error($conn);
}

?>
