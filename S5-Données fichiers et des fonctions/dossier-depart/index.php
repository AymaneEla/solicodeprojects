<?php
// S4 : Tableaux en dur (Pas de base de données, pas de fonctions)

require_once 'fonctions.php';
$articles = get_derniers_article();

$categories = get_categories();

require 'index-template.php';
?>