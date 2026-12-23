<?php
defined( 'ABSPATH' ) || exit;

/* ---------- Element defaults (layout/design values are style-designated) ---------- */
/* Setup + Size follows native Cornerstone organization; existing Behavior and Design logic is retained. */
function clickhive_popup_defaults() {
	return array(
		// Modal: layout
		'layout_width'      => '600px',
		'layout_min_width'  => '0px',
		'layout_max_width'  => '92vw',
		'layout_height'     => 'auto',
		'layout_min_height' => '0px',
		'layout_max_height' => '90vh',
		'layout_padding'    => '2em',
		// Editor-only Inspector toggle: never affects published modal output.
		'editor_preview_open' => false,
		'popup_type' => 'modal', 
		'popup_width' => '600px', 
		'popup_width_tablet' => '', 
		'popup_width_mobile' => '',
		'popup_max_width' => '92vw', 'popup_max_width_mobile' => '', 'popup_min_width' => '', 'popup_height' => '',
		'popup_max_height' => '90vh', 'popup_padding' => '2em', 'popup_padding_tablet' => '', 'popup_padding_mobile' => '',
		'popup_radius' => '0px', 'h_align' => 'auto', 'v_align' => 'auto',
		'off_top' => '', 'off_right' => '', 'off_bottom' => '', 'off_left' => '',
		'z_index' => '99999', 'overflow' => 'auto',
		'border_width' => '0px', 'border_style' => 'solid', 'border_color' => '#000000', 'shadow' => 'none',
		// Native Design controls: blank defaults keep Border/Radius/Shadow Off.
		// Existing elements retain explicitly saved values; legacy defaults above
		// ensure newly inserted popups start without a radius or shadow.
		'chp_design_padding'                => '2em',
		'chp_design_border_width'           => '',
		'chp_design_border_style'           => '',
		'chp_design_border_color'           => '',
		'chp_design_border_radius'          => '',
		'chp_design_box_shadow_dimensions' => '',
		'chp_design_box_shadow_color'      => '',
		// Modal: background / backdrop
		'popup_bg' => '#ffffff', 'bg_image' => '', 'bg_pos' => 'center center', 'bg_size' => 'cover', 'bg_repeat' => 'no-repeat',
		'backdrop_enabled' => true, 'backdrop_color' => 'rgba(0,0,0,0.75)', 'backdrop_opacity' => '0.5', 'backdrop_blur' => '0', 'lock_scroll' => true,
		// Modal: close button
		'close_show' => true, 'close_label' => 'Close', 'close_pos' => 'tr', 'close_size' => '40px', 'close_size_mobile' => '',
		'close_color' => 'rgba(255,255,255,0.5)', 'close_color_alt' => 'rgba(255,255,255,1)',
		'close_font_size' => '1em', 'close_dimensions' => '2', 'close_thickness' => '2px', 'close_attach' => 'screen', 'close_margin' => '10px',
		'close_bg' => 'transparent', 'close_hover_bg' => 'rgba(0,0,0,0.08)', 'close_radius' => '50%',
		// Modal: typography
		'font_size' => '16px', 'font_weight' => '', 'line_height' => '', 'text_align' => '', 'text_color' => '', 'link_color' => '',
		// Modal: animation
		'anim_in' => 'fade', 'anim_out' => 'same', 'anim_duration' => '300', 'anim_easing' => 'ease', 'anim_delay' => '0',
		// Behavior: activation / triggers
		// 'enabled' => true, 'on_desktop' => true, 'on_tablet' => true, 'on_mobile' => true,
		'trigger' => 'delay_scroll', 'trigger_delay' => '8', 'trigger_scroll' => '50', 'trigger_element' => '',
		'trigger_selector' => '', 'trigger_event' => '', 'test_param' => '',
		// Behavior: conditions
		'cond_include' => '', 'cond_ids' => '', 'cond_types' => '', 'cond_terms' => '',
		'cond_exclude' => '', 'cond_exclude_ids' => '', 'cond_login' => 'any', 'cond_roles' => '', 'cond_cart' => 'any',
		// Behavior: frequency / close
		'frequency' => 'days', 'frequency_days' => '7', 'max_displays' => '0', 'stop_after_close' => false,
		'close_escape' => true, 'close_backdrop' => true, 'auto_close' => '0',
		// Behavior: targeting
		// 'tg_url' => '', 'tg_query' => '', 'tg_utm' => '', 'tg_referrer' => '', 'tg_visitor' => 'any',
		// Behavior: conversion
		'conv_forms' => true, 'conv_event' => '', 'conv_close' => true, 'conv_close_delay' => '5', 'conv_stop' => true, 'conv_scope' => 'site', 'conv_external' => '',
		// Behavior: advanced
		'popup_id' => '', 'custom_css' => '', 'debug' => false,
	);
}

function clickhive_popup_values() {

    $values = array();

    // These keys are also read while PHP builds HTML/CSS variables. Using
    // 'all' keeps the editor preview up to date AND regenerates responsive CSS.
    $rendered_style_keys = array(
        'font_size', 'text_align', 'popup_bg', 'bg_image', 'bg_pos',
        'bg_size', 'bg_repeat', 'backdrop_enabled', 'backdrop_color',
        'close_size', 'close_color', 'close_pos',
        'close_font_size',
        // Padding needs refreshed fallback markup as well as responsive TSS.
        'chp_design_padding',
    );

    $responsive_keys = array(
        'layout_width',
        'layout_min_width',
        'layout_max_width',
        'layout_height',
        'layout_min_height',
        'layout_max_height',
        'layout_padding',
        // Native responsive Setup controls.
        'font_size',
        'text_align',
        // Native responsive Design controls.
        'chp_design_padding',
        'chp_design_border_width',
        'chp_design_border_style',
        'chp_design_border_color',
        'chp_design_border_radius',
        'chp_design_box_shadow_dimensions',
        'chp_design_box_shadow_color',
		// Backdrop & Close
		'popup_bg',
		'bg_image',
		'bg_pos',
		'bg_size',
		'bg_repeat',
		'backdrop_enabled',
        'backdrop_color',
        'close_size',
        'close_color',
		'close_pos',
		'close_size',
		'close_color',
		'lock_scroll',
    );

    $color_keys = array(
        'close_color', 'close_color_alt', 'backdrop_color',
        'chp_design_border_color', 'chp_design_box_shadow_color',
    );
    $responsive_keys[] = 'close_margin';

    foreach ( clickhive_popup_defaults() as $key => $default ) {

        if ( 'editor_preview_open' === $key ) {
            // Native Cornerstone attribute updates do not wait for PHP re-render.
            $designation = 'attr';
        } elseif ( in_array( $key, $color_keys, true ) ) {
            // Typed as colour so TSS resolves Cornerstone Global Colors
            // ("global-color:abc123") into real colour values.
            $designation = 'style:color';
        } elseif ( in_array( $key, $rendered_style_keys, true ) ) {
            $designation = 'all';
        } else {
            $designation = in_array( $key, $responsive_keys, true ) ? 'style' : 'markup';
        }

        $values[ $key ] = cs_value(
            $default,
            $designation
        );
    }

    return cs_compose_values( $values, 'omega' );
}

function clickhive_popup_register_element() {
	cs_register_element( 'clickhive-popup', array(
		'title'   => __( 'ClickHive Popup', 'clickhive-popup' ),
		'values'  => clickhive_popup_values(),
		'builder' => 'clickhive_popup_builder',
		'render'  => 'clickhive_popup_render',
		'options' => array(
			'valid_children' => array( '*' ),
			'label_key'      => 'popup_id',
			'cache'          => false,
		),
		// One stylesheet callback composes layout, backdrop/close and Design.
		'style' => 'clickhive_popup_complete_styles',
	));
}


