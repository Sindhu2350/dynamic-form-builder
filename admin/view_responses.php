<?php
include "../config/db.php";

if (!isset($_GET['form_id']) || empty($_GET['form_id'])) {
    die("Form ID is missing.");
}

$form_id = (int) $_GET['form_id'];

$responses = $conn->query("SELECT * FROM form_responses WHERE form_id = $form_id");

if ($responses->num_rows == 0) {
    echo "No submissions found.";
    exit;
}

while($row = $responses->fetch_assoc()) {
    echo "<a href='view_single_response.php?response_id=".$row['id']."'>
    View Submission #".$row['id']."</a><br>";
}
?>
