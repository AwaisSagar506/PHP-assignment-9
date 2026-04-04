<?php
// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "rozee_db";

// Create Connection
$conn = new mysqli($servername, $username, $password, $database);

// Check Connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Select Query
$sql = "SELECT * FROM jobs";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Rozee.pk Jobs Dashboard</title>

<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<h1 class="text-center mb-5">💼 Latest Jobs on Rozee.pk</h1>

<div class="row">

<?php
// While Loop
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>

<div class="col-md-4 mb-4 text-center">
<div class="card shadow h-100">


<div class="card-body">

<h5 class="card-title">
<?php echo $row['job_title']; ?>
</h5>

<p class="card-text">
🏢 Company: <?php echo $row['company']; ?>
</p>

<h6 class="text-success">
💰 Salary: <?php echo $row['salary']; ?>
</h6>

<a href="#" class="btn btn-primary mt-2">Apply Now</a>

</div>
</div>
</div>

<?php
    }
} else {
    echo "<p>No Jobs Found</p>";
}
?>

</div>
</div>

</body>
</html>