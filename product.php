<?php
/**
 * HIB Floating Contact settings and behavior.
 *
 * @package HIB_Essentials
 */

namespace HansIvar\Essentials\HibFloatingContact;

defined( 'ABSPATH' ) || exit;

/**
 * Describe visitor contact channels, entry instructions, and icons.
 *
 * @return array Channel definitions keyed by method.
 */
function methods(): array {
	$number   = __( 'Include the country code, for example +1 202 555 0142.', 'hib-floating-contact' );
	$handle   = __( 'Enter your username without the site address.', 'hib-floating-contact' );
	$location = __( 'Enter a street address, city and country.', 'hib-floating-contact' );
	$link     = __( 'Enter a full HTTPS URL.', 'hib-floating-contact' );
	return array(
		'phone'     => array( __( 'Phone', 'hib-floating-contact' ), $number, 'phone' ),
		'email'     => array( __( 'Email', 'hib-floating-contact' ), __( 'Use a public contact address.', 'hib-floating-contact' ), 'mail' ),
		'sms'       => array( __( 'SMS', 'hib-floating-contact' ), $number, 'chat' ),
		'whatsapp'  => array( 'WhatsApp', $number, 'phone' ),
		'messenger' => array( 'Messenger', $handle, 'chat' ),
		'telegram'  => array( 'Telegram', $handle, 'send' ),
		'signal'    => array( 'Signal', __( 'Use an international phone number starting with + or a signal.me HTTPS link.', 'hib-floating-contact' ), 'chat' ),
		'instagram' => array( 'Instagram', $handle, 'photo' ),
		'facebook'  => array( 'Facebook', $handle, 'person' ),
		'linkedin'  => array( 'LinkedIn', __( 'Enter your full LinkedIn profile or company URL.', 'hib-floating-contact' ), 'person' ),
		'google'    => array( 'Google Maps', $location, 'map' ),
		'apple'     => array( 'Apple Maps', $location, 'map' ),
		'custom'    => array( __( 'Custom link', 'hib-floating-contact' ), $link, 'link' ),
		'second'    => array( __( 'Second custom link', 'hib-floating-contact' ), $link, 'link' ),
	);
}

/**
 * Describe settings, validation rules, and translated defaults.
 *
 * @return array Field definitions keyed by setting name.
 */
