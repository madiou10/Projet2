<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Tâches</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<?php
$tabTaches = [];

if (file_exists("tache.json")) {
    $jsonContent = file_get_contents("tache.json");
    $tabTaches = json_decode($jsonContent, true);
}

$tache_a_modifier = [];
if (isset($_GET['indiceM'])) {
    $indice = $_GET['indiceM'];
    $tache_a_modifier = $tabTaches[$indice];
}

if (isset($_POST['btnAjout'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];

    $tache = [
        "titre" => $titre,
        "description" => $description,
        "statut" => $statut
    ];

    if (isset($_GET['indiceM'])) {
        $indice = $_GET['indiceM'];
        $tabTaches[$indice] = $tache; 
    } else {
        $tabTaches[] = $tache; 
    }

    
    file_put_contents("tache.json", json_encode($tabTaches, JSON_PRETTY_PRINT));

    header("Location: gestion.php");
    exit;
}

if (isset($_GET['indice'])) {
    $indice = $_GET['indice'];
    array_splice($tabTaches, $indice, 1);
    file_put_contents("tache.json", json_encode($tabTaches, JSON_PRETTY_PRINT));
    header("Location: gestion.php");
    exit;
}
?>


<body class="mb-5">

<div class="container mt-4">
    <h1 class="text-center text-primary mb-4">Gestion des Tâches</h1>

    
        
        
            <div class="card mx-auto col-md-6" >
                <form method="post">
                    <div class="card-header bg-primary text-white text-uppercase">
                        <?= isset($_GET['indiceM']) ? "Modifier Tâche" : "Ajouter Tâche" ?>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre</label>
                            <input value="<?= isset($_GET['indiceM']) ? $tache_a_modifier['titre'] : '' ?>" type="text" name="titre" id="titre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="4" class="form-control" required><?= isset($_GET['indiceM']) ? $tache_a_modifier['description'] : '' ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut</label>
                            <select name="statut" id="statut" class="form-select">
                                <option value="En cours" <?= (isset($tache_a_modifier['statut']) && $tache_a_modifier['statut'] == "En cours") ? "selected" : "" ?>>En cours</option>
                                <option value="Terminé" <?= (isset($tache_a_modifier['statut']) && $tache_a_modifier['statut'] == "Terminé") ? "selected" : "" ?>>Terminé</option>
                            </select>
                        </div>
                        <div class="mt-2">
                            <button type="submit" name="btnAjout" class="btn btn-success w-30">
                                <?= isset($_GET['indiceM']) ? "Modifier" : "Ajouter" ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        

        <div class="col-md-8">
            <div class="row g-3">
                <h2 class="mb-3 mt-3" >Listes des taches</h2>
                <?php if (empty($tabTaches)): ?>
                    <div class="alert alert-info">Aucune tâche pour le moment</div>
                <?php else: ?>
                    <?php foreach ($tabTaches as $key => $tache): ?>
                        <div class="col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-semibold"><?= $tache['titre'] ?></h5>
                                    <p class="card-text flex-grow-1"><?= $tache['description'] ?></p>
                                             <div class="d-flex gap-2 align-items-center mb-2">
                                    <?php if ($tache['statut'] === "Terminé"): ?>
                                        <span class=" badge mb-2 bg-success  ">Terminé</span>
                                    <?php else: ?>
                                        <span class="badge  text-dark mb-2 bg-warning   ">En cours</span>
                                    <?php endif; ?>
                                       </div>
                                    <hr>
                                    <div class="d-flex gap-2 mt-auto">
                                        <a href="?indiceM=<?= $key ?>" class="btn btn-sm btn-primary">Modifier</a>
                                        <a onclick="return confirm('Voulez-vous supprimer cette tâche ?')" href="?indice=<?= $key ?>" class="btn btn-sm btn-danger">Supprimer</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
     </div>

</div>

</body>
</html>
