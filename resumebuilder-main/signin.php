<?php
// Database connection
$host = 'localhost'; // Change if your database server is different
$db = 'resume_builder';
$user = 'root'; // Database username
$pass = ''; // Database password

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Query to find user by email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            echo "Login successful!";
            // Start session and store user info (optional)
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            // Redirect to a protected page
            header("Location: about.html");
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with this email.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up / Sign In</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
        }

        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-header h2 {
            margin: 0;
        }

        .btn-custom {
            background-color: #6a35ab;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row">
            

            <!-- Sign In Form -->
            <div class="col-md-6">
                <div class="form-container">
                    <div class="form-header">
                        <h2>Sign In</h2>
                    </div>
                    <form id="signin-form" action="signin.php" method="POST">
                        <div class="form-group">
                            <label for="signin-email">Email</label>
                            <input type="email" class="form-control" id="signin-email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="signin-password">Password</label>
                            <input type="password" class="form-control" id="signin-password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-custom">Sign In</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script>
        
    document.getElementById("signup-form").addEventListener("submit", function (e) {
        const name = document.getElementById("signup-name").value;
        const email = document.getElementById("signup-email").value;
        const password = document.getElementById("signup-password").value;

        if (name === "" || email === "" || password === "") {
            e.preventDefault(); // Prevent form submission
            alert("Please fill out all fields.");
        }
    });

    document.getElementById("signin-form").addEventListener("submit", function (e) {
        const email = document.getElementById("signin-email").value;
        const password = document.getElementById("signin-password").value;

        if (email === "" || password === "") {
            e.preventDefault(); // Prevent form submission
            alert("Please fill out all fields.");
        }
    });


    </script>
</body>

</html>

