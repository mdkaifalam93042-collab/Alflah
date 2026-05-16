<?php

require '../../config/config.php';

$db = new dbClass();

// Check if slug column exists
$query = "SHOW COLUMNS FROM pdf_items LIKE 'slug'";
$result = $db->getData($query);

if (!$result) {
    // Add slug column if it doesn't exist
    $alterQuery = "ALTER TABLE pdf_items ADD COLUMN slug VARCHAR(255) UNIQUE AFTER id";
    $db->execute($alterQuery);
    echo "Slug column added successfully.";
} else {
    echo "Slug column already exists.";
}

?>
