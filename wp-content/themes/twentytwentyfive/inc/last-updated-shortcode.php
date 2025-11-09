<?php
// [last_updated format="F j, Y"]
function avada_last_updated_shortcode($atts) {
    $atts = shortcode_atts( array(
        'format' => 'F j, Y', // Example: September 1, 2025
    ), $atts );

    return 'Last updated: ' . get_the_modified_date($atts['format']);
}
add_shortcode('last_updated', 'avada_last_updated_shortcode');