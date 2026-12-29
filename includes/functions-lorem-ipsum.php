<?php
/** Lorem ipsum generator shortcode functions. */
namespace azurecurve\LoremIpsumGenerator;

/** Validate a positive decimal integer before conversion. */
function bounded_integer( $value, $maximum ) {
	if ( ! is_int( $value ) && ! is_string( $value ) ) {
		return null;
	}
	$value = (string) $value;
	if ( ! preg_match( '/^[0-9]+$/D', $value ) || strlen( $value ) > 10 ) {
		return null;
	}
	return ( $value >= 1 && $value <= $maximum ) ? (int) $value : null;
}

function validate_counts( $args ) {
	foreach ( array( 'word-count' => 5000, 'maximum-word-count' => 5000, 'paragraph-count' => 100, 'maximum-paragraph-count' => 100 ) as $key => $limit ) {
		$args[$key] = bounded_integer( $args[$key] ?? null, $limit );
		if ( $args[$key] === null ) { return null; }
	}
	if ( $args['word-count'] > $args['maximum-word-count'] || $args['paragraph-count'] > $args['maximum-paragraph-count'] || $args['paragraph-count'] > $args['word-count'] ) { return null; }
	return $args;
}

function request_string( $key ) {
	return isset( $_POST[$key] ) && is_string( $_POST[$key] ) ? wp_unslash( $_POST[$key] ) : null;
}

function display_form( $atts, $content = null ) {
	static $seen = array();
	$options = get_option_with_defaults( PLUGIN_HYPHEN );
	$atts = is_array( $atts ) ? $atts : array();
	if ( ! isset( $atts['start-with-lorem'] ) && isset( $atts['start-with-lorem-ipsum'] ) ) {
		$atts['start-with-lorem'] = $atts['start-with-lorem-ipsum'];
	}
	$args = shortcode_atts( array_merge( $options['lorem-ipsum'], array(
		'id' => '', 'text-before' => $options['text']['before'], 'text-after' => $options['text']['after'],
		'label-word-count' => $options['labels']['word-count'], 'label-paragraph-count' => $options['labels']['paragraph-count'],
	) ), $atts );
	$id = is_string( $args['id'] ) ? sanitize_text_field( $args['id'] ) : '';
	if ( $id === '' || isset( $seen[$id] ) || ! validate_counts( $args ) ) {
		return '<div class="azrcrv-lig-error">' . esc_html__( 'Invalid or duplicate Lorem Ipsum Generator form configuration.', 'azrcrv-lig' ) . '</div>';
	}
	$seen[$id] = true;
	$args = validate_counts( $args );
	$messages = ''; $responses = array();
	if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' && request_string( 'lorem-ipsum-form-id' ) === $id ) {
		$nonce = request_string( 'azrcrv-lig-lorem-ipsum-form-nonce' );
		$w = bounded_integer( request_string( 'word-count' ), $args['maximum-word-count'] );
		$pc = bounded_integer( request_string( 'paragraph-count' ), $args['maximum-paragraph-count'] );
		if ( $nonce === null || ! wp_verify_nonce( $nonce, 'azrcrv-lig-lorem-ipsum-form-' . $id ) ) {
			$messages = esc_html__( 'Lorem ipsum text could not be generated. Refresh the page and try again.', 'azrcrv-lig' );
		} elseif ( $w === null || $pc === null || $pc > $w || ( isset( $_POST['start-with-lorem'] ) && request_string( 'start-with-lorem' ) !== '1' ) ) {
			$messages = esc_html__( 'Enter valid word and paragraph counts within the displayed limits. Paragraphs cannot exceed words.', 'azrcrv-lig' );
			if ( $w !== null ) { $args['word-count'] = $w; }
			if ( $pc !== null ) { $args['paragraph-count'] = $pc; }
		} else {
			$args['word-count'] = $w; $args['paragraph-count'] = $pc;
			$args['start-with-lorem'] = request_string( 'start-with-lorem' ) === '1' ? 1 : 0;
			$responses['paragraphs'] = generate_lorem_ipsum( $w, $pc, $args['start-with-lorem'] );
		}
		if ( $messages !== '' ) { $messages = '<div role="alert" class="azrcrv-lig-notice azrcrv-lig-notice--error">' . $messages . '</div>'; }
	}
	wp_enqueue_script( PLUGIN_HYPHEN . '-frontend' );
	return render_form( $id, $messages, $args['text-before'], $args['text-after'], $args['label-word-count'], $args['word-count'], $args['maximum-word-count'], $args['label-paragraph-count'], $args['paragraph-count'], $args['maximum-paragraph-count'], (int) ( (string) $args['start-with-lorem'] === '1' ), $responses );
}

