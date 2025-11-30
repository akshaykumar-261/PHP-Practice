<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$sql = "UPDATE employees 
        SET name='$data->name', address='$data->address', salary='$data->salary'
        WHERE id=$data->id";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Employee Updated"]);
} else {
    echo json_encode(["message" => "Update Failed"]);
}
?>
