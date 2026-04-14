function openModal() {
    document.getElementById("overlay").classList.add("open");
    document.body.style.overflow = "hidden";
}

function closeModal() {
    document.getElementById("overlay").classList.remove("open");
    document.body.style.overflow = "";
}

function handleOverlayClick(e) {
    if (e.target === document.getElementById("overlay")) closeModal();
}

// Expose functions to global scope for inline onclick handlers
window.openModal = openModal;
window.closeModal = closeModal;
window.handleOverlayClick = handleOverlayClick;
