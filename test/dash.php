<?php
session_start();

// 🔒 Protect page (must login first)
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>AgroAI Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-success">🌿 AgroAI Dashboard</h4>
        <div>
            <span class="me-3">Welcome, <b><?php echo $_SESSION['user']; ?></b></span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card p-4 shadow">
        <h2 class="text-center text-success">🌿 AgroAI Doctor</h2>
        <p class="text-center">Upload crop image to detect disease</p>

        <form action="result.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="image" class="form-control mb-3" required>
            <button type="submit" class="btn btn-success w-100">Analyze</button>
        </form>
    </div>

</div>

</body>
</html>