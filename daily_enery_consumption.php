<?php
header("Content-Type: application/json");

include('db.php');

$result = mysqli_query($con, "SELECT * FROM `daily_energy_consumption`");

if (!$result) {
    die(json_encode(["error" => mysqli_error($con)]));
}

$data = [];
while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
    $data[] = $row;
}

echo json_encode($data);
mysqli_close($con);
?>
