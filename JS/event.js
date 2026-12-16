const eventTrack = document.querySelector("#event-slides");
const previousButton = document.querySelector("[data-carousel-previous]");
const nextButton = document.querySelector("[data-carousel-next]");

if (eventTrack && previousButton && nextButton) {
    const scrollBySlide = (direction) => {
        const slide = eventTrack.querySelector(".event-slide");
        if (!slide) {
            return;
        }

        const trackStyles = window.getComputedStyle(eventTrack);
        const gap = Number.parseFloat(trackStyles.columnGap) || 0;
        eventTrack.scrollBy({
            left: direction * (slide.getBoundingClientRect().width + gap),
            behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth",
        });
    };

    previousButton.addEventListener("click", () => scrollBySlide(-1));
    nextButton.addEventListener("click", () => scrollBySlide(1));

    let activePointerId = null;
    let pointerStartX = 0;
    let scrollStartX = 0;
    let dragged = false;
    let suppressClick = false;

    eventTrack.addEventListener("pointerdown", (event) => {
        if (event.pointerType !== "mouse" || event.button !== 0) {
            return;
        }

        activePointerId = event.pointerId;
        pointerStartX = event.clientX;
        scrollStartX = eventTrack.scrollLeft;
        dragged = false;
        eventTrack.classList.add("is-dragging");
    });

    document.addEventListener("pointermove", (event) => {
        if (event.pointerId !== activePointerId) {
            return;
        }

        const distance = event.clientX - pointerStartX;
        if (Math.abs(distance) > 4) {
            dragged = true;
        }
        if (dragged) {
            eventTrack.scrollLeft = scrollStartX - distance;
        }
    });

    const finishPointerDrag = (event) => {
        if (event.pointerId !== activePointerId) {
            return;
        }

        activePointerId = null;
        eventTrack.classList.remove("is-dragging");
        if (dragged) {
            suppressClick = true;
            window.setTimeout(() => {
                suppressClick = false;
            }, 0);
        }
    };

    document.addEventListener("pointerup", finishPointerDrag);
    document.addEventListener("pointercancel", finishPointerDrag);
    eventTrack.addEventListener("dragstart", (event) => event.preventDefault());
    eventTrack.addEventListener("click", (event) => {
        if (suppressClick) {
            event.preventDefault();
            event.stopPropagation();
            suppressClick = false;
        }
    }, true);
}
