<?php include "../config/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Form</title>
</head>
<body>

<h2>Create New Form</h2>

<form method="POST" action="save_form.php">

    <label>Form Name:</label>
    <input type="text" name="form_name" required><br><br>

    <div id="fields_container"></div>

    <button type="button" onclick="addField()">Add Field</button>
    <br><br>
    <button type="submit">Save Form</button>

</form>

<script>
let fieldCount = 0;

function addField() {
    fieldCount++;
    let html = `
    <div>
        <hr>
        <label>Field Label:</label>
        <input type="text" name="fields[${fieldCount}][label]" required>

        <label>Type:</label>
        <select name="fields[${fieldCount}][type]">
            <option value="text">Text</option>
            <option value="textarea">Textarea</option>
            <option value="number">Number</option>
            <option value="date">Date</option>
            <option value="dropdown">Dropdown</option>
            <option value="checkbox">Checkbox</option>
            <option value="radio">Radio</option>
        </select>

        <label>Required:</label>
        <input type="checkbox" name="fields[${fieldCount}][required]" value="1">

        <label>Placeholder:</label>
        <input type="text" name="fields[${fieldCount}][placeholder]">

        <label>Sort Order:</label>
        <input type="number" name="fields[${fieldCount}][sort_order]">

        <label>Options (comma separated):</label>
        <input type="text" name="fields[${fieldCount}][options]">
    </div>
    `;
    document.getElementById("fields_container").insertAdjacentHTML('beforeend', html);
}
</script>

</body>
</html>
