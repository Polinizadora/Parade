<?php
require_once 'configFile.php';
$conn = getConnection();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

    <meta name="description" content="Luxury perfume store offering premium fragrances.">
    <meta name="keywords" content="perfume, fragrance, luxury, store">
    <meta name="author" content="Your Name">

    <title>Parade</title>

    <link rel="icon" href="Assets/img/logotype.png" type="image/png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Elms+Sans:ital,wght@0,100..900;1,100..900&family=Monsieur+La+Doulaise&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Frameworks -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="Assets/css/paradestyle.css">
</head>
<body>
<section>
    <!-- Header with menu and account -->
    <header class="index-header">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon menu-icon" id="menuButton">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
        <a href="account.html" class="account-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon account-icon">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
        </svg>
        </a>
    </header>
    <nav class="side-menu" id="sideMenu">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon menu-back" id="menuHide">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
        </svg>

        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="catalogue.php">Fragrances</a></li>
            <li><a href="...">About</a></li>
        </ul>
    </nav>
    <!-- Hero image that shows the logo and presents the latest perfume and pack that comes with it -->
    <section class="hero">
        <section class="container">
            <h1 class="hero-text mt-4">Parade</h1>
        
            <section class="launch">
                <a href="product.php"><img src="Assets/img/perfumeLaunche.png" alt="Latest perfume"></a>
                
            </section>
            <section class="pack">
                <img src="Assets/img/987d1e4e9d68d39014f53c700341644e.png" alt="perfume and lotion pack">
                <p>Indulge in a soothing blend of comfort and fragrance, where silky hydration meets the delicate charm of your newest scent.</p>
            </section>

        </section>
    </section>
    <!-- Product catalogue -->
    <section class="latest-products">
        <h2>Our Latest Fragrances</h2>
        <section class="products-case">
            <a href="product.php">
                <section class="perfume">
                    <img src="Assets/img/perfume1.png">
                    <p>Perfume</p>
                </section>
            </a>
            <a href="product.php">
                <section class="perfume">
                    <img src="Assets/img/perfume2.png">
                    <p>Perfume</p>
                </section>
            </a>
            <a href="product.php">
                <section class="perfume">
                    <img src="Assets/img/perfume3.webp">
                    <p>Perfume</p>
                </section>
            </a>
        </section>
        <a href="catalogue.php"><p class="see-more">See more</p></a>
    </section>
    <!-- Footer section -->
    <section class="footer">
        <section class="policies">
            <p>Privacy Policy | Legal Terms | Cookies Policy</p>
        </section>
        <section class="socials">
            <a href="https://instagram.com/yourprofile" target="_blank" aria-label="Instagram">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" class="icon">
                <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3h10zm-5 3.5A4.5 4.5 0 1 0 16.5 12 4.5 4.5 0 0 0 12 7.5zm0 7.2A2.7 2.7 0 1 1 14.7 12a2.7 2.7 0 0 1-2.7 2.7zM17.8 6.2a1 1 0 1 1-1.4 1.4 1 1 0 0 1 1.4-1.4z"/>
            </svg>
            </a>
            <a href="https://youtube.com/yourchannel" target="_blank" aria-label="YouTube">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" class="icon">
                <path d="M23.5 6.2a2.9 2.9 0 0 0-2-2C19 4 12 4 12 4s-7 0-9.5.2a2.9 2.9 0 0 0-2 2A30.1 30.1 0 0 0 0 12a30.1 30.1 0 0 0 .5 5.8 2.9 2.9 0 0 0 2 2C5 20 12 20 12 20s7 0 9.5-.2a2.9 2.9 0 0 0 2-2A30.1 30.1 0 0 0 24 12a30.1 30.1 0 0 0-.5-5.8zM9.8 15.5v-7l6.2 3.5-6.2 3.5z"/>
            </svg>
            </a>
            <a href="https://facebook.com/yourpage" target="_blank" aria-label="Facebook">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" class="icon">
                <path d="M22 12a10 10 0 1 0-11.5 9.9v-7h-2.3V12h2.3V9.8c0-2.3 1.4-3.6 3.5-3.6 1 0 2 .1 2 .1v2.2h-1.1c-1.1 0-1.4.7-1.4 1.4V12h2.5l-.4 2.9h-2.1v7A10 10 0 0 0 22 12z"/>
            </svg>
            </a>
        </section>
    </section>
</section>
<script src="Assets/script/paradescript.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>