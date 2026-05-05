<?php
$page_title = "Administration";

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/ServiceRepository.php';
require_once __DIR__ . '/src/RdvRepository.php';

//protection pour accéder a la page admin
require_once __DIR__ . '/config/database.php';

session_start();

        //  pas connecté
        if (!isset($_SESSION['user'])) {
            header("Location: login.php");
            exit;
        }

        //  pas admin
        if ($_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php");
            exit;
        }

$servicesRepo = new ServiceRepository($pdo);
$rdvRepo = new RdvRepository($pdo);


// ================== UPLOAD IMAGE ==================
function uploadImage($file) {
    if ($file['error'] === 0) {

        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) return null;

        $targetDir = __DIR__ . "/assets/img/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        // 🔥 garder nom original (évite duplication)
        $fileName = basename($file["name"]);
        $targetFile = $targetDir . $fileName;

        // si fichier existe déjà → ne pas recréer
        if (!file_exists($targetFile)) {
            move_uploaded_file($file["tmp_name"], $targetFile);
        }

        return $fileName;
    }
    return null;
}

// ================== ACTIONS ==================

// Supprimer service
if (isset($_GET['delete_service'])) {
    $servicesRepo->delete((int)$_GET['delete_service']);
    header("Location: view-admin.php?msg=service_deleted");
    exit;
}

// Ajouter service
if (isset($_POST['add_service'])) {

    $imageName = uploadImage($_FILES['image']);

    $servicesRepo->add([
        'nom' => htmlspecialchars($_POST['titre']),
        'description' => htmlspecialchars($_POST['description']),
        'prix' => htmlspecialchars($_POST['prix']),
        'duree' => htmlspecialchars($_POST['duree']),
        'image' => $imageName ?? 'default.png',
        'avis' => htmlspecialchars($_POST['avis'] ?? "Excellent service"),
        'client' => htmlspecialchars($_POST['client'] ?? "Cliente satisfaite"),
        'created_at' => date('Y-m-d H:i:s')
    ]);

    header("Location: view-admin.php?msg=service_added");
    exit;
}

// Modifier service
if (isset($_POST['edit_service'])) {

    $id = (int)$_POST['id'];
    $service = $servicesRepo->find($id);

    $imageName = $service['image'] ?? 'default.png';

    if (!empty($_FILES['image']['name'])) {
        $newImg = uploadImage($_FILES['image']);
        if ($newImg) $imageName = $newImg;
    }

    $servicesRepo->update($id, [
        'nom' => htmlspecialchars($_POST['nom']),
        'description' => htmlspecialchars($_POST['description']),
        'prix' => htmlspecialchars($_POST['prix']),
        'duree' => htmlspecialchars($_POST['duree']),
        'image' => $imageName,
        'avis' => htmlspecialchars($_POST['avis']),
        'client' => htmlspecialchars($_POST['client'])
    ]);

    header("Location: view-admin.php?msg=service_updated");
    exit;
}

// RDV → contacté
if (isset($_GET['contacte'])) {
    $rdvRepo->update((int)$_GET['contacte'], ['statut' => 'contacte']);
    header("Location: view-admin.php?msg=rdv_contacte");
    exit;
}

// RDV → archivé
if (isset($_GET['archive'])) {
    $rdvRepo->update((int)$_GET['archive'], ['statut' => 'archive']);
    header("Location: view-admin.php?msg=rdv_archive");
    exit;
}

// Supprimer RDV
if (isset($_GET['delete_rdv'])) {
    $rdvRepo->delete((int)$_GET['delete_rdv']);
    header("Location: view-admin.php?msg=rdv_deleted");
    exit;
}


// ================== EDIT ==================
$editService = null;

if (isset($_GET['edit'])) {
    $editService = $servicesRepo->find((int)$_GET['edit']);
}

// ================== DATA ==================
$services = $servicesRepo->all();
$rdvs     = $rdvRepo->all();

include __DIR__ . '/partials/_head.php';
include __DIR__ . '/partials/_navbar.php';

?>

<style>

</style>

<main class="container my-5">

<h1 class="mb-4 text-danger">Administration</h1>

<!-- MESSAGE -->
<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success shadow-sm">
<?php
$messages = [
    "service_added" => "Service ajouté avec succès",
    "service_deleted" => "Service supprimé",
    "service_updated" => "Service modifié",
    "rdv_contacte" => "Client contacté",
    "rdv_archive" => "Rendez-vous archivé",
    "rdv_deleted" => "Rendez-vous supprimé"
];
echo $messages[$_GET['msg']] ?? "";
?>
</div>
<?php endif; ?>


