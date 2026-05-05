<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/UserRepository.php';

$userRepo = new UserRepository($pdo);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($_POST['password'] !== $_POST['confirm']) {
        $error = "Mot de passe différent ❌";
    } else {
        try {

            $userRepo->add([
                'nom' => $_POST['nom'],
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'telephone' => $_POST['telephone'],
                'adresse' => $_POST['adresse'],
                'ville' => $_POST['ville'],
                'pays' => $_POST['pays'],
                'date_naissance' => $_POST['date_naissance'],
                'role' => 'user'
            ]);

            header("Location: login.php?success=1");
            exit;

        } catch (Exception $e) {
            $error = $e->getMessage();
        }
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

<h3 class="text-danger mb-4">Créer un compte</h3>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<label class="text-danger">Nom complet</label>
<input type="text" name="nom" class="form-control mb-2" required>

<label class="text-danger">Date de naissance</label>
<input type="date" name="date_naissance" class="form-control mb-2">

<label class="text-danger">Email</label>
<input type="email" name="email" class="form-control mb-2" required>

<label class="text-danger">Téléphone</label>
<input type="text" name="telephone" class="form-control mb-2">

<label class="text-danger">Adresse</label>
<input type="text" name="adresse" class="form-control mb-2">

<label class="text-danger">Ville</label>
<input type="text" name="ville" class="form-control mb-2">

<label class="text-danger">Pays</label>
<input type="text" name="pays" class="form-control mb-2">

<label class="text-danger">Mot de passe</label>
<input type="password" name="password" class="form-control mb-2" required>

<label class="text-danger">Confirmer mot de passe</label>
<input type="password" name="confirm" class="form-control mb-3" required>

<button class="btn btn-danger w-100">Créer un compte</button>

</form>

</div>
</div>

</div>
</div>
</div>

<?php include __DIR__ . '/partials/_footer.php'; ?>