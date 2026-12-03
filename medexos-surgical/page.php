<?php
/**
 * Standard WordPress Page Template with optional Catalogue Sidebar support
 * (hidden automatically when empty).
 *
 * @package Medexos_Surgical
 */

if (!defined('ABSPATH')) {
	exit;
}

if (medexos_uses_page_builder()) {
	require get_template_directory() . '/templates/elementor-full-width.php';
	return;
}

get_header();

$has_cat_sidebar = medexos_is_catalogue_context() && medexos_sidebar_has_real_widgets('medexos-catalogue-sidebar');
?>
<div class="<?php echo $has_cat_sidebar ? 'mx-catalogue-with-sidebar' : ''; ?>">
	<section class="content panel">
		<?php while (have_posts()) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	</section>
	<?php if ($has_cat_sidebar) : ?>
		<aside class="mx-catalogue-sidebar" aria-label="<?php esc_attr_e('Catalogue sidebar', 'medexos'); ?>">
			<?php dynamic_sidebar('medexos-catalogue-sidebar'); ?>
		</aside>
	<?php endif; ?>
</div>
<?php
get_footer();
