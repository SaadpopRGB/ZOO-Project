const initNavigationMenu = () => {
    const menuButtons = document.querySelectorAll(".menu-toggle");

    if (menuButtons.length === 0) {
        return;
    }

    document.documentElement.classList.add("menu-ready");

    menuButtons.forEach((button) => {
        const navigation = document.getElementById(button.getAttribute("aria-controls"));
        if (!navigation) {
            return;
        }

        const closeMenu = (returnFocus = false) => {
            navigation.classList.remove("is-open");
            button.setAttribute("aria-expanded", "false");
            button.setAttribute("aria-label", "Open navigation menu");
            if (returnFocus) {
                button.focus();
            }
        };

        button.addEventListener("click", () => {
            const isOpen = button.getAttribute("aria-expanded") === "true";
            if (isOpen) {
                closeMenu();
            } else {
                navigation.classList.add("is-open");
                button.setAttribute("aria-expanded", "true");
                button.setAttribute("aria-label", "Close navigation menu");
            }
        });

        navigation.addEventListener("click", (event) => {
            if (event.target instanceof Element && event.target.closest("a")) {
                closeMenu();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && button.getAttribute("aria-expanded") === "true") {
                closeMenu(true);
            }
        });

    });
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initNavigationMenu);
} else {
    initNavigationMenu();
}

const initAccessibility = () => {
    const accessibilityButton = document.getElementById("accessibility-button");
    const accessibilityPanel = document.getElementById("accessibility-panel");
    const closeAccessibilityButton = document.getElementById("close-accessibility");
    const largeTextButton = document.getElementById("text-size-button");
    const smallTextButton = document.getElementById("small-text-button");
    const contrastButton = document.getElementById("contrast-button");

    if (
        accessibilityButton &&
        accessibilityPanel &&
        closeAccessibilityButton &&
        largeTextButton &&
        smallTextButton &&
        contrastButton
    ) {
        const setTextSize = (size) => {
            document.documentElement.classList.toggle("large-text", size === "large");
            document.documentElement.classList.toggle("small-text", size === "small");
            largeTextButton.setAttribute("aria-pressed", String(size === "large"));
            smallTextButton.setAttribute("aria-pressed", String(size === "small"));
        };

        const closePanel = () => {
            accessibilityPanel.hidden = true;
            accessibilityButton.setAttribute("aria-expanded", "false");
            accessibilityButton.focus();
        };

        accessibilityButton.addEventListener("click", () => {
            const isOpen = !accessibilityPanel.hidden;
            accessibilityPanel.hidden = isOpen;
            accessibilityButton.setAttribute("aria-expanded", String(!isOpen));

            if (!isOpen) {
                closeAccessibilityButton.focus();
            }
        });

        closeAccessibilityButton.addEventListener("click", closePanel);

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && !accessibilityPanel.hidden) {
                closePanel();
            }
        });

        largeTextButton.addEventListener("click", () => {
            const nextSize = document.documentElement.classList.contains("large-text") ? "normal" : "large";
            setTextSize(nextSize);
        });

        smallTextButton.addEventListener("click", () => {
            const nextSize = document.documentElement.classList.contains("small-text") ? "normal" : "small";
            setTextSize(nextSize);
        });

        contrastButton.addEventListener("click", () => {
            const isEnabled = document.body.classList.toggle("high-contrast");
            contrastButton.setAttribute("aria-pressed", String(isEnabled));
        });
    }
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initAccessibility);
} else {
    initAccessibility();
}

document.querySelectorAll("[data-demo-form]").forEach((form) => {
    form.addEventListener("submit", (event) => {
        event.preventDefault();
        const message = form.querySelector("[data-form-message]");
        if (message) {
            message.textContent = "This preview form is not connected to an account service yet.";
        }
    });
});