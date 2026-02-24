<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}

$name  = $_SESSION['name'];
$email = $_SESSION['email'];

$cookieName = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : "No cookie";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6fb;
            text-align: center;
            padding-top: 60px;
        }

        .card {
            background: white;
            display: inline-block;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 16px;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        a:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>

    <p>Email: <?php echo htmlspecialchars($email); ?></p>

    <p>Cookie: <?php echo htmlspecialchars($cookieName); ?></p>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>