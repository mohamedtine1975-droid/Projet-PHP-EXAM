<?php
session_start();
require_once '../../database/categorie_db.php';
require_once '../../database/depense_db.php';

include '../../header.php';
include '../../navbar.php';
$categories = getAllCategories();
?>
<div class="container mt-5">
    <h2>Ajouter une dépense</h2>

    <?php if (isset($_SESSION['errors'])): ?>
        <div class="alert alert-danger">
            <?php foreach ($_SESSION['errors'] as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
            <?php unset($_SESSION['errors']); ?>
        </div>
    <?php endif; ?>
       
    <form action="../../actions/depenses/create_action.php" method="POST">
        <div class="mb-3" >
            <label for="montant" class="form-label">Montant</label>
            <input type="number" step="0.01" class="form-control" id="montant" name="montant" >
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description"></textarea>
        </div>
         <div class="mb-3">
            <label for="categorie" class="form-label">Catégorie</label>
            <select class="form-select" id="categorie" name="categorie_id" >
                <option value="">Sélectionnez une catégorie</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?php echo $categorie['id']; ?>"><?php echo $categorie['nom']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" required>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form> 


</div>

<?php include '../../footer.php'; ?>



