<?php

$host = "localhost"; 
$user = "root"; 
$password = ""; 
$database = "hospital_db";


$conn = new mysqli($host, $user, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['name'], $_POST['email'], $_POST['appointment_date'], $_POST['appointment_time'], $_POST['doctor'])) {
        die("Error: Missing form fields!");
    }

   
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $doctor = $_POST['doctor'];

   
    $stmt = $conn->prepare("INSERT INTO appointment (name, email, appointment_date, appointment_time, doctor) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $appointment_date, $appointment_time, $doctor);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment booked successfully!'); window.location.href='index.html';</script>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

 
    $stmt->close();
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Appointment</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg p-4">
                    <h2 class="text-center mb-4">Book An Appointment</h2>
                    <div class="text-center mb-3">
                        <img src="./images/A1.jpg" alt="Appointment" class="img-fluid rounded">
                    </div>
                    <form action="appointment.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label for="appointment_date" class="form-label">Appointment Date</label>
                            <input type="date" name="appointment_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="appointment_time" class="form-label">Appointment Time</label>
                            <input type="time" name="appointment_time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="doctor" class="form-label">Choose Your Doctor</label>
                            <select name="doctor" class="form-select" required>
                                <option value="">--Select a Doctor--</option>
                                <option value="Dr.Anitha Hasanjali">Dr. Anitha Hasanjali</option>
                                <option value="Dr.Gihan Fernando">Dr. Gihan Fernando</option>
                                <option value="Dr.Lahiru Gamage">Dr. Lahiru Gamage</option>
                            </select>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
