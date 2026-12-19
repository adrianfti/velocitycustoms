<?php
function velocity_render_site_header()
{
?>
	<header id="site-header" class="site-header">
		<div class="site-header__inner">

			<!-- Brand -->
			<a class="site-header__brand reveal-left" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
				<?php if (has_custom_logo()) : ?>
					<?php
					echo wp_get_attachment_image(
						get_theme_mod('custom_logo'),
						'full',
						false,
						array('class' => 'site-header__logo')
					);
					?>
				<?php else : ?>
					<span class="site-header__brand-mark" aria-hidden="true"></span>
					<span class="site-header__brand-text"><?php bloginfo('name'); ?></span>
				<?php endif; ?>
			</a>

			<!-- Primary navigation (Appearance > Menus > "Primary Menu") -->
			<nav id="primary-nav" class="site-nav" aria-label="<?php esc_attr_e('Primary', 'velocitycustoms'); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'site-nav__list',
						'depth'          => 3,
						'fallback_cb'    => false,
					)
				);
				?>

				<!-- CTA shown inside the mobile panel -->
				<a class="btn-cta site-nav__cta button-primary reveal" href="<?php echo esc_url(home_url('/quote/')); ?>">
					<?php esc_html_e('Get a quote', 'velocitycustoms'); ?>
				</a>
			</nav>

			<div class="site-header__actions">
				<!-- CTA shown on desktop -->
				<a class="header__cta button-primary reveal" href="<?php echo esc_url(home_url('/quote/')); ?>">
					<?php esc_html_e('Get a quote', 'velocitycustoms'); ?>
				</a>

				<!-- Mobile burger -->
				<button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle menu', 'velocitycustoms'); ?>">
					<span class="nav-toggle__bar"></span>
					<span class="nav-toggle__bar"></span>
					<span class="nav-toggle__bar"></span>
				</button>
			</div>

		</div>
	</header>
	<div class="site-header-spacer" aria-hidden="true"></div>

<?php
}
add_action('wp_body_open', 'velocity_render_site_header');
