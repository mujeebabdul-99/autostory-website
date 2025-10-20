<?php
require_once 'includes/config.php';

$current_page = 'purchase';
$page_title = 'Výkup vozu';
$meta_description = 'Vykoupíme váš vůz za férovou cenu. Ocenění zdarma, vyřízení na místě, platba ihned v hotovosti nebo na účet.';

include 'includes/header.php';
?>

<main>
    <section class="hero" style="min-height: 60vh;">
        <div class="container hero__container">
            <div class="hero__content">
                <h1 class="hero__title">
                    <span>Výkup</span> vašeho vozidla
                </h1>
                <p class="hero__subtitle">
                    Férové ocenění, rychlé vyřízení a okamžitá platba
                </p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div style="background: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-xl); margin-bottom: var(--spacing-3xl);">
                    <img src="<?php echo BASE_URL; ?>assets/images/purchase.jpg"
                         alt="Výkup vozidel"
                         style="width: 100%; height: auto; border-radius: var(--radius-lg); margin-bottom: var(--spacing-2xl);">

                    <div style="display: grid; gap: var(--spacing-2xl);">
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: var(--spacing-md); color: var(--color-primary);">
                                Výkup aut za hotové
                            </h2>
                            <p style="line-height: 1.8; color: var(--color-gray-700);">
                                Nabízíme okamžitý výkup vašeho vozidla za férovou tržní cenu. Platba probíhá ihned v hotovosti nebo převodem na účet dle vaší volby. Ocenění vozidla je zdarma a nezávazné.
                            </p>
                        </div>

                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: var(--spacing-md); color: var(--color-primary);">
                                Výkup aut na protiúčet
                            </h2>
                            <p style="line-height: 1.8; color: var(--color-gray-700);">
                                Máte zájem o některý z našich vozů? Můžeme vykoupit váš současný vůz a započítat jeho hodnotu na protiúčet při nákupu jiného vozidla z naší nabídky. Ušetříte čas i peníze.
                            </p>
                        </div>

                        <div style="background: var(--color-gray-100); padding: var(--spacing-xl); border-radius: var(--radius-md);">
                            <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: var(--spacing-md); color: var(--color-gray-900);">
                                Jaké doklady potřebujete
                            </h2>
                            <ul style="display: flex; flex-direction: column; gap: var(--spacing-sm); list-style: none;">
                                <li style="display: flex; align-items: start; gap: var(--spacing-sm);">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--color-primary); flex-shrink: 0; margin-top: 2px;" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <span style="color: var(--color-gray-700);">Velkýtechnický průkaz vozidla</span>
                                </li>
                                <li style="display: flex; align-items: start; gap: var(--spacing-sm);">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--color-primary); flex-shrink: 0; margin-top: 2px;" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <span style="color: var(--color-gray-700);">Platný občanský průkaz majitele</span>
                                </li>
                                <li style="display: flex; align-items: start; gap: var(--spacing-sm);">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--color-primary); flex-shrink: 0; margin-top: 2px;" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <span style="color: var(--color-gray-700);">Servisní knížka (pokud je k dispozici)</span>
                                </li>
                                <li style="display: flex; align-items: start; gap: var(--spacing-sm);">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--color-primary); flex-shrink: 0; margin-top: 2px;" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <span style="color: var(--color-gray-700);">Sada klíčů od vozidla</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div style="background: var(--color-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                    <h2 style="font-size: 1.75rem; font-weight: 700; margin-bottom: var(--spacing-lg); color: var(--color-gray-900);">
                        Nabízím vozidlo
                    </h2>

                    <form method="POST" action="" enctype="multipart/form-data">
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
                                Informace o vozidle
                            </h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="make" class="form-label">Značka *</label>
                                    <input type="text" id="make" name="make" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="model" class="form-label">Model *</label>
                                    <input type="text" id="model" name="model" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="year" class="form-label">Rok výroby *</label>
                                    <input type="number" id="year" name="year" class="form-input" min="1990" max="2025" required>
                                </div>
                                <div class="form-group">
                                    <label for="mileage" class="form-label">Počet km *</label>
                                    <input type="number" id="mileage" name="mileage" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="fuel" class="form-label">Palivo *</label>
                                    <select id="fuel" name="fuel" class="form-select" required>
                                        <option value="">Vyberte palivo</option>
                                        <option value="benzin">Benzín</option>
                                        <option value="diesel">Diesel</option>
                                        <option value="lpg">LPG</option>
                                        <option value="hybrid">Hybrid</option>
                                        <option value="elektro">Elektro</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="price" class="form-label">Požadovaná cena</label>
                                    <input type="text" id="price" name="price" class="form-input" placeholder="Vaše cenová představa">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="description" class="form-label">Popis vozu</label>
                                <textarea id="description" name="description" class="form-textarea" rows="4" placeholder="Popište stav vozidla, výbavu, servis..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="photos" class="form-label">Fotografie vozidla</label>
                                <input type="file" id="photos" name="photos[]" class="form-input" multiple accept="image/*">
                                <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-top: var(--spacing-xs);">
                                    Je nutné vybrat všechny fotografie najednou. Max. 10 fotografií.
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn--primary btn--lg" style="width: 100%;">
                            Odeslat poptávku
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </button>
                    </form>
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
