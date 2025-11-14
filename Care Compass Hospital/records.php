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
    
    if (!isset($_POST['name'], $_POST['bill_id'], $_POST['branch'], $_POST['result'])) {
        die("Error: Missing form fields!");
    }

   
    $name = trim($_POST['name']);
    $bill_id = trim($_POST['bill_id']);
    $branch = $_POST['branch'];
    $result = $_POST['result']; 

    $stmt = $conn->prepare("INSERT INTO records (name, bill_id, branch, result) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $name, $bill_id, $branch, $result);

    if ($stmt->execute()) {
        echo "<script>alert('Record inserted successfully!'); window.location.href='index.html';</script>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

   
    $stmt->close();
}


$sql = "SELECT * FROM records";
$result = $conn->query($sql);
$records = $result->fetch_all(MYSQLI_ASSOC);


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="hos.css"> 
    <title>Laboratory Records</title>
</head>
<body class="bg-light">
    <div class="container py-5">
       
        <div class="text-center">
            <h1 class="display-4 text-primary">View Your Laboratory Results</h1>
            <p class="lead">Powered By Care Compass IT Unit</p>
        </div>

      
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="records.php" method="POST" class="mb-4">
                    <div class="mb-3">
                        <label for="name" class="form-label">Enter Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="bill_id" class="form-label">Enter Bill ID</label>
                        <input type="number" name="bill_id" id="bill_id" class="form-control" placeholder="Enter Bill ID" required>
                    </div>
                    <div class="mb-3">
                        <label for="branch" class="form-label">Choose Our Branch</label>
                        <select name="branch" id="branch" class="form-select" required>
                            <option value="">--Choose Our Branch--</option>
                            <option value="Branch 1">Colombo</option>
                            <option value="Branch 2">Kandy </option>
                            <option value="Branch 3">Kurunegala</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="result" class="form-label">Enter Result</label>
                        <textarea name="result" id="result" class="form-control" placeholder="Enter Result" required></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">View Results</button>
                    </div>
                </form>
            </div>
        </div>

       
        <div class="table-responsive">
            <h2 class="text-center">Laboratory Results</h2>
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Name</th>
                        <th>Bill ID</th>
                        <th>Branch</th>
                        <th>Result</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?= htmlspecialchars($record['name']); ?></td>
                            <td><?= htmlspecialchars($record['bill_id']); ?></td>
                            <td><?= htmlspecialchars($record['branch']); ?></td>
                            <td><?= htmlspecialchars($record['result']); ?></td> 
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
