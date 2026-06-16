<?php
session_start();

// ─────────────────────────────────────────────
//  HEADERS DE SEGURIDAD HTTP
// ─────────────────────────────────────────────
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store, no-cache, must-revalidate");

// ─────────────────────────────────────────────
//  CONSTANTES
// ─────────────────────────────────────────────
define('CONFIG_PATH',      __DIR__ . '/config.json');
define('LOGIN_ATTEMPTS',   __DIR__ . '/.login_attempts.json');
define('MAX_ATTEMPTS',     5);
define('LOCKOUT_TIME',     900);   // 15 minutos

// ─────────────────────────────────────────────
//  PROTECCIÓN FUERZA BRUTA
// ─────────────────────────────────────────────
function get_attempts(): array {
    if (!file_exists(LOGIN_ATTEMPTS)) return [];
    return json_decode(file_get_contents(LOGIN_ATTEMPTS), true) ?? [];
}

function save_attempts(array $data): void {
    file_put_contents(LOGIN_ATTEMPTS, json_encode($data), LOCK_EX);
}

function is_locked_out(): bool {
    $ip   = md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $data = get_attempts();
    if (!isset($data[$ip])) return false;
    $entry = $data[$ip];
    if ($entry['count'] >= MAX_ATTEMPTS) {
        if ((time() - $entry['last']) < LOCKOUT_TIME) return true;
        // Desbloquear si ya pasó el tiempo
        unset($data[$ip]);
        save_attempts($data);
    }
    return false;
}

function register_failed_attempt(): void {
    $ip   = md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $data = get_attempts();
    $entry = $data[$ip] ?? ['count' => 0, 'last' => 0];
    $entry['count']++;
    $entry['last'] = time();
    $data[$ip] = $entry;
    save_attempts($data);
}

function clear_attempts(): void {
    $ip   = md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $data = get_attempts();
    unset($data[$ip]);
    save_attempts($data);
}

function remaining_lockout(): int {
    $ip   = md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $data = get_attempts();
    if (!isset($data[$ip])) return 0;
    $remaining = LOCKOUT_TIME - (time() - $data[$ip]['last']);
    return max(0, (int)ceil($remaining / 60));
}

// ─────────────────────────────────────────────
//  CARGA DE CONFIG
// ─────────────────────────────────────────────
$config = json_decode(file_get_contents(CONFIG_PATH), true);
$error   = "";
$success = "";

// ─────────────────────────────────────────────
//  LOGOUT
// ─────────────────────────────────────────────
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// ─────────────────────────────────────────────
//  LOGIN
// ─────────────────────────────────────────────
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["password"]) && empty($_SESSION["admin"])) {

    if (is_locked_out()) {
        $mins = remaining_lockout();
        $error = "Demasiados intentos fallidos. Intenta de nuevo en {$mins} minuto(s).";
    } else {
        $submitted = $_POST["password"] ?? "";
        $stored    = $config["admin_password"];

        // Soporte para hash bcrypt o contraseña en texto plano (migración)
        $valid = str_starts_with($stored, '$2y$')
            ? password_verify($submitted, $stored)
            : ($submitted === $stored);

        if ($valid) {
            clear_attempts();
            session_regenerate_id(true);
            $_SESSION["admin"]    = true;
            $_SESSION["admin_ip"] = $_SERVER['REMOTE_ADDR'] ?? '';

            // Migrar contraseña a bcrypt si aún estaba en texto plano
            if (!str_starts_with($stored, '$2y$')) {
                $config["admin_password"] = password_hash($submitted, PASSWORD_BCRYPT);
                file_put_contents(CONFIG_PATH, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
            }
        } else {
            register_failed_attempt();
            $data    = get_attempts();
            $ip      = md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
            $left    = MAX_ATTEMPTS - ($data[$ip]['count'] ?? 0);
            $error   = $left > 0
                ? "Contraseña incorrecta. Intentos restantes: {$left}."
                : "Cuenta bloqueada. Intenta de nuevo en " . LOCKOUT_TIME/60 . " minutos.";
        }
    }
}

// Verificar que la sesión pertenece a la misma IP
if (!empty($_SESSION["admin"]) && ($_SESSION["admin_ip"] ?? '') !== ($_SERVER['REMOTE_ADDR'] ?? '')) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// ─────────────────────────────────────────────
//  GUARDAR CONFIGURACIÓN
// ─────────────────────────────────────────────
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["guardar"]) && !empty($_SESSION["admin"])) {

    // Token CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = "Token de seguridad inválido. Recarga la página e intenta de nuevo.";
    } else {
        $config["nombre_bot"]          = trim($_POST["nombre_bot"]);
        $config["mensaje_bienvenida"]  = trim($_POST["mensaje_bienvenida"]);
        $config["system_prompt"]       = trim($_POST["system_prompt"]);
        $config["contacto"]["correo"]  = trim($_POST["correo"]);
        $config["contacto"]["telefono"]= trim($_POST["telefono"]);
        $config["contacto"]["whatsapp"]= trim($_POST["whatsapp"]);
        $config["contacto"]["sitio_web"]= trim($_POST["sitio_web"]);
        $config["contacto"]["redes"]   = trim($_POST["redes"]);

        if (!empty($_POST["nueva_password"])) {
            $np = trim($_POST["nueva_password"]);
            if (strlen($np) < 8) {
                $error = "La contraseña debe tener al menos 8 caracteres.";
            } else {
                $config["admin_password"] = password_hash($np, PASSWORD_BCRYPT);
            }
        }

        if (!$error) {
            file_put_contents(CONFIG_PATH, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
            $success = "Configuración guardada correctamente.";
            $config  = json_decode(file_get_contents(CONFIG_PATH), true);
        }
    }
}