function clickhive_popup_layout_styles() {

    return <<<'TSS'
		// Cornerstone TSS owns the six responsive dimensions. These declarations
		// override the old PHP inline CSS variables without deleting saved data.
		&.clickhive-popup--modal .clickhive-popup-dialog,
		&.clickhive-popup--slide-in .clickhive-popup-dialog {
			width: get(layout_width);
			min-width: get(layout_min_width);
			max-width: get(layout_max_width);
			height: get(layout_height);
			min-height: get(layout_min_height);
			max-height: get(layout_max_height);
		}

		& .clickhive-popup-dialog {
			// Base typography and content alignment use native style values.
			@if not empty(font_size) {
				font-size: get(font_size);
			}
			@if not empty(text_align) {
				text-align: get(text_align);
			}

		}
	TSS;
}

/** Responsive close styling: plain declarations only (no custom properties inside TSS). */
function clickhive_popup_backdrop_close_styles() {
    return <<<'TSS'
&.clickhive-popup .clickhive-popup-close {
    @if is-set(close_font_size) {
        font-size: get(close_font_size);
    }
    @if is-set(close_color) {
        color: get(close_color);
    }
    @if is-set(close_margin) {
        margin: get(close_margin);
    }
}
&.clickhive-popup .clickhive-popup-close:hover,
&.clickhive-popup .clickhive-popup-close:focus-visible {
    @if is-set(close_color_alt) {
        color: get(close_color_alt);
    }
}
&.clickhive-popup .clickhive-popup-backdrop {
    @if is-set(backdrop_color) {
        background-color: get(backdrop_color);
    }
}
TSS;
}

function clickhive_popup_complete_styles() {

    // Preserve the previous layout TSS implementation.
    $layout = function_exists( 'clickhive_popup_layout_styles' )
        ? clickhive_popup_layout_styles()
        : '';

    return $layout . "\n" .
        clickhive_popup_backdrop_close_styles() . "\n" .
        clickhive_popup_design_styles();
}

/**
 * Native Cornerstone Design controls style the dialog, not the outer overlay.
 * Keep legacy CSS variables in clickhive_popup_render() as a fallback for old popups.
 * The generated element class gives these overrides higher specificity than
 * the plugin's baseline .clickhive-popup-dialog rules.
 */
function clickhive_popup_design_styles() {
    return <<<'TSS'
&.clickhive-popup .clickhive-popup-dialog {
    @if is-set(chp_design_padding) {
        padding: get(chp_design_padding);
    }
    @if is-set(chp_design_border_width) {
        border-width: get(chp_design_border_width);
    }
    @if is-set(chp_design_border_style) {
        border-style: get(chp_design_border_style);
    }
    @if is-set(chp_design_border_color) {
        border-color: get(chp_design_border_color);
    }
    @if is-set(chp_design_border_radius) {
        border-radius: get(chp_design_border_radius);
    }
    @if is-set(chp_design_box_shadow_dimensions) {
        @if empty(chp_design_box_shadow_dimensions) {
            box-shadow: none;
        }
        @else {
            box-shadow: get(chp_design_box_shadow_dimensions) get(chp_design_box_shadow_color);
        }
    }
}
TSS;
}


/**
 * Conservative CSS fallback for native Padding dimension values.
 * The Cornerstone TSS mixin remains responsible for breakpoint overrides.
 * Only allow one to four ordinary CSS length tokens from a scalar value.
 */
function clickhive_popup_native_padding_fallback( $value ) {
    if ( ! is_string( $value ) ) {
        return '';
    }

    $value = trim( $value );
    if ( '' === $value ) {
        return '';
    }

    $unit = '(?:0|(?:\d+(?:\.\d+)?|\.\d+)(?:px|em|rem|%|vw|vh|vmin|vmax|ch|ex))';
    return preg_match( '/^' . $unit . '(?:\s+' . $unit . '){0,3}$/iD', $value ) ? $value : '';
}


/* ---------- native Design control fallbacks (work even if generated TSS is missing) ---------- */
function clickhive_popup_bool( $v ) {
	if ( is_string( $v ) ) {
		return ! in_array( strtolower( trim( $v ) ), array( '', '0', 'false', 'off', 'no', 'none' ), true );
	}
	return ! empty( $v );
}

/** Normalise a 1..$max token CSS length list ("2em" or "1em 2em 1em 2em"). Returns '' when invalid. */
function clickhive_popup_tokens( $value, $max = 4, $signed = false ) {
	if ( is_array( $value ) ) {
		$value = implode( ' ', array_map( 'strval', array_filter( $value, 'is_scalar' ) ) );
	}
	if ( ! is_scalar( $value ) ) {
		return '';
	}
	$value = trim( preg_replace( '/\s+/', ' ', (string) $value ) );
	if ( '' === $value ) {
		return '';
	}
	$sign = $signed ? '[+-]?' : '';
	$unit = '(?:0|' . $sign . '(?:\d+(?:\.\d+)?|\.\d+)(?:px|em|rem|%|vw|vh|vmin|vmax|ch|ex))';
	$re   = '/^(?:inset\s+)?' . $unit . '(?:\s+' . $unit . '){0,' . ( $max - 1 ) . '}$/iD';
	return preg_match( $re, $value ) ? $value : '';
}

function clickhive_popup_tokens_zero( $tokens ) {
	return '' === $tokens || ! preg_match( '/[1-9]/', $tokens );
}

/** Returns CSS custom properties (name => value) for the native Design controls. */
function clickhive_popup_design_vars( $data ) {
	$out = array();
	$get = function ( $k ) use ( $data ) { return isset( $data[ $k ] ) ? $data[ $k ] : ''; };

	$pad = clickhive_popup_tokens( $get( 'chp_design_padding' ) );
	if ( '' !== $pad ) {
		$out['d-padding'] = $pad;
	}

	$bw    = clickhive_popup_tokens( $get( 'chp_design_border_width' ) );
	$bs    = clickhive_popup_pick( is_scalar( $get( 'chp_design_border_style' ) ) ? $get( 'chp_design_border_style' ) : '', array( 'none', 'solid', 'dashed', 'dotted', 'double', 'groove', 'ridge', 'inset', 'outset' ), '' );
	$bc    = is_scalar( $get( 'chp_design_border_color' ) ) ? clickhive_popup_css_val( $get( 'chp_design_border_color' ) ) : '';
	if ( '' !== $bw || '' !== $bs || '' !== $bc ) {
		$zero = clickhive_popup_tokens_zero( $bw );
		$out['d-bw'] = '' === $bw ? '1px' : ( $zero ? '0' : $bw );
		$out['d-bs'] = '' !== $bs ? $bs : ( $zero ? 'none' : 'solid' );
		$out['d-bc'] = '' !== $bc ? $bc : 'currentColor';
	}

	$rad = clickhive_popup_tokens( $get( 'chp_design_border_radius' ) );
	if ( '' !== $rad ) {
		$out['d-radius'] = clickhive_popup_tokens_zero( $rad ) ? '0' : $rad;
	}

	$sd = clickhive_popup_tokens( $get( 'chp_design_box_shadow_dimensions' ), 4, true );
	if ( '' !== $sd ) {
		$sc = is_scalar( $get( 'chp_design_box_shadow_color' ) ) ? clickhive_popup_css_val( $get( 'chp_design_box_shadow_color' ) ) : '';
		$out['d-shadow'] = clickhive_popup_tokens_zero( $sd ) ? 'none' : $sd . ' ' . ( '' !== $sc ? $sc : 'rgba(0,0,0,0.25)' );
	}
	return $out;
}

