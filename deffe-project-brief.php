<?php
/**
 * Plugin Name: Deffe Project Brief
 * Plugin URI: https://github.com/oden-wq/deffe-project-brief-wordpress
 * Description: Create a downloadable Markdown project brief from your own goals, scope and acceptance criteria. No AI calls or uploads.
 * Version: 1.0.2
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: WebFinance
 * Author URI: https://deffe.com/
 * License: MIT
 * License URI: https://opensource.org/license/mit/
 * Text Domain: deffe-project-brief
 *
 * @package deffe_project_brief
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the local widget assets. */
function deffe_project_brief_register_assets() {
	wp_register_style( 'deffe-project-brief', plugins_url( 'assets/widget.css', __FILE__ ), array(), '1.0.2' );
	wp_register_script( 'deffe-project-brief', plugins_url( 'assets/widget.js', __FILE__ ), array(), '1.0.2', true );
}
add_action( 'wp_enqueue_scripts', 'deffe_project_brief_register_assets' );

/**
 * Render an independent local-only calculator.
 *
 * @param array $atts Shortcode attributes.
 * @return string Widget HTML.
 */
function deffe_project_brief_render( $atts = array() ) {
	$atts = shortcode_atts( array( 'show_link' => 'no' ), $atts, 'deffe_project_brief' );
	deffe_project_brief_register_assets();
	wp_enqueue_style( 'deffe-project-brief' );
	wp_enqueue_script( 'deffe-project-brief' );
	$messages = array(
		'invalid' => __( 'Enter a project name.', 'deffe-project-brief' ),
		'audience' => __( 'Audience', 'deffe-project-brief' ),
		'goals' => __( 'Goals', 'deffe-project-brief' ),
		'deliverables' => __( 'Deliverables', 'deffe-project-brief' ),
		'constraints' => __( 'Constraints and exclusions', 'deffe-project-brief' ),
		'acceptance' => __( 'Acceptance criteria', 'deffe-project-brief' ),
		'risks' => __( 'Risks and assumptions', 'deffe-project-brief' ),
		'owners' => __( 'Decision-makers', 'deffe-project-brief' ),
		'review' => __( 'Review date', 'deffe-project-brief' ),
		'open' => __( 'To be decided.', 'deffe-project-brief' ),
		'ready' => __( 'Result ready.', 'deffe-project-brief' ),
		'empty' => __( 'Enter your values, then select Calculate.', 'deffe-project-brief' ),
		'calculate' => __( 'Calculate', 'deffe-project-brief' ),
		'download' => __( 'Download result', 'deffe-project-brief' ),
		'noscript' => __( 'JavaScript is needed for this local calculator. No inputs are sent to a server.', 'deffe-project-brief' ),
	);
	ob_start();
	?>
<section class="wfp-tool wp-exclude-emoji deffe_project_brief-tool" aria-label="<?php echo esc_attr__( 'Deffe Project Brief', 'deffe-project-brief' ); ?>" data-messages="<?php echo esc_attr( wp_json_encode( $messages ) ); ?>">
<h3><?php esc_html_e( 'Deffe Project Brief', 'deffe-project-brief' ); ?></h3>
<p><?php esc_html_e( 'This template uses only what you enter. It does not call AI or invent requirements. Download and review the brief before sharing it; nothing is stored by the plugin.', 'deffe-project-brief' ); ?></p>
<form>
<label><span><?php esc_html_e( 'Project name', 'deffe-project-brief' ); ?></span><input data-field="project" type="text" value="Community lunch guide" maxlength="160" required></label>
<label><span><?php esc_html_e( 'Audience', 'deffe-project-brief' ); ?></span><input data-field="audience" type="text" value="Local residents" maxlength="400" required></label>
<label class="wfp-wide"><span><?php esc_html_e( 'Goals — one per line', 'deffe-project-brief' ); ?></span><textarea data-field="goals" maxlength="4000" rows="3">Help visitors compare nearby lunch options</textarea></label>
<label class="wfp-wide"><span><?php esc_html_e( 'Deliverables — one per line', 'deffe-project-brief' ); ?></span><textarea data-field="deliverables" maxlength="4000" rows="3">Clickable prototype
Accessible mobile layout</textarea></label>
<label class="wfp-wide"><span><?php esc_html_e( 'Constraints and exclusions', 'deffe-project-brief' ); ?></span><textarea data-field="constraints" maxlength="4000" rows="3">Use public menu information only</textarea></label>
<label class="wfp-wide"><span><?php esc_html_e( 'Acceptance criteria', 'deffe-project-brief' ); ?></span><textarea data-field="success" maxlength="4000" rows="3">A visitor can compare three options without an account</textarea></label>
<div class="wfp-wide wfp-actions"><button type="submit"><?php esc_html_e( 'Calculate', 'deffe-project-brief' ); ?></button><button type="button" data-action="download" disabled><?php esc_html_e( 'Download result', 'deffe-project-brief' ); ?></button></div>
</form>
<p class="wfp-error wp-exclude-emoji" role="alert" data-error></p>
<div class="wfp-result"><p class="wp-exclude-emoji" role="status" aria-live="polite" data-status><?php esc_html_e( 'Enter your values, then select Calculate.', 'deffe-project-brief' ); ?></p><textarea class="wp-exclude-emoji" data-result readonly aria-label="<?php echo esc_attr__( 'Calculated result', 'deffe-project-brief' ); ?>" hidden></textarea></div>
<noscript><p><?php esc_html_e( 'JavaScript is needed for this local calculator. No inputs are sent to a server.', 'deffe-project-brief' ); ?></p></noscript>
<?php if ( in_array( strtolower( $atts['show_link'] ), array( 'yes', 'true', '1' ), true ) ) : ?>
<p><a href="https://deffe.com/"><?php esc_html_e( 'Deffe — build and develop your website project', 'deffe-project-brief' ); ?></a></p>
<?php endif; ?>
</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'deffe_project_brief', 'deffe_project_brief_render' );
