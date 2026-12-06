<?php
/**
 * Grunddesign för nya installationer
 *
 * Nya sajter får en färdig header, footer och en välkomstsida som startsida,
 * så att temat ser genomarbetat ut direkt efter installationen. Allt bygger på
 * färg- och typsnittsvariablerna från Customizern.
 *
 * Designen gäller bara nya installationer. Sajter som körde CoTheme före den
 * här versionen behåller den enkla reservheadern och reservfootern, eftersom en
 * uppdatering annars skulle ändra utseendet på kundsajter utan Themer-header.
 *
 * Valet sparas i alternativet cotheme_default_design:
 *   'modern'  – ny installation, får den nya designen
 *   'classic' – sajten fanns före uppdateringen, behåller det gamla utseendet
 *
 * Valet ligger i en option och inte i en theme_mod. Då följer det med när
 * sajten byter till ett kundtema under Utseende → Skapa kundtema.
 *
 * @package CoTheme
 */

defined('ABSPATH') || exit;


// ==========================================================================
// Flaggan: ny installation eller befintlig sajt
// ==========================================================================

/**
 * Temat aktiverades nyss: ge sajten den nya designen, om den inte redan har
 * fått ett värde (till exempel när en befintlig sajt byter till ett kundtema).
 */
add_action('after_switch_theme', function () {
	if (false === get_option('cotheme_default_design')) {
		add_option('cotheme_default_design', 'modern');
	}
});

/**
 * Sajten kör redan temat men saknar värde: den uppdaterades från en äldre
 * version och behåller det gamla utseendet.
 *
 * När temat nyss har aktiverats står theme_switched kvar tills WordPress kör
 * after_switch_theme (på init, prioritet 99). Då väntar vi, annars skulle en
 * ny installation felaktigt märkas som befintlig.
 */
add_action('init', function () {
	if (false === get_option('cotheme_default_design') && !get_option('theme_switched')) {
		add_option('cotheme_default_design', 'classic');
	}
}, 5);

/**
 * Använder sajten den nya grunddesignen?
 */
function cotheme_uses_modern_design(): bool {
	return 'modern' === get_option('cotheme_default_design', 'classic');
}

add_filter('body_class', function (array $classes): array {
	if (cotheme_uses_modern_design()) {
		$classes[] = 'cotheme-design-modern';
	}
	return $classes;
});


// ==========================================================================
// Stilar och skript
// ==========================================================================

