<?php
include "config.php";
$title = $_POST['title'];

$conn->query("INSERT INTO todos (title) VALUES ('$title')");

echo json_encode(["status"=>true, "message"=>"Added"]);
?>