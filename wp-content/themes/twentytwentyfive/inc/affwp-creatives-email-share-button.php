<?php
add_action( 'wp_footer', function() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const target = document.body;

        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.id === "affwp-creatives-modal") {
                        // Modal just loaded
                        const form = node.querySelector(".affwp-creative-copy-form");
                        const titleEl = node.querySelector(".affwp-creative-name");
                        const descEl  = node.querySelector(".affwp-creative-description");

                        const creativeTitle = titleEl ? titleEl.innerText.trim() : "Affiliate Link";
                        const creativeDesc  = descEl ? descEl.innerText.trim() : "";

                        if (form && !form.querySelector(".affwp-creative-email-btn")) {
                            const textarea = form.querySelector("textarea");
                            let linkMatch = textarea?.value.match(/href="([^"]+)"/);
                            let imgMatch  = textarea?.value.match(/<img[^>]+src="([^"]+)"[^>]+>/);
                            let altMatch  = textarea?.value.match(/alt="([^"]*)"/);

                            let pageUrl = linkMatch ? linkMatch[1] : window.location.href;
                            let imgUrl  = imgMatch ? imgMatch[1] : "";
                            let altText = altMatch ? altMatch[1] : "";

                            // Build subject & body dynamically
                            let subject = encodeURIComponent(creativeTitle);

                            let bodyContent = "Hi,\n\n";

                            if (creativeDesc) {
                                bodyContent += creativeDesc + "\n\n";
                            }

                            bodyContent += "Take a look at this:\n" + pageUrl;

                            if (imgUrl) {
                                bodyContent += "\n\n[Image: " + altText + "]\n" + imgUrl;
                            }

                            bodyContent += "\n\nBest regards,";

                            let body = encodeURIComponent(bodyContent);

                            form.insertAdjacentHTML("beforeend", `
                                <p class="affwp-creative-email-btn" style="margin-top:10px;">
                                    <a class="button" href="mailto:?subject=${subject}&body=${body}" target="_blank">
                                        Send with Email App
                                    </a>
                                </p>
                            `);
                        }
                    }
                });
            });
        });

        observer.observe(target, { childList: true, subtree: true });
    });
    </script>
    <?php
});