// Generar token CSRF para el formulario
if (!empty($_SESSION["admin"]) && empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>HAXOF Group - Admin</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; min-height: 100vh; display: flex; justify-content: center; align-items: flex-start; padding: 40px 16px; }
    .card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); width: 100%; max-width: 680px; overflow: hidden; }
    .header { background: #0a0a0a; color: #fff; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; }
    .header h1 { font-size: 16px; font-weight: 600; }
    .header a { font-size: 13px; color: #aaa; text-decoration: none; }
    .header a:hover { color: #fff; }
    .body { padding: 28px 24px; display: flex; flex-direction: column; gap: 20px; }
    .login-box { display: flex; flex-direction: column; gap: 12px; max-width: 320px; margin: 0 auto; padding: 40px 0; }
    .login-box h2 { font-size: 18px; text-align: center; }
    label { font-size: 13px; color: #555; margin-bottom: 4px; display: block; }
    input[type=text], input[type=password], textarea {
      width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px;
      font-size: 14px; font-family: inherit; outline: none;
    }
    input:focus, textarea:focus { border-color: #0a0a0a; }
    textarea { resize: vertical; min-height: 80px; }
    .prompt-area { min-height: 260px; font-size: 13px; }
    .btn { padding: 11px 24px; background: #0a0a0a; color: #fff; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; font-family: inherit; }
    .btn:hover { background: #333; }
    .error { background: #ffeaea; color: #c00; padding: 10px 14px; border-radius: 8px; font-size: 13px; }
    .success { background: #eaffea; color: #080; padding: 10px 14px; border-radius: 8px; font-size: 13px; }
    .section-title { font-size: 13px; font-weight: 600; color: #333; border-bottom: 1px solid #eee; padding-bottom: 8px; }
    .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .field { display: flex; flex-direction: column; gap: 4px; }
    .hint { font-size: 11px; color: #999; margin-top: 2px; }
    .lockout-bar { background: #fff3cd; color: #856404; padding: 10px 14px; border-radius: 8px; font-size: 13px; border: 1px solid #ffc107; }
  </style>
</head>
<body>
<div class="card">
  <div class="header">
    <h1>HAXOF Group · Panel de administración</h1>
    <?php if (!empty($_SESSION["admin"])): ?>
      <a href="?logout=1">Cerrar sesión</a>
    <?php endif; ?>
  </div>

  <?php if (empty($_SESSION["admin"])): ?>
  <div class="body">
    <form method="POST" class="login-box">
      <h2>Acceso administrador</h2>
      <?php if ($error): ?>
        <?php if (is_locked_out()): ?>
          <div class="lockout-bar"><?= htmlspecialchars($error) ?></div>
        <?php else: ?>
          <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
      <?php endif; ?>
      <div class="field">
        <label>Contraseña</label>
        <input type="password" name="password" autofocus placeholder="••••••••"
               <?= is_locked_out() ? 'disabled' : '' ?>>
      </div>
      <button type="submit" class="btn" <?= is_locked_out() ? 'disabled' : '' ?>>Ingresar</button>
    </form>
  </div>

  <?php else: ?>
  <form method="POST">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
  <div class="body">
    <?php if ($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="section-title">Identidad del bot</div>
    <div class="grid2">
      <div class="field">
        <label>Nombre del asistente</label>
        <input type="text" name="nombre_bot" value="<?= htmlspecialchars($config["nombre_bot"]) ?>">
      </div>
      <div class="field">
        <label>Mensaje de bienvenida</label>
        <input type="text" name="mensaje_bienvenida" value="<?= htmlspecialchars($config["mensaje_bienvenida"]) ?>">
      </div>
    </div>

    <div class="section-title">Instrucciones del chatbot (System Prompt)</div>
    <div class="field">
      <label>Aquí defines cómo se comporta el asistente</label>
      <textarea name="system_prompt" class="prompt-area"><?= htmlspecialchars($config["system_prompt"]) ?></textarea>
    </div>

    <div class="section-title">Datos de contacto</div>
    <div class="grid2">
      <div class="field"><label>Correo</label><input type="text" name="correo" value="<?= htmlspecialchars($config["contacto"]["correo"]) ?>"></div>
      <div class="field"><label>Teléfono</label><input type="text" name="telefono" value="<?= htmlspecialchars($config["contacto"]["telefono"]) ?>"></div>
      <div class="field"><label>WhatsApp</label><input type="text" name="whatsapp" value="<?= htmlspecialchars($config["contacto"]["whatsapp"]) ?>"></div>
      <div class="field"><label>Sitio web</label><input type="text" name="sitio_web" value="<?= htmlspecialchars($config["contacto"]["sitio_web"]) ?>"></div>
      <div class="field"><label>Redes sociales</label><input type="text" name="redes" value="<?= htmlspecialchars($config["contacto"]["redes"]) ?>"></div>
    </div>

    <div class="section-title">Seguridad</div>
    <div class="field" style="max-width:320px">
      <label>Nueva contraseña (mínimo 8 caracteres)</label>
      <input type="password" name="nueva_password" placeholder="Nueva contraseña">
      <span class="hint">Las contraseñas se guardan cifradas con bcrypt.</span>
    </div>

    <button type="submit" name="guardar" class="btn">Guardar cambios</button>
  </div>
  </form>
  <?php endif; ?>
</div>
</body>
</html>