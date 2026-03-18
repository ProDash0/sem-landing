<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leadsFile = __DIR__ . '/admin/leads.json';
    
    $newLead = [
        "id" => uniqid(),
        "ticket_form_id" => $_POST['ticket_form_id'] ?? '',
        "email" => $_POST['request']['anonymous_requester_email'] ?? '',
        "phone" => $_POST['request']['custom_fields']['32559031982989'] ?? '',
        "name" => $_POST['request']['custom_fields']['27667862404749'] ?? '',
        "address" => $_POST['request']['custom_fields']['23858051302413'] ?? '',
        "volume" => $_POST['request']['custom_fields']['volume_concreto'] ?? '',
        "schedule" => $_POST['request']['custom_fields']['data_horario'] ?? '',
        "pump" => $_POST['request']['custom_fields']['necessita_bomba'] ?? '',
        "description" => $_POST['request']['description'] ?? '',
        "date" => date('Y-m-d H:i:s'),
        "status" => "Novo"
    ];

    $leads = [];
    if (file_exists($leadsFile)) {
        $leads = json_decode(file_get_contents($leadsFile), true) ?? [];
    }

    array_unshift($leads, $newLead);
    file_put_contents($leadsFile, json_encode($leads, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    header("Location: index.php?success=1");
    exit();
}
?>
