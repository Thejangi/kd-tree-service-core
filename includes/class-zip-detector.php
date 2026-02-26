<?php

/**
 * ZIP detector (starter stub).
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_Zip_Detector
{

    public function register(): void
    {
        add_shortcode('kdts_zip_detector', array($this, 'render'));
    }

    public function render(array $atts): string
    {
        $atts = shortcode_atts(
            array('context' => 'header'),
            $atts
        );

        return '<div class="kdts-zip" data-context="' . esc_attr($atts['context']) . '">
			<span class="kdts-zip__label">ZIP:</span>
			<button type="button" class="kdts-zip__btn">Detect / Change</button>
		</div>';
    }
}
