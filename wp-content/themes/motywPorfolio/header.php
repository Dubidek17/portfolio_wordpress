<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Dawid Szmigielski-Paćko</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" href="./images/webIcon.png">
    <?php wp_head(); ?>
</head>

<body>
    <header class="desktopMenu">
        <p>Dawid Szmigielski-Paćko</p>
        <nav>
            <ul>
                <li><a href="#hero">start</a></li>
                <li><a href="#about">o mnie</a></li>
                <li><a href="#skills">umiejętności</a></li>
                <li><a href="#projects">projekty</a></li>
            </ul>
        </nav>
    </header>
    <header id="mobileMenu" class="mobileMenu">
        <p>Dawid Szmigielski-Paćko</p>
        <img id="hamburgerButton" class="hamburgerButton"  alt="menu" src="<?php echo get_template_directory_uri(); ?>/images/hamburgerIcon.png">
        <nav id="mobileNav" class="hidden">
            <ul>
                <li><a href="#hero">start</a></li>
                <li><a href="#about">o mnie</a></li>
                <li><a href="#skills">umiejętności</a></li>
                <li><a href="#projects">projekty</a></li>
            </ul>
        </nav>
    </header>