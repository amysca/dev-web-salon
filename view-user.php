<?php
$page_title = "Prendre rendez-vous";
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/ServiceRepository.php';
require_once __DIR__ . '/src/RdvRepository.php';

$servicesRepo = new ServiceRepository($pdo);
$rdvRepo = new RdvRepository($pdo);

$allServices = $servicesRepo->all();

// 🔥 IMPORTANT → récupère service depuis index
$selectedServiceId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $service_id = (int)$_POST['service_id'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];

    if (!$rdvRepo->isAvailable($date, $heure)) {
        $error = "❌ Ce créneau est déjà réservé";
    } else {

        $rdvRepo->add([
            'user_id' => $_SESSION['user']['id'],
            'service_id'=> $service_id,
            'date' => $date,
            'heure' => $heure,
            'statut' => 'en_attente'
        ]);

        $success = "✅ Rendez-vous confirmé !";
        $_POST = []; // reset form
    }
}

include __DIR__ . '/partials/_head.php';
include __DIR__ . '/partials/_navbar.php';
?>

<!-- TITRE -->
<section class="py-4 text-center bg-white">
    <div class="container">
        <h1 class="fw-bold text-danger">Prendre rendez-vous</h1>
        <p class="text-muted">Réservez votre moment beauté</p>
    </div>
</section>

<!-- MESSAGES -->
<div class="container my-3">

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

</div>

<!-- FORMULAIRE -->
<section class="py-4">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card shadow border-danger">
<div class="card-body p-4">

<form method="POST">

<!-- SERVICE -->
<div class="mb-4">
<label class="form-label fw-semibold text-danger">Service souhaité</label>
<select name="service_id" class="form-select" required>

<option value="">-- Choisir un service --</option>

<?php foreach ($allServices as $s): ?>
<option value="<?= $s['id'] ?>"
<?= ($s['id'] == $selectedServiceId) ? 'selected' : '' ?>>

<?= htmlspecialchars($s['nom']) ?>

<?php if (!empty($s['prix'])): ?>
(<?= htmlspecialchars($s['prix']) ?> $)
<?php endif; ?>

</option>
<?php endforeach; ?>

</select>
</div>

<!-- DATE / HEURE -->
<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold text-danger">Date</label>
<input type="date" name="date" class="form-control" required
value="<?= htmlspecialchars($_POST['date'] ?? '') ?>">
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold text-danger">Heure</label>
<input type="time" name="heure" class="form-control" required
value="<?= htmlspecialchars($_POST['heure'] ?? '') ?>">
</div>

</div>

<!-- BOUTON -->
<div class="d-grid mt-4">
<button type="submit" class="btn btn-danger btn-lg">
Confirmer le rendez-vous
</button>
</div>

</form>

</div>
</div>

</div>
</div>
</div>
</section>

<?php
include __DIR__ . '/partials/_footer.php';
include __DIR__ . '/partials/_libjs.php';
?>