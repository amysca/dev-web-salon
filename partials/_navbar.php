<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #e95160;">
    
<div class="container">

    <!-- LOGO + INFOS USER -->
    <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="index.php">
        Plaisir des Femmes

        <?php if (isset($_SESSION['user'])): ?>

        <!-- 🔥 BADGE ROLE -->
        <span class="badge bg-light text-dark ms-2 text-capitalize">
            <?= htmlspecialchars($_SESSION['user']['role']) ?>
        </span>

        <!-- 🔥 ICON + NOM -->
        <span class="ms-3 d-flex align-items-center text-white small">

          
            <!-- nom -->
            <strong class="ms-1">
                <?= htmlspecialchars($_SESSION['user']['nom']) ?>
            </strong>

        </span>

        <?php endif; ?>
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">

        <ul class="navbar-nav ms-auto align-items-center">

            <!-- ACCUEIL -->
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="index.php">
                    Accueil
                </a>
            </li>

            <?php if (isset($_SESSION['user'])): ?>

                <!-- RDV -->
                <li class="nav-item">
                    <a class="nav-link text-white" href="view-user.php">
                        Prendre RDV
                    </a>
                </li>

                <!-- PROFIL -->
                <li class="nav-item">
                    <!-- icône comme ta capture -->
                    <a class="nav-link text-white" href="profile.php">
                        <span style="font-size:18px;">👤</span>
                        Profil
                    </a>
                </li>

                <!-- ADMIN -->
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="view-admin.php">
                            Administration
                        </a>
                    </li>
                <?php endif; ?>

                <!-- LOGOUT -->
                <li class="nav-item ms-2">
                    <a href="logout.php" class="btn btn-light btn-sm">
                        Déconnexion
                    </a>
                </li>

            <?php else: ?>

                <!-- LOGIN -->
                <li class="nav-item ms-2">
                    <a href="login.php" class="btn btn-light btn-sm">
                        Connexion
                    </a>
                </li>

            <?php endif; ?>

        </ul>

    </div>
</div>
</nav>