<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($meta_description) ? htmlspecialchars($meta_description) : 'Autobazar Plzeň - AutoStory. Prověřené vozy, výhodné ceny, doživotní záruka původu. Osobní přístup k zákazníkům.'; ?>">
    <meta property="og:title" content="<?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?><?php echo SITE_NAME; ?>">
    <meta property="og:description" content="<?php echo isset($meta_description) ? htmlspecialchars($meta_description) : 'Autobazar Plzeň - AutoStory'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?php echo BASE_URL; ?>assets/images/about.jpeg">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?><?php echo SITE_NAME; ?> | <?php echo SITE_TAGLINE; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header" id="site-header">
        <nav class="navbar" aria-label="Hlavní navigace">
            <div class="container navbar__container">
                <a href="<?php echo BASE_URL; ?>" class="navbar__logo" aria-label="<?php echo SITE_NAME; ?> - Domovská stránka">
                    <img src="<?php echo BASE_URL; ?>assets/images/logo-white.png" alt="<?php echo SITE_NAME; ?>" width="180" height="60">
                </a>

                <button class="navbar__toggle" id="navToggle" aria-label="Otevřít menu" aria-expanded="false">
                    <span class="navbar__toggle-bar"></span>
                    <span class="navbar__toggle-bar"></span>
                    <span class="navbar__toggle-bar"></span>
                </button>

                <ul class="navbar__menu" id="navMenu">
                    <li class="navbar__item">
                        <a href="<?php echo BASE_URL; ?>" class="navbar__link <?php echo (!isset($current_page) || $current_page === 'home') ? 'active' : ''; ?>">Domů</a>
                    </li>
                    <li class="navbar__item">
                        <a href="<?php echo BASE_URL; ?>o-nas.php" class="navbar__link <?php echo (isset($current_page) && $current_page === 'about') ? 'active' : ''; ?>">O nás</a>
                    </li>
                    <li class="navbar__item">
                        <a href="<?php echo BASE_URL; ?>nabidka.php" class="navbar__link <?php echo (isset($current_page) && $current_page === 'inventory') ? 'active' : ''; ?>">Nabídka</a>
                    </li>
                    <li class="navbar__item">
                        <a href="<?php echo BASE_URL; ?>vykup.php" class="navbar__link <?php echo (isset($current_page) && $current_page === 'purchase') ? 'active' : ''; ?>">Výkup</a>
                    </li>
                    <li class="navbar__item">
                        <a href="<?php echo BASE_URL; ?>poptavka.php" class="navbar__link <?php echo (isset($current_page) && $current_page === 'demand') ? 'active' : ''; ?>">Poptávám vozidlo</a>
                    </li>
                    <li class="navbar__item">
                        <a href="<?php echo BASE_URL; ?>kontakt.php" class="navbar__link <?php echo (isset($current_page) && $current_page === 'contact') ? 'active' : ''; ?>">Kontakt</a>
                    </li>
                </ul>

                <div class="navbar__cta">
                    <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>" class="btn btn--primary btn--sm" aria-label="Zavolat na <?php echo PHONE; ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <span class="navbar__cta-text"><?php echo PHONE; ?></span>
                    </a>
                </div>
            </div>
        </nav>
    </header>
