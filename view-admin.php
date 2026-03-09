<!DOCTYPE html>
<html lang="fr">
<head>
  <title>Plaisir des Femmes – Administration</title>
  <?php include __DIR__ . '/partials/_head.php'; ?>
</head>

<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<!-- CONTENU -->
<main class="container my-5">
  <h1 class="mb-4 text-danger fw-bold text-center">
    Gestion des rendez-vous
  </h1>

  <div class="card shadow border-danger">
    <div class="card-body">

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
          <thead class="table-danger">
            <tr>
              <th>Cliente</th>
              <th>Service</th>
              <th>Contact</th>
              <th>Date</th>
              <th>Heure</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr>
              <td>Amina Diallo</td>
              <td>Tresses africaines</td>
              <td>amina@mail.com</td>
              <td>10/03/2026</td>
              <td>10:30</td>
              <td>
                <button class="btn btn-sm btn-outline-success">Valider</button>
                <button class="btn btn-sm btn-outline-warning">Modifier</button>
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </td>
            </tr>

            <tr>
              <td>Fatou Camara</td>
              <td>Manucure & pédicure</td>
              <td>fatou@mail.com</td>
              <td>12/03/2026</td>
              <td>14:00</td>
              <td>
                <button class="btn btn-sm btn-outline-success">Valider</button>
                <button class="btn btn-sm btn-outline-warning">Modifier</button>
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </td>
            </tr>

            <tr>
              <td>Mariam Konaté</td>
              <td>Maquillage professionnel</td>
              <td>mariam@mail.com</td>
              <td>13/03/2026</td>
              <td>09:00</td>
              <td>
                <button class="btn btn-sm btn-outline-success">Valider</button>
                <button class="btn btn-sm btn-outline-warning">Modifier</button>
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </td>
            </tr>

            <tr>
              <td>Nadia Traoré</td>
              <td>Extensions de cils</td>
              <td>nadia@mail.com</td>
              <td>14/03/2026</td>
              <td>11:45</td>
              <td>
                <button class="btn btn-sm btn-outline-success">Valider</button>
                <button class="btn btn-sm btn-outline-warning">Modifier</button>
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </td>
            </tr>

            <tr>
              <td>Awa Diop</td>
              <td>Soin capillaires</td>
              <td>awa@mail.com</td>
              <td>16/03/2026</td>
              <td>13:30</td>
              <td>
                <button class="btn btn-sm btn-outline-success">Valider</button>
                <button class="btn btn-sm btn-outline-warning">Modifier</button>
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </td>
            </tr>
          </tbody>

        </table>
      </div>

    </div>
  </div>
</main>

<?php include __DIR__ . '/partials/_footer.php'; ?>

</body>
</html>
