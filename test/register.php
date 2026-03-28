<?php
include 'db.php';

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// CHECK IF EMAIL ALREADY EXISTS
$check = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($check);

if($result->num_rows > 0){
    echo "<div class='alert alert-danger'>Account already exists. Please login instead.</div>";
} else {

    // INSERT NEW USER
    $sql = "INSERT INTO users (fullname, email, password) VALUES ('$name','$email','$password')";
    
    if($conn->query($sql)){
        echo "<div class='alert alert-success'>Account created successfully</div>";
    } else {
        echo "Error: " . $conn->error;
    }

}

}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - AgroAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(to right, #1b5e20, #81c784);">

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="card shadow-lg p-4" style="width: 350px; border-radius: 15px;">
        
        <h3 class="text-center text-success mb-3">🌿 AgroAI</h3>
        <p class="text-center text-muted">Create your account</p>

        <?php if(isset($success)){ ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button name="register" class="btn btn-success w-100">Register</button>
        </form>

        <p class="text-center mt-3">
            Already have an account? 
            <a href="index.php" class="text-success">Login</a>
        </p>

    </div>

</div>

</body>
</html>