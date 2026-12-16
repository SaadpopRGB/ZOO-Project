 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animals | WildWorld Zoo</title>
    <link rel="stylesheet" href="../CSS/root.css">
    <link rel="stylesheet" href="../CSS/navigation.css">
    <link rel="stylesheet" href="../CSS/hero.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/index.css">
    <link rel="stylesheet" href="../CSS/animal.css">
    <link rel="stylesheet" href="../CSS/accessibility.css">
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
                    <li><a href="event.php">Events</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                    <li><a href="animal.php" aria-current="page">Animals</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <?php
        $heroTitle = 'Meet the Animals';
        $heroDescription = 'Get to know the incredible animals in our care and the habitats they call home.';
        require __DIR__ . '/../Include/hero.php';
    ?>

    
    <main class="page-container animal-list-page">
        <section class="index-header">
            <h2>Meet the Animals</h2>
            <p>Choose an animal to learn more about its species.</p>
        </section>

        <section class="card-container">
            <article class="card">
                <a href="animal-details.php?animal=giraffe">
                    <img src="../Images/Animals/GIraffe.jpg" alt="Giraffe at WildWorld Zoo">
                </a>
                <h2>Giraffe</h2>
                <p>Meet the tallest land mammal and learn about its distinctive spotted coat.</p>
                <a href="animal-details.php?animal=giraffe">Learn about giraffes</a>
            </article>

            <article class="card">
                <a href="animal-details.php?animal=burmese-python">
                    <img src="../Images/Animals/burmese python.jpg" alt="Burmese Python at WildWorld Zoo">
                </a>
                <h2>Burmese Python</h2>
                <p>Discover one of the world's largest snake species and its impressive camouflage.</p>
                <a href="animal-details.php?animal=burmese-python">Learn about Burmese pythons</a>
            </article>

            <article class="card">
                <a href="animal-details.php?animal=tiger">
                    <img src="../Images/Animals/tiger.jpg" alt="Tiger at WildWorld Zoo">
                </a>
                <h2>Tiger</h2>
                <p>Find out what makes each tiger's striped coat unique.</p>
                <a href="animal-details.php?animal=tiger">Learn about tigers</a>
            </article>

            <article class="card">
                <a href="animal-details.php?animal=elephant">
                    <img src="../Images/Animals/Elephant.jpg" alt="Elephant">
                </a>
                <h2>Elephant</h2>
                <p>Discover how elephants use their trunks to explore and interact with the world.</p>
                <a href="animal-details.php?animal=elephant">Learn about elephants</a>
            </article>

            <article class="card">
                <a href="animal-details.php?animal=cheetah">
                    <img src="../Images/Animals/Cheetah.png" alt="Cheetah">
                </a>
                <h2>Cheetah</h2>
                <p>Learn about the spotted big cat built for short bursts of speed.</p>
                <a href="animal-details.php?animal=cheetah">Learn about cheetahs</a>
            </article>

            <article class="card">
                <a href="animal-details.php?animal=fox">
                    <img src="../Images/Animals/Fox.jpg" alt="Fox">
                </a>
                <h2>Fox</h2>
                <p>Meet a clever canid with keen senses and a bushy tail.</p>
                <a href="animal-details.php?animal=fox">Learn about foxes</a>
            </article>

            <article class="card">
                <a href="animal-details.php?animal=hyena">
                    <img src="../Images/Animals/hyena.jpg" alt="Hyena">
                </a>
                <h2>Hyenas</h2>
                <p>Find out how hyenas live and communicate in their social groups.</p>
                <a href="animal-details.php?animal=hyena">Learn about hyenas</a>
            </article>

            <article class="card">
                <a href="animal-details.php?animal=turtle">
                    <img src="../Images/Animals/Turtle.jpg" alt="Turtle">
                </a>
                <h2>Turtle</h2>
                <p>Explore the life of a shelled reptile adapted to its environment.</p>
                <a href="animal-details.php?animal=turtle">Learn about turtles</a>
            </article>
        </section>   
    </main>





    <p class="highlight">Today is 
        <?php 
            echo date ("l, j F Y"); 
            echo " Animals, Adventure, Always!"; 
        ?>
    </p>

    <footer>
        <p>&copy; 2026 WildWorld Zoo | <a href="privacy.php">Privacy Policy</a></p>
    </footer>

    <script src="../JS/index.js" defer></script>
</body>
</html>