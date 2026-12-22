<?php


function get_name($name){
    $fichier = __DIR__ . '/data/'. $name;
    if(!file_exists($fichier)){
        return [];
    }
    $content = file_get_contents($fichier);
    $read = json_decode($content,true);
    return is_array($read)?$read: [];
}

function get_profile(){
    return get_name('profile.json');
}
function get_navigation(){
    return get_name('navigation.json');
}
function get_projects(){
    return get_name('projects.json');
}