/* ---------- control helpers ---------- */
function clickhive_popup_choice( $pairs ) {
	$out = array();
	foreach ( $pairs as $value => $label ) {
		$out[] = array( 'value' => (string) $value, 'label' => $label );
	}
	return array( 'choices' => $out );
}
function clickhive_popup_toggle( $key, $label, $extra = array() ) {
	return array_merge( array(
		'key' => $key, 'type' => 'toggle', 'label' => $label,
	), $extra );
}
function clickhive_popup_select( $key, $label, $pairs, $extra = array() ) {
	return array_merge( array( 'key' => $key, 'type' => 'select', 'label' => $label, 'options' => clickhive_popup_choice( $pairs ) ), $extra );
}
function clickhive_popup_text( $key, $label, $extra = array() ) {
	return array_merge( array( 'key' => $key, 'type' => 'text', 'label' => $label ), $extra );
}
function clickhive_popup_unit( $key, $label, $extra = array() ) {
	return array_merge( array( 'key' => $key, 'type' => 'unit', 'label' => $label ), $extra );
}
/** Cornerstone-native slider + unit + keyword input (same as the Modal element). */
function clickhive_popup_size_slider( $key, $label, $keywords = array( 'auto', 'calc' ), $fallback = 'auto' ) {
	return array(
		'key'     => $key,
		'type'    => 'unit-slider',
		'label'   => $label,
		'options' => array(
			'available_units' => array( 'px', 'em', 'rem', '%', 'vw', 'vh' ),
			'valid_keywords'  => $keywords,
			'fallback_value'  => $fallback,
			'ranges'          => array(
				'px'  => array( 'min' => 0, 'max' => 1200, 'step' => 10 ),
				'em'  => array( 'min' => 0, 'max' => 60, 'step' => 1 ),
				'rem' => array( 'min' => 0, 'max' => 60, 'step' => 1 ),
				'%'   => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
				'vw'  => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
				'vh'  => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
			),
		),
	);
}
function clickhive_popup_group( $nav, $label, $controls ) {
	return array( 'type' => 'group', 'label' => $label, 'group' => $nav, 'controls' => $controls );
}

