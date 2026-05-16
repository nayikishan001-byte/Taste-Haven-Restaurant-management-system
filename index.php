<?php
session_start();

$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taste Haven - Restaurant</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">Taste Haven</div>
            <ul class="nav-links">
                <li><a href="index.php?page=home" class="<?php echo $current_page === 'home' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="index.php?page=menu" class="<?php echo $current_page === 'menu' ? 'active' : ''; ?>">Menu</a></li>
                <li><a href="index.php?page=about" class="<?php echo $current_page === 'about' ? 'active' : ''; ?>">About</a></li>
                <li><a href="index.php?page=contact" class="<?php echo $current_page === 'contact' ? 'active' : ''; ?>">Contact</a></li>
            </ul>
        </div>
    </nav>

    <div class="container main-content">
        <?php
        switch($current_page) {
            case 'menu':
                include 'menu.php';
                break;
            case 'about':
                include 'about.php';
                break;
            case 'contact':
                include 'contact.php';
                break;
            default:
                include 'home.php';
        }
        ?>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Taste Haven Restaurant. All rights reserved.</p>
            <p>Email: info@tastehaven.com | Phone: (555) 123-4567</p>
        </div>
    </footer>
</body>
</html>
