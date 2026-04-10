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

function getInitials(name) {
    return name
        .split(" ")
        .filter(Boolean)
        .map((w) => w[0])
        .slice(0, 2)
        .join("")
        .toUpperCase();
}

function renderDoctor() {
    const d = state.doctor;

    // Update avatar initials
    document.getElementById("v-avatar").textContent = getInitials(d.name);

    // Update individual fields
    document.getElementById("v-name").textContent = d.name;
    document.getElementById("v-position").textContent = d.position;
    document.getElementById("v-avail").textContent = d.experience;

    // Update tags from expertise (comma-separated)
    const tagsContainer = document.getElementById("v-tags");
    tagsContainer.innerHTML = d.expertise
        .split(",")
        .map((tag) => `<span class="tag">${tag.trim()}</span>`)
        .join("");
}

function renderHeading() {
    const h = state.heading;
    const hl = state.highlight.trim();
    let display = h;
    if (hl && h.includes(hl)) {
        display = h.replace(hl, `<span class="highlight-tag">${hl}</span>`);
    }
    document.getElementById("view-heading").innerHTML = display;
}

function renderEyebrow() {
    document.getElementById("view-eyebrow").textContent = state.eyebrow;
}

function openModal() {
    document.getElementById("edit-eyebrow").value = state.eyebrow;
    document.getElementById("edit-heading").value = state.heading;
    document.getElementById("edit-highlight").value = state.highlight;
    document.getElementById("edit-doc-name").value = state.doctor.name;
    document.getElementById("edit-doc-pos").value = state.doctor.position;
    document.getElementById("edit-doc-exp").value = state.doctor.experience;
    document.getElementById("edit-doc-expertise").value =
        state.doctor.expertise;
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

    renderEyebrow();
    renderHeading();
    renderDoctor();
    closeModal();

    const t = document.getElementById("toast");
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 2500);
}

// Expose functions to global scope for inline onclick handlers
window.openModal = openModal;
window.closeModal = closeModal;
window.handleOverlayClick = handleOverlayClick;
window.saveChanges = saveChanges;

// Initial render
renderEyebrow();
renderHeading();
renderDoctor();