function fields(): array {
	$display = __( 'Contact button', 'hib-floating-contact' );
	$look    = __( 'Appearance', 'hib-floating-contact' );
	$where   = __( 'Placement', 'hib-floating-contact' );
	$mobile  = __( 'Mobile', 'hib-floating-contact' );
	$side    = array(
		'right' => __( 'Right', 'hib-floating-contact' ),
		'left'  => __( 'Left', 'hib-floating-contact' ),
	);
	$form    = array(
		'enabled'       => array(
			'type'    => 'checkbox',
			'label'   => __( 'Show contact button', 'hib-floating-contact' ),
			'default' => true,
			'group'   => $display,
			'help'    => __( 'Add at least one valid public contact method below.', 'hib-floating-contact' ),
		),
		'direct'        => array(
			'type'    => 'checkbox',
			'label'   => __( 'Go directly to the first enabled method', 'hib-floating-contact' ),
			'default' => false,
			'group'   => $display,
		),
		'text'          => array(
			'type'    => 'text',
			'label'   => __( 'Button text (optional)', 'hib-floating-contact' ),
			'default' => '',
			'group'   => $display,
		),
		'message'       => array(
			'type'    => 'text',
			'label'   => __( 'Menu introduction', 'hib-floating-contact' ),
			'default' => __( 'How can we help?', 'hib-floating-contact' ),
			'group'   => $display,
		),
		'design'        => array(
			'type'    => 'select',
			'label'   => __( 'Design', 'hib-floating-contact' ),
			'group'   => $look,
			'default' => 'bubble',
			'options' => array(
				'minimal'  => __( 'Minimal', 'hib-floating-contact' ),
				'bubble'   => __( 'Bubble', 'hib-floating-contact' ),
				'retro'    => __( 'Retro', 'hib-floating-contact' ),
				'business' => __( 'Business', 'hib-floating-contact' ),
				'compact'  => __( 'Compact', 'hib-floating-contact' ),
				'card'     => __( 'Contact Card', 'hib-floating-contact' ),
			),
		),
		'icon'          => array(
			'type'    => 'select',
			'label'   => __( 'Main icon', 'hib-floating-contact' ),
			'default' => 'chat',
			'group'   => $look,
			'options' => array(
				'chat'   => __( 'Message', 'hib-floating-contact' ),
				'phone'  => __( 'Phone', 'hib-floating-contact' ),
				'mail'   => __( 'Email', 'hib-floating-contact' ),
				'person' => __( 'Person', 'hib-floating-contact' ),
				'send'   => __( 'Send', 'hib-floating-contact' ),
			),
		),
		'photo'         => array(
			'type'    => 'media',
			'label'   => __( 'Portrait or logo', 'hib-floating-contact' ),
			'default' => 0,
			'group'   => $look,
			'help'    => __( 'Use a local image. Remote images are omitted for privacy.', 'hib-floating-contact' ),
		),
		'color'         => array(
			'type'    => 'color',
			'label'   => __( 'Button color', 'hib-floating-contact' ),
			'default' => '#165d55',
			'group'   => $look,
		),
		'ink'           => array(
			'type'    => 'color',
			'label'   => __( 'Button text and icon', 'hib-floating-contact' ),
			'default' => '#ffffff',
			'group'   => $look,
			'help'    => __( 'If contrast is too low, the button automatically uses black or white. Your color stays saved.', 'hib-floating-contact' ),
		),
		'side'          => array(
			'type'    => 'select',
			'label'   => __( 'Side', 'hib-floating-contact' ),
			'default' => 'right',
			'options' => $side,
			'group'   => $where,
		),
		'offset'        => array(
			'type'    => 'number',
			'label'   => __( 'Distance from screen edge (px)', 'hib-floating-contact' ),
			'default' => 22,
			'min'     => 4,
			'max'     => 160,
			'group'   => $where,
		),
		'include'       => array(
			'type'    => 'ids',
			'label'   => __( 'Show only on these page or post IDs', 'hib-floating-contact' ),
			'default' => '',
			'group'   => $where,
			'help'    => __( 'Separate IDs with commas or leave blank for the whole site.', 'hib-floating-contact' ),
		),
		'exclude'       => array(
			'type'    => 'ids',
			'label'   => __( 'Hide on these page or post IDs', 'hib-floating-contact' ),
			'default' => '',
			'group'   => $where,
		),
		'mobile'        => array(
			'type'    => 'checkbox',
			'label'   => __( 'Show on mobile', 'hib-floating-contact' ),
			'default' => true,
			'group'   => $mobile,
		),
		'mobile_text'   => array(
			'type'    => 'checkbox',
			'label'   => __( 'Show button text on mobile', 'hib-floating-contact' ),
			'default' => false,
			'group'   => $mobile,
		),
		'mobile_side'   => array(
			'type'    => 'select',
			'label'   => __( 'Side on mobile', 'hib-floating-contact' ),
			'default' => 'right',
			'options' => $side,
			'group'   => $mobile,
		),
		'mobile_offset' => array(
			'type'    => 'number',
			'label'   => __( 'Mobile distance (px)', 'hib-floating-contact' ),
			'default' => 14,
			'min'     => 4,
			'max'     => 80,
			'group'   => $mobile,
		),
		'order'         => array(
			'type'    => 'text',
			'label'   => __( 'Order of methods', 'hib-floating-contact' ),
			'default' => implode( ',', array_keys( methods() ) ),
			'group'   => __( 'Contact methods', 'hib-floating-contact' ),
			'help'    => __( 'Drag the handles or use the arrow buttons to reorder. Open a row to enter its details.', 'hib-floating-contact' ),
		),
	);
	foreach ( methods() as $key => [ $name, $help ] ) {
		$form[ $key . '_enabled' ] = array(
			'type'    => 'checkbox',
			'label'   => __( 'Enabled', 'hib-floating-contact' ),
			'default' => in_array( $key, array( 'phone', 'email' ), true ),
			'group'   => $name,
		);
		$form[ $key . '_value' ]   = array(
			'type'    => in_array( $key, array( 'linkedin', 'custom', 'second' ), true ) ? 'url' : 'text',
			'label'   => $name,
			'default' => '',
			'help'    => $help,
			'group'   => $name,
		);
		$form[ $key . '_label' ]   = array(
			'type'        => 'text',
			'label'       => __( 'Custom label', 'hib-floating-contact' ),
			'default'     => '',
			'placeholder' => $name,
			'group'       => $name,
		);
		$form[ $key . '_color' ]   = array(
			'type'    => 'color',
			'label'   => __( 'Icon color', 'hib-floating-contact' ),
			'default' => '#165d55',
			'group'   => $name,
		);
		$form[ $key . '_image' ]   = array(
			'type'    => 'media',
			'label'   => __( 'Custom local icon', 'hib-floating-contact' ),
			'default' => 0,
			'group'   => $name,
		);
	}
	return $form;
}

