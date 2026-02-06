<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>mini - projet</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<?php
require "fonction.php";

// ================= LIRE LES TÂCHES =================
$tabTaches = lireTaches();

// ================= AJOUT D’UNE TÂCHE =================
if (isset($_POST['btnAjout'])) {
    $tache = [
        "id" => time(),
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "priorite" => $_POST['priorite'],
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $_POST['date_limite']
    ];
    $tabTaches[] = $tache;
    ecrireTaches($tabTaches);
    header("Location: Projet.php");
    exit;
}

// ================= CHANGEMENT DE STATUT =================
if (isset($_GET['changerStatut'])) {
    $i = $_GET['changerStatut'];
    if ($tabTaches[$i]['statut'] == "à faire") $tabTaches[$i]['statut'] = "en cours";
    elseif ($tabTaches[$i]['statut'] == "en cours") $tabTaches[$i]['statut'] = "terminée";
    ecrireTaches($tabTaches);
    header("Location: Projet.php");
    exit;
}

// ================= SUPPRESSION =================
if (isset($_GET['indice'])) {
    array_splice($tabTaches, $_GET['indice'], 1);
    ecrireTaches($tabTaches);
    header("Location: Projet.php");
    exit;
}

// ================= STATISTIQUES =================
$total = count($tabTaches);
$terminees = count(array_filter($tabTaches, fn($t)=>$t['statut']=="terminée"));
$retard = count(array_filter($tabTaches, fn($t)=>estEnRetard($t)));
$pourcentage = $total ? round(($terminees/$total)*100, 2) : 0;
?>

<body>

<div class="container mt-4">
    <h1 class="text-center text-primary mb-4">Gestion de donnés</h1>

    <!-- ================= FORMULAIRE ================= -->
    <div class="card mx-auto col-md-6 mb-4">
        <form method="post">
            <div class="card-header bg-primary text-white">
                Ajouter une tache
            </div>
            <div class="card-body">
                <input type="text" name="titre" class="form-control mb-2" placeholder="Titre" required>
                <textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>
                <select name="priorite" class="form-select mb-2">
                    <option value="basse">Basse</option>
                    <option value="moyenne">Moyenne</option>
                    <option value="haute">Haute</option>
                </select>
                <input type="date" name="date_limite" class="form-control mb-2" required>
                <button class="btn btn-success" name="btnAjout">Ajouter</button>
            </div>
        </form>
    </div>

    <!-- ================= LISTE DES TÂCHES ================= -->
    <div class="row">
        <?php foreach ($tabTaches as $key => $tache): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5><?= $tache['titre'] ?></h5>
                        <p><?= $tache['description'] ?></p>

                       <span class="badge <?= classePriorite($tache['priorite']) ?>"><?= $tache['priorite'] ?></span>
                       <span class="badge <?= classeStatut($tache['statut']) ?>"><?= $tache['statut'] ?></span>

                        Date limite : <?= $tache['date_limite'] ?><br>

                        <?php if (estEnRetard($tache)): ?>
                            <span class="badge bg-danger">⚠ En retard</span>
                        <?php endif; ?>

                        <div class="mt-2">
                            <a href="?changerStatut=<?= $key ?>" class="btn btn-sm btn-warning">Changer statut</a>
                            <a href="?indice=<?= $key ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= STATISTIQUES ================= -->
    <div class="alert alert-secondary mt-4">
        <strong>Statistiques :</strong><br>
        Total : <?= $total ?><br>
        Terminées : <?= $terminees ?><br>
        Pourcentage : <?= $pourcentage ?> %<br>
        En retard : <?= $retard ?>
    </div>

</div>

</body>
</html>
