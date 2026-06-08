<header class="main-header">
    <div class="header-container">
        <div class="user-welcome">
            Witaj, <span><?php echo htmlspecialchars($_SESSION["login"] ?? 'Gość'); ?></span>!
        </div>
        <nav class="nav-menu">
            <a href="index.php">Strona główna</a>
            <a href="ulubione.php">Ulubione</a>
            <a href="moje_rezerwacje.php">Moje rezerwacje</a>

            <?php if(isset($_SESSION['is_admin']) && $_SESSION["is_admin"] == 1): ?>
                <a href="panel_admina.php" class="admin-link">Panel administratora</a>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['id'])): ?>
                <a href="logout.php" class="logout-link">Wyloguj</a>
            <?php else: ?>
                <a href="login.php" class="login-link">Zaloguj się</a>
                <a href="registration.php" class="register-link">Rejestracja</a>
            <?php endif; ?>
        </nav>
    </div>
</header>