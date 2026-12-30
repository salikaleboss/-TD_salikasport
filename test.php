
<?php

header('Content-Type: application/json; charset=utf-8');

$response = [
    "success" => true,
    "message" => "PHP fonctionne correctement",
    "boutique" => "SALIKASPORT"
];

echo json_encode($response);

?>
