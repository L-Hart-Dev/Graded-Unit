function toggleNav() {
    const nav = document.getElementById("myNav");
    if (nav) {
        nav.classList.toggle("is-open");
        const isOpen = nav.classList.contains("is-open");
        nav.setAttribute("aria-hidden", isOpen ? "false" : "true");
    }
}

function closeNav() {
    const nav = document.getElementById("myNav");
    if (nav) {
        nav.classList.remove("is-open");
        nav.setAttribute("aria-hidden", "true");
    }
}
