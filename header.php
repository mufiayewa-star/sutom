<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SUTOM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
    crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="statistiques.php">
</head>


<body>
  <nav class="navbar sm:navbar-expand bg-1 fg-2">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">SUTOM</a>
      <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon" aria-hidden="true"></span>
      </button>
      <dialog class="drawer drawer-end" id="navbarNav" aria-labelledby="navbarNavLabel">
        <div class="drawer-header">
          <h1 class="drawer-title" id="navbarNavLabel">Menu SUTOM</h1>
          <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Fermer"></button>
        </div>
        <div class="drawer-body">
          <ul class="navbar-nav w-100  justify-content-evenly">
            <li class="nav-item">
              <a class="nav-link " aria-current="page" href="statistiques.php">
                <i class="bi bi-bar-chart-line" aria-hidden="true"></i> Statistiques
              </a>
              <a class="nav-link " aria-current="page" href="connexion.php">
                <i class="bi bi-person-circle" aria-hidden="true"></i> Se connecter
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link " aria-current="page" href="parametres.php">
                <i class="bi bi-gear" aria-hidden="true"></i> Paramètres
              </a>
            </li>
            <li class="nav-item-about">
              <a class="nav-link" href="a-propos.php">
                <i class="bi bi-info-circle" aria-hidden="true"></i> À propos
              </a>
            </li>
          </ul>
        </div>
      </dialog>
    </div>
  </nav>
