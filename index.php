 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | WildWorld Zoo</title>
    <link rel="stylesheet" href="CSS/root.css">
    <link rel="stylesheet" href="CSS/navigation.css">
    <link rel="stylesheet" href="CSS/hero.css">
    <link rel="stylesheet" href="CSS/footer.css">
    <link rel="stylesheet" href="CSS/index.css">
    <link rel="stylesheet" href="CSS/carousel.css">
    <link rel="stylesheet" href="CSS/accessibility.css">
</head>

<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="header-branding">
                <img src="Images/WWZLogo.png" alt="WildWorld Zoo logo">
                <div class="brand"><span class="brand-icon" aria-hidden="true">✿</span> WildWorld Zoo</div>
            </div>
            <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-controls="main-navigation" aria-expanded="false">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
            <nav id="main-navigation" aria-label="Main navigation">
                <ul>
                    <li><a href="index.php" aria-current="page">Home</a></li>
                    <li><a href="User/event.php">Events</a></li>
                    <li><a href="User/login.php">Login</a></li>
                    <li><a href="User/register.php">Register</a></li>
                    <li><a href="User/animal.php">Animals</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <?php require __DIR__ . '/Include/accessibility.php'; ?>
    <?php
        $heroTitle = 'Explore WildWorld Zoo';
        $heroDescription = 'Discover amazing animals and help protect their future.';
        require __DIR__ . '/Include/hero.php';
    ?> 

        <section class="booking-promo" aria-label="WildWorld Zoo events">
            <img src="Images/Book-Events.png" alt="Illustration promoting WildWorld Zoo events">
            <div class="booking-promo-content">
                <h2>Upcoming Events</h2>
                <p>Join us for exciting events and activities at WildWorld Zoo.</p>
                <a href="User/event.php" class="booking-button">Book Events</a>
            </div>
        </section>


    <main class="page-container home-page">
        <section class="index-header">
            <h2>Meet our animal residents</h2>
            <p>Get to know the wildlife in our care and discover what makes every visit special.</p>
        </section>



        <section class="card-container animal-marquee" data-carousel aria-label="WildWorld Zoo animals">
            <div class="animal-marquee-controls">
                <button type="button" class="carousel-arrow" data-carousel-prev aria-label="Previous animals">&larr;</button>
                <button type="button" class="carousel-arrow" data-carousel-next aria-label="Next animals">&rarr;</button>
                <button type="button" data-carousel-pause aria-pressed="false">Pause scrolling</button>
            </div>
            <div class="animal-marquee-viewport carousel-viewport" data-carousel-viewport tabindex="0" role="region" aria-label="WildWorld Zoo animal cards">
                <div class="animal-marquee-track carousel-track" data-carousel-track>
                    <article class="card">
                        <a href="User/animal-details.php?animal=giraffe">
                            <img src="Images/Animals/GIraffe.jpg" alt="Giraffe at WildWorld Zoo">
                        </a>
                        <h2>Giraffe</h2>
                        <p>Meet the tallest land mammal and learn about its distinctive spotted coat.</p>
                        <a href="User/animal-details.php?animal=giraffe">Learn about giraffes</a>
                    </article>

                    <article class="card">
                        <a href="User/animal-details.php?animal=burmese-python">
                            <img src="Images/Animals/burmese python.jpg" alt="Burmese Python at WildWorld Zoo">
                        </a>
                        <h2>Burmese Python</h2>
                        <p>Discover one of the world's largest snake species and its impressive camouflage.</p>
                        <a href="User/animal-details.php?animal=burmese-python">Learn about Burmese pythons</a>
                    </article>

                    <article class="card">
                        <a href="User/animal-details.php?animal=tiger">
                            <img src="Images/Animals/tiger.jpg" alt="Tiger at WildWorld Zoo">
                        </a>
                        <h2>Tiger</h2>
                        <p>Find out what makes each tiger's striped coat unique.</p>
                        <a href="User/animal-details.php?animal=tiger">Learn about tigers</a>
                    </article>

                    <article class="card">
                        <a href="User/animal-details.php?animal=elephant">
                            <img src="Images/Animals/Elephant.jpg" alt="Elephant">
                        </a>
                        <h2>Elephant</h2>
                        <p>Discover how elephants use their trunks to explore and interact with the world.</p>
                        <a href="User/animal-details.php?animal=elephant">Learn about elephants</a>
                    </article>

                    <article class="card">
                        <a href="User/animal-details.php?animal=cheetah">
                            <img src="Images/Animals/Cheetah.png" alt="Cheetah">
                        </a>
                        <h2>Cheetah</h2>
                        <p>Learn about the spotted big cat built for short bursts of speed.</p>
                        <a href="User/animal-details.php?animal=cheetah">Learn about cheetahs</a>
                    </article>

                    <article class="card">
                        <a href="User/animal-details.php?animal=fox">
                            <img src="Images/Animals/Fox.jpg" alt="Fox">
                        </a>
                        <h2>Fox</h2>
                        <p>Meet a clever canid with keen senses and a bushy tail.</p>
                        <a href="User/animal-details.php?animal=fox">Learn about foxes</a>
                    </article>
                </div>
            </div>
        </section> 

        <section class="animal-parallax" data-animal-parallax aria-labelledby="animal-parallax-title">
            <div class="animal-parallax-heading">
                <h2 id="animal-parallax-title">Wildlife in motion</h2>
                <p>Meet some of the remarkable animals that call WildWorld Zoo home.</p>
            </div>
            <div class="animal-parallax-grid">
                <figure class="animal-parallax-card">
                    <img src="Images/Animals/Snow_Leopard_Instagram.png" alt="Snow leopard resting" data-parallax-speed="-0.12">
                    <figcaption>Snow leopard</figcaption>
                </figure>
                <figure class="animal-parallax-card">
                    <img src="Images/Animals/Elephant.jpg" alt="Elephant at WildWorld Zoo" data-parallax-speed="0.1">
                    <figcaption>Elephant</figcaption>
                </figure>
                <figure class="animal-parallax-card">
                    <img src="Images/Animals/Cheetah.png" alt="Cheetah at WildWorld Zoo" data-parallax-speed="-0.08">
                    <figcaption>Cheetah</figcaption>
                </figure>
                <figure class="animal-parallax-card">
                    <img src="Images/Animals/GIraffe.jpg" alt="Giraffe at WildWorld Zoo" data-parallax-speed="0.14">
                    <figcaption>Giraffe</figcaption>
                </figure>
            </div>
        </section>
        
        <section class="event-promo" data-carousel aria-labelledby="event-promo-title">
            <div class="event-promo-heading">
                <div>
                    <h2 id="event-promo-title">One zoo. Endless adventures.</h2>
                    <p>Take a look at just some of the things that add up to a great day out.</p>
                </div>
                <div class="event-promo-controls">
                    <button type="button" class="carousel-arrow" data-carousel-prev aria-label="Previous experiences">&larr;</button>
                    <button type="button" class="carousel-arrow" data-carousel-next aria-label="Next experiences">&rarr;</button>
                    <button type="button" data-carousel-pause aria-pressed="false">Pause scrolling</button>
                </div>
            </div>
            <div class="event-promo-viewport carousel-viewport" data-carousel-viewport tabindex="0" role="region" aria-label="WildWorld Zoo experiences">
                <div class="event-promo-track carousel-track" data-carousel-track>
                    <article class="event-promo-card">
                        <a href="User/event.php#play-area-details">
                            <img src="Images/PlayArea%231.png" alt="Children's play area at WildWorld Zoo">
                            <span class="event-promo-card-copy">
                                <strong>Play areas</strong>
                                <span>Let younger visitors run wild in our play areas.</span>
                            </span>
                        </a>
                    </article>
                    <article class="event-promo-card">
                        <a href="User/event.php#hiking-details">
                            <img src="Images/HikingT%231.png" alt="A walking trail through the zoo">
                            <span class="event-promo-card-copy">
                                <strong>Explore the trails</strong>
                                <span>Take a relaxing walk and enjoy the surroundings.</span>
                            </span>
                        </a>
                    </article>
                    <article class="event-promo-card">
                        <a href="User/event.php#canteen-details">
                            <img src="Images/outcanteen%231.png" alt="Outdoor canteen at WildWorld Zoo">
                            <span class="event-promo-card-copy">
                                <strong>Take a break</strong>
                                <span>Pause for a bite at our outdoor canteen.</span>
                            </span>
                        </a>
                    </article>
                    <article class="event-promo-card">
                        <a href="User/event.php#cabin-details">
                            <img src="Images/Cabin%231.png" alt="Cabin accommodation at WildWorld Zoo">
                            <span class="event-promo-card-copy">
                                <strong>Stay a little longer</strong>
                                <span>Make your visit an adventure with a cabin stay.</span>
                            </span>
                        </a>
                    </article>
                </div>
            </div>
            <a class="event-promo-cta" href="User/event.php">Explore all experiences</a>
        </section>

        <section class="mission-note" aria-labelledby="mission-title">
            <div>
                <h2 id="mission-title">Our mission: protect wildlife</h2>
                <p>Discover amazing animals, learn about conservation and plan your next visit.</p>
            </div>
            <p class="highlight">
                Today is <?= htmlspecialchars(date('l, j F Y'), ENT_QUOTES, 'UTF-8') ?> · Animals, Adventure, Always!
            </p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 WildWorld Zoo | <a href="User/privacy.php">Privacy Notice</a></p>
    </footer>
    
    <script src="JS/index.js" defer></script>
    <script src="JS/carousel.js" defer></script>

</body>
</html>