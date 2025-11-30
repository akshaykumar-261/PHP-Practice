<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"));

if (!$data) {
    echo json_encode(["message" => "Invalid Input"]);
    exit;
}

$sql = "INSERT INTO employees (name, address, salary) VALUES ('$data->name', '$data->address', '$data->salary')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Employee Added"]);
} else {
    echo json_encode(["message" => "Insert Failed"]);
}
?>
