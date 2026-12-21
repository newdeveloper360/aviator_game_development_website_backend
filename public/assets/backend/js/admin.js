document.addEventListener("DOMContentLoaded", function () {
    var sidebar = document.getElementById("adminSidebar");
    var overlay = document.getElementById("sidebarOverlay");
    var toggle = document.getElementById("sidebarToggle");

    if (!sidebar || !overlay || !toggle) {
        return;
    }

    function closeSidebar() {
        sidebar.classList.remove("is-open");
        overlay.classList.remove("is-open");
    }

    toggle.addEventListener("click", function () {
        sidebar.classList.toggle("is-open");
        overlay.classList.toggle("is-open");
    });

    overlay.addEventListener("click", closeSidebar);
});

window.toastSuccess = function (message) {
    Toastify({
        text: message,
        duration: 3500,
        gravity: "top",
        position: "right",
        stopOnFocus: true,
        style: { background: "#11AC5A" },
    }).showToast();
};

window.toastError = function (message) {
    Toastify({
        text: message,
        duration: 4000,
        gravity: "top",
        position: "right",
        stopOnFocus: true,
        style: { background: "#f21000" },
    }).showToast();
};
