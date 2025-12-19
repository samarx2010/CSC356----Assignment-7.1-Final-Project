<?php
// build a 2D array that will be converted to JSON format
$data = [
['name' => 'Misa Amane', 'value' => 24],
['name' => 'Lawliet AKA L', 'value' => 25]
];

// set the header to json format (this way the browser will treat the file properly)
header(header: 'Content-Type: application/json');

// convert our 2D array of data into json format
echo json_encode(value: $data);
?>