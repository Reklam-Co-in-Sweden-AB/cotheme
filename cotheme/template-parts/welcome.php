<?php
/**
 * Välkomstsida — visas som startsida på nya installationer tills en statisk
 * startsida väljs under Inställningar → Läsning. Se inc/default-design.php.
 *
 * Sidan visar temats typografi och färger i några typiska sektioner. Inloggade
 * med rätt behörighet ser dessutom en kom igång-ruta med länkar till adminpanelen.
 *
 * @package CoTheme
 */

defined('ABSPATH') || exit;

$cotheme_site_name = get_bloginfo('name');
$cotheme_tagline   = get_bloginfo('description');
$cotheme_can_edit  = current_user_can('edit_theme_options');

get_header();
?>

<main id="main-content" class="cotheme-content cotheme-welcome">

	<section class="cotheme-welcome-hero" aria-labelledby="cotheme-hero-title">
		<div class="cotheme-welcome-hero-glow" aria-hidden="true"></div>
		<div class="cotheme-container">
			<p class="cotheme-eyebrow"><?php esc_html_e('Välkommen', 'cotheme'); ?></p>
			<h1 id="cotheme-hero-title" class="cotheme-welcome-title"><?php echo esc_html($cotheme_site_name); ?></h1>
			<p class="cotheme-welcome-lead">
				<?php
				if ($cotheme_tagline) {
					echo esc_html($cotheme_tagline);
				} else {
					esc_html_e('En ny webbplats tar form. Snart fylls den här sidan med innehåll, i sajtens egna färger och typsnitt.', 'cotheme');
				}
				?>
			</p>
			<?php if ($cotheme_can_edit) : ?>
				<div class="cotheme-welcome-actions">
					<a class="cotheme-btn" href="<?php echo esc_url(admin_url('post-new.php?post_type=page')); ?>"><?php esc_html_e('Skapa startsidan', 'cotheme'); ?></a>
					<a class="cotheme-btn cotheme-btn--ghost" href="<?php echo esc_url(admin_url('customize.php?autofocus[panel]=cotheme_panel')); ?>"><?php esc_html_e('Öppna stilguiden', 'cotheme'); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ($cotheme_can_edit) : ?>
		<section class="cotheme-welcome-setup" aria-labelledby="cotheme-setup-title">
			<div class="cotheme-container">
				<div class="cotheme-welcome-setup-head">
					<h2 id="cotheme-setup-title"><?php esc_html_e('Kom igång med CoTheme', 'cotheme'); ?></h2>
					<p><?php esc_html_e('Den här välkomstsidan visas tills du väljer en egen startsida. Rutan syns bara för dig som är inloggad.', 'cotheme'); ?></p>
				</div>
				<ol class="cotheme-welcome-steps">
					<li>
						<a href="<?php echo esc_url(admin_url('customize.php?autofocus[panel]=cotheme_panel')); ?>">
							<strong><?php esc_html_e('Färger och typsnitt', 'cotheme'); ?></strong>
							<span><?php esc_html_e('Ställ in varumärkets färger och typsnitt i Customizern.', 'cotheme'); ?></span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url(admin_url('customize.php?autofocus[section]=title_tagline')); ?>">
							<strong><?php esc_html_e('Logga och namn', 'cotheme'); ?></strong>
							<span><?php esc_html_e('Ladda upp loggan och skriv sajtens namn och slogan.', 'cotheme'); ?></span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>">
							<strong><?php esc_html_e('Menyer', 'cotheme'); ?></strong>
							<span><?php esc_html_e('Skapa en huvudmeny och en footermeny.', 'cotheme'); ?></span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url(admin_url('options-reading.php')); ?>">
							<strong><?php esc_html_e('Egen startsida', 'cotheme'); ?></strong>
							<span><?php esc_html_e('Bygg en sida i Beaver Builder och välj den som startsida.', 'cotheme'); ?></span>
						</a>
					</li>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<section class="cotheme-welcome-section" aria-labelledby="cotheme-features-title">
		<div class="cotheme-container">
			<div class="cotheme-welcome-section-head">
				<p class="cotheme-eyebrow"><?php esc_html_e('Exempel på innehåll', 'cotheme'); ?></p>
				<h2 id="cotheme-features-title"><?php esc_html_e('Så här kan sidan se ut', 'cotheme'); ?></h2>
			</div>
			<div class="cotheme-welcome-cards">
				<article class="cotheme-welcome-card">
					<span class="cotheme-welcome-card-number" aria-hidden="true">01</span>
					<h3><?php esc_html_e('Ett tydligt erbjudande', 'cotheme'); ?></h3>
					<p><?php esc_html_e('Berätta kort vad ni gör och för vem. Tre korta kort som de här räcker långt.', 'cotheme'); ?></p>
				</article>
				<article class="cotheme-welcome-card">
					<span class="cotheme-welcome-card-number" aria-hidden="true">02</span>
					<h3><?php esc_html_e('Rubriker som bär', 'cotheme'); ?></h3>
					<p><?php esc_html_e('Rubriker och brödtext använder typsnitten och storlekarna från Customizern, på alla skärmstorlekar.', 'cotheme'); ?></p>
				</article>
				<article class="cotheme-welcome-card">
					<span class="cotheme-welcome-card-number" aria-hidden="true">03</span>
					<h3><?php esc_html_e('Färger som följer med', 'cotheme'); ?></h3>
					<p><?php esc_html_e('Varumärkets färger blir variabler som både temat och Beaver Builder använder.', 'cotheme'); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section class="cotheme-welcome-section cotheme-welcome-split" aria-labelledby="cotheme-split-title">
		<div class="cotheme-container cotheme-welcome-split-inner">
			<div>
				<p class="cotheme-eyebrow"><?php esc_html_e('Byggt för Beaver Builder', 'cotheme'); ?></p>
				<h2 id="cotheme-split-title"><?php esc_html_e('En ren grund att bygga vidare på', 'cotheme'); ?></h2>
				<p><?php esc_html_e('Temat sköter typografi, färger och prestanda. Sidorna byggs i Beaver Builder, och header och footer kan bytas mot egna layouter i Beaver Themer.', 'cotheme'); ?></p>
			</div>
			<blockquote>
				<p><?php esc_html_e('Bra design märks inte. Den gör bara att allt annat fungerar.', 'cotheme'); ?></p>
				<cite><?php esc_html_e('Exempel på ett citat', 'cotheme'); ?></cite>
			</blockquote>
		</div>
	</section>

</main>

<?php
get_footer();
