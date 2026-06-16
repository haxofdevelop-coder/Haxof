<?php
// ─────────────────────────────────────────────
//  CONFIGURACIÓN
// ─────────────────────────────────────────────
$config  = json_decode(file_get_contents(__DIR__ . '/config.json'), true);

// API key desde variable de entorno (nunca hardcodeada)
$api_key = getenv('GROQ_API_KEY');
if (!$api_key) {
    // Fallback: leer de archivo .env si existe
    if (file_exists(__DIR__ . '/.env')) {
        foreach (file(__DIR__ . '/.env') as $line) {
            if (str_starts_with(trim($line), 'GROQ_API_KEY=')) {
                $api_key = trim(explode('=', $line, 2)[1]);
                break;
            }
        }
    }
}

$api_url = "https://api.groq.com/openai/v1/chat/completions";

// ─────────────────────────────────────────────
//  CONSTANTES DE SEGURIDAD
// ─────────────────────────────────────────────
define('MAX_MSG_LENGTH',    800);   // Caracteres máximos por mensaje
define('MAX_HISTORY_TURNS', 4);    // Máximo de pares user/assistant en historial
define('RATE_LIMIT_MAX',    30);    // Mensajes máximos por ventana
define('RATE_LIMIT_WINDOW', 600);   // Ventana en segundos (10 minutos)
define('BRUTE_FORCE_FILE',  __DIR__ . '/.rate_limits.json');

// ─────────────────────────────────────────────
//  RATE LIMITING POR IP
// ─────────────────────────────────────────────
function check_rate_limit(): bool {
    $ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key  = md5($ip);
    $data = [];

    if (file_exists(BRUTE_FORCE_FILE)) {
        $data = json_decode(file_get_contents(BRUTE_FORCE_FILE), true) ?? [];
    }

    $now    = time();
    $window = $data[$key] ?? ['count' => 0, 'start' => $now];

    // Resetear si la ventana ya expiró
    if (($now - $window['start']) > RATE_LIMIT_WINDOW) {
        $window = ['count' => 0, 'start' => $now];
    }

    $window['count']++;
    $data[$key] = $window;
    file_put_contents(BRUTE_FORCE_FILE, json_encode($data), LOCK_EX);

    return $window['count'] <= RATE_LIMIT_MAX;
}

// ─────────────────────────────────────────────
//  SANITIZACIÓN DEL HISTORIAL
// ─────────────────────────────────────────────
function sanitize_history(array $raw): array {
    $clean = [];
    $roles = ['user', 'assistant'];

    foreach ($raw as $msg) {
        if (!isset($msg['role'], $msg['content'])) continue;
        if (!in_array($msg['role'], $roles, true)) continue;

        $content = trim((string)$msg['content']);
        if ($content === '') continue;

        // Truncar mensajes individuales muy largos en historial
        $content = substr($content, 0, MAX_MSG_LENGTH * 2);

        $clean[] = ['role' => $msg['role'], 'content' => $content];
    }

    // Limitar a los últimos N turnos (cada turno = 1 user + 1 assistant)
    $max = MAX_HISTORY_TURNS * 2;
    if (count($clean) > $max) {
        $clean = array_slice($clean, -$max);
    }

    return $clean;
}

