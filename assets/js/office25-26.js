/* ============================================================
   INTERACTIVE ROSTER — Council 2025-26
   Handles scroll reveals, accordion interactions, and theme toggle.
   ============================================================ */

(function () {
    "use strict";

    /* ---- 1. Theme Toggle Logic ---- */
    var themeToggleBtn = document.getElementById("theme-toggle-btn");
    var body = document.body;
    
    // Check for saved theme preference
    var savedTheme = localStorage.getItem("da-theme");
    if (savedTheme) {
        body.setAttribute("data-theme", savedTheme);
        updateToggleBtnText(savedTheme);
    } else {
        // Default to light
        body.setAttribute("data-theme", "light");
        updateToggleBtnText("light");
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener("click", function() {
            var currentTheme = body.getAttribute("data-theme");
            var newTheme = currentTheme === "dark" ? "light" : "dark";
            
            body.setAttribute("data-theme", newTheme);
            localStorage.setItem("da-theme", newTheme);
            updateToggleBtnText(newTheme);
        });
    }

    function updateToggleBtnText(theme) {
        if (!themeToggleBtn) return;
        var icon = themeToggleBtn.querySelector("i");
        var span = themeToggleBtn.querySelector("span");
        if (theme === "dark") {
            icon.className = "fa fa-sun-o";
            span.textContent = "Light Mode";
        } else {
            icon.className = "fa fa-moon-o";
            span.textContent = "Dark Mode";
        }
    }

    /* ---- 2. Accordion Interaction ---- */
    var rosterRows = document.querySelectorAll(".roster-row");
    
    rosterRows.forEach(function(row) {
        var header = row.querySelector(".roster-header");
        if (header) {
            header.addEventListener("click", function() {
                // Check if currently active
                var isActive = row.classList.contains("active");
                
                // Optional: Close all other rows (Accordion style)
                // rosterRows.forEach(function(r) { r.classList.remove("active"); });
                
                // Toggle current row
                if (isActive) {
                    row.classList.remove("active");
                } else {
                    row.classList.add("active");
                }
            });
        }
    });

    /* ---- 3. Scroll Reveal Logic ---- */
    var cards = document.querySelectorAll(".da-reveal");
    var sectionHeaders = document.querySelectorAll(".da-section-header");

    /* Assign stagger delays to rows: 1-4 cycle */
    function updateStagger() {
        for (var i = 0; i < cards.length; i++) {
            cards[i].setAttribute("data-delay", (i % 4) + 1);
        }
    }
    updateStagger();

    if (!("IntersectionObserver" in window)) {
        for (var j = 0; j < cards.length; j++) cards[j].classList.add("da-visible");
        for (var k = 0; k < sectionHeaders.length; k++) sectionHeaders[k].classList.add("da-visible");
        return;
    }

    var cardObserver = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("da-visible");
                    cardObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: "0px 0px -20px 0px" }
    );

    cards.forEach(function (card) { cardObserver.observe(card); });

    var sectionObserver = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("da-visible");
                    sectionObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.3, rootMargin: "0px 0px -20px 0px" }
    );

    sectionHeaders.forEach(function (header) { sectionObserver.observe(header); });
})();
