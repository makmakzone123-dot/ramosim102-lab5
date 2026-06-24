<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .navbar {
            background-color: #343a40;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-family: Arial, sans-serif;
            padding: 8px 12px;
            border-radius: 4px;
        }

        .navbar a:hover {
            background-color: #495057;
        }

        .navbar a.active {
            background-color: #007bff;
        }

        .navbar a.logout-link {
            background-color: #dc3545;
        }

        .navbar a.logout-link:hover {
            background-color: #c82333;
        }

        .page-container {
            padding: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar">

    <div class="navbar-links">
        <a href="index.php"
           class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">
           Products
        </a>

        <a href="report.php"
           class="<?php echo ($currentPage == 'report.php') ? 'active' : ''; ?>">
           Reports
        </a>

        <a href="add.php"
           class="<?php echo ($currentPage == 'add.php') ? 'active' : ''; ?>">
           Add Product
        </a>
    </div>

    <a href="logout.php" class="logout-link">
        Logout
    </a>

</nav>

<div class="page-container">