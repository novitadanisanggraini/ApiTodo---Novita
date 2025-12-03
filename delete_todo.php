<?php
header('Content-Type: application/json');
include "config.php";

$id = $_POST['id'] ?? 0;

if ($id == 0) {
    echo json_encode(["status" => false, "message" => "ID kosong"]);
    exit;
}

$conn->query("DELETE FROM todos WHERE id = $id");

echo json_encode(["status" => true, "message" => "Data dihapus"]);
?>