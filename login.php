<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/UserRepository.php';

$userRepo = new UserRepository($pdo);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $userRepo->findByEmail($_POST['email']);

    if ($user && password_verify($_POST['password'], $user['password'])) {

        $_SESSION['user'] = $user;

        header("Location: index.php");
        exit;

    } else {
        $error = "Identifiants incorrects ❌";
    }
}

include __DIR__ . '/partials/_head.php';
include __DIR__ . '/partials/_navbar.php';
?>

<div class="container my-5">
<div class="row justify-content-center">
<div class="col-lg-6">

<div class="card shadow border-danger">
<div class="card-body p-4">

<h3 class="text-danger mb-4">Connexion</h3>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<label class="text-danger">Email</label>
<input type="email" name="email" class="form-control mb-2" required>

<label class="text-danger">Mot de passe</label>
<input type="password" name="password" class="form-control mb-3" required>

<button class="btn btn-danger w-100">Se connecter</button>

</form>
<!-- LIEN CRÉATION -->
<div class="text-center mt-3">
    <small>
        Vous n'avez pas de compte ?
        <a href="register.php" class="text-danger fw-bold">
            Créer un compte
        </a>
    </small>
</div>

</div>
</div>

</div>
</div>
</div>

<?php include __DIR__ . '/partials/_footer.php'; ?>