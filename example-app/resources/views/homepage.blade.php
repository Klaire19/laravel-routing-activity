<?php
// You can add any PHP logic here if needed
$title = "My Simple Homepage";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f8f8f8;
        }
        header {
            background: #3a86ff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        nav {
            background: #264d99;
            padding: 10px;
        }
        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            padding: 20px;
        }
        footer {
            background: #3a86ff;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome to My Homepage</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
</nav>

<div class="container">
    <h2>Hello!</h2>
    <p>This is a simple PHP homepage. You can edit the content from here.</p>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> My Website</p>
</footer>

</body>
</html>