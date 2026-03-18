<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $leadsFile = __DIR__ . '/admin/leads.json';
    $idToDelete = $_POST['id'];

    if (file_exists($leadsFile)) {
        $leads = json_decode(file_get_contents($leadsFile), true) ?? [];
        $leads = array_filter($leads, function($l) use ($idToDelete) {
            return $l['id'] !== $idToDelete;
        });
        file_put_contents($leadsFile, json_encode(array_values($leads), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Arquivo não encontrado"]);
    }
    exit();
}
?>
