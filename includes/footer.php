    <footer class="site-footer">
        <div class="container">
            <div class="site-footer__top">
                <div class="site-footer__brand">
                    <img src="<?php echo BASE_URL; ?>assets/images/logo-white.png" alt="<?php echo SITE_NAME; ?>" width="160" height="54" class="site-footer__logo">
                    <p class="site-footer__tagline">Autobazar Plzeň s tradicí a důvěrou</p>
                </div>

                <div class="site-footer__nav">
                    <h3 class="site-footer__title">Navigace</h3>
                    <ul class="site-footer__links">
                        <li><a href="<?php echo BASE_URL; ?>">Domů</a></li>
                        <li><a href="<?php echo BASE_URL; ?>o-nas.php">O nás</a></li>
                        <li><a href="<?php echo BASE_URL; ?>nabidka.php">Nabídka</a></li>
                        <li><a href="<?php echo BASE_URL; ?>vykup.php">Výkup</a></li>
                        <li><a href="<?php echo BASE_URL; ?>poptavka.php">Poptávám vozidlo</a></li>
                        <li><a href="<?php echo BASE_URL; ?>kontakt.php">Kontakt</a></li>
                    </ul>
                </div>

                <div class="site-footer__contact">
                    <h3 class="site-footer__title">Kontakt</h3>
                    <ul class="site-footer__contact-list">
                        <li>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>"><?php echo PHONE; ?></a>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <a href="mailto:<?php echo EMAIL; ?>"><?php echo EMAIL; ?></a>
                        </li>
                        <li>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span><?php echo ADDRESS; ?></span>
                        </li>
                    </ul>
                </div>

                <div class="site-footer__hours">
                    <h3 class="site-footer__title">Otevírací doba</h3>
                    <ul class="site-footer__hours-list">
                        <?php foreach ($opening_hours as $day => $hours): ?>
                            <li>
                                <span class="day"><?php echo $day; ?></span>
                                <span class="hours <?php echo $hours === 'ZAVŘENO' ? 'closed' : ''; ?>"><?php echo $hours; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="site-footer__bottom">
                <p class="site-footer__copyright">
                    Copyright &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Všechna práva vyhrazena.
                </p>
                <p class="site-footer__credits">
                    Společnost je zapsána v obchodním rejstříku, vedeným krajským soudem v Plzni oddíl C, vložka 25946
                </p>
            </div>
        </div>
    </footer>

    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>