function render_form(
	$id,
	$messages,
	$text_before,
	$text_after,
	$label_word_count,
	$word_count,
	$maximum_word_count,
	$label_paragraph_count,
	$paragraph_count,
	$maximum_paragraph_count,
	$start_with_lorem,
	$responses
) {
	$dom = wp_unique_id( 'azrcrv-lig-' );

	$field_start_with_lorem = '<div class="azrcrv-lig-field">
		<label class="azrcrv-lig-field__label" for="' . esc_attr( $dom . '-start-with-lorem' ) . '">' . esc_html__( 'Start with "Lorem ipsum dolor sit amet"', 'azrcrv-lig' ) . '</label>
		<div class="azrcrv-lig-field__input">
			<input name="start-with-lorem" type="checkbox" id="' . esc_attr( $dom . '-start-with-lorem' ) . '" value="1" ' . checked( 1, (int) $start_with_lorem, false ) . ' />
		</div>
	</div>';

	$field_word_count = '<div class="azrcrv-lig-field">
		<label class="azrcrv-lig-field__label" for="' . esc_attr( $dom . '-word-count' ) . '">' . esc_html( $label_word_count ) . '</label>
		<div class="azrcrv-lig-field__input">
			<input name="word-count" type="number" id="' . esc_attr( $dom . '-word-count' ) . '" min="1" max="' . esc_attr( $maximum_word_count ) . '" step="1" required value="' . esc_attr( $word_count ) . '" />
		</div>
	</div>';

	$field_paragraph_count = '<div class="azrcrv-lig-field">
		<label class="azrcrv-lig-field__label" for="' . esc_attr( $dom . '-paragraph-count' ) . '">' . esc_html( $label_paragraph_count ) . '</label>
		<div class="azrcrv-lig-field__input">
			<input name="paragraph-count" type="number" id="' . esc_attr( $dom . '-paragraph-count' ) . '" min="1" max="' . esc_attr( $maximum_paragraph_count ) . '" step="1" required value="' . esc_attr( $paragraph_count ) . '" />
		</div>
	</div>';

	$text_before_html = '';
	if ( strlen( $text_before ) > 0 ) {
		$text_before_html = '<div class="azrcrv-lig-text">' . wp_kses_post( $text_before ) . '</div>';
	}
	$text_after_html = '';
	if ( strlen( $text_after ) > 0 ) {
		$text_after_html = '<div class="azrcrv-lig-text">' . wp_kses_post( $text_after ) . '</div>';
	}

	$lorem_ipsum_output = '';
	if ( ! empty( $responses['paragraphs'] ) ) {
		$count   = count( $responses['paragraphs'] );
		$heading = $count === 1
			? esc_html__( 'Your lorem ipsum text', 'azrcrv-lig' )
			: esc_html__( 'Your lorem ipsum paragraphs', 'azrcrv-lig' );
		$paragraph_rows = '';
		foreach ( $responses['paragraphs'] as $index => $paragraph ) {
			$paragraph_rows .= '<div class="azrcrv-lig-paragraph-row">
				<p class="azrcrv-lig-paragraph-text">' . esc_html( $paragraph ) . '</p>
			</div>';
		}
		$lorem_ipsum_output = '<div class="azrcrv-lig-paragraph">
			<div class="azrcrv-lig-paragraph-header">
				<h4 class="azrcrv-lig-paragraph-heading">' . $heading . '
				<button type="button" class="azrcrv-lig-copy-btn" aria-label="' . esc_attr__( 'Copy all lorem ipsum text', 'azrcrv-lig' ) . '">&#x1F4CB;</button></h4>
			</div>
			<div class="azrcrv-lig-copy-status" role="status" aria-live="polite"></div>
			<div class="azrcrv-lig-all-paragraphs">
				' . $paragraph_rows . '
			</div>
		</div>';
	}

	$messages_html = ! empty( $messages ) ? $messages : '';

	return '<div class="azrcrv-lig-form">

		' . $messages_html . '

		' . $lorem_ipsum_output . 

		'<form method="post" class="azrcrv-lorem-ipsum-form">'

			. $text_before_html . 

			'<input name="lorem-ipsum-form-id" type="hidden" value="' . esc_attr( $id ) . '" />' .
			'<input type="hidden" name="azrcrv-lig-lorem-ipsum-form-nonce" value="' . esc_attr( wp_create_nonce( 'azrcrv-lig-lorem-ipsum-form-' . $id ) ) . '" />'
			. '<div class="azrcrv-lig-fields">
				' . $field_start_with_lorem . '
				' . $field_word_count . '
				' . $field_paragraph_count . '
			</div>'

			. $text_after_html . 

			'<div class="azrcrv-lig-actions">
				<input type="submit" name="submit" value="' . esc_html__( 'Generate', 'azrcrv-lig' ) . '" class="button-primary" />
			</div>' .

		'</form>

	</div>';
}



