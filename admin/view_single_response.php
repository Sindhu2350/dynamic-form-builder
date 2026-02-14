<?php
include "../config/db.php";

$response_id = $_GET['response_id'];

$values = $conn->query("
SELECT ff.label, frv.value
FROM form_response_values frv
JOIN form_fields ff ON ff.id = frv.field_id
WHERE frv.response_id = $response_id
");

echo "<h2>Submission Details</h2>";

while($row = $values->fetch_assoc()) {
    echo "<b>".$row['label']."</b> : ".$row['value']."<br><br>";
}
?>
