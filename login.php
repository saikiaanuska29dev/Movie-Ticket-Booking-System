<?php
session_start();
include "connect.php"; // Ensure this file correctly connects to the `movietick` database

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare SQL query to fetch user details from 'login' table
    $sql = "SELECT * FROM login WHERE username = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Directly compare plain text password
        if ($password === $row['password']) {
            $_SESSION['username'] = $username;
            header("Location: index.php"); // Redirect to index.php
            exit();
        } else {
            $message = "❌ Invalid password!";
        }
    } else {
        $message = "⚠️ User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* Background Image */
        body {
            font-family: Arial, sans-serif;
            background: url('images/background.jpg') no-repeat center center fixed;
            background-size: cover;
            text-align: center;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Login Box */
       .login-container {
    width: 350px;
    padding: 30px;
    background: linear-gradient(to bottom, rgba(70, 70, 70, 0.9), rgba(180, 180, 180, 0.8));
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
    border-radius: 5px;
    text-align: center;
}



        /* Logo Image */
        .login-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        /* Heading */
        .login-container h2 {
    margin-bottom: 20px;
    color: #ffcc00; /* Light yellow for contrast */
    font-weight: bold;
}

        /* Input Fields */
        input {
    width: calc(100% - 20px); /* Ensures they are equal and aligned */
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 3px;
    font-size: 16px;
    display: block;
    margin-left: auto;
    margin-right: auto;
}
        

        /* Button */
     button {
    width: 30%; /* Makes it smaller than input fields */
    max-width: 250px; /* Ensures it doesn't stretch too wide */
    padding: 10px;
    background: #2575fc;
    color: white;
    border: none;
    border-radius: 0;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    display: block;
    box-sizing: border-box;
    margin-top: 10px; /* Keeps spacing consistent */
    margin-left: auto;
    margin-right: auto;
}

button:hover {
    background: #1e5bc5;
}



        /* Responsive Design */
        @media (max-width: 400px) {
            .login-container {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <!-- 👇 Add your own image here -->
    <img src="images/login.png" alt="Login" class="login", style="width: 40px;
    height: 50px;object-fit: contain;">
    
    <h2 style="margin-top: 0;">Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <p class="error"><?php echo $message; ?></p>
</div>

</body>
</html>
