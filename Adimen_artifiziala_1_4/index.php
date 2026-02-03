<?php
session_start();
$claveApi = getenv('OPENAI_API_KEY') ?: 'TU_API_KEY_AQUI';
$idAsistente = 'asst_hIg3bOt4rpaHH1RSho2L0a7P';
if (!isset($_SESSION['historial_chat'])) $_SESSION['historial_chat'] = [];

// Función auxiliar para simplificar llamadas a OpenAI
function api($url, $datos = null) {
    global $claveApi;
    $curl = curl_init("https://api.openai.com/v1/$url");
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json", "Authorization: Bearer $claveApi", "OpenAI-Beta: assistants=v2"],
        CURLOPT_CUSTOMREQUEST => $datos !== null ? 'POST' : 'GET',
        CURLOPT_POSTFIELDS => $datos !== null ? json_encode($datos ?: (object)[]) : null
    ]);
    $respuesta = json_decode(curl_exec($curl), true);
    curl_close($curl);
    return $respuesta;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $mensajeUsuario = trim($_POST['mensaje'] ?? '')) {
    // 1. Guardar mensaje usuario
    $_SESSION['historial_chat'][] = ['rol' => 'usuario', 'contenido' => $mensajeUsuario];
    
    // 2. Obtener o crear hilo
    if (empty($_SESSION['id_hilo'])) $_SESSION['id_hilo'] = api('threads', [])['id'];
    $idHilo = $_SESSION['id_hilo'];

    // 3. Enviar mensaje y ejecutar asistente
    api("threads/$idHilo/messages", ['role' => 'user', 'content' => $mensajeUsuario]);
    $ejecucion = api("threads/$idHilo/runs", ['assistant_id' => $idAsistente]);

    // 4. Esperar respuesta (Polling)
    while (api("threads/$idHilo/runs/{$ejecucion['id']}")['status'] !== 'completed') sleep(1);

    // 5. Obtener y guardar respuesta
    $mensajes = api("threads/$idHilo/messages");
    foreach ($mensajes['data'] as $mensajeApi) {
        if ($mensajeApi['role'] === 'assistant') {
            $_SESSION['historial_chat'][] = ['rol' => 'asistente', 'contenido' => $mensajeApi['content'][0]['text']['value']];
            break;
        }
    }
}

if (isset($mensajes)) {
    echo '<pre style="background: #f4f4f4; padding: 15px; border: 1px solid #ddd; overflow-x: auto; margin: 20px;">';
    var_dump($mensajes);
    echo '</pre>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Txatbota</title>
    <style>
        body { font-family: sans-serif; background: #e5ddd5; padding: 20px; margin: 0; }
        .chat { max-width: 600px; margin: 0 auto 20px; display: flex; flex-direction: column; gap: 10px; }
        .msg { padding: 10px 15px; border-radius: 10px; max-width: 80%; word-wrap: break-word; }
        .usuario { background: #dcf8c6; align-self: flex-end; }
        .asistente { background: #fff; align-self: flex-start; }
        form { max-width: 600px; margin: 0 auto; display: flex; gap: 10px; }
        input { flex: 1; padding: 12px; border-radius: 20px; border: 1px solid #ccc; outline: none; }
        button { padding: 10px 20px; border-radius: 20px; border: none; background: #075e54; color: white; cursor: pointer; }
    </style>
</head>
<body>
    <h1 style="text-align: center; color: #075e54;">Txatbota</h1>
    <div class="chat">
        <?php foreach ($_SESSION['historial_chat'] as $mensaje): ?>
            <div class="msg <?= $mensaje['rol'] ?>"><?= nl2br(htmlspecialchars($mensaje['contenido'])) ?></div>
        <?php endforeach; ?>
    </div>
    <form method="POST">
        <input type="text" name="mensaje" placeholder="Mezua..." required autocomplete="off" autofocus>
        <button type="submit">Bidali</button>
    </form>
</body>
</html>