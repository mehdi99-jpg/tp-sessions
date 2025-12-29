<?php
session_start();
// TODO 2: Réaffecter un tableau vide
$_SESSION['panier'] = [];
// TODO 3: Rediriger
header('Location: ../panier.php');
exit();
?>