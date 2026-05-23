<?php
$base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$dossierPublic = rtrim($base, '/') . '/public';

require_once "includes/header.php";
require_once "includes/navbar.php";
require_once "includes/sidebar.php";

$page = $_GET['page'] ?? 'accueil';
$page = preg_replace('/[^a-z0-9_]/', '', strtolower($page));

$path = "pages/$page.php";
if (file_exists($path)) {
    require $path;
} else {
    require "pages/erreur404.php";
}

require_once "includes/footer.php";
?>
