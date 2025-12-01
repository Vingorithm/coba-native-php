<?php

// Ini buat helper aja sih sebenernya, misal mau ngambil data json, nanti pake dibawah ini
function response_json($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit();
}

function view($path, $data = []) {
    extract($data);
    include __DIR__ . '/../views/' . $path . '.php';
}
