<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Plaisir des Femmes-Espace cliente</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
</head>

<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>



<!-- TITRE -->
<section class="py-4 text-center bg-white">
    <div class="container">
        <h1 class="fw-bold text-danger mb-2">Prendre rendez-vous</h1>
        <p class="text-muted mb-0">
            Réservez votre moment beauté en toute simplicité
        </p>
    </div>
</section>

<!-- FORMULAIRE -->
<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow border-danger">
                    <div class="card-body p-4">

                        <form>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-danger">Nom complet</label>
                                <input type="text" class="form-control" placeholder="Votre nom complet" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-danger">Courriel ou téléphone</label>
                                <input type="text" class="form-control" placeholder="contact@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-danger">Service souhaité</label>
                                <select class="form-select" required>
                                    <option value="">Choisir un service</option>
                                    <option>Coiffure</option>
                                    <option>Soin capillaires</option>
                                    <option>Tresses africaines</option>
                                    <option>Maquillage professionnel</option>
                                    <option>Manucure & pédicure</option>
                                    <option>Extensions de cils</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-danger">Date</label>
                                    <input type="date" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold text-danger">Heure</label>
                                    <input type="time" class="form-control" required>
                                </div>
                            </div>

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

<!-- OPPORTUNITÉS -->
<section class="py-4 bg-white">
    <div class="container">
        <h2 class="text-danger fw-bold mb-3">Opportunités futures</h2>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100 border-danger shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold text-danger">Formation professionnelle</h5>
                        <p class="mb-0">
                            Apprenez les techniques professionnelles du salon.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 border-danger shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold text-danger">Recrutement</h5>
                        <p class="mb-0">
                            Rejoignez une équipe passionnée et dynamique.
                        </p>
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
