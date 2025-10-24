<?php
$title = 'Internet Joke Database'; // Change homepage title/header
ob_start();
include 'templates/home.html.php'; // This connects to a home template file
$output = ob_get_clean();
include 'templates/layout.html.php'; // THis connects to a layout template file
?>