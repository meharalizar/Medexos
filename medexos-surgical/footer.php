<?php
/**
 * Medexos Surgical Footer Template.
 * Enforces strictly one footer per page: renders assigned Shared Layout when valid,
 * or falls back seamlessly to active Footer Columns 1–4 widgets / Theme Options defaults.
 *
 * @package Medexos_Surgical
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
</main>

<?php
if (!medexos_render_assigned_layout('quality')) {
	get_template_part('inc/prefooter-credentials');
}

if (!medexos_render_assigned_layout('footer')) {
	echo medexos_render_footer_component(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
?>

<?php wp_footer(); ?>
</body>
</html>
