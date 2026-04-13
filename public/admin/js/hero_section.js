const state = {
    eyebrow: "TRUSTED BY 6M+ PEOPLE WORLDWIDE",
    heading: "Expert care, for every patient",
    highlight: "personalised",
    doctor: {
        name: "Dr. Sarah M., LPC",
        position: "Licensed Professional Counselor",
        expertise: "Anxiety, Depression, Trauma",
        experience: "Available now",
    },
};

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

function saveChanges() {
    state.eyebrow =
        document.getElementById("edit-eyebrow").value.trim() || state.eyebrow;
    state.heading =
        document.getElementById("edit-heading").value.trim() || state.heading;
    state.highlight = document.getElementById("edit-highlight").value.trim();
    state.doctor.name =
        document.getElementById("edit-doc-name").value.trim() ||
        state.doctor.name;
    state.doctor.position =
        document.getElementById("edit-doc-pos").value.trim() ||
        state.doctor.position;
    state.doctor.experience =
        document.getElementById("edit-doc-exp").value.trim() ||
        state.doctor.experience;
    state.doctor.expertise =
        document.getElementById("edit-doc-expertise").value.trim() ||
        state.doctor.expertise;

    const t = document.getElementById("toast");
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 2500);
}

// Expose functions to global scope for inline onclick handlers
window.openModal = openModal;
window.closeModal = closeModal;
window.handleOverlayClick = handleOverlayClick;
