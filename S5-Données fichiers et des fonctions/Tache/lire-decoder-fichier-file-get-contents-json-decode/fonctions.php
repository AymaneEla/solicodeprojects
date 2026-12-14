<?php
function get_derniers_article(){
    $fichier = __DIR__ .'/data/articles.json';
    if(!file_exists($fichier)){
        return[];
    }
    $contenu_json = file_get_contents($fichier);
    $articles= json_decode($contenu_json,true);
    return is_array($articles)? $articles:[];
        

}


/**
 * Renvoie la liste des categories disponibles pour le filtrege
 * @return array Collection des categories
 */

function get_categories(){
    $fichier = __DIR__ . '/data/categories.json';
    if(!file_exists($fichier)){
        return [];
    }
    $content = file_get_contents($fichier);
    $read_content = json_decode($content,true);
    return is_array($read_content)? $read_content: [];
}