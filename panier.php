<?php
// TODO 1: Inclure le header
include 'includes/header.php';

// TODO 2: Initialiser une variable $total à 0
$total_general = 0;
?>

<div class="container my-4">
    <h1 class="mb-4">Mon Panier</h1>

    <?php 
    // TODO 3: Vérifier si le panier est vide avec empty()
    if (empty($_SESSION['panier'])): ?>
        <div class="alert alert-info">
            Votre panier est vide. <a href="index.php" class="alert-link">Retourner à la boutique</a> pour ajouter des produits.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th>Action</th> </tr>
                </thead>
                <tbody>
                    <?php 
                    // Boucler sur $_SESSION['panier']
                    foreach ($_SESSION['panier'] as $item): 
                        $sous_total = $item['price'] * $item['quantite'];
                        $total_general += $sous_total;
                    ?>
                        <tr>
                            <td>
                                <img src="<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover;" class="me-2 rounded">
                                <?= htmlspecialchars($item['title']) ?>
                            </td>
                            <td><?= number_format($item['price'], 2) ?> €</td>
                            <td><?= $item['quantite'] ?></td>
                            <td><?= number_format($sous_total, 2) ?> €</td>
                            
                            <td>
                                <a href="actions/supprimer_article.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-dark">
                        <th colspan="3" class="text-end">Total :</th>
                        <th colspan="2"><?= number_format($total_general, 2) ?> €</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Continuer les achats
            </a>
            
            <form action="actions/vider_panier.php" method="POST">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Vider le panier
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>