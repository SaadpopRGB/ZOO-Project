<?php
$animals = [
    'giraffe' => [
        'name' => 'Giraffe',
        'scientificName' => 'Giraffa camelopardalis',
        'image' => '../Images/Animals/GIraffe.jpg',
        'imageAlt' => 'Giraffe at WildWorld Zoo',
        'description' => 'Giraffes are the tallest land mammals. Their long legs and necks help them reach leaves high in trees, while each giraffe has a distinctive coat pattern.',
        'fact' => 'A giraffe’s spotted pattern is unique to that individual.',
    ],
    'burmese-python' => [
        'name' => 'Burmese Python',
        'scientificName' => 'Python bivittatus',
        'image' => '../Images/Animals/burmese python.jpg',
        'imageAlt' => 'Burmese python',
        'description' => 'The Burmese python is a large, non-venomous snake native to Southeast Asia. It is a constrictor, and its patterned scales help it blend into its surroundings.',
        'fact' => 'Burmese pythons use heat-sensitive pits around their mouths to detect warm-blooded prey.',
    ],
    'tiger' => [
        'name' => 'Tiger',
        'scientificName' => 'Panthera tigris',
        'image' => '../Images/Animals/tiger.jpg',
        'imageAlt' => 'Tiger at WildWorld Zoo',
        'description' => 'Tigers are powerful big cats recognised by their orange coats and dark stripes. They are solitary hunters, and their stripes help break up their outline in vegetation.',
        'fact' => 'A tiger’s stripe pattern is unique, much like a human fingerprint.',
    ],
    'elephant' => [
        'name' => 'Elephant',
        'scientificName' => 'Elephantidae',
        'image' => '../Images/Animals/Elephant.jpg',
        'imageAlt' => 'Elephant',
        'description' => 'Elephants are the largest living land animals. Their trunks help them breathe, smell, grasp objects and gather food and water.',
        'fact' => 'An elephant’s trunk contains tens of thousands of muscles.',
    ],
    'cheetah' => [
        'name' => 'Cheetah',
        'scientificName' => 'Acinonyx jubatus',
        'image' => '../Images/Animals/Cheetah.png',
        'imageAlt' => 'Cheetah',
        'description' => 'Cheetahs are slender big cats with spotted coats and long tails. They are adapted for fast acceleration over short distances.',
        'fact' => 'Cheetahs use their long tails to help steer while running.',
    ],
    'fox' => [
        'name' => 'Fox',
        'scientificName' => 'Vulpes vulpes',
        'image' => '../Images/Animals/Fox.jpg',
        'imageAlt' => 'Fox',
        'description' => 'Foxes are adaptable members of the dog family. Their sharp hearing and varied diet help them live in many different habitats.',
        'fact' => 'A fox can use its hearing to locate small animals moving beneath snow or vegetation.',
    ],
    'hyena' => [
        'name' => 'Hyena',
        'scientificName' => 'Hyaenidae',
        'image' => '../Images/Animals/hyena.jpg',
        'imageAlt' => 'Hyena',
        'description' => 'Hyenas are a family of mammals native to Africa and parts of Asia. They communicate with calls, scents and body language.',
        'fact' => 'Despite their dog-like appearance, hyenas are more closely related to cats.',
    ],
    'turtle' => [
        'name' => 'Turtle',
        'scientificName' => 'Testudines',
        'image' => '../Images/Animals/Turtle.jpg',
        'imageAlt' => 'Turtle',
        'description' => 'Turtles are reptiles recognised by a protective shell made from bone and specialised plates. Different species are adapted to life on land or in water.',
        'fact' => 'A turtle’s shell is part of its skeleton and grows with the animal.',
    ],
];

$animalKey = $_GET['animal'] ?? '';
$animal = is_string($animalKey) ? ($animals[$animalKey] ?? null) : null;

if ($animal === null) {
    http_response_code(404);
    $heroTitle = 'Animal not found';
    $heroDescription = 'That animal page is not available. Browse the animals we feature at WildWorld Zoo.';
} else {
    $heroTitle = $animal['name'];
    $heroDescription = $animal['description'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8') ?> | WildWorld Zoo</title>
    <link rel="stylesheet" href="../CSS/root.css">
    <link rel="stylesheet" href="../CSS/navigation.css">
    <link rel="stylesheet" href="../CSS/hero.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/accessibility.css">
    <link rel="stylesheet" href="../CSS/animal.css">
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

    <?php require __DIR__ . '/../Include/hero.php'; ?>

    <main class="page-container animal-detail">
        <?php if ($animal === null): ?>
            <section class="animal-detail-content">
                <h2>We couldn't find that animal</h2>
                <p>Return to the animal list to choose one of our featured species.</p>
                <a class="animal-back-link" href="animal.php">Browse all animals</a>
            </section>
        <?php else: ?>
            <img
                class="animal-detail-image"
                src="<?= htmlspecialchars($animal['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($animal['imageAlt'], ENT_QUOTES, 'UTF-8') ?>"
            >
            <section class="animal-detail-content">
                <p class="animal-scientific-name">Scientific classification: <em><?= htmlspecialchars($animal['scientificName'], ENT_QUOTES, 'UTF-8') ?></em></p>
                <h2>About the <?= htmlspecialchars($animal['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p><?= htmlspecialchars($animal['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="animal-fact"><strong>Did you know?</strong> <?= htmlspecialchars($animal['fact'], ENT_QUOTES, 'UTF-8') ?></p>
                <a class="animal-back-link" href="animal.php">Back to all animals</a>
            </section>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 WildWorld Zoo | <a href="privacy.php">Privacy Notice</a></p>
    </footer>

    <script src="../JS/index.js" defer></script>
</body>
</html>
