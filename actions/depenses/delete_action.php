<?php
require_once '../../database/depense_db.php';
session_start();
//suppression de la dépense
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../views/auth/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $depense_id = $_POST['depense_id'];
    deleteDepense($depense_id);
    header('Location: ../../views/depenses/index.php');
    exit();
}
    