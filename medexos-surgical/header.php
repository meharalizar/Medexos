<?php
/**
 * Medexos Surgical Header Template.
 * Enforces strictly one header per page: renders assigned Shared Layout when valid,
 * or falls back seamlessly to the configurable Theme Options header.
 *
 * @package Medexos_Surgical
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e('Skip to content', 'medexos'); ?></a>

<?php
if (!medexos_render_assigned_layout('header')) {
	echo medexos_render_header_component(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
?>

<main id="main" class="wrap">
