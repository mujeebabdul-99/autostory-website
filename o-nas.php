<?php
require_once 'includes/config.php';

$current_page = 'about';
$page_title = 'O bazaru';
$meta_description = 'AutoStory s.r.o. je silnou a stabilní společností s dlouholetou tradicí v oboru ojetých automobilů na plzeňsku.';

include 'includes/header.php';
?>

<main>
    <section class="hero" style="min-height: 60vh; padding: var(--spacing-4xl) 0;">
        <div class="container hero__container">
            <div class="hero__content">
                <h1 class="hero__title">
                    O <span>našem bazaru</span>
                </h1>
                <p class="hero__subtitle">
                    Dlouholetá tradice a osobní přístup k zákazníkům
                </p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="scroll-reveal" style="max-width: 900px; margin: 0 auto;">
                <img src="<?php echo BASE_URL; ?>assets/images/about.jpeg"
                     alt="AutoStory autobazar"
                     style="width: 100%; height: auto; border-radius: var(--radius-lg); box-shadow: var(--shadow-xl); margin-bottom: var(--spacing-2xl);">

                <div style="text-align: center; margin-bottom: var(--spacing-3xl);">
                    <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                        Vítejte v AutoStory
                    </h2>
                    <p style="font-size: 1.125rem; line-height: 1.8; color: var(--color-gray-700);">
                        <strong>Autostory s.r.o.</strong> je silnou a stabilní společností s dlouholetou tradicí v oboru ojetých automobilů na plzeňsku.
                    </p>
                </div>

                <div style="background: var(--color-gray-100); padding: var(--spacing-2xl); border-radius: var(--radius-lg); margin-bottom: var(--spacing-2xl);">
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                        Naše hodnoty
                    </h3>
                    <div style="display: grid; gap: var(--spacing-lg);">
                        <div>
                            <h4 style="font-size: 1.125rem; font-weight: 600; color: var(--color-primary); margin-bottom: var(--spacing-sm);">
                                Důvěryhodnost
                            </h4>
                            <p style="color: var(--color-gray-700); line-height: 1.7;">
                                Všechna nabízená vozidla skutečně máme na naší provozovně. Můžete si je přijít kdykoliv prohlédnout osobně.
                            </p>
                        </div>
                        <div>
                            <h4 style="font-size: 1.125rem; font-weight: 600; color: var(--color-primary); margin-bottom: var(--spacing-sm);">
                                Transparentnost
                            </h4>
                            <p style="color: var(--color-gray-700); line-height: 1.7;">
                                Poskytujeme kompletní historii vozidel, kontrolu najetých kilometrů a doživotní záruku na legální původ.
                            </p>
                        </div>
                        <div>
                            <h4 style="font-size: 1.125rem; font-weight: 600; color: var(--color-primary); margin-bottom: var(--spacing-sm);">
                                Osobní přístup
                            </h4>
                            <p style="color: var(--color-gray-700); line-height: 1.7;">
                                Věnujeme se každému zákazníkovi individuálně. Proto prosíme o předchozí telefonickou domluvu termínu návštěvy.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--gray">
        <div class="container">
            <div class="section__header scroll-reveal">
                <span class="section__badge">Proč my</span>
                <h2 class="section__title">Proč koupit vůz u nás?</h2>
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
            <h2 class="cta-banner__title">Máte dotazy? Rádi vám pomůžeme</h2>
            <p class="cta-banner__text">
                Kontaktujte nás telefonicky nebo emailem. Jsme připraveni odpovědět na všechny vaše dotazy.
            </p>
            <div class="cta-banner__actions">
                <a href="<?php echo BASE_URL; ?>kontakt.php" class="btn btn--secondary btn--lg">
                    Kontaktovat nás
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
                <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>" class="btn btn--secondary btn--lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    <?php echo PHONE; ?>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
