<?php
/**
 * Instructions tab content.
 */

/**
 * Declare the Namespace.
 */
namespace azurecurve\LoremIpsumGenerator;

$tab_instructions_label = esc_html__( 'Instructions', 'azrcrv-lig' );

ob_start();
?>
<table class="form-table azrcrv-settings">

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading"><?php esc_html_e( 'Lorem Ipsum Generator Shortcode', 'azrcrv-lig' ); ?></h2>
		</th>
	</tr>

	<tr>
		<td scope="row" colspan="2">
			<p><?php esc_html_e( 'Use the following shortcode to display the lorem ipsum generator on any page or post:', 'azrcrv-lig' ); ?></p>
			<p><code>[lorem-ipsum-generator id="my-lorem-ipsum"]</code></p>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<?php esc_html_e( 'Attribute', 'azrcrv-lig' ); ?>
		</th>
		<th scope="row">
			<?php esc_html_e( 'Description', 'azrcrv-lig' ); ?>
		</th>
	</tr>

	<tr>
		<td><code>id</code></td>
		<td><?php esc_html_e( 'Required. A unique identifier for the form on the page.', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>word-count</code></td>
		<td><?php esc_html_e( 'Default number of words to generate (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>maximum-word-count</code></td>
		<td><?php esc_html_e( 'Maximum number of words the user can generate (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>paragraph-count</code></td>
		<td><?php esc_html_e( 'Default number of paragraphs to generate (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>maximum-paragraph-count</code></td>
		<td><?php esc_html_e( 'Maximum number of paragraphs the user can generate (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>start-with-lorem</code> / <code>start-with-lorem-ipsum</code></td>
		<td><?php esc_html_e( 'Whether to start with "Lorem ipsum dolor sit amet" (1 or 0).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>text-before</code></td>
		<td><?php esc_html_e( 'Introductory text displayed above the form (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>text-after</code></td>
		<td><?php esc_html_e( 'Text displayed below the form (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>label-word-count</code></td>
		<td><?php esc_html_e( 'Label for the number of words field (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td><code>label-paragraph-count</code></td>
		<td><?php esc_html_e( 'Label for the number of paragraphs field (overrides plugin setting).', 'azrcrv-lig' ); ?></td>
	</tr>

	<tr>
		<td colspan="2">
			<p><?php esc_html_e( 'Example with attributes:', 'azrcrv-lig' ); ?></p>
			<p><code>[lorem-ipsum-generator id="lorem-1" word-count="100" paragraph-count="5"]</code></p>
		</td>
	</tr>

</table>
<?php
$tab_instructions = ob_get_clean();
