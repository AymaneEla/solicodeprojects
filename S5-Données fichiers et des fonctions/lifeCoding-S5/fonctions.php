<?php

/**
 * Lit un fichier JSON du dossier data/ et le renvoie sous forme de tableau.
 * @param string $nom Nom du fichier (ex: 'profile.json')
 * @return array Contenu du fichier, ou [] si absent ou invalide
 */
function lire_json($nom){
    $fichier = __DIR__ . '/data/' . $nom;
    if(!file_exists($fichier)){
        return [];
    }
    $contenu = file_get_contents($fichier);
    $donnees = json_decode($contenu, true);
    return is_array($donnees) ? $donnees : [];
}

/** Informations du profil */
function get_profile(){
    return lire_json('profile.json');
}

/** Liens du menu de navigation */
function get_navigation(){
    return lire_json('navigation.json');
}

/** Liste des projets */
function get_skills(){
    return lire_json('skills.json');
}
