<?php
require 'db_connection.php';


function addDepense($montant, $description, $categorieId, $userId, $date) {
    global $conn;
    $sql = "INSERT INTO depenses (montant, description, categorie_id, user_id, date_depense) VALUES (:montant, :description, :categorie_id, :user_id, :date_depense)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':categorie_id', $categorieId);
    $stmt->bindParam(':montant', $montant);
    $stmt->bindParam(':date_depense', $date);
    $stmt->bindParam(':description', $description);
    return $stmt->execute();
}
function getDepensesByUser($userId) {
    global $conn;
    $sql = "SELECT d.*, c.nom FROM depenses d LEFT JOIN categories c ON d.categorie_id = c.id WHERE d.user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDepensesByUserAndCategorie($userId, $categorieId) {
    global $conn;
    $sql = "SELECT d.*, c.nom FROM depenses d LEFT JOIN categories c ON d.categorie_id = c.id WHERE d.user_id = :user_id AND d.categorie_id = :categorie_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':categorie_id', $categorieId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTotalDepensesByUser($userId) {
    global $conn;
    $sql = "SELECT SUM(montant) as total FROM depenses WHERE user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

function deleteDepense($depenseId) {
    global $conn;
    $sql = "DELETE FROM depenses WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $depenseId);
    return $stmt->execute();
}