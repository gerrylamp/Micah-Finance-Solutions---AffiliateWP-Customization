<?php
// 1. Register the tab
add_filter( 'affwp_affiliate_area_tabs', function( $tabs ) {
    $tabs['submit-lead'] = __( 'Submit Lead', 'affiliatewp' );
    return $tabs;
});

// 2. Render content inside its own tab panel
 add_action( 'affwp_affiliate_dashboard_tabs', function( $affiliate_id, $active_tab ) {
     ?>
     <div id="affwp-affiliate-dashboard-submit-lead" class="affwp-tab-content" <?php if ( $active_tab !== 'submit-lead' ) echo 'style="display:none;"'; ?>>
         <h3>Submit a New Lead</h3>  
         <?php echo do_shortcode('[wpforms id="15482"]'); ?>
     </div>
     <?php
 }, 10, 2 );

//  3. Hook into WPForms submission
add_filter( 'affwp_get_referring_affiliate_id', function( $affiliate_id, $reference, $context ) {
	return affiliate_wp()->tracking->get_affiliate_id();
}, 10, 3 );


add_action( 'wpforms_process_complete', function( $fields, $entry, $form_data, $entry_id ) {
	$user_id = get_current_user_id();
	
    // Default: pull from tracking cookie (?ref=)
    $affiliate_id = affiliate_wp()->tracking->get_affiliate_id();
	
	if ( $user_id ) {
		if ( defined('DOING_AJAX') && DOING_AJAX ) {
			// For AJAX requests, check the referer
			$referer = $_SERVER['HTTP_REFERER'] ?? '';

			// Check if the referer contains the affiliate area and the tab query
			if ( strpos($referer, '/affiliate-area/') !== false && strpos($referer, 'tab=submit-lead') !== false ) {
				$affiliate_id = affwp_get_affiliate_id($user_id);
				echo "<script>console.log('Affiliate ID after checking user: {$affiliate_id}');</script>";
			}
		} else {
			// Non-AJAX request logic (for page loads)
			$current_url = $_SERVER['REQUEST_URI'];
			$parsed_url = parse_url($current_url, PHP_URL_PATH);

			if ( strpos($parsed_url, '/affiliate-area/') !== false && strpos($current_url, 'tab=submit-lead') !== false ) {
				$affiliate_id = affwp_get_affiliate_id($user_id);
				echo "<script>console.log('Affiliate ID after checking user: {$affiliate_id}');</script>";
			}
		}
	}

	// If still no affiliate ID, show error
	if ( ! $affiliate_id ) {
        wpforms()->process->errors[ $form_data['id'] ]['footer'] = '❌ No affiliate ID found.';
        return;
    }

	$amount = $fields[10]['value'] ?? 0;
	$first_name = $fields[1]['first'] ?? '';
	$last_name  = $fields[1]['last'] ?? '';
	$lead_name  = trim($first_name . ' ' . $last_name);
	$lead_email = $fields[2]['value'] ?? '';
	$lead_phone = $fields[6]['value'] ?? '';
	$finance_type = $fields[9]['value'] ?? '';
	
	$referral_id = affwp_add_referral( [
		'affiliate_id' => $affiliate_id,
		'amount'       => $amount,
		'description'  => "Lead from {$lead_name} (Email: {$lead_email}, Phone: {$lead_phone})",
		'context'      => 'wpforms',
		'reference'    => sanitize_text_field( $finance_type ),
		'status'       => 'unpaid',
	] );
	
	// Save phone separately in referral meta (future-proof)
	if ( $referral_id && ! empty( $lead_phone ) ) {
		affwp_add_referral_meta( $referral_id, 'phone_number', sanitize_text_field( $lead_phone ) );
	}
}, 10, 4 );