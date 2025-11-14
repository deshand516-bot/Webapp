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
   
    if (!isset($_POST['name'], $_POST['id'], $_POST['payment'], $_POST['payment_method'])) {
        die("Error: Missing form fields!");
    }

 
    $name = trim($_POST['name']);
    $id = trim($_POST['id']);
    $payment = $_POST['payment'];
    $payment_method = $_POST['payment_method'];

   
    $stmt = $conn->prepare("INSERT INTO payment (name, id, payment, payment_method) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $id, $payment, $payment_method);

    if ($stmt->execute()) {
        echo "<script>alert('Payment successfully processed!'); window.location.href='index.html';</script>";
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
    <title>Payment</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg p-4">
                    <h2 class="text-center mb-4">Pay Your Bill</h2>
                    <div class="text-center mb-3">
                        <img src="./images/p1.jpg" alt="Payment" class="img-fluid rounded">
                    </div>
                    <form action="payment.php" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
                        </div>
                        <div class="mb-3">
                            <label for="id" class="form-label">Bill ID</label>
                            <input type="number" name="id" class="form-control" placeholder="Enter Bill ID" required>
                        </div>
                        <div class="mb-3">
                            <label for="payment" class="form-label">Payment Amount</label>
                            <input type="number" name="payment" class="form-control" placeholder="Enter Payment Amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">--Choose your payment method--</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="Paypal">Paypal</option>
                            </select>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary w-100">Pay</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
