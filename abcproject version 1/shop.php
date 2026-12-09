<?php
//    Name = Chalan Zugg
//    Date 12/8/26
//    shop.php - This page handles all of the item data
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop - Fernwood Plant Studio</title>

    <!-- CSS (same styling as the home page) -->
    <style>
        body { font-family: Arial, sans-serif; margin: 0; color: #1c3b34; }

        /* Header and navigation bar */
        header { background: #1c3b34; padding: 15px; }
        nav a { color: white; text-decoration: none; margin-right: 20px; }
        nav a:hover { text-decoration: underline; }

        /* Main content area */
        main { max-width: 700px; margin: 30px auto; padding: 0 20px; }
        h1 { color: #4f8a5b; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #cfe0d3; padding: 8px 12px; text-align: left; }
        th { background: #4f8a5b; color: white; }

        /* Footer */
        footer { background: #e6f0e8; text-align: center; padding: 15px; }
    </style>
</head>
<body>

<!-- Header with nav -->
<header>
    <?php
    // Arrays for the navigation links.
    // Index 0 of each array belongs to the same link, index 1 to the next, etc.
    $navLinks = ["index.php", "shop.php"];     // where each link goes
    $navCaptions = ["Home", "Shop"];           // the text the visitor sees
    ?>
    <nav>
        <!-- The URL comes from $navLinks and the text comes from $navCaptions -->
        <a href="<?php echo $navLinks[0]; ?>"><?php echo $navCaptions[0]; ?></a>
        <a href="<?php echo $navLinks[1]; ?>"><?php echo $navCaptions[1]; ?></a>
    </nav>
</header>

<main>
    <h1>Shop</h1>

    <?php
    // Arrays that store the item data for the tables below
    $SoldPlants = ["Fern", "Bojack", "Loren", "Ipsum", "Cateye"];
    $SoldPots = ["Ceramic Pot", "Circular Pot", "Square Pot"];
    $LocationSold = ["USA", "Germany", "France"];
    $Price = ["$19.99", "$20.00", "$40.00", "$89.99"];
    $Stock = [1, 2, 3, 4, 5];
    ?>

    <!-- Plants table: each cell prints a value from an array using its index -->
    <table>
        <thead>
        <tr>
            <th>Plants</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Location</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?php echo $SoldPlants[0]; ?></td>
            <td><?php echo $Price[0]; ?></td>
            <td><?php echo $Stock[0]; ?></td>
            <td><?php echo $LocationSold[0]; ?></td>
        </tr>
        <tr>
            <td><?php echo $SoldPlants[1]; ?></td>
            <td><?php echo $Price[1]; ?></td>
            <td><?php echo $Stock[1]; ?></td>
            <td><?php echo $LocationSold[1]; ?></td>
        </tr>
        <tr>
            <td><?php echo $SoldPlants[2]; ?></td>
            <td><?php echo $Price[2]; ?></td>
            <td><?php echo $Stock[2]; ?></td>
            <td><?php echo $LocationSold[2]; ?></td>
        </tr>
        <tr>
            <td><?php echo $SoldPlants[3]; ?></td>
            <td><?php echo $Price[1]; ?></td>
            <td><?php echo $Stock[2]; ?></td>
            <td><?php echo $LocationSold[1]; ?></td>
        </tr>
        <tr>
            <td><?php echo $SoldPlants[4]; ?></td>
            <td><?php echo $Price[2]; ?></td>
            <td><?php echo $Stock[2]; ?></td>
            <td><?php echo $LocationSold[0]; ?></td>
        </tr>
        </tbody>
    </table>

    <!-- Pots table: same layout as the plants table -->
    <table>
        <thead>
        <tr>
            <th>Pots</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Location</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?php echo $SoldPots[0]; ?></td>
            <td><?php echo $Price[0]; ?></td>
            <td><?php echo $Stock[0]; ?></td>
            <td><?php echo $LocationSold[0]; ?></td>
        </tr>
        <tr>
            <td><?php echo $SoldPots[1]; ?></td>
            <td><?php echo $Price[1]; ?></td>
            <td><?php echo $Stock[1]; ?></td>
            <td><?php echo $LocationSold[1]; ?></td>
        </tr>
        <tr>
            <td><?php echo $SoldPots[2]; ?></td>
            <td><?php echo $Price[2]; ?></td>
            <td><?php echo $Stock[2]; ?></td>
            <td><?php echo $LocationSold[2]; ?></td>
        </tr>
        </tbody>
    </table>
</main>

<!-- Footer: date("Y") prints the current year -->
<footer>
    &copy; <?php echo date("Y"); ?> Fernwood Plant Studio
</footer>

</body>