function clickhive_popup_builder() {
	$t = function ( $k ) { return array( 'condition' => array( 'trigger' => $k ) ); };

	$cond_rules = array();
	foreach ( ClickHivePopup_Conditions::rule_choices() as $k => $l ) {
		$cond_rules[ $k ] = $l;
	}

	return cs_compose_controls( array(
		'control_nav' => array(
			'clickhive-popup-modal'                 => __( 'Modal', 'clickhive-popup' ),
			'clickhive-popup-modal:content'         => __( 'Content', 'clickhive-popup' ),
			'clickhive-popup-modal:setup'           => __( 'Setup', 'clickhive-popup' ),
			'clickhive-popup-modal:layout'          => __( 'Size', 'clickhive-popup' ),
			'clickhive-popup-modal:background'      => __( 'Backdrop & Close', 'clickhive-popup' ),
			'clickhive-popup-modal:design'          => __( 'Design', 'clickhive-popup' ),
			// 'clickhive-popup-modal:close'           => __( 'Close Button', 'clickhive-popup' ),
			'clickhive-popup-behavior'              => __( 'Settings', 'clickhive-popup' ),
			'clickhive-popup-behavior:animation'    => __( 'Animation', 'clickhive-popup' ),
			// 'clickhive-popup-behavior:activation'   => __( 'Activation', 'clickhive-popup' ),
			'clickhive-popup-behavior:trigger'      => __( 'Trigger', 'clickhive-popup' ),
			'clickhive-popup-behavior:frequency'    => __( 'Frequency & Close', 'clickhive-popup' ),
			'clickhive-popup-behavior:advanced'     => __( 'Advanced', 'clickhive-popup' ),
			'clickhive-popup-behavior:conditions'   => __( 'Display Conditions', 'clickhive-popup' ),
			'clickhive-popup-behavior:conversion'   => __( 'Signups', 'clickhive-popup' ),
		),
		'controls' => array(
			array( 'type' => 'children', 'group' => 'clickhive-popup-modal:content' ),

			/* ================= MODAL ================= */
			// Setup mirrors Cornerstone's native Modal organization. We map each
			// control to an existing, working ClickHive Popup setting (no fake toggles).
			clickhive_popup_group( 'clickhive-popup-modal:setup', __( '', 'clickhive-popup' ), array(
				clickhive_popup_toggle( 'editor_preview_open', __( 'Modal Preview', 'clickhive-popup' ) ),
				clickhive_popup_select( 'popup_type', __( 'Popup Type', 'clickhive-popup' ), array(
					'modal' => __( 'Centered modal', 'clickhive-popup' ), 'slide-in' => __( 'Slide-in', 'clickhive-popup' ),
					'fullscreen' => __( 'Fullscreen', 'clickhive-popup' ), 'bar-top' => __( 'Top bar', 'clickhive-popup' ),
					'bar-bottom' => __( 'Bottom bar', 'clickhive-popup' ),
				) ),
				clickhive_popup_unit( 'font_size', __( 'Font Size', 'clickhive-popup' ) ),
				array(
					'key'   => 'text_align',
					'type'  => 'text-align',
					'label' => __( 'Align', 'clickhive-popup' ),
				),
				// These are the real duration and easing settings used by the frontend.
				array( 'key' => 'anim_duration', 'type' => 'number', 'label' => __( 'Transition (ms)', 'clickhive-popup' ) ),
				clickhive_popup_select( 'anim_easing', __( 'Easing', 'clickhive-popup' ), array(
					'ease' => 'Ease', 'ease-out' => 'Ease out', 'ease-in-out' => 'Ease in-out',
					'linear' => 'Linear', 'cubic-bezier(.34,1.56,.64,1)' => __( 'Springy', 'clickhive-popup' ),
				) ),
				array(
					'key'   => 'lock_scroll',
					'type'  => 'choose',
					'label' => __( 'Body Scroll', 'clickhive-popup' ),
					'options' => array( 'choices' => array(
						array( 'value' => false, 'label' => __( 'Allow', 'clickhive-popup' ) ),
						array( 'value' => true,  'label' => __( 'Disable', 'clickhive-popup' ) ),
					) ),
				),
				clickhive_popup_select( 'overflow', __( 'Overflow', 'clickhive-popup' ), array(
					'visible' => __( 'Visible', 'clickhive-popup' ),
					'hidden'  => __( 'Hidden', 'clickhive-popup' ),
					'auto'    => __( 'Auto', 'clickhive-popup' ),
				) ),
				array( 'key' => 'popup_bg', 'type' => 'color', 'label' => __( 'Background', 'clickhive-popup' ) ),
				clickhive_popup_toggle( 'close_escape', __( 'Esc Key Close', 'clickhive-popup' ) ),
				clickhive_popup_toggle( 'close_backdrop', __( 'Click Out Close', 'clickhive-popup' ) ),
			) ),

			// One control per dimension. Their style designation enables native
			// breakpoint selectors and inheritance in Cornerstone.
			clickhive_popup_group( 'clickhive-popup-modal:layout', __( '', 'clickhive-popup' ), array(
				clickhive_popup_size_slider( 'layout_width', __( 'Width', 'clickhive-popup' ), array( 'auto', 'calc' ), 'auto' ),
				clickhive_popup_size_slider( 'layout_min_width', __( 'Min Width', 'clickhive-popup' ), array( 'calc' ), '0px' ),
				clickhive_popup_size_slider( 'layout_max_width', __( 'Max Width', 'clickhive-popup' ), array( 'none', 'calc' ), 'none' ),
				clickhive_popup_size_slider( 'layout_height', __( 'Height', 'clickhive-popup' ), array( 'auto', 'calc' ), 'auto' ),
				clickhive_popup_size_slider( 'layout_min_height', __( 'Min Height', 'clickhive-popup' ), array( 'calc' ), '0px' ),
				clickhive_popup_size_slider( 'layout_max_height', __( 'Max Height', 'clickhive-popup' ), array( 'none', 'calc' ), 'none' ),
			) ),

			// The former Position group is removed from the Inspector. Older saved
			// h_align/v_align, offsets and z-index continue to render unchanged.
            // Native Cornerstone box controls must be TOP LEVEL, not nested in
            // clickhive_popup_group(): the API does not allow them as second-level controls.
            array(
                'key'   => 'chp_design_padding',
                'type'  => 'padding',
                'label' => __( 'Padding', 'clickhive-popup' ),
                'group' => 'clickhive-popup-modal:design',
            ),
            array(
                'keys' => array(
                    'width' => 'chp_design_border_width',
                    'style' => 'chp_design_border_style',
                    'color' => 'chp_design_border_color',
                ),
                'type'  => 'border',
                'label' => __( 'Border', 'clickhive-popup' ),
                'group' => 'clickhive-popup-modal:design',
            ),
            array(
                'key'   => 'chp_design_border_radius',
                'type'  => 'border-radius',
                'label' => __( 'Border Radius', 'clickhive-popup' ),
                'group' => 'clickhive-popup-modal:design',
            ),
            array(
                'keys' => array(
                    'dimensions' => 'chp_design_box_shadow_dimensions',
                    'color'      => 'chp_design_box_shadow_color',
                ),
                'type'  => 'box-shadow',
                'label' => __( 'Box Shadow', 'clickhive-popup' ),
                'group' => 'clickhive-popup-modal:design',
            ),

			array(
				'key'       => 'close_margin',
				'type'      => 'margin',
				'label'     => __( 'Close Margin', 'clickhive-popup' ),
				'group'     => 'clickhive-popup-modal:background',
				'condition' => array( 'close_show' => true ),
			),
			clickhive_popup_group( 'clickhive-popup-modal:design', __( 'Background Image', 'clickhive-popup' ), array(
				array( 'key' => 'bg_image', 'type' => 'image-source', 'label' => __( 'Image', 'clickhive-popup' ) ),
				clickhive_popup_text( 'bg_pos', __( 'Position', 'clickhive-popup' ) ),
				clickhive_popup_select( 'bg_size', __( 'Size', 'clickhive-popup' ), array( 'cover' => 'Cover', 'contain' => 'Contain', 'auto' => 'Auto' ) ),
				clickhive_popup_select( 'bg_repeat', __( 'Repeat', 'clickhive-popup' ), array( 'no-repeat' => 'No repeat', 'repeat' => 'Repeat', 'repeat-x' => 'Repeat X', 'repeat-y' => 'Repeat Y' ) ),
			) ),
			clickhive_popup_group( 'clickhive-popup-modal:background', __( '', 'clickhive-popup' ), array(
				array( 'key' => 'backdrop_color', 'type' => 'color', 'label' => __( 'Backdrop', 'clickhive-popup' ) ),
				// array( 'key' => 'backdrop_opacity', 'type' => 'number', 'label' => __( 'Backdrop Opacity (0-1)', 'clickhive-popup' ), 'condition' => array( 'backdrop_enabled' => true ) ),
				// array( 'key' => 'backdrop_blur', 'type' => 'number', 'label' => __( 'Backdrop Blur (px)', 'clickhive-popup' ), 'condition' => array( 'backdrop_enabled' => true ) ),
				array( 'key' => 'close_show', 'type' => 'toggle', 'label' => __( 'Close Enabled', 'clickhive-popup' ) ),
				array(
					'key'       => 'close_font_size',
					'type'      => 'unit-slider',
					'label'     => __( 'Close Size', 'clickhive-popup' ),
					'condition' => array( 'close_show' => true ),
					'options'   => array(
						'available_units' => array( 'px', 'em', 'rem' ),
						'valid_keywords'  => array( 'calc' ),
						'fallback_value'  => '1em',
						'ranges'          => array(
							'px'  => array( 'min' => 8, 'max' => 64, 'step' => 1 ),
							'em'  => array( 'min' => 0.5, 'max' => 4, 'step' => 0.05 ),
							'rem' => array( 'min' => 0.5, 'max' => 4, 'step' => 0.05 ),
						),
					),
				),
				array_merge( clickhive_popup_select( 'close_dimensions', __( 'Dimensions', 'clickhive-popup' ), array( '1' => 'x1', '2' => 'x2', '3' => 'x3', '4' => 'x4', '5' => 'x5' ) ), array( 'condition' => array( 'close_show' => true ) ) ),
				array_merge( clickhive_popup_select( 'close_pos', __( 'Location', 'clickhive-popup' ), array( 'tl' => __( 'Top Left', 'clickhive-popup' ), 'tr' => __( 'Top Right', 'clickhive-popup' ), 'bl' => __( 'Bottom Left', 'clickhive-popup' ), 'br' => __( 'Bottom Right', 'clickhive-popup' ) ) ), array( 'condition' => array( 'close_show' => true ) ) ),
				array(
					'keys'      => array( 'value' => 'close_color', 'alt' => 'close_color_alt' ),
					'type'      => 'color',
					'label'     => __( 'Color', 'clickhive-popup' ),
					'condition' => array( 'close_show' => true ),
					'options'   => array( 'label' => __( 'Base', 'clickhive-popup' ), 'alt_label' => __( 'Interaction', 'clickhive-popup' ) ),
				),
				array(
					'key'       => 'close_thickness',
					'type'      => 'unit-slider',
					'label'     => __( 'Thickness', 'clickhive-popup' ),
					'condition' => array( 'close_show' => true ),
					'options'   => array(
						'available_units' => array( 'px' ),
						'fallback_value'  => '2px',
						'ranges'          => array( 'px' => array( 'min' => 1, 'max' => 8, 'step' => 0.5 ) ),
					),
				),
				array_merge( clickhive_popup_select( 'close_attach', __( 'Attach To', 'clickhive-popup' ), array( 'screen' => __( 'Screen corner', 'clickhive-popup' ), 'popup' => __( 'Popup corner', 'clickhive-popup' ) ) ), array( 'condition' => array( 'close_show' => true ) ) ),
			) ),
			// clickhive_popup_group( 'clickhive-popup-modal:close', __( 'Close Button', 'clickhive-popup' ), array(
			// 	clickhive_popup_toggle( 'close_show', __( 'Show Close Button', 'clickhive-popup' ) ),
			// 	clickhive_popup_text( 'close_label', __( 'Accessible Label', 'clickhive-popup' ), array( 'condition' => array( 'close_show' => true ) ) ),
			// 	clickhive_popup_select( 'close_pos', __( 'Position', 'clickhive-popup' ), array( 'tr' => __( 'Top right', 'clickhive-popup' ), 'tl' => __( 'Top left', 'clickhive-popup' ) ), array( 'condition' => array( 'close_show' => true ) ) ),
			// 	clickhive_popup_unit( 'close_size', __( 'Size', 'clickhive-popup' ), array( 'condition' => array( 'close_show' => true ) ) ),
			// 	clickhive_popup_unit( 'close_size_mobile', __( 'Size (mobile)', 'clickhive-popup' ), array( 'condition' => array( 'close_show' => true ) ) ),
			// 	array( 'key' => 'close_color', 'type' => 'color', 'label' => __( 'Icon Color', 'clickhive-popup' ), 'condition' => array( 'close_show' => true ) ),
			// 	array( 'key' => 'close_bg', 'type' => 'color', 'label' => __( 'Background', 'clickhive-popup' ), 'condition' => array( 'close_show' => true ) ),
			// 	array( 'key' => 'close_hover_bg', 'type' => 'color', 'label' => __( 'Hover Background', 'clickhive-popup' ), 'condition' => array( 'close_show' => true ) ),
			// 	clickhive_popup_unit( 'close_radius', __( 'Border Radius', 'clickhive-popup' ), array( 'condition' => array( 'close_show' => true ) ) ),
			// ) ),
			// clickhive_popup_group( 'clickhive-popup-modal:typography', __( 'Typography', 'clickhive-popup' ), array(
			// 	clickhive_popup_unit( 'font_size', __( 'Font Size (empty = inherit)', 'clickhive-popup' ) ),
			// 	clickhive_popup_select( 'font_weight', __( 'Font Weight', 'clickhive-popup' ), array(
			// 		'' => __( 'Inherit', 'clickhive-popup' ), '300' => '300', '400' => '400', '500' => '500', '600' => '600', '700' => '700', '800' => '800',
			// 	) ),
			// 	clickhive_popup_text( 'line_height', __( 'Line Height', 'clickhive-popup' ) ),
			// 	clickhive_popup_select( 'text_align', __( 'Text Align', 'clickhive-popup' ), array(
			// 		'' => __( 'Inherit', 'clickhive-popup' ), 'left' => 'Left', 'center' => 'Center', 'right' => 'Right',
			// 	) ),
			// 	array( 'key' => 'text_color', 'type' => 'color', 'label' => __( 'Text Color', 'clickhive-popup' ) ),
			// 	array( 'key' => 'link_color', 'type' => 'color', 'label' => __( 'Link Color', 'clickhive-popup' ) ),
			// ) ),
			clickhive_popup_group( 'clickhive-popup-behavior:animation', __( '', 'clickhive-popup' ), array(
				clickhive_popup_select( 'anim_in', __( 'Entrance', 'clickhive-popup' ), array(
					'fade' => 'Fade', 'zoom' => 'Zoom', 'slide-top' => __( 'Slide Down', 'clickhive-popup' ),
					'slide-bottom' => __( 'Slide Up', 'clickhive-popup' ), 'slide-left' => __( 'Slide Right', 'clickhive-popup' ),
					'slide-right' => __( 'Slide Left', 'clickhive-popup' ), 'rotate' => 'Rotate', 'flip' => 'Flip',
				) ),
				clickhive_popup_select( 'anim_out', __( 'Exit', 'clickhive-popup' ), array(
					'same' => __( 'Reverse', 'clickhive-popup' ), 'fade' => __( 'Fade', 'clickhive-popup' ), 'none' => __( 'Instant', 'clickhive-popup' ),
				) ),
				array( 'key' => 'anim_delay', 'type' => 'number', 'label' => __( 'Delay (ms)', 'clickhive-popup' ) ),
			) ),

			/* ================= BEHAVIOR ================= */
			// clickhive_popup_group( 'clickhive-popup-behavior:activation', __( 'Activation', 'clickhive-popup' ), array(
			// 	clickhive_popup_toggle( 'enabled', __( 'Enable Popup', 'clickhive-popup' ) ),
			// 	clickhive_popup_toggle( 'on_desktop', __( 'Desktop', 'clickhive-popup' ) ),
			// 	clickhive_popup_toggle( 'on_tablet', __( 'Tablet', 'clickhive-popup' ) ),
			// 	clickhive_popup_toggle( 'on_mobile', __( 'Mobile', 'clickhive-popup' ) ),
			// ) ),
			clickhive_popup_group( 'clickhive-popup-behavior:trigger', __( '', 'clickhive-popup' ), array(
				clickhive_popup_select( 'trigger', __( 'Type', 'clickhive-popup' ), array(
					'delay_scroll' => __( 'Delay or Scroll', 'clickhive-popup' ),
					'load' => __( 'Page Load', 'clickhive-popup' ), 'delay' => __( 'Delay', 'clickhive-popup' ),
					'scroll' => __( 'Scroll', 'clickhive-popup' ), 'element' => __( 'Element in View', 'clickhive-popup' ),
					'exit' => __( 'Exit Intent', 'clickhive-popup' ), 'click' => __( 'Click', 'clickhive-popup' ),
					'event' => __( 'JS Event', 'clickhive-popup' ), 'woo_cart' => __( 'Add to Cart', 'clickhive-popup' ),
					'manual' => __( 'Manual', 'clickhive-popup' ),
				) ),
				array( 'key' => 'trigger_delay', 'type' => 'number', 'label' => __( 'Delay (s)', 'clickhive-popup' ) ),
				array( 'key' => 'trigger_scroll', 'type' => 'number', 'label' => __( 'Scroll %', 'clickhive-popup' ) ),
				array_merge( clickhive_popup_text( 'trigger_element', __( 'Element', 'clickhive-popup' ), array( 'options' => array( 'monospace' => true, 'placeholder' => '#section-id' ) ) ), $t( 'element' ) ),
				array_merge( clickhive_popup_text( 'trigger_selector', __( 'Selector', 'clickhive-popup' ), array( 'options' => array( 'monospace' => true, 'placeholder' => '.open-popup' ) ) ), $t( 'click' ) ),
				array_merge( clickhive_popup_text( 'trigger_event', __( 'Event', 'clickhive-popup' ), array( 'options' => array( 'monospace' => true, 'placeholder' => 'my-event' ) ) ), $t( 'event' ) ),
				clickhive_popup_text( 'test_param', __( 'Test Mode', 'clickhive-popup' ), array( 'options' => array( 'monospace' => true, 'placeholder' => 'popup=test (blank = live)' ) ) ),
			) ),
			clickhive_popup_group( 'clickhive-popup-behavior:conditions', __( '', 'clickhive-popup' ), array(
				array( 'key' => 'cond_include', 'type' => 'select-many', 'label' => __( 'Show On', 'clickhive-popup' ), 'options' => clickhive_popup_choice( $cond_rules ) ),
				clickhive_popup_text( 'cond_ids', __( 'Show IDs', 'clickhive-popup' ), array( 'options' => array( 'placeholder' => '12, 34' ) ) ),
				clickhive_popup_text( 'cond_types', __( 'Post Types', 'clickhive-popup' ), array( 'options' => array( 'placeholder' => 'post, page' ) ) ),
				clickhive_popup_text( 'cond_terms', __( 'Terms', 'clickhive-popup' ), array( 'options' => array( 'placeholder' => 'category-slug, tag-slug' ) ) ),
				array( 'key' => 'cond_exclude', 'type' => 'select-many', 'label' => __( 'Hide On', 'clickhive-popup' ), 'options' => clickhive_popup_choice( $cond_rules ) ),
				clickhive_popup_text( 'cond_exclude_ids', __( 'Hide IDs', 'clickhive-popup' ), array( 'options' => array( 'placeholder' => '56, 78' ) ) ),
				clickhive_popup_select( 'cond_login', __( 'Visitor', 'clickhive-popup' ), array( 'any' => __( 'Everyone', 'clickhive-popup' ), 'in' => __( 'Logged In', 'clickhive-popup' ), 'out' => __( 'Logged Out', 'clickhive-popup' ) ) ),
				clickhive_popup_text( 'cond_roles', __( 'User Roles', 'clickhive-popup' ), array( 'options' => array( 'placeholder' => 'subscriber, editor' ) ) ),
				clickhive_popup_select( 'cond_cart', __( 'Woo Cart', 'clickhive-popup' ), array( 'any' => __( 'Any', 'clickhive-popup' ), 'has' => __( 'Has items', 'clickhive-popup' ), 'empty' => __( 'Empty', 'clickhive-popup' ) ) ),
			) ),
			clickhive_popup_group( 'clickhive-popup-behavior:frequency', __( '', 'clickhive-popup' ), array(
				clickhive_popup_select( 'frequency', __( 'Frequency', 'clickhive-popup' ), array(
					'always' => __( 'Every Page Load', 'clickhive-popup' ), 'session' => __( 'Once per Session', 'clickhive-popup' ),
					'days' => __( 'Every X Days', 'clickhive-popup' ),
				) ),
				array_merge( array( 'key' => 'frequency_days', 'type' => 'number', 'label' => __( 'Days', 'clickhive-popup' ) ), array( 'condition' => array( 'frequency' => 'days' ) ) ),
				array( 'key' => 'max_displays', 'type' => 'number', 'label' => __( 'Max Shows', 'clickhive-popup' ), 'options' => array( 'placeholder' => '0 = unlimited' ) ),
				clickhive_popup_toggle( 'stop_after_close', __( 'Hide After Close', 'clickhive-popup' ) ),
				array( 'key' => 'auto_close', 'type' => 'number', 'label' => __( 'Auto Close (s)', 'clickhive-popup' ), 'options' => array( 'placeholder' => '0 = off' ) ),
			) ),
			// clickhive_popup_group( 'clickhive-popup-targeting:visitor', __( 'Visitor Targeting', 'clickhive-popup' ), array(
			// 	array( 'key' => 'tg_url', 'type' => 'textarea', 'label' => __( 'URL Patterns (one per line, * wildcard)', 'clickhive-popup' ), 'options' => array( 'monospace' => true ) ),
			// 	array( 'key' => 'tg_query', 'type' => 'textarea', 'label' => __( 'Query Params (key or key=value, one per line)', 'clickhive-popup' ), 'options' => array( 'monospace' => true ) ),
			// 	clickhive_popup_text( 'tg_utm', __( 'UTM Campaign (comma separated)', 'clickhive-popup' ) ),
			// 	array( 'key' => 'tg_referrer', 'type' => 'textarea', 'label' => __( 'Referrer Contains (one per line)', 'clickhive-popup' ), 'options' => array( 'monospace' => true ) ),
			// 	clickhive_popup_select( 'tg_visitor', __( 'Visitor Type', 'clickhive-popup' ), array( 'any' => __( 'Any', 'clickhive-popup' ), 'new' => __( 'New browser', 'clickhive-popup' ), 'returning' => __( 'Returning browser', 'clickhive-popup' ) ) ),
			// ) ),
			clickhive_popup_group( 'clickhive-popup-behavior:conversion', __( '', 'clickhive-popup' ), array(
				clickhive_popup_toggle( 'conv_forms', __( 'Track Form', 'clickhive-popup' ) ),
				clickhive_popup_text( 'conv_external', __( 'Other Forms', 'clickhive-popup' ), array( 'options' => array( 'monospace' => true, 'placeholder' => '#free-signup-modal form' ) ) ),
				clickhive_popup_text( 'conv_event', __( 'Signup Event', 'clickhive-popup' ), array( 'options' => array( 'monospace' => true, 'placeholder' => 'optional' ) ) ),
				clickhive_popup_toggle( 'conv_close', __( 'Close on Signup', 'clickhive-popup' ) ),
				array( 'key' => 'conv_close_delay', 'type' => 'number', 'label' => __( 'Close Delay (s)', 'clickhive-popup' ), 'options' => array( 'placeholder' => '0 = stay open' ), 'condition' => array( 'conv_close' => true ) ),
				clickhive_popup_toggle( 'conv_stop', __( 'Hide After Signup', 'clickhive-popup' ) ),
				array_merge( clickhive_popup_select( 'conv_scope', __( 'Hide', 'clickhive-popup' ), array(
					'site'  => __( 'All Popups', 'clickhive-popup' ),
					'popup' => __( 'This Popup Only', 'clickhive-popup' ),
				) ), array( 'condition' => array( 'conv_stop' => true ) ) ),
			) ),
			clickhive_popup_group( 'clickhive-popup-behavior:advanced', __( '', 'clickhive-popup' ), array(
				clickhive_popup_text( 'popup_id', __( 'Popup ID', 'clickhive-popup' ), array( 'options' => array( 'monospace' => true, 'placeholder' => 'free-lesson-popup' ) ) ),
				array( 'key' => 'custom_css', 'type' => 'textarea', 'label' => __( 'Scoped CSS', 'clickhive-popup' ), 'options' => array( 'monospace' => true ) ),
				clickhive_popup_toggle( 'debug', __( 'Debug', 'clickhive-popup' ) ),
			) ),
		),
	), cs_partial_controls( 'omega' ) );
}

