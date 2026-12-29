<?php
/**
 * Lorem Ipsum Options tab content.
 */

/**
 * Declare the Namespace.
 */
namespace azurecurve\LoremIpsumGenerator;

$tab_settings_label = esc_html__( 'Lorem Ipsum Options', 'azrcrv-lig' );

ob_start();
?>
<table class="form-table azrcrv-settings">

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Lorem Ipsum', 'azrcrv-lig' ); ?></h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<?php esc_html_e( 'Start with "Lorem ipsum dolor sit amet"', 'azrcrv-lig' ); ?>
		</th>
		<td>
			<input name="start-with-lorem" type="checkbox" id="start-with-lorem" value="1" <?php checked( '1', $options['lorem-ipsum']['start-with-lorem'] ); ?> />
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="word-count"><?php esc_html_e( 'Default Number of Words', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<input name="word-count" type="number" min="1" max="5000" step="1" id="word-count" value="<?php echo esc_attr( $options['lorem-ipsum']['word-count'] ); ?>" class="small-text" />
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="maximum-word-count"><?php esc_html_e( 'Maximum Number of Words', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<input name="maximum-word-count" type="number" min="1" max="5000" step="1" id="maximum-word-count" value="<?php echo esc_attr( $options['lorem-ipsum']['maximum-word-count'] ); ?>" class="small-text" />
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="paragraph-count"><?php esc_html_e( 'Default Number of Paragraphs', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<input name="paragraph-count" type="number" min="1" max="100" step="1" id="paragraph-count" value="<?php echo esc_attr( $options['lorem-ipsum']['paragraph-count'] ); ?>" class="small-text" />
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="maximum-paragraph-count"><?php esc_html_e( 'Maximum Number of Paragraphs', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<input name="maximum-paragraph-count" type="number" min="1" max="100" step="1" id="maximum-paragraph-count" value="<?php echo esc_attr( $options['lorem-ipsum']['maximum-paragraph-count'] ); ?>" class="small-text" />
		</td>
	</tr>

</table>
<?php
$tab_settings = ob_get_clean();
