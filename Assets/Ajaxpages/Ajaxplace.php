<?php
include("../Connection/Connection.php");

$district_id = isset($_GET["did"]) ? (int)$_GET["did"] : 0;

echo '<option value="">--- Select Place ---</option>';

$sel = "SELECT * FROM tbl_place WHERE district_id = '$district_id'";
$re = $conn->query($sel);

while ($row = $re->fetch_assoc()) {
    echo '<option value="' . htmlspecialchars($row["place_id"]) . '">' . htmlspecialchars($row["place_name"]) . '</option>';
}
?>
