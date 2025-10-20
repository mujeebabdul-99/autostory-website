<?php
require_once 'includes/config.php';

$current_page = 'demand';
$page_title = 'Poptávám vozidlo';
$meta_description = 'Nenašli jste, co hledáte? Poptejte si u nás konkrétní vozidlo. Pomůžeme vám najít přesně to, co potřebujete.';

include 'includes/header.php';
?>

<main>
    <section class="hero" style="min-height: 50vh; padding: var(--spacing-3xl) 0 var(--spacing-2xl);">
        <div class="container hero__container">
            <div class="hero__content">
                <h1 class="hero__title">
                    <span>Poptávám</span> vozidlo
                </h1>
                <p class="hero__subtitle">
                    Pomůžeme vám najít přesně to, co hledáte
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div style="background: var(--color-gray-100); padding: var(--spacing-2xl); border-radius: var(--radius-lg); margin-bottom: var(--spacing-2xl);">
                    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: var(--spacing-md); color: var(--color-gray-900);">
                        Hledáte konkrétní vozidlo?
                    </h2>
                    <p style="line-height: 1.7; color: var(--color-gray-700);">
                        Vyplňte formulář níže a my se pokusíme pro vás najít vozidlo přesně podle vašich představ.
                        Máme rozsáhlou síť kontaktů a přístup k vozidlům, která nejsou běžně v naší standardní nabídce.
                    </p>
                </div>

                <div style="background: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                    <h2 style="font-size: 1.75rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                        Poptávkový formulář
                    </h2>

                    <form method="POST" action="">
                        <div style="margin-bottom: var(--spacing-2xl);">
                            <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                                Informace o Vás
                            </h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name" class="form-label">Jméno a příjmení *</label>
                                    <input type="text" id="name" name="name" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone" class="form-label">Telefon *</label>
                                    <input type="tel" id="phone" name="phone" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" id="email" name="email" class="form-input" required>
                                </div>
                            </div>
                        </div>

                        <div style="margin-bottom: var(--spacing-2xl);">
                            <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                                Informace o hledaném vozidle
                            </h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="make" class="form-label">Značka *</label>
                                    <input type="text" id="make" name="make" class="form-input" placeholder="např. Volkswagen" required>
                                </div>
                                <div class="form-group">
                                    <label for="model" class="form-label">Model</label>
                                    <input type="text" id="model" name="model" class="form-input" placeholder="např. Golf">
                                </div>
                                <div class="form-group">
                                    <label for="year_from" class="form-label">Rok výroby od</label>
                                    <select id="year_from" name="year_from" class="form-select">
                                        <option value="">Nerozhoduje</option>
                                        <?php for ($y = date('Y'); $y >= 2000; $y--): ?>
                                            <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="year_to" class="form-label">Rok výroby do</label>
                                    <select id="year_to" name="year_to" class="form-select">
                                        <option value="">Nerozhoduje</option>
                                        <?php for ($y = date('Y'); $y >= 2000; $y--): ?>
                                            <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="fuel" class="form-label">Palivo</label>
                                    <select id="fuel" name="fuel" class="form-select">
                                        <option value="">Nerozhoduje</option>
                                        <option value="benzin">Benzín</option>
                                        <option value="diesel">Diesel</option>
                                        <option value="lpg">LPG</option>
                                        <option value="hybrid">Hybrid</option>
                                        <option value="elektro">Elektro</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="transmission" class="form-label">Převodovka</label>
                                    <select id="transmission" name="transmission" class="form-select">
                                        <option value="">Nerozhoduje</option>
                                        <option value="manualni">Manuální</option>
                                        <option value="automaticka">Automatická</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="price_from" class="form-label">Cena od (Kč)</label>
                                    <input type="number" id="price_from" name="price_from" class="form-input" placeholder="např. 100000">
                                </div>
                                <div class="form-group">
                                    <label for="price_to" class="form-label">Cena do (Kč)</label>
                                    <input type="number" id="price_to" name="price_to" class="form-input" placeholder="např. 300000">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="notes" class="form-label">Další požadavky</label>
                                <textarea id="notes" name="notes" class="form-textarea" rows="4" placeholder="Popište další požadavky na vozidlo (výbava, barva, stav...)"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn--primary btn--lg" style="width: 100%;">
                            Odeslat poptávku
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </button>

                        <p style="text-align: center; margin-top: var(--spacing-lg); font-size: 0.875rem; color: var(--color-gray-600);">
                            Odesláním formuláře souhlasíte se zpracováním osobních údajů za účelem zpracování poptávky.
                        </p>
                    </form>
                </div>

                <div style="background: var(--color-primary); color: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); margin-top: var(--spacing-2xl); text-align: center;">
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: var(--spacing-md);">
                        Nebo nás kontaktujte přímo
                    </h3>
                    <p style="margin-bottom: var(--spacing-lg); opacity: 0.9;">
                        Preferujete telefonický kontakt? Zavolejte nám a společně najdeme ideální vozidlo pro vás.
                    </p>
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: var(--spacing-md);">
                        <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>" class="btn btn--secondary btn--lg">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <?php echo PHONE; ?>
                        </a>
                        <a href="mailto:<?php echo EMAIL; ?>" class="btn btn--secondary btn--lg">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <?php echo EMAIL; ?>
                        </a>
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
