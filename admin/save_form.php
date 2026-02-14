<?php
include "../config/db.php";

$form_name = $_POST['form_name'];

$conn->query("INSERT INTO forms (form_name) VALUES ('$form_name')");
$form_id = $conn->insert_id;

foreach ($_POST['fields'] as $field) {

    $label = $field['label'];
    $type = $field['type'];
    $required = isset($field['required']) ? 1 : 0;
    $placeholder = $field['placeholder'];
    $sort_order = $field['sort_order'];

    $conn->query("INSERT INTO form_fields 
        (form_id,label,type,required,placeholder,sort_order)
        VALUES
        ('$form_id','$label','$type','$required','$placeholder','$sort_order')");

    $field_id = $conn->insert_id;

    if (!empty($field['options']) && 
        in_array($type, ['dropdown','checkbox','radio'])) {

        $options = explode(",", $field['options']);

        foreach ($options as $option) {
            $option = trim($option);
            $conn->query("INSERT INTO field_options 
                (field_id,option_text)
                VALUES ('$field_id','$option')");
        }
    }
}

echo "Form Created Successfully!";
?>
