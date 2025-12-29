<?php
// TODO 1: Démarrer la session
session_start();

// TODO 2: Vérifier que la requête est bien en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // TODO 3: Récupérer les données du formulaire
    $id = $_POST['id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $thumbnail = $_POST['thumbnail'];

    // TODO 4: Vérifier si le produit existe déjà dans le panier
    $produit_existe = false;

    // IMPORTANT: Utilisez &$item (par référence) pour modifier directement la quantité
    foreach ($_SESSION['panier'] as &$item) {
        if ($item['id'] == $id) {
            $item['quantite'] += 1; // Incrémenter la quantité
            $produit_existe = true;
            break;
        }
    }

    // TODO 5: Si le produit n'existe pas, l'ajouter au panier
    if (!$produit_existe) {
        $_SESSION['panier'][] = [
            'id' => $id,
            'title' => $title,
            'price' => $price,
            'thumbnail' => $thumbnail,
            'quantite' => 1
        ];
    }
}

// TODO 6: Rediriger vers la page précédente
header('Location: ' . $_SERVER['HTTP_REFERER'] . '&added=1');
exit();
?>