<!-- ================== MODIFIER ================== -->
<?php if ($editService): ?>
<div class="card mb-5 border-primary shadow">
<div class="card-header bg-primary text-white">
Modifier : <?= htmlspecialchars($editService['nom']) ?>
</div>

<div class="card-body">
<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $editService['id'] ?>">

<input type="text" name="nom" class="form-control mb-2"
value="<?= htmlspecialchars($editService['nom']) ?>" required>

<textarea name="description" class="form-control mb-2"><?= htmlspecialchars($editService['description']) ?></textarea>

<input type="text" name="prix" class="form-control mb-2"
value="<?= htmlspecialchars($editService['prix']) ?>" required>

<input type="text" name="duree" class="form-control mb-2"
value="<?= htmlspecialchars($editService['duree']) ?>">

<input type="text" name="avis" class="form-control mb-2"
value="<?= htmlspecialchars($editService['avis'] ?? '') ?>" placeholder="Avis client">

<input type="text" name="client" class="form-control mb-2"
value="<?= htmlspecialchars($editService['client'] ?? '') ?>" placeholder="Nom cliente">
<input type="file" name="image" class="form-control mb-3">

<button type="submit" name="edit_service" class="btn btn-success">Enregistrer</button>
<a href="view-admin.php" class="btn btn-secondary">Annuler</a>

</form>
</div>
</div>
<?php endif; ?>


<!-- ================== AJOUT ================== -->
<div class="card mb-5 shadow">
<div class="card-header bg-danger text-white">Ajouter un service</div>

<div class="card-body">
<form method="POST" enctype="multipart/form-data">

<input type="text" name="titre" class="form-control mb-2" placeholder="Nom" required>

<textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

<input type="text" name="prix" class="form-control mb-2" placeholder="Prix" required>

<input type="text" name="duree" class="form-control mb-2" placeholder="Durée">

<input type="text" name="avis" class="form-control mb-2" placeholder="Avis client">

<input type="text" name="client" class="form-control mb-2" placeholder="Nom cliente">

<input type="file" name="image" class="form-control mb-3" required>

<button type="submit" name="add_service" class="btn btn-danger">Ajouter</button>

</form>
</div>
</div>


<!-- ================== SERVICES ================== -->
<div class="card mb-5 shadow">
<div class="card-header bg-danger text-white">Gestion des services</div>

<div class="card-body table-responsive">
<table class="table table-hover">
<thead>
<tr>
<th>Image</th>
<th>Nom</th>
<th>Prix</th>
<th>Durée</th>
<th>Avis</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php foreach ($services as $service): ?>
<tr>
<td><img src="assets/img/<?= htmlspecialchars($service['image']) ?>"></td>
<td><?= htmlspecialchars($service['nom']) ?></td>
<td><?= htmlspecialchars($service['prix']) ?> $</td>
<td><?= htmlspecialchars($service['duree']) ?></td>
<td><?= htmlspecialchars($service['avis'] ?? '') ?></td>
<td>
<a href="?delete_service=<?= $service['id'] ?>" 
class="btn btn-sm btn-danger btn-delete">Supprimer</a>

<a href="?edit=<?= $service['id'] ?>" 
class="btn btn-sm btn-primary">Modifier</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>


<!-- ================== RDV ================== -->
<div class="card shadow">
<div class="card-header bg-danger text-white">Rendez-vous</div>

<div class="card-body table-responsive">
<table class="table table-hover">
<thead>
<tr>
<th>Client</th>
<th>Service</th>
<th>Date</th>
<th>Heure</th>
<th>Statut</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php foreach ($rdvs as $rdv): 
$service = $servicesRepo->find($rdv['service_id']);
?>
<tr>
<td><?= htmlspecialchars($rdv['user_nom']) ?></td>
<td><?= htmlspecialchars($service['nom'] ?? '-') ?></td>
<td><?= htmlspecialchars($rdv['date'] ?? '-') ?></td>
<td><?= htmlspecialchars($rdv['heure'] ?? '-') ?></td>
<td><?= htmlspecialchars($rdv['statut']) ?></td>

<td>
<a href="?contacte=<?= $rdv['id'] ?>" class="btn btn-sm btn-primary">Contacté</a>
<a href="?archive=<?= $rdv['id'] ?>" class="btn btn-sm btn-secondary">Archiver</a>
<a href="?delete_rdv=<?= $rdv['id'] ?>" class="btn btn-sm btn-danger btn-delete">Supprimer</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>

</table>
</div>
</div>

</main>
<?php include __DIR__ . '/partials/_footer.php'; ?>
<?php include __DIR__ . '/partials/_libjs.php'; ?>