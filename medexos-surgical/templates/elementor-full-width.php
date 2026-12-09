<?php
/**
 * Template Name: Medexos Full Width
 * Template Post Type: page
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

$has_cat_sidebar = medexos_is_catalogue_context() && medexos_sidebar_has_real_widgets('medexos-catalogue-sidebar');
if ($has_cat_sidebar) :
	?>
	<div class="mx-catalogue-with-sidebar">
		<div class="mx-catalogue-main">
			<?php
			while (have_posts()) {
				the_post();
				the_content();
			}
			?>
		</div>
		<aside class="mx-catalogue-sidebar" aria-label="<?php esc_attr_e('Catalogue sidebar', 'medexos'); ?>">
			<?php dynamic_sidebar('medexos-catalogue-sidebar'); ?>
		</aside>
	</div>
	<?php
else :
	while (have_posts()) {
		the_post();
		the_content();
	}
endif;

get_footer();
