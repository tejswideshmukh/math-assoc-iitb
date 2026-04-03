/* ============================================================
   CONCEPT 1: 3D TILT CARDS — Council 2025-26
   Handles scroll reveals, 3D interactions, and theme toggle.
   ============================================================ */

(function () {
    "use strict";

    /* ---- 1. Theme Toggle Logic ---- */
    var themeToggleBtn = document.getElementById("theme-toggle-btn");
    var body = document.body;
    
    var savedTheme = localStorage.getItem("da-theme");
    if (savedTheme) {
        body.setAttribute("data-theme", savedTheme);
        updateToggleBtnText(savedTheme);
    } else {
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

    /* ---- 2. 3D Tilt Logic ---- */
    var cards3d = document.querySelectorAll(".card-3d");
    cards3d.forEach(function(card) {
        card.addEventListener('mousemove', function(e) {
            var rect = card.getBoundingClientRect();
            var x = e.clientX - rect.left;
            var y = e.clientY - rect.top;
            var centerX = rect.width / 2;
            var centerY = rect.height / 2;
            var rotateX = ((y - centerY) / centerY) * -10;
            var rotateY = ((x - centerX) / centerX) * 10;
            
            card.style.transform = 'perspective(1000px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) scale3d(1.02, 1.02, 1.02)';
            
            var glare = card.querySelector('.da-glare');
            if(glare) {
                var isDark = body.getAttribute("data-theme") === "dark";
                var opacity = isDark ? "0.15" : "0.1";
                glare.style.background = 'radial-gradient(circle at ' + x + 'px ' + y + 'px, rgba(255,255,255,' + opacity + '), transparent 60%)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
            var glare = card.querySelector('.da-glare');
            if(glare) glare.style.background = 'none';
        });
    });

    /* ---- 3. Scroll Reveal Logic ---- */
    var cards = document.querySelectorAll(".da-reveal");
    var sectionHeaders = document.querySelectorAll(".da-section-header");

    function updateStagger() {
        var w = window.innerWidth;
        var cols = w > 992 ? 3 : w > 600 ? 2 : 1;
        for (var i = 0; i < cards.length; i++) {
            cards[i].setAttribute("data-delay", (i % cols) + 1);
        }
    }
    updateStagger();
    window.addEventListener("resize", updateStagger);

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
