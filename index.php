<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Plaisir des Femmes</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
</head>

<body>

<?php include __DIR__ . '/partials/_navbar.php'; ?>


<!-- HERO -->
<section class="text-white d-flex align-items-center"
style="background-image:url('image/salon.jpg'); background-size:cover; background-position:center; min-height:60vh;">
    <div class="container text-center bg-dark bg-opacity-75 p-4 rounded">
        <h1 class="fw-bold">Salon de coiffure & beauté féminine</h1>
        <p>Un espace où chaque femme ressort confiante, belle et épanouie</p>
        <a href="view-user.php" class="btn btn-danger">Prendre rendez-vous</a>
    </div>
</section>

<!-- PRÉSENTATION -->
<section class="py-3 bg-light text-center">
    <div class="container">
        <h2 class="text-danger fw-bold mb-2">Notre univers</h2>
        <p class="mb-0">
            Chez <strong>Plaisir des Femmes</strong>, chaque cliente vit un moment de détente,
            de valorisation et de bien-être.
        </p>
    </div>
</section>

<!-- SERVICES -->
<section class="py-4">
<div class="container">

<!-- SERVICE 1 coiffure -->
<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <div class="card text-center shadow-sm">
            <img src="image/coiffure.png" class="img-fluid mx-auto mt-2" alt="Coiffure">
            <div class="card-body">
                <h6 class="text-danger fw-bold">Coiffure</h6>
                <p class="small">Coiffures modernes et personnalisées selon votre style.</p>
                <a href="view-user.php" class="btn btn-outline-danger btn-sm">Réserver</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger text-center shadow-sm">
            <div class="card-body">
                <p class="fw-bold text-danger mb-1">★★★★★</p>
                <p class="small mb-0">« Je ressors toujours confiante et rayonnante. »</p>
                <span class="badge bg-danger">Amina</span>
            </div>
        </div>
    </div>
</div>

<!-- SERVICE 2  maquillage-->
<div class="row align-items-center mb-3 flex-md-row-reverse">
    <div class="col-md-6">
        <div class="card text-center shadow-sm">
            <img src="image/makup.jpg" class="img-fluid mx-auto mt-2" alt="Maquillage">
            <div class="card-body">
                <h6 class="text-danger fw-bold">Maquillage</h6>
                <p class="small">Mise en beauté professionnelle pour événements.</p>
                <a href="view-user.php" class="btn btn-outline-danger btn-sm">Réserver</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger text-center shadow-sm">
            <div class="card-body">
                <p class="fw-bold text-danger mb-1">★★★★★</p>
                <p class="small mb-0">« Naturel, élégant et longue tenue. »</p>
                <span class="badge bg-danger">Fatou</span>
            </div>
        </div>
    </div>
</div>

<!-- SERVICE 3 tresse -->
<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <div class="card text-center shadow-sm">
            <img src="image/tresse.png" class="img-fluid mx-auto mt-2" alt="Tresses">
            <div class="card-body">
                <h6 class="text-danger fw-bold">Tresses africaines</h6>
                <p class="small">Tresses modernes et traditionnelles soignées.</p>
                <a href="view-user.php" class="btn btn-outline-danger btn-sm">Réserver</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger text-center shadow-sm">
            <div class="card-body">
                <p class="fw-bold text-danger mb-1">★★★★★</p>
                <p class="small mb-0">« Travail précis et très professionnel. »</p>
                <span class="badge bg-danger">Mariam</span>
            </div>
        </div>
    </div>
</div>

<!-- SERVICE 4 peducure manucure-->
<div class="row align-items-center mb-3 flex-md-row-reverse">
    <div class="col-md-6">
        <div class="card text-center shadow-sm">
            <img src="image/manucure.png" class="img-fluid mx-auto mt-2" alt="Manucure">
            <div class="card-body">
                <h6 class="text-danger fw-bold">Manucure & pédicure</h6>
                <p class="small">Soins esthétiques élégants et relaxants.</p>
                <a href="view-user.php" class="btn btn-outline-danger btn-sm">Réserver</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger text-center shadow-sm">
            <div class="card-body">
                <p class="fw-bold text-danger mb-1">★★★★★</p>
                <p class="small mb-0">« Un vrai moment de détente. »</p>
                <span class="badge bg-danger">Khadija</span>
            </div>
        </div>
    </div>
</div>

<!-- SERVICE 5 extension-->
<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <div class="card text-center shadow-sm">
            <img src="image/extensionCil.jpg" class="img-fluid mx-auto mt-2" alt="Cils">
            <div class="card-body">
                <h6 class="text-danger fw-bold">Extensions de cils</h6>
                <p class="small">Regard intense et naturel.</p>
                <a href="view-user.php" class="btn btn-outline-danger btn-sm">Réserver</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger text-center shadow-sm">
            <div class="card-body">
                <p class="fw-bold text-danger mb-1">★★★★★</p>
                <p class="small mb-0">« Résultat magnifique et durable. »</p>
                <span class="badge bg-danger">Nadia</span>
            </div>
        </div>
    </div>
</div>

<!-- SERVICE 6 : soin-->
<div class="row align-items-center mb-3 flex-md-row-reverse">
    <div class="col-md-6">
        <div class="card text-center shadow-sm">
            <img src="image/soin.png" class="img-fluid mx-auto mt-2" alt="Soins capillaires">
            <div class="card-body">
                <h6 class="text-danger fw-bold">Soins capillaires</h6>
                <p class="small">
                    Traitements nourrissants, réparateurs et hydratants pour cheveux naturels ou traités.
                </p>
                <a href="view-user.php" class="btn btn-outline-danger btn-sm">Réserver</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger text-center shadow-sm">
            <div class="card-body">
                <p class="fw-bold text-danger mb-1">★★★★★</p>
                <p class="small mb-0">
                    « Mes cheveux sont plus doux, brillants et renforcés. »
                </p>
                <span class="badge bg-danger">Salma</span>
            </div>
        </div>
    </div>
</div>

</div>
</section>
<?php include __DIR__ . '/partials/_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