/**
 * Group design values by preset without replacing user content.
 *
 * @return array Setting overrides keyed by design.
 */
function presets(): array {
	return array(
		'minimal'  => array(
			'color' => '#ffffff',
			'ink'   => '#264653',
		),
		'bubble'   => array(
			'color' => '#165d55',
			'ink'   => '#ffffff',
		),
		'retro'    => array(
			'color' => '#e9c46a',
			'ink'   => '#203742',
		),
		'business' => array(
			'color' => '#264653',
			'ink'   => '#ffffff',
		),
		'compact'  => array(
			'color' => '#254752',
			'ink'   => '#fff4d8',
		),
		'card'     => array(
			'color' => '#883721',
			'ink'   => '#ffffff',
		),
	);
}

/**
 * Preserve the selected order while removing duplicates and unknown channels.
 *
 * @param array $s Normalized settings.
 *
 * @return array Normalized settings.
 */
function sanitize_settings( array $s ): array {
	$keys       = array_keys( methods() );
	$order      = array_intersect( array_map( 'trim', explode( ',', $s['order'] ) ), $keys );
	$s['order'] = implode( ',', array_unique( array_merge( $order, $keys ) ) );
	return $s;
}

/**
 * Validate a contact value against its channel before constructing a link.
 *
 * @param string $key   Contact method.
 * @param string $value Configured number, address, profile, or URL.
 *
 * @return string Destination URL, or an empty string for invalid input.
 */
function contact_url( string $key, string $value ): string {
	$value = trim( $value );
	if ( '' === $value ) {
		return '';
	}
	$prefix = array(
		'messenger' => 'https://m.me/',
		'telegram'  => 'https://t.me/',
		'instagram' => 'https://www.instagram.com/',
		'facebook'  => 'https://www.facebook.com/',
	);
	if ( isset( $prefix[ $key ] ) ) {
		$name = ltrim( $value, '@' );
		return preg_match( '/^[a-zA-Z0-9_][a-zA-Z0-9_.-]{0,80}$/D', $name ) ? $prefix[ $key ] . $name : '';
	}
	if ( 'email' === $key ) {
		return is_email( $value ) ? 'mailto:' . $value : '';
	}
	if ( 'google' === $key || 'apple' === $key ) {
		return ( 'google' === $key ? 'https://www.google.com/maps/search/?api=1&query=' : 'https://maps.apple.com/?q=' ) . rawurlencode( $value );
	}
	if ( in_array( $key, array( 'linkedin', 'custom', 'second' ), true ) || ( 'signal' === $key && str_starts_with( $value, 'https://' ) ) ) {
		$url  = esc_url_raw( $value, array( 'https' ) );
		$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
		if ( ! str_starts_with( $url, 'https://' ) || ! $host || wp_parse_url( $url, PHP_URL_USER ) !== null || str_contains( $url, '\\' ) ) {
			return '';
		}
		if ( 'linkedin' === $key && 'linkedin.com' !== $host && ! str_ends_with( $host, '.linkedin.com' ) ) {
			return '';
		}
		return 'signal' === $key && 'signal.me' !== $host ? '' : $url;
	}
	$number = preg_replace( '/[ ().-]/', '', $value );
	if ( ! preg_match( '/^\+?[0-9]{3,15}$/D', $number ) ) {
		return '';
	}
	return match ( $key ) {
		'phone' => 'tel:' . $number,
		'sms' => 'sms:' . $number,
		'whatsapp' => 'https://wa.me/' . ltrim( $number, '+' ),
		'signal' => str_starts_with( $number, '+' ) ? 'https://signal.me/#p/' . $number : '',
		default => '',
	};
}

/**
 * Limit contact photos to same-origin thumbnails without responsive CDN variants.
 *
 * @param int $id Media Library ID.
 *
 * @return string Image markup, or an empty string when unavailable.
 */
function local_image( int $id ): string {
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, 'thumbnail' );
	if ( ! $url ) {
		return '';
	}
	foreach ( array( PHP_URL_SCHEME, PHP_URL_HOST, PHP_URL_PORT ) as $part ) {
		if ( wp_parse_url( $url, $part ) !== wp_parse_url( home_url(), $part ) ) {
			return '';
		}
	}
	return '<img width="40" height="40" src="' . esc_url( $url ) . '" alt="">';
}

/**
 * Draw a decorative icon using a built-in path.
 *
 * @param string $icon Icon key.
 *
 * @return string Inline SVG hidden from assistive technology.
 */
