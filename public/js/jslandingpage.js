// ===== REGISTER BUTTON CLICK =====
document.getElementById("registerBtn").addEventListener("click", function (e) {
    e.preventDefault();
    alert("Selamat datang! Halaman pendaftaran akan segera tersedia.");
});

// ===== PARALLAX EFFECT ON MOUSE MOVE =====
document.addEventListener("mousemove", function (e) {
    var duck = document.querySelector(".duck-mascot");
    var moveX = (e.clientX / window.innerWidth - 0.5) * 10;
    var moveY = (e.clientY / window.innerHeight - 0.5) * 5;
    duck.style.transform = "translate(" + moveX + "px, " + moveY + "px)";
});

// ===== FADE-IN ON SCROLL =====
function fadeInOnLoad() {
    var elements = document.querySelectorAll(
        ".hero-title, .books-container, .hero-subtitle, .cta-button"
    );
    elements.forEach(function (el, index) {
        el.style.opacity = "0";
        el.style.transform = "translateY(20px)";
        el.style.transition = "opacity 0.6s ease, transform 0.6s ease";
        setTimeout(function () {
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        }, 200 * (index + 1));
    });
}

window.addEventListener("load", fadeInOnLoad);
