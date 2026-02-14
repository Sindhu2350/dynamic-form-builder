<?php
include "../config/db.php";

$form_id = $_POST['form_id'];
$user_id = 1; // dummy user

$conn->query("INSERT INTO form_responses (form_id,user_id) 
VALUES ('$form_id','$user_id')");

$response_id = $conn->insert_id;

$fields = $conn->query("SELECT * FROM form_fields 
WHERE form_id=$form_id");

while($field = $fields->fetch_assoc()) {

    $field_name = "field_".$field['id'];

    if($field['required'] && empty($_POST[$field_name])) {
        die("Required field missing: ".$field['label']);
    }

    $value = "";

    if(isset($_POST[$field_name])) {
        if(is_array($_POST[$field_name])) {
            $value = implode(",", $_POST[$field_name]);
        } else {
            $value = $_POST[$field_name];
        }
    }

    $stmt = $conn->prepare("INSERT INTO form_response_values 
    (response_id,field_id,value) VALUES (?,?,?)");
    $stmt->bind_param("iis",$response_id,$field['id'],$value);
    $stmt->execute();
}

echo "Form Submitted Successfully!";
?>
