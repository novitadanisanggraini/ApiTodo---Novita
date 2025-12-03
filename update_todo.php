<?php
header('Content-Type: application/json');
include "config.php";

$id = $_POST['id'] ?? 0;
$title = $_POST['title'] ?? "";

if ($id == 0 || trim($title) == "") {
    echo json_encode(["status" => false, "message" => "Data tidak lengkap"]);
    exit;
}

$conn->query("UPDATE todos SET title='$title' WHERE id=$id");

echo json_encode(["status" => true, "message" => "Data diperbarui"]);
?>