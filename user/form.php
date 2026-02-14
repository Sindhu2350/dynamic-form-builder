<?php
include "../config/db.php";

$form_id = $_GET['form_id'];

$form = $conn->query("SELECT * FROM forms WHERE id=$form_id")->fetch_assoc();

$fields = $conn->query("SELECT * FROM form_fields 
    WHERE form_id=$form_id ORDER BY sort_order");
?>

<h2><?php echo $form['form_name']; ?></h2>

<form method="POST" action="submit_form.php">

<input type="hidden" name="form_id" value="<?php echo $form_id; ?>">

<?php while($field = $fields->fetch_assoc()): ?>

<label><?php echo $field['label']; ?></label><br>

<?php
$name = "field_".$field['id'];
$required = $field['required'] ? "required" : "";

switch($field['type']) {

    case "text":
    case "number":
    case "date":
        echo "<input type='".$field['type']."' 
        name='$name' placeholder='".$field['placeholder']."' $required>";
        break;

    case "textarea":
        echo "<textarea name='$name' $required></textarea>";
        break;

    case "dropdown":
        echo "<select name='$name' $required>";
        $options = $conn->query("SELECT * FROM field_options 
            WHERE field_id=".$field['id']);
        while($opt = $options->fetch_assoc()) {
            echo "<option value='".$opt['option_text']."'>
            ".$opt['option_text']."</option>";
        }
        echo "</select>";
        break;

    case "radio":
    case "checkbox":
        $options = $conn->query("SELECT * FROM field_options 
            WHERE field_id=".$field['id']);
        while($opt = $options->fetch_assoc()) {
            echo "<input type='".$field['type']."' 
            name='$name".($field['type']=='checkbox'?"[]":"")."' 
            value='".$opt['option_text']."'>".$opt['option_text'];
        }
        break;
}
?>

<br><br>
<?php endwhile; ?>

<button type="submit">Submit</button>
</form>