function symbol( string $icon ): string {
	$paths = array(
		'chat'   => 'M5 4h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-8l-6 4v-4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2ZM8 9h8m-8 4h5',
		'phone'  => 'M4 3h4l2 5-3 2q2 5 7 7l2-3 5 2v4q0 2-3 1A21 21 0 0 1 3 6q0-3 1-3Z',
		'mail'   => 'M3 5h18v14H3ZM3 6l9 7 9-7',
		'send'   => 'M2 9l20-7-7 20-4-9ZM11 13 22 2',
		'photo'  => 'M8 3h8q5 0 5 5v8q0 5-5 5H8q-5 0-5-5V8q0-5 5-5Zm8 9a4 4 0 1 0-8 0 4 4 0 1 0 8 0Zm1-5h.3',
		'person' => 'M16 7a4 4 0 1 0-8 0 4 4 0 1 0 8 0ZM4 21q0-8 8-8t8 8Z',
		'map'    => 'M20 10q0 6-8 12Q4 16 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 0-6 0 3 3 0 0 0 6 0Z',
		'link'   => 'M10 6l2-2a6 6 0 0 1 8 8l-3 3m-3 3-2 2a6 6 0 0 1-8-8l3-3m-1 9 10-10',
	);
	return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr( $paths[ $icon ] ) . '"/></svg>';
}

/**
 * Both standalone plugins ship the same layout helper. WordPress loads it once.
 */