// ─────────────────────────────────────────────
//  LÓGICA PRINCIPAL POST
// ─────────────────────────────────────────────
$historial   = [];
$respuesta   = null;
$rate_limited = false;
$error_msg   = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Rate limiting
    if (!check_rate_limit()) {
        $rate_limited = true;
        $respuesta = "Has enviado demasiados mensajes. Por favor espera unos minutos e intenta de nuevo.";
    } else {

        // 2. Validar y sanitizar mensaje
        $mensaje = trim($_POST["mensaje"] ?? "");

        if (strlen($mensaje) > MAX_MSG_LENGTH) {
            $mensaje = substr($mensaje, 0, MAX_MSG_LENGTH);
        }

        // 3. Sanitizar historial recibido desde el cliente
        $historial_raw = json_decode($_POST["historial"] ?? "[]", true);
        if (!is_array($historial_raw)) $historial_raw = [];
        $historial = sanitize_history($historial_raw);

        if ($mensaje !== '') {
            $historial[] = ["role" => "user", "content" => $mensaje];

            $messages = array_merge(
                [["role" => "system", "content" => $config["system_prompt"]]],
                $historial
            );

            $payload = json_encode([
                "model"       => "llama-3.3-70b-versatile",
                "messages"    => $messages,
                "max_tokens"  => 500,
                "temperature" => 0.3   // Menor temperatura = respuestas más controladas
            ]);

            $ch = curl_init($api_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST,           true);
            curl_setopt($ch, CURLOPT_POSTFIELDS,     $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "Authorization: Bearer " . $api_key
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // TODO: true en produccion con certs configurados
            curl_setopt($ch, CURLOPT_TIMEOUT,        15);      // Timeout 15s
            $result = curl_exec($ch);
            $cerror = curl_error($ch);
            

            $data = json_decode($result, true);

            if ($cerror) {
                // Rechazo selectivo: solo este mensaje falla, la sesión sigue activa
                $respuesta = "Error de conexión. Por favor intenta de nuevo.";
                // Quitar el mensaje del usuario del historial para no corromperlo
                array_pop($historial);
            } elseif (isset($data["error"])) {
                $respuesta = "No pude procesar tu mensaje. Por favor intenta de nuevo.";
                array_pop($historial);
            } else {
                $respuesta = $data["choices"][0]["message"]["content"] ?? "Sin respuesta.";
                $historial[] = ["role" => "assistant", "content" => $respuesta];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>HAX</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    * { box-sizing:border-box; margin:0; padding:0; }

    body {
      font-family:'Inter','Segoe UI',system-ui,sans-serif;
      background:#0a0e17;
      color:#fff;
      height:100vh;
      display:flex;
      flex-direction:column;
      overflow:hidden;
    }

    #messages {
      flex:1;
      overflow-y:auto;
      padding:16px 14px;
      display:flex;
      flex-direction:column;
      gap:10px;
      scroll-behavior:smooth;
    }
    #messages::-webkit-scrollbar { width:4px; }
    #messages::-webkit-scrollbar-track { background:transparent; }
    #messages::-webkit-scrollbar-thumb {
      background:rgba(52,134,255,.35);
      border-radius:4px;
    }

    .bot-label {
      font-size:10px; color:#8892a4;
      letter-spacing:.04em; padding-left:4px;
      margin-bottom:-4px;
    }

    .msg {
      max-width:82%; padding:10px 14px;
      border-radius:14px; font-size:13.5px;
      line-height:1.55; word-break:break-word;
      animation:fadeUp .25s ease both;
    }
    .msg.bot {
      align-self:flex-start;
      background:#1a2236;
      border:1px solid rgba(52,134,255,.18);
      color:#e2e8f0;
      border-bottom-left-radius:4px;
    }
    .msg.user {
      align-self:flex-end;
      background:linear-gradient(135deg,#3486FF,#8338EC);
      color:#fff;
      border-bottom-right-radius:4px;
      box-shadow:0 0 14px rgba(52,134,255,.35);
    }
    .msg.error {
      align-self:flex-start;
      background:#1a1a2e;
      border:1px solid rgba(255,80,80,.3);
      color:#ff9999;
      border-bottom-left-radius:4px;
    }

    .typing {
      align-self:flex-start;
      display:flex; gap:5px;
      padding:12px 16px;
      background:#1a2236;
      border:1px solid rgba(52,134,255,.18);
      border-radius:14px 14px 14px 4px;
      animation:fadeUp .2s ease both;
    }
    .typing span {
      width:7px; height:7px;
      background:#3486FF; border-radius:50%;
      animation:bounce 1.2s ease-in-out infinite;
    }
    .typing span:nth-child(2){ animation-delay:.2s; }
    .typing span:nth-child(3){ animation-delay:.4s; }

    #chat-form {
      display:flex;
      align-items:flex-end;
      gap:8px;
      padding:10px 12px;
      border-top:1px solid rgba(52,134,255,.14);
      background:#0d1220;
      flex-shrink:0;
    }

    #mensaje {
      flex:1;
      padding:10px 14px;
      background:#111827;
      border:1px solid rgba(52,134,255,.25);
      border-radius:14px;
      color:#fff;
      font-size:13px;
      font-family:inherit;
      outline:none;
      resize:none;
      overflow-y:auto;
      min-height:40px;
      max-height:120px;
      line-height:1.5;
      transition:border-color .2s, box-shadow .2s;
      scrollbar-width:none;
    }
    #mensaje::-webkit-scrollbar { display:none; }
    #mensaje::placeholder { color:#4b5563; }
    #mensaje:focus {
      border-color:rgba(52,134,255,.55);
      box-shadow:0 0 0 3px rgba(52,134,255,.12);
    }

    #char-counter {
      font-size:10px;
      color:#4b5563;
      text-align:right;
      padding: 0 4px 4px 0;
      flex-shrink:0;
      align-self:flex-end;
      margin-bottom:12px;
    }
    #char-counter.warn { color:#f59e0b; }
    #char-counter.over { color:#ef4444; }

    #send-btn {
      width:40px; height:40px; border-radius:50%;
      background:linear-gradient(135deg,#3486FF,#8338EC);
      border:none; cursor:pointer;
      display:flex; align-items:center; justify-content:center;
      flex-shrink:0;
      align-self:flex-end;
      box-shadow:0 0 14px rgba(52,134,255,.4);
      transition:transform .2s, box-shadow .2s;
    }
    #send-btn:hover {
      transform:scale(1.1);
      box-shadow:0 0 22px rgba(52,134,255,.65);
    }
    #send-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; }
    #send-btn svg { width:18px; height:18px; fill:none; }

    @keyframes fadeUp {
      from { opacity:0; transform:translateY(8px); }
      to   { opacity:1; transform:translateY(0); }
    }
    @keyframes bounce {
      0%,60%,100%{ transform:translateY(0); }
      30%        { transform:translateY(-6px); }
    }
  </style>
