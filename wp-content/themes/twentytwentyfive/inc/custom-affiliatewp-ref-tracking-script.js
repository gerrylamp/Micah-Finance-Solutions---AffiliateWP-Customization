document.addEventListener("DOMContentLoaded", () => {
    const urlParams = new URLSearchParams(window.location.search);
    const ref = urlParams.get("ref");

    if (ref) {
        document.cookie = `affwp_ref=${ref}; path=/; domain=${window.location.hostname}`;
    }
});