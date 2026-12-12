<?php
include('connection.php');

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=applications_" . date("Y-m-d") . ".xls");

// Define fields to convert 0/1 to Yes/No
$booleanFields = [
    'sinhala_reading', 'sinhala_writing', 'sinhala_speaking',
    'english_reading', 'english_writing', 'english_speaking',
    'tamil_reading', 'tamil_writing', 'tamil_speaking',
    'other_reading', 'other_writing', 'other_speaking',
    'is_citizen', 'work_authorized', 'employed_before',
    'crime_convicted', 'contact_reference1', 'contact_reference2',
    'declaration_agreed'
];

// Fields to exclude from export (e.g., file paths)
$excludeFields = [
    'nic_file_path', 'ol_doc_path', 'al_first_doc_path', 'al_final_doc_path',
    'option1_file_path', 'option2_file_path'
];

// Function to convert 0/1 to Yes/No
function displayYesNo($value) {
    if ($value === '1' || $value === 1) return 'Yes';
    if ($value === '0' || $value === 0) return 'No';
    return '';
}


// Fetch records
$result = $con->query("SELECT * FROM applications");

$firstRow = true;
echo "<table border='1'>";

while ($row = $result->fetch_assoc()) {
    if ($firstRow) {
        echo "<tr>";
        foreach ($row as $col => $val) {
            if (!in_array($col, $excludeFields)) {
                echo "<th>" . htmlspecialchars($col) . "</th>";
            }
        }
        echo "</tr>";
        $firstRow = false;
    }

    echo "<tr>";
    foreach ($row as $key => $val) {
        if (!in_array($key, $excludeFields)) {
     if (in_array($key, $booleanFields)) {
    $val = ($val === '' || $val === null) ? '' : displayYesNo($val);
}


            echo "<td>" . htmlspecialchars($val ?? '') . "</td>";
        }
    }
    echo "</tr>";
}

echo "</table>";
exit;
?>
