<?php
session_start();    
require_once '../../database/depense_db.php';
include '../../header.php';
include '../../navbar.php';
$depense = true;

$depenses = getDepensesByUser($_SESSION['user_id']);
?>

<div class="container mt-5">
    <h2>Mes Dépenses</h2>
    <a href="create.php" class="btn btn-primary mb-3">Ajouter une dépense</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Catégorie</th>
                <th>Montant (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($depenses as $depense): ?>
                <tr>
                    <td><?php echo htmlspecialchars($depense['date_depense']); ?></td>
                    <td><?php echo htmlspecialchars($depense['description']); ?></td>
                    <td><?php echo htmlspecialchars($depense['nom']); ?></td> 
                    <td><?php echo htmlspecialchars($depense['montant']); ?></td>
                      <td>
                        <form action="../../actions/depenses/delete_action.php" method="POST">
                            <input type="hidden" name="depense_id" value="<?php echo $depense['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h4>Total des Dépenses: <?php echo getTotalDepensesByUser($_SESSION['user_id']); ?> FCFA</h4>

    <h3>Filtrer par Catégorie</h3>
    <form method="GET" action="">
        <div class="mb-3">
            <label for="categorie_id" class="form-label">Catégorie</label>
            <select class="form-select" id="categorie_id" name="categorie_id">
                <option value="">Toutes les catégories</option>
                <?php
                require_once '../../database/categorie_db.php';
                $categories = getAllCategories();
                foreach ($categories as $categorie): ?>
                    <option value="<?php echo $categorie['id']; ?>" <?php if (isset($_GET['categorie_id']) && $_GET['categorie_id'] == $categorie['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($categorie['nom']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-secondary">Filtrer</button>
    </form>
    <?php
    if (isset($_GET['categorie_id']) && !empty($_GET['categorie_id']))
    {
        $categorieId = $_GET['categorie_id'];
        $totalParCategorie = getDepensesByUserAndCategorie($_SESSION['user_id'], $categorieId);
       // affichage sous forme de tableau
       echo "<h4>Dépenses pour la catégorie sélectionnée:</h4>";
       echo "<table class='table table-striped'>";
       echo "<thead><tr><th>Date</th><th>Description</th><th>Montant (FCFA)</th></tr></thead>";
       echo "<tbody>";
       foreach ($totalParCategorie as $depense) {
           echo "<tr>";
           echo "<td>" . htmlspecialchars($depense['date_depense']) . "</td>";
           echo "<td>" . htmlspecialchars($depense['description']) . "</td>";
           echo "<td>" . htmlspecialchars($depense['montant']) . "</td>";
           echo "</tr>";
       }
       echo "</tbody></table>";
    }
    ?>
</div>
<?php include '../../footer.php'; ?>



