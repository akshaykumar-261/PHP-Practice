<?php
header("Content-Type: application/json");
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM employees WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Employee Deleted"]);
} else {
    echo json_encode(["message" => "Delete Failed"]);
}
?>
