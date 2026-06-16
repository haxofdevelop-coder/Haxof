<?php
// ============================================================
//  HAXOF GROUP — enviarcomentario.php
// ============================================================

require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido.']);
    exit;
}

// ── Recoger y sanear datos ──────────────────────────────────
$nombre    = trim($_POST['nombre']   ?? '');
$email     = trim($_POST['email']    ?? '');
$empresa   = trim($_POST['empresa']  ?? '');
$telefono  = trim($_POST['telefono'] ?? '');
$mensaje   = trim($_POST['mensaje']  ?? '') ?: null;
$recaptcha = trim($_POST['g-recaptcha-response'] ?? '');

// ── Validaciones ────────────────────────────────────────────
if (!$nombre || !$email || !$empresa || !$telefono) {
    echo json_encode(['success' => false, 'error' => 'Nombre, correo, empresa y teléfono son obligatorios.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'El correo electrónico no es válido.']);
    exit;
}

// ── Verificar reCAPTCHA ─────────────────────────────────────
$secretKey  = '6Ld7UNksAAAAAMOxFCwjeA-JIJ7Fk1KbQv57_r2T';
$isLocalhost = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']);

if (!$isLocalhost) {
    // Producción: validar con Google
    if (!$recaptcha) {
        echo json_encode(['success' => false, 'error' => 'Captcha requerido.']);
        exit;
    }

    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'secret'   => $secretKey,
            'response' => $recaptcha,
        ]),
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT        => 10,
    ]);
    $verify        = curl_exec($ch);
    $captchaResult = json_decode($verify, true);

    if (empty($captchaResult['success'])) {
        echo json_encode(['success' => false, 'error' => 'Verificación de captcha fallida.']);
        exit;
    }
}
// En localhost se omite la validación del captcha

// ── Llamar al procedimiento almacenado ──────────────────────
try {
    $pdo = getDB();
    $ip  = $_SERVER['REMOTE_ADDR'] ?? null;

    $stmt = $pdo->prepare("CALL sp_insertar_contacto(:nombre, :email, :empresa, :telefono, :mensaje, :ip)");
    $stmt->execute([
        ':nombre'   => $nombre,
        ':email'    => $email,
        ':empresa'  => $empresa,
        ':telefono' => $telefono,
        ':mensaje'  => $mensaje,
        ':ip'       => $ip,
    ]);

    $row = $stmt->fetch();

    echo json_encode([
        'success'     => true,
        'id_contacto' => $row['id_contacto'] ?? null,
        'message'     => 'Gracias por contactarnos. Te responderemos pronto.'
    ]);

} catch (PDOException $e) {
    error_log('Error al guardar contacto: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'No se pudo guardar el mensaje. Intenta de nuevo.']);
}