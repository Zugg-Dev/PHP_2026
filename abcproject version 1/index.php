<?php
// index.php - Home page for Fernwood Plant Studio
// PHP is used here to print the current year in the footer.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fernwood Plant Studio</title>

    <!-- CSS -->
    <style>
        body { font-family: Arial, sans-serif; margin: 0; color: #1c3b34; }

        /* Header and navigation bar */
        header { background: #1c3b34; padding: 15px; }
        nav a { color: white; text-decoration: none; margin-right: 20px; }
        nav a:hover { text-decoration: underline; }

        /* Main content area */
        main { max-width: 700px; margin: 30px auto; padding: 0 20px; }
        h1 { color: #4f8a5b; }
        img { max-width: 100%; }

        /* Footer */
        footer { background: #e6f0e8; text-align: center; padding: 15px; }
    </style>
</head>
<body>

<!-- Header with nav -->
<header>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="shop.php">Shop</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<main>
    <!-- Main heading -->
    <h1>Welcome to Fernwood Plant Studio</h1>

    <!-- Description -->
    <h2>About Us</h2>
    <p>Fernwood Plant Studio is a small shop that sells houseplants and pots.
        We help beginners choose the right plant and show them how to take care of it.</p>
</main>

<!-- Footer: date("Y") prints the current year -->
<footer>
    &copy; <?php echo date("Y"); ?> Fernwood Plant Studio
</footer>

</body>
</html>