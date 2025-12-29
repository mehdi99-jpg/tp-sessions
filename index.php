<?php
// TODO 1: Inclure le fichier header.php
include 'includes/header.php';

// TODO 2: Récupérer les produits depuis l'API
$url = "https://dummyjson.com/products?limit=30";
$data_json = file_get_contents($url);
$data = json_decode($data_json, true);

// Les produits sont dans $data['products']
$produits = $data['products'];
?>

<div class="container my-4">
    <h1 class="mb-4">Nos Produits</h1>
    <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Succès !</strong> Produit ajouté au panier.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

    <div class="row">
        <?php 
        // TODO 3: Boucler sur les produits avec foreach
        foreach ($produits as $produit): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <img src="<?= $produit['thumbnail'] ?>" 
                         class="card-img-top" 
                         style="height: 200px; object-fit: cover;" 
                         alt="<?= $produit['title'] ?>">
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $produit['title'] ?></h5>
                        <p class="card-text text-muted small">
                            <?= substr($produit['description'], 0, 100) ?>...
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="h5 mb-0"><?= $produit['price'] ?> €</span>
                            
                            <form action="actions/ajouter_panier.php" method="POST">
                                <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                                <input type="hidden" name="title" value="<?= $produit['title'] ?>">
                                <input type="hidden" name="price" value="<?= $produit['price'] ?>">
                                <input type="hidden" name="thumbnail" value="<?= $produit['thumbnail'] ?>">
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-cart-plus"></i> Ajouter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>