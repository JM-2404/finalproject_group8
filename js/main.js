
/* =========================================
   ACCESSABLE - MAIN JAVASCRIPT
   Loaded on every page by includes/footer.php.
   1. Mobile menu (hamburger) open/close
   2. Home page search form check (must type something)
   3. Smooth scrolling for links like #how-it-works
========================================= */

// DOMContentLoaded = wait until the HTML has loaded before looking for elements.

document.addEventListener("DOMContentLoaded", function () {

    // MOBILE NAVIGATION

    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {

        menuToggle.addEventListener("click", function () {

            // toggle() adds the "open" class if missing, removes it if present (CSS shows/hides the menu).
            const isOpen = navLinks.classList.toggle("open");

            menuToggle.setAttribute("aria-expanded", isOpen);

            menuToggle.setAttribute(
                "aria-label",
                isOpen ? "Close navigation menu" : "Open navigation menu"
            );

        });

        // Close navigation after selecting a link

        const navigationItems = navLinks.querySelectorAll("a");

        navigationItems.forEach(function (link) {

            link.addEventListener("click", function () {

                navLinks.classList.remove("open");

                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.setAttribute("aria-label", "Open navigation menu");

            });

        });

        // Close navigation when clicking outside it

        document.addEventListener("click", function (event) {

            const clickedInsideMenu = navLinks.contains(event.target);
            const clickedToggle = menuToggle.contains(event.target);

            if (!clickedInsideMenu && !clickedToggle) {

                navLinks.classList.remove("open");

                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.setAttribute("aria-label", "Open navigation menu");

            }

        });

    }


    // SEARCH FORM VALIDATION

    const searchForm = document.querySelector(".venue-search");

    if (searchForm) {

        searchForm.addEventListener("submit", function (event) {

            const venueInput = document.getElementById("venue-search");
            const locationInput = document.getElementById("venue-location");

            const venueValue = venueInput ? venueInput.value.trim() : "";
            const locationValue = locationInput ? locationInput.value.trim() : "";

            // CLIENT-SIDE VALIDATION: both boxes empty -> stop the form being sent.
            if (!venueValue && !locationValue) {

                event.preventDefault();

                alert("Please enter a venue name or location to search.");

                if (venueInput) {
                    venueInput.focus();
                }

            }

        });

    }


    // SMOOTH SCROLLING

    const scrollLinks = document.querySelectorAll('a[href^="#"]');

    scrollLinks.forEach(function (link) {

        link.addEventListener("click", function (event) {

            const targetId = link.getAttribute("href");

            if (targetId && targetId.length > 1) {

                const targetElement = document.querySelector(targetId);

                if (targetElement) {

                    event.preventDefault();

                    targetElement.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });

                }

            }

        });

    });

});
