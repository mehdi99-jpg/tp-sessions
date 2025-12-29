<?php
session_start();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    foreach ($_SESSION['panier'] as $index => $item) {
        if ($item['id'] == $id) {
            unset($_SESSION['panier'][$index]);
            break;
        }
    }
    
    $_SESSION['panier'] = array_values($_SESSION['panier']);
}
header('Location: ../panier.php');
exit();