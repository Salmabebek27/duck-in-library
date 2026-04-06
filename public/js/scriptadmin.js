document.addEventListener("DOMContentLoaded", () => {
    // ======================
    // USER MENU
    // ======================
    const userMenuButton = document.getElementById("userMenuButton");
    const userMenu = document.getElementById("userMenu");

    if (userMenuButton && userMenu) {
        userMenuButton.addEventListener("click", () => {
            const isExpanded =
                userMenuButton.getAttribute("aria-expanded") === "true";

            userMenu.classList.toggle("hidden", isExpanded);
            userMenuButton.setAttribute("aria-expanded", !isExpanded);
        });

        document.addEventListener("click", (event) => {
            if (
                !userMenuButton.contains(event.target) &&
                !userMenu.contains(event.target)
            ) {
                userMenu.classList.add("hidden");
                userMenuButton.setAttribute("aria-expanded", "false");
            }
        });
    }

    // ======================
    // TOGGLE PASSWORD FORM
    // ======================
    const toggleFormBtn = document.getElementById("toggleFormBtn");
    const formWrapper = document.getElementById("passwordFormWrapper");

    if (toggleFormBtn && formWrapper) {
        toggleFormBtn.addEventListener("click", () => {
            formWrapper.style.display =
                formWrapper.style.display === "none" ? "block" : "none";
        });
    }

    // ======================
    // CHANGE PASSWORD CONFIRM
    // ======================
    const changePasswordForm = document.getElementById("changePasswordForm");

    if (changePasswordForm) {
        changePasswordForm.addEventListener("submit", (event) => {
            if (!confirm("Yakin mau mengganti password?")) {
                event.preventDefault();
            }
        });
    }

    // ======================
    // SIDEBAR TOGGLE
    // ======================
    const toggleBtn = document.getElementById("toggleBtn");
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("content");

    if (toggleBtn && sidebar && content) {
        toggleBtn.addEventListener("click", () => {
            if (sidebar.classList.contains("w-64")) {
                sidebar.classList.replace("w-64", "w-16");
                sidebar.classList.add("overflow-hidden");

                sidebar.querySelectorAll("a").forEach((link) => {
                    link.classList.add("hidden");
                });

                content.classList.replace("flex-1", "flex-grow");
            } else {
                sidebar.classList.replace("w-16", "w-64");
                sidebar.classList.remove("overflow-hidden");

                sidebar.querySelectorAll("a").forEach((link) => {
                    link.classList.remove("hidden");
                });

                content.classList.replace("flex-grow", "flex-1");
            }
        });
    }

    // ======================
    // MENU NAVIGATION (DESKTOP)
    // ======================
    const menuMap = {
        profile: document.getElementById("section-profile"),
        registrant: document.getElementById("section-registrant"),
        feedback: document.getElementById("section-feedback"),
        students: document.getElementById("section-students"),
    };

    function showSection(section) {
        Object.values(menuMap).forEach((sec) => {
            if (sec) sec.classList.add("hidden");
        });
        if (section) section.classList.remove("hidden");
    }

    Object.keys(menuMap).forEach((key) => {
        const btn = document.getElementById(`menu-${key}`);
        if (btn && menuMap[key]) {
            btn.addEventListener("click", () => showSection(menuMap[key]));
        }
    });

    // default
if (menuMap.registrant && window.location.pathname.includes("dashboard")) {
    showSection(menuMap.registrant);
}
    // ======================
    // MOBILE NAVIGATION
    // ======================
    const mobileNavItems = document.querySelectorAll(".mobile-nav-item");

    if (mobileNavItems.length) {
        mobileNavItems.forEach((item) => {
            item.addEventListener("click", () => {
                mobileNavItems.forEach((nav) => nav.classList.remove("active"));
                item.classList.add("active");

                const sectionName = item.getAttribute("data-section");
                if (menuMap[sectionName]) showSection(menuMap[sectionName]);
            });
        });
    }

    // ======================
    // MOBILE USER MENU
    // ======================
    const mobileUserMenuButton = document.getElementById(
        "mobileUserMenuButton"
    );
    const mobileUserMenu = document.getElementById("mobileUserMenu");

    if (mobileUserMenuButton && mobileUserMenu) {
        mobileUserMenuButton.addEventListener("click", (e) => {
            e.stopPropagation();

            const isExpanded =
                mobileUserMenuButton.getAttribute("aria-expanded") === "true";

            mobileUserMenuButton.setAttribute("aria-expanded", !isExpanded);
            mobileUserMenu.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            if (
                !mobileUserMenuButton.contains(e.target) &&
                !mobileUserMenu.contains(e.target)
            ) {
                mobileUserMenu.classList.add("hidden");
                mobileUserMenuButton.setAttribute("aria-expanded", "false");
            }
        });
    }

    // ======================
    // FILTER BUTTONS
    // ======================
    const filterButtons = document.querySelectorAll("ul > li > button");
    const registrantRows = document.querySelectorAll(".registrant-row");

    if (filterButtons.length && registrantRows.length) {
        filterButtons.forEach((button) => {
            button.addEventListener("click", () => {
                filterButtons.forEach((btn) => {
                    btn.classList.remove(
                        "bg-[#ffe89e]",
                        "text-[#fca311]",
                        "font-semibold"
                    );
                    btn.classList.add("bg-white", "text-black");
                });

                button.classList.remove("bg-white", "text-black");
                button.classList.add(
                    "bg-[#ffe89e]",
                    "text-[#fca311]",
                    "font-semibold"
                );

                const status = button.getAttribute("data-status");

                registrantRows.forEach((row) => {
                    row.style.display =
                        status === "all" || row.dataset.status === status
                            ? "flex"
                            : "none";
                });
            });
        });
    }

    // ======================
    // SEARCH (REGISTRANT)
    // ======================
    const searchRegistrant = document.getElementById("search-registrant");

    if (searchRegistrant && registrantRows.length) {
        searchRegistrant.addEventListener("input", () => {
            const query = searchRegistrant.value.toLowerCase();

            registrantRows.forEach((row) => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? "flex" : "none";
            });
        });
    }

    // ======================
    // SEARCH (STUDENTS)
    // ======================
    const searchStudents = document.getElementById("search-students");

    if (searchStudents) {
        searchStudents.addEventListener("input", () => {
            const query = searchStudents.value.toLowerCase();
            const rows = document.querySelectorAll(
                "#section-students .registrant-row"
            );

            rows.forEach((row) => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? "flex" : "none";
            });
        });
    }
});

// ======================
// GLOBAL FUNCTIONS
// ======================
function confirmDelete(username) {
    return confirm(`Yakin mau menghapus admin: ${username}?`);
}

function confirmLogout() {
    if (confirm("Apakah kamu yakin ingin keluar?")) {
        document.getElementById("logout-form").submit();
    }
}
