<?php
add_action( 'wp_footer', function() {
    if ( is_page( 'affiliate-area' ) ) : ?>
        <script>
			document.addEventListener("DOMContentLoaded", function() {
				const headerRow = document.querySelector("#affwp-affiliate-dashboard-referrals thead tr");
				if(headerRow){
					let th = document.createElement("th");
					th.className = "referral-lead";
					th.innerText = "Lead";
					// Insert as the very first <th>
					headerRow.insertBefore(th, headerRow.firstChild);
				}

				const rows = document.querySelectorAll("#affwp-affiliate-dashboard-referrals tbody tr");
				rows.forEach(function(row){
					let desc = row.querySelector(".referral-description");
					let leadValue = "";
					if(desc && desc.innerText.includes("Lead from")){
						let match = desc.innerText.match(/Lead from (.*?)(?=\s*\()/);
						leadValue = match ? match[1] : "";
					}

					let td = document.createElement("td");
					td.className = "referral-lead";
					td.setAttribute("data-th","Lead");
					td.innerText = leadValue || "—";

					// Insert as the very first <td>
					row.insertBefore(td, row.firstChild);
				});
	
			});
        </script>
    <?php endif;
});