</head>
<body>

<div id="messages">
  <span class="bot-label"><?= htmlspecialchars($config["nombre_bot"]) ?></span>
  <div class="msg bot"><?= htmlspecialchars($config["mensaje_bienvenida"]) ?></div>

  <?php foreach ($historial as $msg): ?>
    <?php if ($msg["role"] === "assistant"): ?>
      <span class="bot-label"><?= htmlspecialchars($config["nombre_bot"]) ?></span>
      <div class="msg bot"><?= nl2br(htmlspecialchars($msg["content"])) ?></div>
    <?php elseif ($msg["role"] === "user"): ?>
      <div class="msg user"><?= nl2br(htmlspecialchars($msg["content"])) ?></div>
    <?php endif; ?>
  <?php endforeach; ?>

  <?php if ($rate_limited): ?>
    <span class="bot-label"><?= htmlspecialchars($config["nombre_bot"]) ?></span>
    <div class="msg error"><?= htmlspecialchars($respuesta) ?></div>
  <?php endif; ?>
</div>

<form method="POST" id="chat-form" autocomplete="off">
  <input type="hidden" name="historial" id="historial-input"
         value="<?= htmlspecialchars(json_encode($historial)) ?>">
  <textarea name="mensaje" id="mensaje"
            placeholder="Escribe tu consulta…"
            rows="1"
            maxlength="<?= MAX_MSG_LENGTH ?>"
            autofocus></textarea>
  <span id="char-counter">0 / <?= MAX_MSG_LENGTH ?></span>
  <button type="submit" id="send-btn" <?= $rate_limited ? 'disabled' : '' ?> aria-label="Enviar">
    <svg viewBox="0 0 24 24" stroke="#fff" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round">
      <line x1="22" y1="2" x2="11" y2="13"></line>
      <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
    </svg>
  </button>
</form>

<script>
  const msgs     = document.getElementById("messages");
  const form     = document.getElementById("chat-form");
  const input    = document.getElementById("mensaje");
  const sendBtn  = document.getElementById("send-btn");
  const counter  = document.getElementById("char-counter");
  const MAX_LEN  = <?= MAX_MSG_LENGTH ?>;

  msgs.scrollTop = msgs.scrollHeight;

  window.addEventListener("load", () => {
    input.focus();
    const len = input.value.length;
    input.setSelectionRange(len, len);
  });

  function autoResize() {
    input.style.height = "auto";
    input.style.height = Math.min(input.scrollHeight, 120) + "px";
  }

  function updateCounter() {
    const len = input.value.length;
    counter.textContent = len + " / " + MAX_LEN;
    counter.className = len > MAX_LEN * 0.9 ? (len >= MAX_LEN ? "over" : "warn") : "";
  }

  input.addEventListener("input", () => { autoResize(); updateCounter(); });

  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      if (input.value.trim()) form.requestSubmit();
    }
  });

  form.addEventListener("submit", function(e) {
    const texto = input.value.trim();
    if (!texto) { e.preventDefault(); return; }

    const uDiv = document.createElement("div");
    uDiv.className = "msg user";
    uDiv.innerHTML = texto.replace(/\n/g, "<br>");
    msgs.appendChild(uDiv);

    const typing = document.createElement("div");
    typing.className = "typing";
    typing.innerHTML = "<span></span><span></span><span></span>";
    msgs.appendChild(typing);
    msgs.scrollTop = msgs.scrollHeight;

    sendBtn.disabled = true;
  });
</script>
</body>
</html>