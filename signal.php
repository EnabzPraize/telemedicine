<?php

$file = "signals.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $signals = json_decode(file_get_contents($file), true);
    $signals[$data["room"]] = $data;

    file_put_contents($file, json_encode($signals));
    echo json_encode(["status" => "saved"]);
    exit;
}

if (isset($_GET["room"])) {
    $signals = json_decode(file_get_contents($file), true);

    $room = $_GET["room"];

    if (isset($signals[$room])) {
        echo json_encode($signals[$room]);
        unset($signals[$room]); // consume once
        file_put_contents($file, json_encode($signals));
    } else {
        echo json_encode(null);
    }
}