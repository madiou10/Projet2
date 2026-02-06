<?php
// ================= LECTURE DU JSON =================
function lireTaches() {
    if (!file_exists("data.json")) return [];
    $jsonContent = file_get_contents("data.json");
    return json_decode($jsonContent, true);
}

// ================= ÉCRITURE DANS LE JSON =================
function ecrireTaches($taches) {
    file_put_contents("data.json", json_encode($taches, JSON_PRETTY_PRINT));
}

// ================= RETARD =================
function estEnRetard($tache) {
    return $tache['statut'] != "terminée" && strtotime($tache['date_limite']) < time();
}
// ================= COULEUR PRIORITE =================
function classePriorite($priorite) {
    switch ($priorite) {
        case 'basse':  return 'bg-primary';
        case 'moyenne':return 'bg-warning text-dark';
        case 'haute':  return 'bg-danger';
        default: return 'bg-secondary';
    }
}

// ================= COULEUR STATUT =================
function classeStatut($statut) {
    switch ($statut) {
        case 'à faire': return 'bg-secondary';
        case 'en cours': return 'bg-warning text-dark';
        case 'terminée': return 'bg-success';
        default: return 'bg-light text-dark';
    }
}