add_action('wp_enqueue_scripts', function () {
	if (!cotheme_uses_modern_design()) {
		return;
	}

	$needs_header = !cotheme_should_hide_header() && !cotheme_themer_header_enabled();
	$needs_footer = !cotheme_should_hide_footer() && !cotheme_themer_footer_enabled();
	$is_welcome   = cotheme_is_welcome_page();

	if ($needs_header || $needs_footer || $is_welcome) {
		wp_enqueue_style('cotheme-default-design', COTHEME_URI . '/assets/css/default-design.css', ['cotheme-style'], COTHEME_VERSION);
	}

	if ($needs_header) {
		wp_enqueue_script('cotheme-navigation', COTHEME_URI . '/assets/js/navigation.js', [], COTHEME_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
	}
});


// ==========================================================================
// Header
// ==========================================================================

/**
 * Sajtens namn som textlogga, eller den uppladdade loggan.
 */
function cotheme_render_brand(): void {
	if (has_custom_logo()) {
		the_custom_logo();
		return;
	}
	?>
	<a class="cotheme-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php echo esc_html(get_bloginfo('name')); ?></a>
	<?php
}

/**
 * Header med sticky-läge och mobilmeny.
 *
 * Utan JavaScript visas menyn öppen även på mobil. navigation.js lägger till
 * klassen is-enhanced och fäller då ihop menyn bakom knappen.
 */
function cotheme_render_modern_header(): void {
	?>
	<header class="cotheme-header cotheme-header--modern">
		<div class="cotheme-container cotheme-header-inner">
			<div class="cotheme-logo">
				<?php cotheme_render_brand(); ?>
			</div>

			<button class="cotheme-menu-toggle" type="button" aria-expanded="false" aria-controls="cotheme-primary-nav" hidden>
				<span class="cotheme-menu-toggle-lines" aria-hidden="true"></span>
				<span class="cotheme-menu-toggle-label"><?php esc_html_e('Meny', 'cotheme'); ?></span>
			</button>

			<nav id="cotheme-primary-nav" class="cotheme-nav" aria-label="<?php esc_attr_e('Huvudmeny', 'cotheme'); ?>">
				<?php
				// Utan tilldelad meny visas sajtens sidor, så headern aldrig står tom.
				wp_nav_menu([
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'cotheme-menu',
					'depth'          => 3,
					'fallback_cb'    => 'cotheme_page_menu_fallback',
				]);
				?>
			</nav>
		</div>
	</header>
	<?php
}

/**
 * Reservmeny: sajtens sidor på översta nivån, i samma markup som wp_nav_menu.
 * Följer wp_nav_menus echo-argument, så att den går att hämta som sträng.
 *
 * @return string|void
 */
function cotheme_page_menu_fallback(array $args = []) {
	$pages = wp_list_pages([
		'depth'       => 1,
		'title_li'    => '',
		'echo'        => false,
		'number'      => 6,
		'sort_column' => 'menu_order, post_title',
	]);

	$html = '';
	if (!empty($pages)) {
		$class = !empty($args['menu_class']) ? $args['menu_class'] : 'menu';
		$html  = '<ul class="' . esc_attr($class) . '">' . $pages . '</ul>';
	}

	if (isset($args['echo']) && false === $args['echo']) {
		return $html;
	}
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_list_pages escapar själv.
}


// ==========================================================================
// Footer
// ==========================================================================

/**
 * Mörk footer i kolumner: sajtens namn och slogan, meny och widgets.
 * Footerns färger är brödtextens och bakgrundens, ombytta, så kontrasten
 * blir densamma som för brödtexten på sidan.
 */
function cotheme_render_modern_footer(): void {
	$tagline = get_bloginfo('description');
	?>
	<footer class="cotheme-footer cotheme-footer--modern">
		<div class="cotheme-container">
			<div class="cotheme-footer-columns">
				<div class="cotheme-footer-col cotheme-footer-col--brand">
					<a class="cotheme-footer-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php echo esc_html(get_bloginfo('name')); ?></a>
					<?php if ($tagline) : ?>
						<p class="cotheme-footer-tagline"><?php echo esc_html($tagline); ?></p>
					<?php endif; ?>
				</div>

				<?php
				$menu = wp_nav_menu([
					'theme_location' => has_nav_menu('footer') ? 'footer' : 'primary',
					'container'      => false,
					'menu_class'     => 'cotheme-footer-menu',
					'depth'          => 1,
					'fallback_cb'    => 'cotheme_page_menu_fallback',
					'echo'           => false,
				]);
				?>
				<?php if ($menu) : ?>
					<nav class="cotheme-footer-col" aria-label="<?php esc_attr_e('Footermeny', 'cotheme'); ?>">
						<h2 class="cotheme-footer-heading"><?php esc_html_e('Meny', 'cotheme'); ?></h2>
						<?php echo $menu; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_nav_menu escapar själv. ?>
					</nav>
				<?php endif; ?>

				<?php if (is_active_sidebar('footer-widgets')) : ?>
					<div class="cotheme-footer-col cotheme-footer-widgets">
						<?php dynamic_sidebar('footer-widgets'); ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="cotheme-footer-bottom">
				<p class="cotheme-footer-copy">
					&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?>
				</p>
				<?php
				$privacy = get_the_privacy_policy_link();
				if ($privacy) {
					echo '<p class="cotheme-footer-legal">' . $privacy . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- Escapas av WordPress.
				}
				?>
			</div>
		</div>
	</footer>
	<?php
}


// ==========================================================================
// Välkomstsida
// ==========================================================================

/**
 * Visas välkomstsidan? Den ersätter inläggslistan på startsidan så länge
 * ingen statisk startsida är vald under Inställningar → Läsning.
 *
 * En sajt som vill ha inläggen på startsidan stänger av den i child-temat:
 *   add_filter('cotheme_show_welcome_page', '__return_false');
 */
function cotheme_is_welcome_page(): bool {
	if (!cotheme_uses_modern_design()) {
		return false;
	}
	if (!is_front_page() || !is_home() || is_paged() || 'posts' !== get_option('show_on_front')) {
		return false;
	}
	return (bool) apply_filters('cotheme_show_welcome_page', true);
}

add_filter('template_include', function ($template) {
	if (cotheme_is_welcome_page()) {
		return COTHEME_DIR . '/template-parts/welcome.php';
	}
	return $template;
}, 20);
