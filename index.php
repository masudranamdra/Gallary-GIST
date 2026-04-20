<?php
$page = $_GET['page'] ?? 'home';

$allowed_pages = ['home', 'gallery', 'about', 'contact', 'blog', 'updete'];

if(!in_array($page, $allowed_pages)){
    include('404.php');
    exit;
}

include('partials/header.php');
include($page . '.php');
include('partials/footer.php');
?>

