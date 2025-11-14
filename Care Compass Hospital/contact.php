<?php
$host = "localhost"; 
$user = "root"; 
$password = ""; 
$database = "hospital_db";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['feedback'])) {
        die("Error: Missing form fields!");
    }

    // Sanitize user inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = $_POST['phone'];
    $feedback = $_POST['feedback'];

    // Prepare SQL statement to insert form data into the 'contact' table
    $stmt = $conn->prepare("INSERT INTO contact (name, email, phone, feedback) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $feedback);

    // Execute and check if the data is inserted successfully
    if ($stmt->execute()) {
        echo "<script>alert('Message sent successfully!'); window.location.href='index.html';</script>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="hos.css">
    <title>Contact</title>
</head>
<body>
    <section id="contact" class="contact">
        <h1 class="heading">Contact Us</h1>
        <h3 class="title">You can talk to us anytime,</h3>
        
        <div class="row">
            <div class="images">
                <img src="./images/c2.png" alt="">
            </div>

            <div class="form-container">
                <form action="contact.php" method="POST">
                    <input type="text" placeholder="Full Name" name="name" required>
                    <input type="email" placeholder="Enter your email" name="email" required>
                    <input type="number" placeholder="Phone" name="phone" required>
                    <textarea name="feedback" placeholder="Your message" cols="30" rows="10" required></textarea>
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="hos.js"></script>
</body>
</html>
