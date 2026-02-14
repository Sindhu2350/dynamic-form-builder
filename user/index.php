<?php include "../config/db.php"; ?>

<h2>Available Forms</h2>

<?php
$result = $conn->query("SELECT * FROM forms");

while ($row = $result->fetch_assoc()) {
    echo "<a href='form.php?form_id=".$row['id']."'>".$row['form_name']."</a><br>";
}
?>