/* ---------- sanitizers ---------- */
/**
 * Resolve a Cornerstone Global Color reference ("global-color:<id>") to its
 * stored value, for the inline fallback variables. Unknown ids resolve to ''.
 */
function clickhive_popup_global_color( $v, $depth = 0 ) {
	if ( ! is_string( $v ) || $depth > 3 || ! preg_match( '/^global-color:([A-Za-z0-9_-]+)$/', trim( $v ), $m ) ) {
		return $v;
	}
	static $map = null;
	if ( null === $map ) {
		$map   = array();
		$items = function_exists( 'get_option' ) ? get_option( 'cornerstone_color_items', array() ) : array();
		if ( is_string( $items ) ) {
			$items = json_decode( $items, true );
		}
		if ( is_array( $items ) ) {
			foreach ( $items as $item ) {
				if ( is_array( $item ) && isset( $item['_id'], $item['value'] ) ) {
					$map[ (string) $item['_id'] ] = (string) $item['value'];
				}
			}
		}
	}
	return isset( $map[ $m[1] ] ) ? clickhive_popup_global_color( $map[ $m[1] ], $depth + 1 ) : '';
}
function clickhive_popup_css_val( $v ) {
	$v = clickhive_popup_global_color( $v );
	return trim( preg_replace( '/[^a-zA-Z0-9#%.,()\s\-+\/]/', '', (string) $v ) );
}
function clickhive_popup_pick( $v, $allowed, $fallback ) {
	return in_array( (string) $v, $allowed, true ) ? (string) $v : $fallback;
}
// function clickhive_popup_lines( $v ) {
// 	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $v ) ), 'strlen' ) );
// }
/** CSS selector for external forms: strip anything that could break out of JSON/HTML. */
function clickhive_popup_selector( $v ) {
	$v = trim( wp_strip_all_tags( (string) $v ) );
	return strlen( $v ) <= 300 ? $v : '';
}
/** Query-string gate: "key" or "key=value". */
function clickhive_popup_test_param( $v ) {
	$v = trim( (string) $v );
	return preg_match( '/^[A-Za-z0-9_\-]{1,40}(=[A-Za-z0-9_\-]{0,60})?$/', $v ) ? $v : '';
}
/** Close Delay in seconds, 0-120. Blank or invalid = 5. */
function clickhive_popup_close_delay( $v ) {
	if ( '' === $v || null === $v || ! is_numeric( $v ) ) {
		return 5;
	}
	return (float) max( 0, min( 120, (float) $v ) );
}
function clickhive_popup_event_name( $v ) {
	$v = trim( (string) $v );
	return preg_match( '/^[A-Za-z0-9:_\-.]{1,64}$/', $v ) ? $v : '';
}
function clickhive_popup_scoped_css( $css, $id ) {
	$css = wp_strip_all_tags( (string) $css );
	$css = preg_replace( '/@import|expression\s*\(|javascript:|behavior\s*:|-moz-binding/i', '', $css );
	$depth = 0;
	foreach ( str_split( $css ) as $ch ) {
		if ( '{' === $ch ) { $depth++; }
		if ( '}' === $ch ) { $depth--; if ( $depth < 0 ) { return ''; } }
	}
	if ( 0 !== $depth || '' === trim( $css ) ) {
		return '';
	}
	return '<style>#clickhive-popup-' . esc_attr( $id ) . '{' . $css . '}</style>';
}

