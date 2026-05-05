<!DOCTYPE html>
<?php
$page_title = "Accueil";
?>
<html lang="fr">

<?php include __DIR__ . '/partials/_head.php'; ?>

<body class="bg-pink">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<!-- la configuration pour le livrable3 -->




<!-- HERO -->
<section class="text-white d-flex align-items-center"
         style="background-image: url('assets/img/salon.jpg'); 
                background-size: cover; 
                background-position: center; 
                min-height: 50vh;">
    <div class="container text-center">
        <div class="bg-dark bg-opacity-50 p-5 rounded-4 d-inline-block">
            <h1 class="fw-bold display-5 mb-2">Salon de coiffure & beauté féminine</h1>
            <p class="lead mb-4">
                Un espace dédié à la beauté, au bien-être et à la valorisation de chaque femme.
            </p>
            <a href="view-user.php" class="btn btn-danger btn-lg px-5">Prendre rendez-vous</a>
        </div>
    </div>
</section>

<!-- PRÉSENTATION -->
<section class="py-4 bg-white text-center">
    <div class="container">
        <h2 class="text-danger fw-bold mb-3">Notre univers</h2>
        <p class="mb-0">
            Chez <strong>Plaisir des Femmes</strong>, nous offrons bien plus qu’un simple service :
            une expérience unique où chaque cliente se sent valorisée, écoutée et sublimée.
            Nos prestations sont réalisées avec soin, professionnalisme et passion.
        </p>
    </div>
</section>

<!-- SERVICES -->
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/ServiceRepository.php';

$services_repo = new ServiceRepository($pdo);
$services = $services_repo->all();
?>

<section class="py-5">
    <div class="container">

        <?php if (empty($services)): ?>
            <div class="alert alert-warning text-center">
                Aucun service disponible pour le moment.
            </div>
        <?php else: ?>

            <?php foreach ($services as $service): ?>

                <div class="row align-items-center mb-5 <?php echo ($service['id'] % 2 === 0) ? 'flex-md-row-reverse' : ''; ?>">

                    <!-- SERVICE -->
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100 text-center p-3">

                            <!-- IMAGE UNIFORME (comme admin) -->
                            <?php if (!empty($service['image'])): ?>
                                <img src="assets/img/<?php echo htmlspecialchars($service['image']); ?>" 
                                     class="img-fluid mb-3 service-img"
                                     alt="<?php echo htmlspecialchars($service['nom']); ?>">
                            <?php endif; ?>

                            <div class="card-body">

                                <!-- NOM -->
                                <h5 class="text-danger fw-bold mb-2">
                                    <?php echo htmlspecialchars($service['nom']); ?>
                                </h5>

                                <!-- DESCRIPTION -->
                                <p class="small text-muted">
                                    <?php echo htmlspecialchars($service['description']); ?>
                                    <br><br>
                                    Profitez d’un service personnalisé adapté à vos besoins,
                                    réalisé avec des produits de qualité professionnelle pour un résultat durable.
                                </p>

                                <!-- INFOS -->
                                <div class="d-flex justify-content-center gap-3 mb-3 flex-wrap">

                                    <?php if (!empty($service['prix'])): ?>
                                        <span class="badge bg-danger">
                                            <?php echo htmlspecialchars($service['prix']); ?> $
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($service['duree'])): ?>
                                        <span class="badge bg-dark">
                                            ⏱ <?php echo htmlspecialchars($service['duree']); ?>
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <!-- BOUTON -->
                                <a href="<?= isset($_SESSION['user']) ? 'view-user.php?id='.$service['id'] : 'login.php' ?>" 
                                class="btn btn-outline-danger btn-sm px-4">
                                    Réserver
                                </a>

                                </div>
                        </div>
                    </div>

                    <!-- AVIS CLIENT (depuis ADMIN) -->
                    <div class="col-md-6">
                        <div class="card border-danger text-center shadow-sm h-100 p-4 d-flex justify-content-center">

                            <p class="fw-bold text-danger mb-2">
                                ★★★★★
                            </p>

                            <p class="small mb-2">
                                « <?= htmlspecialchars($service['avis'] ?? 'Service excellent') ?> »
                            </p>

                            <span class="badge bg-danger">
                                <?= htmlspecialchars($service['client'] ?? 'Cliente') ?>
                            </span>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</section>

<?php include __DIR__ . '/partials/_footer.php'; ?>
<?php include __DIR__ . '/partials/_libjs.php'; ?>

</body>
</html>