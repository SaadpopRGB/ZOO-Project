<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>
    <link rel="stylesheet" href="../CSS/root.css">
    <link rel="stylesheet" href="../CSS/navigation.css">
    <link rel="stylesheet" href="../CSS/hero.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/accessibility.css">
    <link rel="stylesheet" href="../CSS/event.css">
</head>
<body>
    <?php require __DIR__ . '/../Include/accessibility.php'; ?>
    <header class="site-header">
        <div class="header-inner">
            <div class="header-branding">
                <img src="../Images/WWZLogo.png" alt="WildWorld Zoo logo">
                <div class="brand"><span class="brand-icon" aria-hidden="true">✿</span> WildWorld Zoo</div>
            </div>
            <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-controls="main-navigation" aria-expanded="false">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
            <nav id="main-navigation" aria-label="Main navigation">
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="event.php" aria-current="page">Events</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                    <li><a href="animal.php">Animals</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <?php
        $heroTitle = 'Events at WildWorld Zoo';
        $heroDescription = 'Make your next visit unforgettable with wildlife experiences for the whole family.';
        require __DIR__ . '/../Include/hero.php';
    ?>

    <main class="page-container events-page">
        <section class="events-carousel" aria-labelledby="events-carousel-title">
            <div class="events-video-container" aria-label="Zoo video">
                <p>Video embed goes here</p>
            </div>

            <div class="events-section-heading">
                <div>
                    <p class="events-eyebrow">Make a day of it</p>
                    <h2 id="events-carousel-title">Explore experiences</h2>
                    <p>Select an image to find out more about each experience.</p>
                </div>
                <div class="carousel-controls" aria-label="Carousel controls">
                    <button type="button" class="carousel-button" data-carousel-previous aria-label="Show previous experiences" aria-controls="event-slides">&larr;</button>
                    <button type="button" class="carousel-button" data-carousel-next aria-label="Show next experiences" aria-controls="event-slides">&rarr;</button>
                </div>
            </div>

            <div class="event-carousel-track" id="event-slides" tabindex="0" aria-label="Zoo experiences">
                <article class="event-slide">
                    <a class="event-image-link" href="#play-area-details" aria-label="Learn about the play area">
                        <img src="../Images/PlayArea%231.png" alt="WildWorld Zoo play area">
                        <span class="event-image-label">Discover the play area</span>
                    </a>
                    <h3>Play area</h3>
                </article>
                <article class="event-slide">
                    <a class="event-image-link" href="#hiking-details" aria-label="Learn about the hiking trails">
                        <img src="../Images/HikingT%231.png" alt="Hiking trail at WildWorld Zoo">
                        <span class="event-image-label">Discover the trails</span>
                    </a>
                    <h3>Hiking trails</h3>
                </article>
                <article class="event-slide">
                    <a class="event-image-link" href="#canteen-details" aria-label="Learn about the outdoor canteen">
                        <img src="../Images/outcanteen%231.png" alt="Outdoor canteen at WildWorld Zoo">
                        <span class="event-image-label">Discover the canteen</span>
                    </a>
                    <h3>Outdoor canteen</h3>
                </article>
                <article class="event-slide">
                    <a class="event-image-link" href="#cabin-details" aria-label="Learn about the cabins">
                        <img src="../Images/Cabin%231.png" alt="Cabin accommodation at WildWorld Zoo">
                        <span class="event-image-label">Discover the cabins</span>
                    </a>
                    <h3>Cabin stays</h3>
                </article>
            </div>
        </section>

        <section class="event-details" aria-labelledby="event-details-title">
            <h2 id="event-details-title">Find your experience</h2>
            <article class="event-detail" id="play-area-details">
                <h3>Play area</h3>
                <p>Take a break during your visit and let younger guests enjoy the zoo's play area.</p>
                <a href="#events-carousel-title">Back to experiences</a>
            </article>
            <article class="event-detail" id="hiking-details">
                <h3>Hiking trails</h3>
                <p>Enjoy a walk along the hiking trails and take in the surroundings at your own pace.</p>
                <a href="#events-carousel-title">Back to experiences</a>
            </article>
            <article class="event-detail" id="canteen-details">
                <h3>Outdoor canteen</h3>
                <p>Pause for a break at the outdoor canteen during your day at WildWorld Zoo.</p>
                <a href="#events-carousel-title">Back to experiences</a>
            </article>
            <article class="event-detail" id="cabin-details">
                <h3>Cabin stays</h3>
                <p>Make your visit a longer escape with a stay in the zoo's cabins.</p>
                <a href="#events-carousel-title">Back to experiences</a>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 WildWorld Zoo | <a href="privacy.php">Privacy Notice</a></p>
    </footer>

    <script src="../JS/index.js" defer></script>
    <script src="../JS/event.js" defer></script>
</body>
</html>