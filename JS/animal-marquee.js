const animalMarquee = document.querySelector("[data-animal-track]");
const animalViewport = document.querySelector("[data-animal-viewport]");
const animalPauseButton = document.querySelector("[data-animal-pause]");
const animalReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

if (animalMarquee && animalViewport && animalPauseButton) {
    const cards = Array.from(animalMarquee.querySelectorAll(".card"));

    if (cards.length > 0) {
        const group = document.createElement("div");
        group.className = "animal-marquee-track-group";
        animalMarquee.append(group);
        cards.forEach((card) => group.append(card));

        const duplicateGroup = group.cloneNode(true);
        duplicateGroup.setAttribute("aria-hidden", "true");
        duplicateGroup.querySelectorAll("a").forEach((link) => {
            link.setAttribute("tabindex", "-1");
        });
        animalMarquee.append(duplicateGroup);

        const groups = [group, duplicateGroup];
        let paused = animalReducedMotion.matches;

        const updatePauseButton = () => {
            animalMarquee.closest(".animal-marquee").classList.toggle("is-paused", paused);
            animalPauseButton.textContent = paused ? "Resume scrolling" : "Pause scrolling";
            animalPauseButton.setAttribute("aria-pressed", String(paused));
        };

        const updateLayout = () => {
            const viewportWidth = animalViewport.clientWidth;
            const visibleCards = viewportWidth <= 600 ? 1 : viewportWidth <= 1023 ? 2 : 3;
            const groupStyles = window.getComputedStyle(group);
            const gap = Number.parseFloat(groupStyles.columnGap) || 0;
            const cardWidth = Math.max(0, (viewportWidth - gap * (visibleCards - 1)) / visibleCards);

            groups.forEach((cardGroup) => {
                cardGroup.querySelectorAll(".card").forEach((card) => {
                    card.style.flexBasis = `${cardWidth}px`;
                });
            });

            const duration = Math.max(1, group.getBoundingClientRect().width / 24);
            animalMarquee.style.setProperty("--animal-marquee-duration", `${duration}s`);
        };

        animalPauseButton.addEventListener("click", () => {
            paused = !paused;
            updatePauseButton();
        });

        animalReducedMotion.addEventListener("change", (event) => {
            paused = event.matches;
            updatePauseButton();
        });

        window.addEventListener("resize", updateLayout);
        updateLayout();
        updatePauseButton();
    }
}
