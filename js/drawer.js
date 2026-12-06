/**
 * SLIDE-OUT MAIN MENU (logged-in users)
 * ☰ opens it from the left. Esc, the × button or a click outside closes it.
 * While it is open, Tab stays inside the menu; on close, focus returns to ☰.
 * Loaded by includes/navigation.php only when the user is logged in.
 */
// The whole file is wrapped in a function that runs immediately (an "IIFE"),
// so its variables don't clash with other scripts.
(function () {
    // Grab the HTML elements by their id (they are in includes/navigation.php).
    var toggle   = document.getElementById("drawerToggle");
    var drawer   = document.getElementById("siteDrawer");
    var backdrop = document.getElementById("drawerBackdrop");
    var closeBtn = document.getElementById("drawerClose");
    if (!toggle || !drawer || !backdrop) {
        return;
    }

    var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // All visible links/buttons inside the menu, used for keyboard focus.
    function focusable() {
        return Array.prototype.filter.call(
            drawer.querySelectorAll("a[href], button:not([disabled])"),
            function (el) { return el.offsetParent !== null; }
        );
    }

    // OPEN: show the menu, update aria attributes for screen readers, move focus inside.
    function open() {
        drawer.hidden = false;
        backdrop.hidden = false;
        // Next frame, so the slide-in transition runs
        requestAnimationFrame(function () {
            drawer.classList.add("open");
            backdrop.classList.add("open");
        });
        toggle.setAttribute("aria-expanded", "true");
        toggle.setAttribute("aria-label", "Close main menu");
        document.body.classList.add("drawer-is-open");
        var items = focusable();
        var current = drawer.querySelector('[aria-current="page"]');
        (current || items[1] || items[0]).focus();
        document.addEventListener("keydown", onKey);
    }

    // CLOSE: hide the menu (after the slide-out animation) and return focus to ☰.
    function close() {
        drawer.classList.remove("open");
        backdrop.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Open main menu");
        document.body.classList.remove("drawer-is-open");
        document.removeEventListener("keydown", onKey);
        setTimeout(function () {
            drawer.hidden = true;
            backdrop.hidden = true;
        }, reduceMotion ? 0 : 250);
        toggle.focus();
    }

    // Keyboard support: Esc closes; Tab/Shift+Tab loop inside the menu ("focus trap").
    function onKey(event) {
        if (event.key === "Escape") {
            event.preventDefault();
            close();
            return;
        }
        if (event.key === "Tab") {
            var items = focusable();
            if (!items.length) {
                return;
            }
            var first = items[0];
            var last = items[items.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    }

    // EVENT LISTENERS: run open()/close() when the buttons or backdrop are clicked.
    toggle.addEventListener("click", function () {
        if (toggle.getAttribute("aria-expanded") === "true") {
            close();
        } else {
            open();
        }
    });
    closeBtn.addEventListener("click", close);
    backdrop.addEventListener("click", close);
})();
