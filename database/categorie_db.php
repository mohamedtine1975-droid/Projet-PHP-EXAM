<?php
require 'db_connection.php';
  
function getAllCategories() {
    global $conn;
    $sql = "SELECT * FROM categories";
    $result = $conn->query($sql);
    return $result->fetchAll(PDO::FETCH_ASSOC);
}