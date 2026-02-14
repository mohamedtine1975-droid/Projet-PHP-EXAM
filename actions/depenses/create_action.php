<?php
require_once '../../database/depense_db.php';
session_start();
$errors=[];

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../views/auth/login.php');
    $errors[] = "Vous devez être connecté pour ajouter une dépense.";
    $_SESSION['errors'] = $errors;
    exit();
}   

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $categorieId = $_POST['categorie_id'];
    $montant = $_POST['montant'];
    $date = $_POST['date'];
    $description = $_POST['description'];

    if (empty($montant) || $montant <= 0 || empty($categorieId) || empty($date)) {
        $errors[] = "Tous les champs sont obligatoires et le montant doit être supérieur à zéro.";
    }

    if (empty($errors)) {
        if (addDepense($montant, $description, $categorieId, $userId, $date)) { 
            header('Location: ../../views/depenses/index.php');
            exit();
        } else {
            $errors[] = "Erreur lors de l'ajout de la dépense.";
        }
    }

    $_SESSION['errors'] = $errors;
    header('Location: ../../views/depenses/create.php');
}