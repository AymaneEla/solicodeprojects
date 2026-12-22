<?php
require_once 'functions.php';


$profile = get_profile();


$navigation=get_navigation();

$projects=get_projects();

require 'index-tamplate.php';