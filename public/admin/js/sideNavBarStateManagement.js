document.addEventListener("DOMContentLoaded", function () {
    const cmsMenu = document.getElementById("cmsMenu");

    // Restore state
    if (localStorage.getItem("cmsMenuOpen") === "true") {
        cmsMenu.classList.add("show");
    }

    if (localStorage.getItem("cmsMenuOpen") === "false") {
        cmsMenu.classList.remove("show");
    }

    // Listen for Bootstrap events
    cmsMenu.addEventListener("shown.bs.collapse", function () {
        localStorage.setItem("cmsMenuOpen", "true");
    });

    cmsMenu.addEventListener("hidden.bs.collapse", function () {
        localStorage.setItem("cmsMenuOpen", "false");
    });
});
