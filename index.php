<?php
session_start();
$index = true;
include 'header.php'; 
include 'navbar.php';
?>
<main>
    <div class="container">
        <h1>
            <?php
            if (isset($_SESSION['user_id'])) {
                echo "Bienvenue sur votre tableau de bord, " .  $_SESSION['user_prenom'] . " " . $_SESSION['user_nom'] . "!";
            } else {
                echo "Bienvenue sur L2GL APP! Veuillez vous connecter pour gérer vos dépenses.";
            }
            ?>
        </h1>
    </div>
</main>

<?php include 'footer.php'; ?>