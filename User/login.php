<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | WildWorld Zoo</title>
    <link rel="stylesheet" href="../CSS/root.css">
    <link rel="stylesheet" href="../CSS/navigation.css">
    <link rel="stylesheet" href="../CSS/hero.css">
    <link rel="stylesheet" href="../CSS/footer.css">
    <link rel="stylesheet" href="../CSS/accessibility.css">
    <link rel="stylesheet" href="../CSS/auth.css">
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
                    <li><a href="login.php" aria-current="page">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                    <li><a href="animal.php">Animals</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <?php
        $heroTitle = 'Welcome Back';
        $heroDescription = 'Sign in to your WildWorld Zoo account and get ready for your next adventure.';
        require __DIR__ . '/../Include/hero.php';
    ?>

    <main class="page-container auth-page">
        <section class="auth-card" aria-labelledby="login-heading">
            <h2 id="login-heading">Log in to your account</h2>
            <p class="auth-intro">Pick up where your next wild adventure begins.</p>

            <form class="auth-form" method="post" data-demo-form>
                <label for="login-email">Email address</label>
                <input id="login-email" name="email" type="email" autocomplete="email" required>

                <label for="login-password">Password</label>
                <input id="login-password" name="password" type="password" autocomplete="current-password" required>

                <button type="submit">Log in</button>
                <p class="form-message" data-form-message role="status" aria-live="polite"></p>
            </form>

            <p class="auth-switch">New to WildWorld Zoo? <a href="register.php">Create an account</a></p>
            <p class="demo-notice">This is a preview form. Account sign-in is not connected, so do not enter a real password.</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 WildWorld Zoo | <a href="privacy.php">Privacy Notice</a></p>
    </footer>

    <script src="../JS/index.js" defer></script>
</body>
</html>