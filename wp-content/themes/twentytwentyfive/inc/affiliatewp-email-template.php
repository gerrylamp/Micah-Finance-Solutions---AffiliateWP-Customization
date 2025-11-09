<?php
// Add Email Template section inside Affiliate Dashboard > Affiliate URLs tab
function my_affwp_email_template_in_urls_tab( $affiliate_id ) {
    if ( ! function_exists( 'affwp_get_affiliate_referral_url' ) ) {
        return;
    }

    // Get affiliate's referral URL
    $referral_url = affwp_get_affiliate_referral_url( array(
        'affiliate_id' => $affiliate_id,
    ) );

    // Example email subject + body
    $subject = "I thought you’d find this helpful!";
    $body    = "Hi,\n\n"
             . "I just wanted to share this with you — I think you’ll find it really useful.\n\n"
             . "{$referral_url}\n\n"
             . "Best,\n";

    // Encode for mailto
    $mailto_subject = rawurlencode( $subject );
    $mailto_body    = rawurlencode( $body );
    $mailto_link    = "mailto:?subject={$mailto_subject}&body={$mailto_body}";
    ?>
    <div class="affwp-email-template" style="margin:20px 0; padding:15px; border:1px solid #ddd; border-radius:8px;">
        <h3>Email Template</h3>
        <p>Copy and paste this email, or click the button below:</p>

        <textarea id="affwp-email-template-text" style="border-radius: 5px; width:100%; height:150px; padding:10px;"><?php echo esc_textarea( "Subject: {$subject}\n\n{$body}" ); ?></textarea>

        <button id="affwp-copy-email-template" style="font-size: 14px;  margin-top:10px; padding:8px 12px; cursor:pointer; border-radius:5px; border: 1px solid black;">
            Copy to Clipboard
        </button>

        <a href="<?php echo esc_url( $mailto_link ); ?>" style="font-size: 14px; display:inline-block; margin-top:10px; padding:8px 12px; background:#0073aa; color:#fff; text-decoration:none; border-radius:5px;">
            Send with Email App
        </a>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const copyBtn = document.getElementById("affwp-copy-email-template");
            const textArea = document.getElementById("affwp-email-template-text");

            if(copyBtn){
                copyBtn.addEventListener("click", function() {
                    textArea.select();
                    document.execCommand("copy");
                    copyBtn.textContent = "Copied!";
                    setTimeout(() => copyBtn.textContent = "Copy to Clipboard", 2000);
                });
            }
        });
    </script>
    <?php
}
add_action( 'affwp_affiliate_dashboard_urls_top', 'my_affwp_email_template_in_urls_tab' );