<?php
require_once 'includes/config.php';
require_once 'data/vehicles.php';

$current_page = 'inventory';
$page_title = 'Nabídka vozů';
$meta_description = 'Aktuální nabídka ověřených ojetých vozidel v autobazaru AutoStory Plzeň. Široký výběr značek a modelů za výhodné ceny.';

include 'includes/header.php';
?>

<main>
    <section class="hero" style="min-height: 50vh; padding: var(--spacing-3xl) 0 var(--spacing-2xl);">
        <div class="container hero__container">
            <div class="hero__content">
                <h1 class="hero__title">
                    Naše <span>nabídka vozidel</span>
                </h1>
                <p class="hero__subtitle">
                    Vyberte si z našich aktuálně dostupných vozidel. Každé auto je pečlivě prověřeno.
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div style="background: var(--color-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-3xl);">
                <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                    Filtrování
                </h2>
                <form id="filterForm" method="GET">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="make" class="form-label">Značka</label>
                            <select name="make" id="make" class="form-select">
                                <option value="">Všechny značky</option>
                                <option value="volkswagen">Volkswagen</option>
                                <option value="skoda">Škoda</option>
                                <option value="nissan">Nissan</option>
                                <option value="ford">Ford</option>
                                <option value="opel">Opel</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="fuel" class="form-label">Palivo</label>
                            <select name="fuel" id="fuel" class="form-select">
                                <option value="">Všechny typy</option>
                                <option value="benzin">Benzín</option>
                                <option value="diesel">Diesel</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="price_max" class="form-label">Max. cena</label>
                            <select name="price_max" id="price_max" class="form-select">
                                <option value="">Bez omezení</option>
                                <option value="150000">do 150 000 Kč</option>
                                <option value="200000">do 200 000 Kč</option>
                                <option value="300000">do 300 000 Kč</option>
                                <option value="500000">do 500 000 Kč</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="year_min" class="form-label">Rok od</label>
                            <select name="year_min" id="year_min" class="form-select">
                                <option value="">Jakýkoliv</option>
                                <option value="2010">2010</option>
                                <option value="2012">2012</option>
                                <option value="2015">2015</option>
                                <option value="2018">2018</option>
                                <option value="2020">2020</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div style="margin-bottom: var(--spacing-lg);">
                <p style="color: var(--color-gray-600); font-size: 0.9375rem;">
                    Zobrazeno <strong><?php echo count($vehicles); ?></strong> vozidel
                </p>
            </div>

            <div class="vehicles-grid">
                <?php foreach ($vehicles as $vehicle): ?>
                    <article class="vehicle-card scroll-reveal">
                        <div class="vehicle-card__image">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $vehicle['id']; ?>/<?php echo $vehicle['main_image']; ?>"
                                 alt="<?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model'] . ' ' . $vehicle['variant']); ?>"
                                 loading="lazy">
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
        </div>
    </section>

    <section class="cta-banner">
        <div class="container cta-banner__container">
            <h2 class="cta-banner__title">Nenašli jste, co hledáte?</h2>
            <p class="cta-banner__text">
                Poptejte si u nás konkrétní vozidlo. Pomůžeme vám najít přesně to, co potřebujete.
            </p>
            <div class="cta-banner__actions">
                <a href="<?php echo BASE_URL; ?>poptavka.php" class="btn btn--secondary btn--lg">
                    Poptávkový formulář
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
