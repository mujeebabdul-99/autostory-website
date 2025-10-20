<?php
require_once 'includes/config.php';
require_once 'data/vehicles.php';

$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$vehicle = getVehicleById($vehicle_id);

if (!$vehicle) {
    header('Location: ' . BASE_URL . 'nabidka.php');
    exit;
}

$current_page = 'inventory';
$page_title = $vehicle['make'] . ' ' . $vehicle['model'] . ' ' . $vehicle['variant'];
$meta_description = $vehicle['make'] . ' ' . $vehicle['model'] . ' - ' . formatPrice($vehicle['price']) . ', rok ' . $vehicle['year'] . ', ' . formatMileage($vehicle['mileage']);

include 'includes/header.php';
?>

<main>
    <section class="section" style="margin-top: 80px;">
        <div class="container">
            <nav aria-label="Breadcrumb" style="margin-bottom: var(--spacing-xl);">
                <ol style="display: flex; gap: var(--spacing-sm); font-size: 0.875rem; color: var(--color-gray-600); flex-wrap: wrap;">
                    <li><a href="<?php echo BASE_URL; ?>" style="color: var(--color-primary);">Domů</a></li>
                    <li>/</li>
                    <li><a href="<?php echo BASE_URL; ?>nabidka.php" style="color: var(--color-primary);">Nabídka</a></li>
                    <li>/</li>
                    <li><?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?></li>
                </ol>
            </nav>

            <div style="display: grid; grid-template-columns: 1fr; gap: var(--spacing-3xl); margin-bottom: var(--spacing-3xl);">
                <div>
                    <div class="vehicle-gallery" style="margin-bottom: var(--spacing-xl);">
                        <div class="vehicle-gallery__main" style="margin-bottom: var(--spacing-md); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-xl); aspect-ratio: 4/3; background: var(--color-gray-200);">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $vehicle['id']; ?>/<?php echo $vehicle['main_image']; ?>"
                                 alt="<?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model'] . ' ' . $vehicle['variant']); ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        <div class="vehicle-gallery__thumbnails" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: var(--spacing-sm);">
                            <?php for ($i = 0; $i < min(8, $vehicle['images']); $i++): ?>
                                <button class="vehicle-gallery__thumbnail <?php echo $i === 0 ? 'active' : ''; ?>"
                                        style="border: 2px solid <?php echo $i === 0 ? 'var(--color-primary)' : 'var(--color-gray-300)'; ?>; border-radius: var(--radius-sm); overflow: hidden; aspect-ratio: 4/3; background: var(--color-gray-200); cursor: pointer; transition: all var(--transition-base);"
                                        onmouseover="this.style.borderColor='var(--color-primary)'"
                                        onmouseout="if (!this.classList.contains('active')) this.style.borderColor='var(--color-gray-300)'">
                                    <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $vehicle['id']; ?>/<?php echo $i; ?>.jpg"
                                         alt="<?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?> - fotografie <?php echo $i + 1; ?>"
                                         loading="lazy"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                </button>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div>
                    <h1 style="font-size: clamp(2rem, 4vw, 2.5rem); font-weight: 800; line-height: 1.2; margin-bottom: var(--spacing-md); color: var(--color-gray-900);">
                        <?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?>
                    </h1>
                    <p style="font-size: 1.25rem; color: var(--color-gray-600); margin-bottom: var(--spacing-xl);">
                        <?php echo htmlspecialchars($vehicle['variant']); ?>
                    </p>

                    <div style="display: flex; align-items: baseline; gap: var(--spacing-md); margin-bottom: var(--spacing-2xl); padding-bottom: var(--spacing-2xl); border-bottom: 2px solid var(--color-gray-200);">
                        <div style="font-size: 3rem; font-weight: 800; color: var(--color-primary); line-height: 1;">
                            <?php echo formatPrice($vehicle['price']); ?>
                        </div>
                        <div style="font-size: 0.875rem; color: var(--color-gray-600);">
                            s DPH
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--spacing-lg); margin-bottom: var(--spacing-2xl);">
                        <div style="padding: var(--spacing-lg); background: var(--color-gray-100); border-radius: var(--radius-md);">
                            <div style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: var(--spacing-xs);">Rok výroby</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-gray-900);"><?php echo $vehicle['year']; ?></div>
                        </div>
                        <div style="padding: var(--spacing-lg); background: var(--color-gray-100); border-radius: var(--radius-md);">
                            <div style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: var(--spacing-xs);">Stav km</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-gray-900);"><?php echo formatMileage($vehicle['mileage']); ?></div>
                        </div>
                        <div style="padding: var(--spacing-lg); background: var(--color-gray-100); border-radius: var(--radius-md);">
                            <div style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: var(--spacing-xs);">Palivo</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-gray-900);"><?php echo htmlspecialchars($vehicle['fuel']); ?></div>
                        </div>
                        <div style="padding: var(--spacing-lg); background: var(--color-gray-100); border-radius: var(--radius-md);">
                            <div style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: var(--spacing-xs);">Převodovka</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-gray-900);"><?php echo htmlspecialchars($vehicle['transmission']); ?></div>
                        </div>
                        <div style="padding: var(--spacing-lg); background: var(--color-gray-100); border-radius: var(--radius-md);">
                            <div style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: var(--spacing-xs);">Výkon</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-gray-900);"><?php echo $vehicle['power']; ?> kW</div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>" class="btn btn--primary btn--lg" style="width: 100%;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            Zavolat <?php echo PHONE; ?>
                        </a>
                        <a href="<?php echo BASE_URL; ?>kontakt.php" class="btn btn--secondary btn--lg" style="width: 100%;">
                            Kontaktovat prodávajícího
                        </a>
                    </div>
                </div>
            </div>

            <div style="background: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-2xl);">
                <h2 style="font-size: 1.75rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                    Popis vozidla
                </h2>
                <p style="line-height: 1.8; color: var(--color-gray-700);">
                    <?php echo nl2br(htmlspecialchars($vehicle['description'])); ?>
                </p>
            </div>

            <div style="background: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                <h2 style="font-size: 1.75rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                    Výbava vozidla
                </h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: var(--spacing-sm);">
                    <?php
                    $features_list = array_map('trim', explode(',', $vehicle['features']));
                    foreach ($features_list as $feature):
                    ?>
                        <div style="display: flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-sm); color: var(--color-gray-700);">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--color-primary); flex-shrink: 0;" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <span><?php echo htmlspecialchars($feature); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-banner">
        <div class="container cta-banner__container">
            <h2 class="cta-banner__title">Máte zájem o tento vůz?</h2>
            <p class="cta-banner__text">
                Kontaktujte nás telefonicky nebo emailem. Rádi zodpovíme všechny vaše dotazy a domluvíme si termín prohlídky.
            </p>
            <div class="cta-banner__actions">
                <a href="tel:<?php echo str_replace(' ', '', PHONE); ?>" class="btn btn--secondary btn--lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Zavolat
                </a>
                <a href="<?php echo BASE_URL; ?>kontakt.php" class="btn btn--secondary btn--lg">
                    Napsat email
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