function generate_lorem_ipsum( $word_count, $paragraph_count, $start_with_lorem ) {

	$word_count = bounded_integer( $word_count, 5000 );
	$paragraph_count = bounded_integer( $paragraph_count, 100 );
	if ( $word_count === null || $paragraph_count === null || $paragraph_count > $word_count ) {
		return array();
	}

	// Pseudo-latin word list (~1000 words).
	$word_list = array(
		'lorem','ipsum','dolor','sit','amet','consectetur','adipiscing','elit','sed','do',
		'eiusmod','tempor','incididunt','ut','labore','et','dolore','magna','aliqua','enim',
		'ad','minim','veniam','quis','nostrud','exercitation','ullamco','laboris','nisi','aliquip',
		'ex','ea','commodo','consequat','duis','aute','irure','in','reprehenderit','voluptate',
		'velit','esse','cillum','eu','fugiat','nulla','pariatur','excepteur','sint','occaecat',
		'cupidatat','non','proident','sunt','culpa','qui','officia','deserunt','mollit','anim',
		'id','est','laborum','perspiciatis','unde','omnis','natus','error','voluptatem','accusantium',
		'doloremque','laudantium','totam','rem','aperiam','eaque','ipsa','quae','ab','illo',
		'inventore','veritatis','quasi','architecto','beatae','vitae','dicta','explicabo','nemo',
		'ipsam','voluptas','aspernatur','aut','odit','fugit','magni','dolores','ratione',
		'sequi','nesciunt','neque','porro','quisquam','dolorem','adipisci','numquam','eius',
		'modi','tempora','incidunt','magnam','aliquam','quaerat','voluptatibus','maiores',
		'alias','perferendis','doloribus','asperiores','repellat','minima','nostrum','exercitationem',
		'ullam','corporis','suscipit','laboriosam','aliquid','commodi','consequatur','quidem',
		'maxime','placeat','facere','possimus','assumenda','repellendus',
		'temporibus','autem','quibusdam','officiis','debitis','rerum','necessitatibus','saepe',
		'eveniet','voluptates','repudiandae','recusandae','itaque','earum','hic','tenetur',
		'sapiente','delectus','reiciendis','harum','facilis',
		'expedita','distinctio','libero','tempore','cumque','soluta','nobis','eligendi','optio',
		'nihil','impedit','minus','quod','vero','praesentium','voluptatum','deleniti','atque',
		'corrupti','quos','molestias','excepturi','occaecati','cupiditate','provident','similique',
		'mollitia','blanditiis','illum','quo','dignissimos','ducimus','nam','accusamus','iusto',
		'odio','molestiae','vitiosus','fuga','semper','quia','consequuntur','eos','vitae',
		'inventore','beatae','perspiciatis','accusantium','laudantium','aperiam','eaque',
		'aspernatur','odit','magni','sequi','nesciunt','porro','quisquam','adipisci','numquam',
		'modi','tempora','incidunt','magnam','quaerat','alias','perferendis','asperiores',
		'repellat','exercitationem','ullam','corporis','laboriosam','aliquid','consequatur',
		'maxime','repellendus','autem','quibusdam','officiis','necessitatibus','saepe',
		'eveniet','repudiandae','recusandae','itaque','earum','tenetur','sapiente','delectus',
		'reiciendis','maiores','harum','facilis','expedita','distinctio','libero','cumque',
		'nihil','minus','voluptatum','atque','excepturi','cupiditate','accusamus','odio',
		'dignissimos','ducimus','blanditiis','deleniti','corrupti','molestias','provident',
		'mollitia','dolorem','quo','nulla','accusamus','iusto','ducimus','nam','libero',
		'soluta','nobis','eligendi','cumque','maxime','facere','possimus','assumenda','vitiosus',
		'praesentium','similique','deserunt','mollitia','laborum','rerum','expedita',
		'vitae','nemo','ipsam','aspernatur','fugit','ratione','nesciunt','porro',
		'adipisci','numquam','modi','labore','aliquam','voluptatibus','maiores',
		'doloribus','asperiores','repellat','minima','corporis',
		'laboriosam','commodi','quidem','placeat','repellendus','temporibus','officiis',
		'debitis','necessitatibus','eveniet','repudiandae','recusandae','earum',
		'sapiente','reiciendis','voluptatibus','facilis','expedita','distinctio','tempore',
		'soluta','nobis','optio','impedit','quod','vero','accusamus','iusto','dignissimos',
		'voluptatum','corrupti','molestias','occaecati','similique','mollitia','blanditiis',
		'illum','pariatur','ducimus','molestiae','nobis','eligendi','impedit','vitiosus',
		'omnis','assumenda','praesentium','similique','culpa','officia','mollitia','laborum',
		'fuga','harum','rerum','expedita','distinctio','vitae','nemo','voluptas',
		'aspernatur','odit','fugit','magni','sequi','quisquam','adipisci','eius','tempora',
		'incidunt','magnam','quaerat','alias','perferendis','repellat','nostrum',
		'exercitationem','ullam','suscipit','laboriosam','aliquid','consequatur',
		'maxime','repellendus','temporibus','autem','officiis',
		'necessitatibus','eveniet','voluptates','itaque','hic','tenetur','sapiente','delectus',
		'maiores','facilis','libero','tempore','soluta','eligendi','optio','nihil','minus',
		'quod','eos','vero','odio','dignissimos','ducimus','blanditiis','voluptatum','corrupti',
		'molestias','excepturi','cupiditate','provident','mollitia','dolorem','quo','nulla',
		'voluptas','minima','sed','eiusmod','incididunt','labore','dolore','magna',
		'aliqua','minim','veniam','nostrud','ullamco','laboris','aliquip','commodo',
		'irure','reprehenderit','voluptate','velit','cillum','fugiat','excepteur',
		'occaecat','cupidatat','proident','culpa','officia','deserunt','mollit',
		'anim','laborum','perspiciatis','natus','accusantium','laudantium','totam',
		'aperiam','eaque','ipsa','inventore','architecto','beatae','explicabo','nemo',
		'quasi','veritatis','enim','minim','veniam','exercitation','nostrud','ullamco',
		'laboris','aliquip','commodo','consequat','aute','irure','voluptate','velit',
		'cillum','sint','occaecat','cupidatat','proident','deserunt','mollit','anim',
		'perspiciatis','error','voluptatem','laudantium','totam','aperiam','eaque','ipsa',
		'inventore','beatae','dicta','explicabo','ipsam','aspernatur','odit','fugit',
		'magni','sequi','nesciunt','neque','porro','quisquam','adipisci','numquam','modi',
		'tempora','incidunt','aliquam','quaerat','voluptatibus','alias','perferendis',
		'doloribus','asperiores','repellat','minima','exercitationem','ullam','corporis',
		'suscipit','laboriosam','aliquid','commodi','consequatur','quidem','placeat',
		'repellendus','temporibus','autem','quibusdam','officiis','debitis','rerum',
		'necessitatibus','saepe','eveniet','voluptates','repudiandae','recusandae','itaque',
		'earum','hic','tenetur','sapiente','delectus','reiciendis','voluptatibus','maiores',
	);

	$total_words         = count( $word_list );
	$paragraphs          = array();
	$words_per_paragraph = intdiv( $word_count, $paragraph_count );

	for ( $p = 0; $p < $paragraph_count; $p++ ) {
		$words_in_this_paragraph = $words_per_paragraph + ( $p < $word_count % $paragraph_count ? 1 : 0 );

		$para_words = array();

		// Optionally open first paragraph with classic incipit.
		if ( $p === 0 && $start_with_lorem ) {
			$opening = array( 'Lorem', 'ipsum', 'dolor', 'sit', 'amet', 'consectetur', 'adipiscing', 'elit' );
			$use     = min( count( $opening ), $words_in_this_paragraph );
			for ( $i = 0; $i < $use; $i++ ) {
				$para_words[] = $opening[ $i ];
			}
			$remaining = $words_in_this_paragraph - count( $para_words );
			for ( $i = 0; $i < $remaining; $i++ ) {
				$para_words[] = $word_list[ wp_rand( 0, $total_words - 1 ) ];
			}
		} else {
			for ( $i = 0; $i < $words_in_this_paragraph; $i++ ) {
				$para_words[] = $word_list[ wp_rand( 0, $total_words - 1 ) ];
			}
		}

		// Capitalise first word of paragraph.
		if ( ! empty( $para_words ) ) {
			$para_words[0] = ucfirst( $para_words[0] );
		}

		// Break into sentences of 8-15 words each.
		$sentence       = array();
		$sentence_texts = array();
		$word_index     = 0;
		$total_in_para  = count( $para_words );
		$sentence_length = wp_rand( 8, 15 );

		foreach ( $para_words as $word ) {
			$sentence[] = $word;
			$word_index++;
			$is_last = ( $word_index === $total_in_para );

			if ( $is_last || count( $sentence ) >= $sentence_length ) {
				$s                = ucfirst( implode( ' ', $sentence ) );
				$sentence_texts[] = $s . '.';
				$sentence         = array();
				$sentence_length = wp_rand( 8, 15 );
			}
		}

		$paragraphs[] = implode( ' ', $sentence_texts );
	}

	return $paragraphs;

}
