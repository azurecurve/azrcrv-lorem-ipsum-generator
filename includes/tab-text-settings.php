<?php
/**
 * Text Options tab content.
 */

/**
 * Declare the Namespace.
 */
namespace azurecurve\LoremIpsumGenerator;

$tab_text_label = esc_html__( 'Text Options', 'azrcrv-lig' );

ob_start();
?>
<table class="form-table azrcrv-settings">

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Text', 'azrcrv-lig' ); ?></h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="text-before"><?php esc_html_e( 'Before Text', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<textarea name="text-before" id="text-before" rows="5" cols="50" class="large-text"><?php echo esc_textarea( $options['text']['before'] ); ?></textarea>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="text-after"><?php esc_html_e( 'After Text', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<textarea name="text-after" id="text-after" rows="5" cols="50" class="large-text"><?php echo esc_textarea( $options['text']['after'] ); ?></textarea>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Labels', 'azrcrv-lig' ); ?></h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="label-word-count"><?php esc_html_e( 'Word Count Label', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<input name="label-word-count" type="text" id="label-word-count" value="<?php echo esc_attr( $options['labels']['word-count'] ); ?>" class="regular-text" />
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="label-paragraph-count"><?php esc_html_e( 'Paragraph Count Label', 'azrcrv-lig' ); ?></label>
		</th>
		<td>
			<input name="label-paragraph-count" type="text" id="label-paragraph-count" value="<?php echo esc_attr( $options['labels']['paragraph-count'] ); ?>" class="regular-text" />
		</td>
	</tr>

</table>
<?php
$tab_text = ob_get_clean();
