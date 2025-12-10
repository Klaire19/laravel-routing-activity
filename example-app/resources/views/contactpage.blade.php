<?php
$title = "Contact Us";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f8f8f8; }
        header { background: #3a86ff; color: white; padding: 15px; text-align: center; }
        nav { background: #264d99; padding: 10px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; font-weight: bold; }
        .container { padding: 20px; }
        footer { background: #3a86ff; color: white; text-align: center; padding: 10px; margin-top: 30px; }
    </style>
</head>
<body>

<header>
    <h1>Contact Us</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
</nav>

<div class="container">
    <h2>Get in Touch</h2>
    <p>If you want to contact us, feel free to send a message at:</p>
    <p><strong>Email:</strong> example@email.com</p>
    <p><strong>Phone:</strong> 09123456789</p>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> My Website</p>
</footer>

</body>
</html>
