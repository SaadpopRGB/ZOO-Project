const initCarousels = () => {
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    document.querySelectorAll("[data-carousel]").forEach((carousel) => {
        const viewport = carousel.querySelector("[data-carousel-viewport]");
        const track = carousel.querySelector("[data-carousel-track]");
        const pauseButton = carousel.querySelector("[data-carousel-pause]");

        if (!viewport || !track || !pauseButton) {
            return;
        }

        const cards = Array.from(track.children);
        if (cards.length === 0) {
            return;
        }

        const group = document.createElement("div");
        group.className = "carousel-group";
        cards.forEach((card) => group.append(card));
        track.append(group);

        const duplicateGroup = group.cloneNode(true);
        duplicateGroup.setAttribute("aria-hidden", "true");
        duplicateGroup.querySelectorAll("a, button, input, select, textarea, [tabindex]").forEach((element) => {
            element.setAttribute("tabindex", "-1");
        });
        track.append(duplicateGroup);

        let groupWidth = 0;
        let offset = 0;
        let targetOffset = null;
        let manuallyPaused = reducedMotion.matches;
        let hovering = false;
        let focused = false;
        let dragging = false;
        let settling = false;
        let renderedOffset = null;
        let pointerStartX = 0;
        let pointerStartOffset = 0;
        let dragMoved = false;
        let suppressClickUntil = 0;
        let resumeTimer = 0;
        let previousFrameTime = performance.now();

        const normalizeOffset = (value) => {
            if (groupWidth === 0) {
                return 0;
            }
            const remainder = ((value % groupWidth) + groupWidth) % groupWidth;
            return remainder === 0 ? -groupWidth : remainder - groupWidth;
        };

        const render = () => {
            const value = `${offset}px`;
            if (value !== renderedOffset) {
                track.style.setProperty("--carousel-offset", value);
                renderedOffset = value;
            }
        };

        const updatePauseButton = () => {
            pauseButton.textContent = manuallyPaused ? "Resume scrolling" : "Pause scrolling";
            pauseButton.setAttribute("aria-pressed", String(manuallyPaused));
        };

        const updateGroupWidth = () => {
            const firstMeasurement = groupWidth === 0;
            groupWidth = group.getBoundingClientRect().width;
            offset = firstMeasurement && groupWidth > 0 ? -groupWidth : normalizeOffset(offset);
            if (targetOffset !== null) {
                targetOffset = normalizeOffset(targetOffset);
            }
            render();
        };

        const delayResume = () => {
            window.clearTimeout(resumeTimer);
            settling = true;
            resumeTimer = window.setTimeout(() => {
                settling = false;
            }, 1800);
        };

        const moveBy = (direction) => {
            const firstCard = group.firstElementChild;
            if (!firstCard) {
                return;
            }
            const styles = window.getComputedStyle(group);
            const gap = Number.parseFloat(styles.columnGap) || 0;
            const distance = firstCard.getBoundingClientRect().width + gap;
            targetOffset = normalizeOffset(offset + distance * direction);
            delayResume();
        };

        carousel.querySelector("[data-carousel-prev]")?.addEventListener("click", () => moveBy(1));
        carousel.querySelector("[data-carousel-next]")?.addEventListener("click", () => moveBy(-1));

        pauseButton.addEventListener("click", () => {
            manuallyPaused = !manuallyPaused;
            updatePauseButton();
        });

        viewport.addEventListener("keydown", (event) => {
            if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
                event.preventDefault();
                moveBy(event.key === "ArrowLeft" ? 1 : -1);
            }
        });

        viewport.addEventListener("wheel", (event) => {
            const wheelDistance = Math.abs(event.deltaX) > Math.abs(event.deltaY)
                ? event.deltaX
                : event.deltaY;
            if (wheelDistance === 0) {
                return;
            }
            event.preventDefault();
            targetOffset = null;
            offset = normalizeOffset(offset - wheelDistance);
            render();
            delayResume();
        }, { passive: false });

        viewport.addEventListener("pointerdown", (event) => {
            if (event.button !== 0) {
                return;
            }
            dragging = true;
            dragMoved = false;
            pointerStartX = event.clientX;
            pointerStartOffset = offset;
            targetOffset = null;
            carousel.classList.add("is-dragging");
            viewport.setPointerCapture(event.pointerId);
            window.clearTimeout(resumeTimer);
            settling = false;
        });

        viewport.addEventListener("pointermove", (event) => {
            if (!dragging) {
                return;
            }
            const distance = event.clientX - pointerStartX;
            if (Math.abs(distance) > 4) {
                dragMoved = true;
                event.preventDefault();
            }
            offset = normalizeOffset(pointerStartOffset + distance);
            render();
        });

        const finishDrag = () => {
            if (!dragging) {
                return;
            }
            dragging = false;
            carousel.classList.remove("is-dragging");
            if (dragMoved) {
                suppressClickUntil = Date.now() + 350;
                delayResume();
            }
        };

        viewport.addEventListener("pointerup", finishDrag);
        viewport.addEventListener("pointercancel", finishDrag);
        viewport.addEventListener("lostpointercapture", finishDrag);
        viewport.addEventListener("click", (event) => {
            if (Date.now() < suppressClickUntil) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, true);

        carousel.addEventListener("pointerenter", () => {
            hovering = true;
            window.clearTimeout(resumeTimer);
            settling = false;
        });
        carousel.addEventListener("pointerleave", () => {
            hovering = false;
            delayResume();
        });
        carousel.addEventListener("focusin", () => {
            focused = true;
            window.clearTimeout(resumeTimer);
            settling = false;
        });
        carousel.addEventListener("focusout", (event) => {
            if (!carousel.contains(event.relatedTarget)) {
                focused = false;
                delayResume();
            }
        });

        pauseButton.setAttribute("aria-pressed", String(manuallyPaused));
        updatePauseButton();
        updateGroupWidth();
        window.addEventListener("resize", updateGroupWidth);

        const onReducedMotionChange = (event) => {
            if (event.matches) {
                manuallyPaused = true;
                updatePauseButton();
            }
        };
        if (typeof reducedMotion.addEventListener === "function") {
            reducedMotion.addEventListener("change", onReducedMotionChange);
        } else {
            reducedMotion.addListener(onReducedMotionChange);
        }

        const animate = (time) => {
            const elapsed = Math.min((time - previousFrameTime) / 1000, 0.05);
            previousFrameTime = time;

            if (targetOffset !== null && groupWidth > 0) {
                let difference = targetOffset - offset;
                if (difference > groupWidth / 2) {
                    difference -= groupWidth;
                } else if (difference < -groupWidth / 2) {
                    difference += groupWidth;
                }
                if (Math.abs(difference) < 0.5) {
                    offset = targetOffset;
                    targetOffset = null;
                } else {
                    offset += difference * Math.min(1, elapsed / 0.08);
                }
            } else if (
                !manuallyPaused &&
                !hovering &&
                !focused &&
                !dragging &&
                !settling &&
                groupWidth > 0
            ) {
                offset -= 24 * elapsed;
            }

            offset = normalizeOffset(offset);
            render();
            window.requestAnimationFrame(animate);
        };

        window.requestAnimationFrame(animate);
    });
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initCarousels);
} else {
    initCarousels();
}
