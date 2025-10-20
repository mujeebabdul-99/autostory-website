<?php
require_once 'includes/config.php';
require_once 'data/vehicles.php';

$current_page = 'home';
$page_title = 'Vítejte';
$meta_description = 'Autobazar Plzeň - AutoStory. Kvalitní ojetá vozidla s garancí původu, výhodné ceny, financování na místě. Navštivte nás v Plzni.';

include 'includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container hero__container">
            <div class="hero__content">
                <div class="hero__badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    Důvěryhodný autobazar v Plzni
                </div>

                <h1 class="hero__title">
                    Váš partner pro
                    <span>výběr kvalitního vozu</span>
                </h1>

                <p class="hero__subtitle">
                    Nabízíme prověřená ojetá vozidla s garancí původu, transparentní ceny a osobní přístup.
                    Zkušenosti a profesionalita pro váš klid a spokojenost.
                </p>

                <div class="hero__actions">
                    <a href="<?php echo BASE_URL; ?>nabidka.php" class="btn btn--primary btn--lg">
                        Prohlédnout nabídku
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                    <a href="<?php echo BASE_URL; ?>kontakt.php" class="btn btn--secondary btn--lg">
                        Kontaktujte nás
                    </a>
                </div>

                <div class="hero__features">
                    <div class="hero__feature">
                        <div class="hero__feature-icon">
                            <img src="<?php echo BASE_URL; ?>assets/images/shield.png" alt="">
                        </div>
                        <p class="hero__feature-text">Doživotní záruka původu</p>
                    </div>
                    <div class="hero__feature">
                        <div class="hero__feature-icon">
                            <img src="<?php echo BASE_URL; ?>assets/images/speedo.png" alt="">
                        </div>
                        <p class="hero__feature-text">Kontrola kilometrů</p>
                    </div>
                    <div class="hero__feature">
                        <div class="hero__feature-icon">
                            <img src="<?php echo BASE_URL; ?>assets/images/wrench.png" alt="">
                        </div>
                        <p class="hero__feature-text">Technická kontrola</p>
                    </div>
                    <div class="hero__feature">
                        <div class="hero__feature-icon">
                            <img src="<?php echo BASE_URL; ?>assets/images/money.png" alt="">
                        </div>
                        <p class="hero__feature-text">Výhodné ceny</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section__header scroll-reveal">
                <span class="section__badge">Naše nabídka</span>
                <h2 class="section__title">Novinky v nabídce</h2>
                <p class="section__subtitle">
                    Vyberte si z našich aktuálně dostupných vozidel. Každé auto je pečlivě prověřeno a připraveno k okamžitému převzetí.
                </p>
            </div>

            <div class="vehicles-grid">
                <?php
                $featured_vehicles = array_slice($vehicles, 0, 3);
                foreach ($featured_vehicles as $vehicle):
                ?>
                    <article class="vehicle-card scroll-reveal">
                        <div class="vehicle-card__image">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $vehicle['id']; ?>/<?php echo $vehicle['main_image']; ?>"
                                 alt="<?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model'] . ' ' . $vehicle['variant']); ?>"
                                 loading="lazy">
                            <?php if (isset($vehicle['badge'])): ?>
                                <span class="vehicle-card__badge"><?php echo htmlspecialchars($vehicle['badge']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="vehicle-card__content">
                            <h3 class="vehicle-card__title">
                                <a href="<?php echo BASE_URL; ?>vozidlo.php?id=<?php echo $vehicle['id']; ?>">
                                    <?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?>
                                    <br>
                                    <small style="font-size: 0.85em; font-weight: 500; color: var(--color-gray-600);">
                                        <?php echo htmlspecialchars($vehicle['variant']); ?>
                                    </small>
                                </a>
                            </h3>
                            <div class="vehicle-card__specs">
                                <div class="vehicle-card__spec">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    <span><?php echo $vehicle['year']; ?></span>
                                </div>
                                <div class="vehicle-card__spec">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    <span><?php echo formatMileage($vehicle['mileage']); ?></span>
                                </div>
                                <div class="vehicle-card__spec">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
                                    </svg>
                                    <span><?php echo htmlspecialchars($vehicle['fuel']); ?></span>
                                </div>
                                <div class="vehicle-card__spec">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="2" y="7" width="20" height="15" rx="2" ry="2"/>
                                        <polyline points="17 2 12 7 7 2"/>
                                    </svg>
                                    <span><?php echo htmlspecialchars($vehicle['transmission']); ?></span>
                                </div>
                            </div>
                            <div class="vehicle-card__footer">
                                <div class="vehicle-card__price">
                                    <?php echo formatPrice($vehicle['price']); ?>
                                    <span class="vehicle-card__price-label">s DPH</span>
                                </div>
                                <a href="<?php echo BASE_URL; ?>vozidlo.php?id=<?php echo $vehicle['id']; ?>" class="btn btn--primary btn--sm">
                                    Detail
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"/>
                                        <polyline points="12 5 19 12 12 19"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div style="text-align: center; margin-top: var(--spacing-2xl);" class="scroll-reveal">
                <a href="<?php echo BASE_URL; ?>nabidka.php" class="btn btn--secondary btn--lg">
                    Zobrazit všechna vozidla
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <section class="section section--gray">
        <div class="container">
            <div class="section__header scroll-reveal">
                <span class="section__badge">Naše výhody</span>
                <h2 class="section__title">Proč koupit vůz u nás?</h2>
                <p class="section__subtitle">
                    Poskytujeme komplexní služby a záruky pro váš maximální komfort a jistotu při nákupu.
                </p>
            </div>

            <div class="features-grid">
                <?php foreach ($features as $feature): ?>
                    <div class="feature-card scroll-reveal">
                        <div class="feature-card__icon">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $feature['icon']; ?>"
                                 alt="">
                        </div>
                        <h3 class="feature-card__title">
                            <?php echo htmlspecialchars($feature['title']); ?>
                        </h3>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta-banner">
        <div class="container cta-banner__container">
            <h2 class="cta-banner__title">Máte zájem o výkup vašeho vozu?</h2>
            <p class="cta-banner__text">
                Vykoupíme váš vůz za férovou cenu. Ocenění zdarma, vyřízení na místě, platba ihned v hotovosti nebo na účet.
            </p>
            <div class="cta-banner__actions">
                <a href="<?php echo BASE_URL; ?>vykup.php" class="btn btn--secondary btn--lg">
                    Nabídnout vozidlo
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
                <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>" class="btn btn--secondary btn--lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Zavolat
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
