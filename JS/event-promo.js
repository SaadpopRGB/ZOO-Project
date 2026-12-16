const promo = document.querySelector(".event-promo");
const promoTrack = document.querySelector("[data-promo-track]");
const pauseButton = document.querySelector("[data-promo-pause]");
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

if (promo && promoTrack && pauseButton) {
    const cards = Array.from(promoTrack.querySelectorAll(".event-promo-card"));

    if (cards.length > 0) {
        const group = document.createElement("div");
        group.className = "event-promo-track-group";
        promoTrack.append(group);
        cards.forEach((card) => group.append(card));

        const duplicateGroup = group.cloneNode(true);
        duplicateGroup.setAttribute("aria-hidden", "true");
        duplicateGroup.querySelectorAll("a").forEach((link) => {
            link.setAttribute("tabindex", "-1");
        });
        promoTrack.append(duplicateGroup);

        let paused = reducedMotion.matches;

        const updatePauseButton = () => {
            promo.classList.toggle("is-paused", paused);
            pauseButton.textContent = paused ? "Resume scrolling" : "Pause scrolling";
            pauseButton.setAttribute("aria-pressed", String(paused));
        };

        const updateSpeed = () => {
            const pixelsPerSecond = 24;
            const duration = Math.max(1, group.getBoundingClientRect().width / pixelsPerSecond);
            promoTrack.style.setProperty("--promo-duration", `${duration}s`);
        };

        pauseButton.addEventListener("click", () => {
            paused = !paused;
            updatePauseButton();
        });

        reducedMotion.addEventListener("change", (event) => {
            paused = event.matches;
            updatePauseButton();
        });

        window.addEventListener("resize", updateSpeed);
        updateSpeed();
        updatePauseButton();
    }
}
