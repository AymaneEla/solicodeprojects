<?php

require_once 'fonctions.php';

$profile    = get_profile();
$navigation = get_navigation();
$skills     = get_skills();

require 'index-template.php';