/* ---------- render ---------- */
function clickhive_popup_render( $data ) {
	// Cornerstone's documented preview indicator; keep legacy checks for older versions.
	$is_preview = ( function_exists( 'is_cornerstone_preview' ) && is_cornerstone_preview() )
        || ( function_exists( 'did_action' ) && did_action( 'cs_element_rendering' ) )
        || ( function_exists( 'cs_is_preview' ) && cs_is_preview() )
        || ( function_exists( 'cornerstone_is_preview_render' ) && cornerstone_is_preview_render() )
        ;

    if ( ! $is_preview && ! ClickHivePopup_Conditions::passes( $data ) ) {
		return '';
	}
	// Dashboard switches: master off, or "Hide for Members".
	if ( ! $is_preview && class_exists( 'ClickHivePopup_Settings' ) ) {
		if ( ! ClickHivePopup_Settings::get( 'enabled' ) ) {
			return '';
		}
		if ( ClickHivePopup_Settings::get( 'hide_logged_in' ) && is_user_logged_in() ) {
			return '';
		}
	}

	$inner = cs_render_child_elements( $data );

	$id = '';
    if ( ! empty( $data['popup_id'] ) ) {
        $id = sanitize_html_class( (string) $data['popup_id'] );
    } elseif ( ! empty( $data['id'] ) ) {
        $id = sanitize_html_class( (string) $data['id'] );
    } elseif ( ! empty( $data['mod_id'] ) ) {
        $id = sanitize_html_class( (string) $data['mod_id'] );
    } elseif ( ! empty( $data['_id'] ) ) {
        $id = 'chp-' . sanitize_html_class( (string) $data['_id'] );
    } else {
        static $chp_instance = 0;
        $chp_instance++;
        $id = 'chp-auto-' . $chp_instance;
    }

	$num = function ( $v, $min, $max ) { return max( $min, min( $max, (float) $v ) ); };
	$c   = 'clickhive_popup_css_val';

	$triggers = array( 'delay_scroll', 'load', 'delay', 'scroll', 'element', 'exit', 'click', 'event', 'woo_cart', 'manual' );
	$config   = array(
		'id'             => $id,
		'trigger'        => clickhive_popup_pick( $data['trigger'], $triggers, 'manual' ),
		'delay'          => $num( $data['trigger_delay'], 0, 3600 ),
		'scroll'         => $num( $data['trigger_scroll'], 0, 100 ),
		'element'        => (string) $data['trigger_element'],
		'selector'       => (string) $data['trigger_selector'],
		'event'          => clickhive_popup_event_name( $data['trigger_event'] ),
		'frequency'      => clickhive_popup_pick( $data['frequency'], array( 'always', 'session', 'days' ), 'session' ),
		'days'           => $num( $data['frequency_days'], 1, 365 ),
		'maxDisplays'    => (int) $num( $data['max_displays'], 0, 1000 ),
		'stopAfterClose' => clickhive_popup_bool( $data['stop_after_close'] ),
		'escape'         => clickhive_popup_bool( $data['close_escape'] ),
		'backdropClose'  => clickhive_popup_bool( $data['close_backdrop'] ),
		'autoClose'      => $num( $data['auto_close'], 0, 3600 ),
		'lockScroll'     => clickhive_popup_bool( $data['lock_scroll'] ),
		'animOut'        => clickhive_popup_pick( $data['anim_out'], array( 'same', 'fade', 'none' ), 'same' ),
		// 'devices'        => array(
		// 	'desktop' => ! empty( $data['on_desktop'] ),
		// 	'tablet'  => ! empty( $data['on_tablet'] ),
		// 	'mobile'  => ! empty( $data['on_mobile'] ),
		// ),
		// 'target'         => array(
		// 	'url'      => clickhive_popup_lines( $data['tg_url'] ),
		// 	'query'    => clickhive_popup_lines( $data['tg_query'] ),
		// 	'utm'      => array_values( array_filter( array_map( 'trim', explode( ',', (string) $data['tg_utm'] ) ), 'strlen' ) ),
		// 	'referrer' => clickhive_popup_lines( $data['tg_referrer'] ),
		// 	'visitor'  => clickhive_popup_pick( $data['tg_visitor'], array( 'any', 'new', 'returning' ), 'any' ),
		// ),
		'conversion'     => array(
			'forms'    => clickhive_popup_bool( isset( $data['conv_forms'] ) ? $data['conv_forms'] : true ),
			'external' => clickhive_popup_selector( isset( $data['conv_external'] ) ? $data['conv_external'] : '' ),
			'event'    => clickhive_popup_event_name( isset( $data['conv_event'] ) ? $data['conv_event'] : '' ),
			'close'    => clickhive_popup_bool( isset( $data['conv_close'] ) ? $data['conv_close'] : true ),
			// Seconds after the signup is CONFIRMED (thank-you visible). 0 = stay open.
			'delay'    => clickhive_popup_close_delay( isset( $data['conv_close_delay'] ) ? $data['conv_close_delay'] : 5 ),
			'stop'     => clickhive_popup_bool( isset( $data['conv_stop'] ) ? $data['conv_stop'] : true ),
			'scope'    => clickhive_popup_pick( isset( $data['conv_scope'] ) ? $data['conv_scope'] : 'site', array( 'site', 'popup' ), 'site' ),
		),
		'testParam'      => clickhive_popup_test_param( isset( $data['test_param'] ) ? $data['test_param'] : '' ),
		'debug'          => clickhive_popup_bool( $data['debug'] ),
	);

	$shadows = array(
		'none'   => 'none',
		'soft'   => '0 10px 40px rgba(0,0,0,.25)',
		'strong' => '0 20px 70px rgba(0,0,0,.5)',
	);
	$bg_image = '';
	if ( ! empty( $data['bg_image'] ) && is_string( $data['bg_image'] ) ) {
		$bg_image = 'url("' . str_replace( '"', '%22', esc_url_raw( $data['bg_image'] ) ) . '")';
	}

	$vars = array(
		'width'          => $c( $data['popup_width'] ),
		'width-t'        => $c( $data['popup_width_tablet'] ),
		'width-m'        => $c( $data['popup_width_mobile'] ),
		'min-width'      => $c( $data['popup_min_width'] ),
		'max-width'      => $c( $data['popup_max_width'] ),
		'max-width-m'    => $c( $data['popup_max_width_mobile'] ),
		'height'         => $c( $data['popup_height'] ),
		'max-height'     => $c( $data['popup_max_height'] ),
		'padding'        => $c( $data['popup_padding'] ),
		'design-padding' => clickhive_popup_native_padding_fallback( isset( $data['chp_design_padding'] ) ? $data['chp_design_padding'] : '' ),
		'padding-t'      => $c( $data['popup_padding_tablet'] ),
		'padding-m'      => $c( $data['popup_padding_mobile'] ),
		'radius'         => $c( $data['popup_radius'] ),
		'overflow'       => clickhive_popup_pick( $data['overflow'], array( 'auto', 'hidden', 'visible' ), 'auto' ),
		'off-top'        => $c( $data['off_top'] ),
		'off-right'      => $c( $data['off_right'] ),
		'off-bottom'     => $c( $data['off_bottom'] ),
		'off-left'       => $c( $data['off_left'] ),
		'z'              => (string) (int) $num( $data['z_index'], 0, 2147483647 ),
		'border-width'   => $c( $data['border_width'] ),
		'border-style'   => clickhive_popup_pick( $data['border_style'], array( 'solid', 'dashed', 'dotted', 'double', 'none' ), 'solid' ),
		'border-color'   => $c( $data['border_color'] ),
		'shadow'         => isset( $shadows[ $data['shadow'] ] ) ? $shadows[ $data['shadow'] ] : $shadows['soft'],
		'bg'             => $c( $data['popup_bg'] ),
		'bg-image'       => $bg_image,
		'bg-pos'         => $c( $data['bg_pos'] ),
		'bg-size'        => clickhive_popup_pick( $data['bg_size'], array( 'cover', 'contain', 'auto' ), 'cover' ),
		'bg-repeat'      => clickhive_popup_pick( $data['bg_repeat'], array( 'no-repeat', 'repeat', 'repeat-x', 'repeat-y' ), 'no-repeat' ),
		'backdrop'       => clickhive_popup_bool( $data['backdrop_enabled'] ) ? $c( $data['backdrop_color'] ) : 'transparent',
		// A colour with its own alpha (Themeco-style "rgba(0,0,0,0.75)") is used as-is;
		// older solid colours keep the legacy opacity setting.
		'backdrop-opacity' => preg_match( '/rgba|hsla|transparent|#[0-9a-f]{8}\b|\/\s*[0-9.]+%?\s*\)/i', (string) $data['backdrop_color'] ) ? '1' : (string) $num( $data['backdrop_opacity'], 0, 1 ),
		'backdrop-blur'  => (int) $num( $data['backdrop_blur'], 0, 40 ) . 'px',
		'close-size'     => $c( $data['close_size'] ),
		'close-size-m'   => $c( $data['close_size_mobile'] ),
		'close-color'    => $c( $data['close_color'] ),
		'close-color-alt' => $c( isset( $data['close_color_alt'] ) ? $data['close_color_alt'] : '' ),
		'close-fs'       => $c( isset( $data['close_font_size'] ) ? $data['close_font_size'] : '' ),
		'close-dims'     => (string) (int) $num( isset( $data['close_dimensions'] ) ? $data['close_dimensions'] : 2, 1, 5 ),
		'close-margin'   => clickhive_popup_native_padding_fallback( isset( $data['close_margin'] ) ? $data['close_margin'] : '' ),
		'close-thick'    => $c( isset( $data['close_thickness'] ) ? $data['close_thickness'] : '' ),
		'close-bg'       => $c( $data['close_bg'] ),
		'close-hover-bg' => $c( $data['close_hover_bg'] ),
		'close-radius'   => $c( $data['close_radius'] ),
		'font-size'      => $c( $data['font_size'] ),
		'font-weight'    => clickhive_popup_pick( $data['font_weight'], array( '', '300', '400', '500', '600', '700', '800' ), '' ),
		'line-height'    => $c( $data['line_height'] ),
		'text-align'     => clickhive_popup_pick( $data['text_align'], array( '', 'left', 'center', 'right' ), '' ),
		'text-color'     => $c( $data['text_color'] ),
		'link-color'     => $c( $data['link_color'] ),
		'duration'       => (int) $num( $data['anim_duration'], 0, 5000 ) . 'ms',
		'delay'          => (int) $num( $data['anim_delay'], 0, 10000 ) . 'ms',
		'easing'         => clickhive_popup_pick( $data['anim_easing'], array( 'ease', 'ease-out', 'ease-in-out', 'linear', 'cubic-bezier(.34,1.56,.64,1)' ), 'ease' ),
	);

	$vars = array_merge( $vars, clickhive_popup_design_vars( $data ) );

	$style = '';
	foreach ( $vars as $k => $v ) {
		if ( '' !== (string) $v ) {
			$style .= '--chp-' . $k . ':' . $v . ';';
		}
	}

	$types = array( 'modal', 'slide-in', 'fullscreen', 'bar-top', 'bar-bottom' );
	$anims = array( 'fade', 'zoom', 'slide-top', 'slide-bottom', 'slide-left', 'slide-right', 'rotate', 'flip' );
	// Legacy placement settings remain active on saved elements despite the
	// removal of the dedicated Position Inspector group.
	$h     = clickhive_popup_pick( $data['h_align'], array( 'auto', 'start', 'center', 'end' ), 'auto' );
	$v     = clickhive_popup_pick( $data['v_align'], array( 'auto', 'start', 'center', 'end' ), 'auto' );

	$classes = array(
		'clickhive-popup',
		'clickhive-popup--' . clickhive_popup_pick( $data['popup_type'], $types, 'modal' ),
		'clickhive-popup-anim--' . clickhive_popup_pick( $data['anim_in'], $anims, 'fade' ),
		'clickhive-popup-close--' . clickhive_popup_pick( $data['close_pos'], array( 'tr', 'tl', 'br', 'bl' ), 'tr' ),
		'clickhive-popup-close-on--' . clickhive_popup_pick( isset( $data['close_attach'] ) ? $data['close_attach'] : 'screen', array( 'screen', 'popup' ), 'screen' ),
		'auto' !== $h ? 'clickhive-popup-h--' . $h : '',
		'auto' !== $v ? 'clickhive-popup-v--' . $v : '',
		$is_preview ? 'clickhive-popup--editor' : '',
	);

	$mod_id     = isset( $data['mod_id'] ) ? (string) $data['mod_id'] : '';
	$cust_class = isset( $data['class'] ) ? (string) $data['class'] : '';

	// Output essential classes directly. On some Cornerstone renders the class
	// passed through cs_atts()/cs_attr_class() is dropped. Without "clickhive-popup",
	// none of the modal layout/visibility selectors match (even after "is-open").
	$required_classes = array_filter( $classes, 'strlen' );
	// Cornerstone hands the element its generated style classes (e.g. "m1xhe-3h")
	// in $data['classes']. Every Inspector style rule (Size, Close, Design) is
	// scoped to them, so they MUST be on the root or none of those settings apply.
	$cs_classes = '';
	if ( isset( $data['classes'] ) ) {
		$cs_classes = is_array( $data['classes'] ) ? implode( ' ', array_map( 'strval', $data['classes'] ) ) : (string) $data['classes'];
	}
	$builder_classes  = trim( $cs_classes . ' ' . $mod_id . ' ' . $cust_class );
	if ( '' !== $builder_classes ) {
		foreach ( preg_split( '/\s+/', $builder_classes ) as $builder_class ) {
			$required_classes[] = sanitize_html_class( $builder_class );
		}
	}
	$class_attr = esc_attr( implode( ' ', array_unique( array_filter( $required_classes, 'strlen' ) ) ) );

	// Keep the other attributes in cs_atts(), but never let it own class output.
	$atts = cs_atts( array(
		'id'            => 'clickhive-popup-' . $id,
		'style'         => $style,
		'data-clickhive-popup' => $is_preview ? false : wp_json_encode( $config ),
		// Keep this DOM attribute wired to the attr-designated value.
        // CSS shows preview ONLY for an explicit On value, even if JS is missing.
        'data-chp-preview-enabled' => $is_preview ? ( ! empty( $data['editor_preview_open'] ) ? '1' : '0' ) : false,
		'hidden'        => $is_preview ? false : 'hidden',
		// Only with Debug Mode on: raw values Cornerstone passed to render().
		'data-chp-debug' => clickhive_popup_bool( $data['debug'] ) ? wp_json_encode( array(
			'classes' => isset( $data['classes'] ) ? $data['classes'] : null,
			'keys'    => array_values( array_filter( array_keys( $data ), function ( $k ) { return 0 === strpos( (string) $k, '_' ) || in_array( $k, array( 'id', 'mod_id', 'class', 'classes', 'style_id', 'unique_id' ), true ); } ) ),
			'padding' => isset( $data['chp_design_padding'] ) ? $data['chp_design_padding'] : null,
			'border'  => array(
				isset( $data['chp_design_border_width'] ) ? $data['chp_design_border_width'] : null,
				isset( $data['chp_design_border_style'] ) ? $data['chp_design_border_style'] : null,
				isset( $data['chp_design_border_color'] ) ? $data['chp_design_border_color'] : null,
			),
			'radius'  => isset( $data['chp_design_border_radius'] ) ? $data['chp_design_border_radius'] : null,
			'shadow'  => array(
				isset( $data['chp_design_box_shadow_dimensions'] ) ? $data['chp_design_box_shadow_dimensions'] : null,
				isset( $data['chp_design_box_shadow_color'] ) ? $data['chp_design_box_shadow_color'] : null,
			),
		) ) : false,
	) );

	$css_block = clickhive_popup_scoped_css( $data['custom_css'], $id );

    wp_enqueue_style( 'clickhive-popup-frontend' );
    if ( $is_preview ) {
        wp_enqueue_script( 'clickhive-popup-editor' );
    } else {
        wp_enqueue_script( 'clickhive-popup-frontend' );
    }

	$close = '';
	if ( clickhive_popup_bool( $data['close_show'] ) ) {
		$close = '<button type="button" class="clickhive-popup-close" data-clickhive-popup-close aria-label="' . esc_attr( $data['close_label'] ) . '"><span class="clickhive-popup-close-x" aria-hidden="true"></span></button>';
	}
	$close_on_popup = 'popup' === ( isset( $data['close_attach'] ) ? $data['close_attach'] : 'screen' );

    // Preview is toggled from Setup in Cornerstone, not from on-canvas buttons.
    // Published modal markup stays the same.
	return $css_block . '<div class="' . $class_attr . '" ' . $atts . '>'
		. '<div class="clickhive-popup-backdrop" data-clickhive-popup-backdrop></div>'
		. '<div class="clickhive-popup-dialog" role="dialog" aria-modal="true" tabindex="-1">'
		. '<div class="clickhive-popup-content">' . $inner . '</div>'
		. ( $close_on_popup ? $close : '' )
		. '</div>'
		. ( $close_on_popup ? '' : $close )
		. '</div>';

}
