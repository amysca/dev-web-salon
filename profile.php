<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/UserRepository.php';
require_once __DIR__ . '/src/RdvRepository.php';
require_once __DIR__ . '/src/ServiceRepository.php';

$userRepo = new UserRepository($pdo);
$rdvRepo = new RdvRepository($pdo);
$servicesRepo = new ServiceRepository($pdo);

$userId = $_SESSION['user']['id'];
$user = $userRepo->findById($userId);

$message = "";

// UPDATE PROFIL
if (isset($_POST['update_all'])) {

    $userRepo->update($userId, [
        'nom' => $_POST['nom'],
        'email' => $_POST['email']
    ]);

    if (!empty($_POST['password']) && $_POST['password'] === $_POST['confirm']) {
        $userRepo->updatePassword($userId, $_POST['password']);
    }

    $message = "Profil mis à jour ✅";

    // refresh
    $user = $userRepo->findById($userId);
    $_SESSION['user'] = $user;
}

// supprimer RDV
if (isset($_GET['delete_rdv'])) {
    $rdvRepo->delete((int)$_GET['delete_rdv']);
}

$rdvs = $rdvRepo->findByUser($userId);

include __DIR__ . '/partials/_head.php';
include __DIR__ . '/partials/_navbar.php';
?>

<div class="container my-5">

<h2 class="text-danger mb-4">Mon profil</h2>

<?php if ($message): ?>
<div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<!-- PROFIL -->
<div class="card shadow mb-4">
<div class="card-body">

<div class="row">

<!-- Avatar -->
<div class="col-md-4 text-center border-end">
<div style="font-size:80px;">👤</div>
<h5 class="mt-2"><?= htmlspecialchars($user['nom']) ?></h5>
<p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
</div>

<!-- Infos -->
<div class="col-md-8">

<h6 class="text-danger mb-3">Informations personnelles</h6>

<ul class="list-group mb-3">
<li class="list-group-item"><strong>Téléphone :</strong> <?= $user['telephone'] ?? '-' ?></li>
<li class="list-group-item"><strong>Ville :</strong> <?= $user['ville'] ?? '-' ?></li>
<li class="list-group-item"><strong>Pays :</strong> <?= $user['pays'] ?? '-' ?></li>
<li class="list-group-item"><strong>Date naissance :</strong> <?= $user['date_naissance'] ?? '-' ?></li>
</ul>

<form method="POST">

<label class="text-danger">Nom</label>
<input type="text" name="nom" class="form-control mb-2" value="<?= $user['nom'] ?>">

<label class="text-danger">Email</label>
<input type="email" name="email" class="form-control mb-2" value="<?= $user['email'] ?>">

<hr>

<h6>Changer mot de passe</h6>

<input type="password" name="password" class="form-control mb-2" placeholder="Nouveau mot de passe">
<input type="password" name="confirm" class="form-control mb-2" placeholder="Confirmer">

<button name="update_all" class="btn btn-danger w-100">
Mettre à jour
</button>

</form>

</div>
</div>

</div>
</div>

<!-- RDV -->
<div class="card shadow">
<div class="card-body">

<h5>Mes rendez-vous</h5>

<table class="table">
<tr>
<th>Service</th>
<th>Date</th>
<th>Heure</th>
<th>Action</th>
</tr>

<?php foreach ($rdvs as $rdv): 
$service = $servicesRepo->find($rdv['service_id']);
?>

<tr>
<td><?= $service['nom'] ?></td>
<td><?= $rdv['date'] ?></td>
<td><?= $rdv['heure'] ?></td>
<td>
<a onclick="return confirm('Annuler ce RDV ?')" 
href="?delete_rdv=<?= $rdv['id'] ?>" 
class="btn btn-danger btn-sm">
Annuler
</a>
</td>
</tr>

<?php endforeach; ?>

</table>

</div>
</div>

</div>

<?php include __DIR__ . '/partials/_footer.php'; ?>