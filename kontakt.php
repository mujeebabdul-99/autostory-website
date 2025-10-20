<?php
require_once 'includes/config.php';

$current_page = 'contact';
$page_title = 'Kontakt';
$meta_description = 'Kontaktujte autobazar AutoStory v Plzni. Telefon: ' . PHONE . ', Email: ' . EMAIL . ', Adresa: ' . ADDRESS;

include 'includes/header.php';
?>

<main>
    <section class="hero" style="min-height: 50vh; padding: var(--spacing-3xl) 0 var(--spacing-2xl);">
        <div class="container hero__container">
            <div class="hero__content">
                <h1 class="hero__title">
                    <span>Kontaktujte</span> nás
                </h1>
                <p class="hero__subtitle">
                    Rádi zodpovíme všechny vaše dotazy
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div class="contact-info">
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </div>
                    <h3 class="contact-card__title">Telefon</h3>
                    <p class="contact-card__value">
                        <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>"><?php echo PHONE; ?></a>
                    </p>
                </div>

                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    <h3 class="contact-card__title">Email</h3>
                    <p class="contact-card__value">
                        <a href="mailto:<?php echo EMAIL; ?>"><?php echo EMAIL; ?></a>
                    </p>
                </div>

                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <h3 class="contact-card__title">Adresa</h3>
                    <p class="contact-card__value" style="font-size: 1rem;">
                        <?php echo ADDRESS; ?>
                    </p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-3xl); margin-bottom: var(--spacing-3xl);">
                <div>
                    <div style="background: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                        <h2 style="font-size: 1.75rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                            Napište nám
                        </h2>

                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="name" class="form-label">Jméno a příjmení *</label>
                                <input type="text" id="name" name="name" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" id="email" name="email" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="phone" class="form-label">Telefon</label>
                                <input type="tel" id="phone" name="phone" class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="message" class="form-label">Zpráva *</label>
                                <textarea id="message" name="message" class="form-textarea" rows="6" required></textarea>
                            </div>
                            <button type="submit" class="btn btn--primary btn--lg" style="width: 100%;">
                                Odeslat zprávu
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <line x1="22" y1="2" x2="11" y2="13"/>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div>
                    <div style="background: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-xl);">
                        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                            Otevírací doba
                        </h2>
                        <ul style="display: flex; flex-direction: column; gap: var(--spacing-md);">
                            <?php foreach ($opening_hours as $day => $hours): ?>
                                <li style="display: flex; justify-content: space-between; align-items: center; padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--color-gray-200);">
                                    <span style="font-weight: 600; color: var(--color-gray-900);"><?php echo $day; ?></span>
                                    <span style="color: <?php echo $hours === 'ZAVŘENO' ? 'var(--color-error)' : 'var(--color-gray-700)'; ?>; font-weight: 500;">
                                        <?php echo $hours; ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div style="background: var(--color-primary); color: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg);">
                        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: var(--spacing-md);">
                            MÁME PRUŽNOU OTEVÍRACÍ DOBU
                        </h3>
                        <p style="margin-bottom: var(--spacing-lg); opacity: 0.9; line-height: 1.6;">
                            Volejte prosím předem, abychom se vám mohli plně věnovat a zajistili dostupnost vozidla, které vás zajímá.
                        </p>
                        <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>" class="btn btn--secondary btn--lg" style="width: 100%;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            Zavolat <?php echo PHONE; ?>
                        </a>
                    </div>
                </div>
            </div>

            <div style="background: var(--color-gray-100); padding: var(--spacing-xl); border-radius: var(--radius-lg); text-align: center);">
                <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: var(--spacing-md); color: var(--color-gray-900);">
                    Obchodní údaje
                </h3>
                <p style="color: var(--color-gray-700); line-height: 1.7; font-size: 0.9375rem;">
                    Společnost je zapsána v obchodním rejstříku, vedeným krajským soudem v Plzni oddíl C, vložka 25946
                </p>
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
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $feature['icon']; ?>" alt="">
                        </div>
                        <h3 class="feature-card__title">
                            <?php echo htmlspecialchars($feature['title']); ?>
                        </h3>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