function extra_assets(): void {
	if ( is_admin() ) {
		return;
	}
	wp_enqueue_style( 'hibe-floating-v1', URL . 'floating.css', array(), VERSION );
	wp_enqueue_script(
		'hibe-floating-v1',
		URL . 'floating.js',
		array(),
		VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

/**
 * Only enqueue the contact control when a valid channel is available.
 */
function boot(): void {
	add_action(
		'wp_enqueue_scripts',
		static function () {
			$s       = settings();
			$id      = is_singular() ? get_queried_object_id() : ( is_home() ? (int) get_option( 'page_for_posts' ) : 0 );
			$include = wp_parse_id_list( $s['include'] );
			if ( ! $s['enabled'] || ( $s['include'] && ! in_array( $id, $include, true ) ) || ( $s['exclude'] && in_array( $id, wp_parse_id_list( $s['exclude'] ), true ) ) ) {
				return;
			}
			$html = render( $s );
			if ( $html ) {
				enqueue_assets();
				add_action(
					'wp_footer',
					static function () use ( $html ) {
						$allowed         = wp_kses_allowed_html( 'post' );
						$allowed['svg']  = array_fill_keys( array( 'width', 'height', 'aria-hidden', 'viewbox', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin' ), true );
						$allowed['path'] = array( 'd' => true );
						echo wp_kses( $html, $allowed );
					},
					13
				);
			}
		}
	);
}

/**
 * Provide translated instructions and an announcement region for reordering contacts.
 */
function admin_extra(): void {
	$data = array(
		'up'     => __( 'Move up', 'hib-floating-contact' ),
		'down'   => __( 'Move down', 'hib-floating-contact' ),
		'moved'  => __( 'Position', 'hib-floating-contact' ),
		'cancel' => __( 'Move canceled', 'hib-floating-contact' ),
		'drag'   => __( 'Drag to reorder', 'hib-floating-contact' ),
	);
	echo '<div class="hibe-fc-feedback" aria-live="polite" data-sort="' . esc_attr( wp_json_encode( $data ) ) . '"></div>';
}

/**
 * Calculate relative luminance from a validated three- or six-digit sRGB color.
 *
 * @param string $color Hexadecimal color.
 * @return float
 */
function button_luminance( string $color ): float {
	$hex   = substr( $color, 1 );
	$short = 3 === strlen( $hex );
	$rgb   = array();
	foreach ( str_split( $hex, $short ? 1 : 2 ) as $part ) {
		$value = hexdec( $short ? $part . $part : $part ) / 255;
		$rgb[] = $value <= 0.04045 ? $value / 12.92 : ( ( $value + 0.055 ) / 1.055 ) ** 2.4;
	}
	return 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2];
}

/**
 * Build a contact menu or route directly to the first valid channel.
 *
 * @param array $s       Normalized settings.
 * @param bool  $preview Whether this is an editor or settings preview.
 *
 * @return string HTML for the current context.
 */
function render( array $s, bool $preview = false ): string {
	$contacts = array();
	$invalid  = array();
	$methods  = methods();
	foreach ( explode( ',', $s['order'] ) as $key ) {
		if ( ! isset( $methods[ $key ] ) || ! $s[ $key . '_enabled' ] ) {
			continue;
		}
		$url = contact_url( $key, $s[ $key . '_value' ] );
		if ( ! $url ) {
			if ( $s[ $key . '_value' ] ) {
				$invalid[] = $methods[ $key ][0];
			}
			continue;
		}
		$name             = $s[ $key . '_label' ];
		$contacts[ $key ] = array( '' !== $name ? $name : $methods[ $key ][0], $url );
		if ( $s['direct'] ) {
			break;
		}
	}
	$notice = '';
	if ( $preview && $invalid ) {
		$notice = '<p role="alert">' . esc_html( __( 'Check these contact details', 'hib-floating-contact' ) . ' · ' . implode( ', ', $invalid ) ) . '</p>';
	}
	if ( ! $contacts ) {
		if ( ! $preview ) {
			return '';
		}
		$notice           .= '<p>' . esc_html( __( 'Example only. Add a contact method before publishing.', 'hib-floating-contact' ) ) . '</p>';
		$contacts['email'] = array( $methods['email'][0], 'mailto:hello@example.org' );
		if ( ! $s['direct'] ) {
			$contacts['phone'] = array( $methods['phone'][0], 'tel:+12025550142' );
		}
	}
	// The SVG and optional text share one foreground. Keep the saved choice
	// when readable, otherwise supply the higher-contrast fallback for older browsers.
	$background = button_luminance( $s['color'] ) + 0.05;
	$foreground = button_luminance( $s['ink'] ) + 0.05;
	$automatic  = max( $background, $foreground ) < 4.5 * min( $background, $foreground );
	$ink        = $automatic ? ( $background / 0.05 >= 1.05 / $background ? '#000000' : '#ffffff' ) : $s['ink'];
	$style      = '--fc-bg:' . $s['color'] . ';--fc-ink:' . $ink . ';--fc-space:' . $s['offset'] . 'px;--fc-mobile-space:' . $s['mobile_offset'] . 'px';
	$cls        = 'hibe-fc hibe-fc-' . $s['design'] . ' hibe-fc-' . $s['side'] . ' hibe-fc-small-' . $s['mobile_side'];
	$cls       .= $automatic ? ' hibe-fc-auto-ink' : '';
	$cls       .= $preview ? ' hibe-fc-preview' : '';
	$cls       .= $s['mobile'] ? '' : ' hibe-fc-desktop';
	$cls       .= $s['mobile_text'] ? '' : ' hibe-fc-icon-only';
	$root       = '<div class="' . esc_attr( $cls ) . '" style="' . esc_attr( $style ) . '" hidden>';
	$first      = reset( $contacts );
	$menu       = wp_unique_id( 'hibe-contact-' );
	$label      = '' !== $s['text'] ? $s['text'] : __( 'Contact us', 'hib-floating-contact' );
	$attrs      = $s['direct'] ? ' data-contact-url="' . esc_attr( $first[1] ) . '" aria-label="' . esc_attr( $s['text'] ? $label . ' · ' . $first[0] : $first[0] ) . '"' :
		' aria-expanded="false" aria-controls="' . esc_attr( $menu ) . '" aria-label="' . esc_attr( $label ) . '"';
	$root      .= '<button type="button" class="hibe-fc-button"' . ( $preview ? '' : ' data-hibe-contact' ) . $attrs . '>' . symbol( $s['icon'] ) . ( $s['text'] ? '<span>' . esc_html( $s['text'] ) . '</span>' : '' ) . '</button>';
	if ( ! $s['direct'] ) {
		$root .= '<div class="hibe-fc-menu" id="' . esc_attr( $menu ) . '" role="group" aria-label="' . esc_attr( $label ) . '" hidden>';
		$photo = local_image( (int) $s['photo'] );
		if ( $s['message'] || $photo ) {
			$root .= '<div class="hibe-fc-intro">' . $photo . '<strong>' . esc_html( $s['message'] ) . '</strong></div>';
		}
		foreach ( $contacts as $key => [ $name, $url ] ) {
			$icon = local_image( (int) $s[ $key . '_image' ] );
			if ( '' === $icon ) {
				$icon = symbol( $methods[ $key ][2] );
			}
			$root .= '<button type="button" class="hibe-fc-item" data-contact-url="' . esc_attr( $url ) . '"><span style="color:' . esc_attr( $s[ $key . '_color' ] ) . '">' . $icon . '</span>' . esc_html( $name ) . '</button>';
		}
		$root .= '</div>';
	}
	return $notice . $root . ( $preview ? '<output class="hibe-fc-result"></output>' : '' ) . '</div>';
}
