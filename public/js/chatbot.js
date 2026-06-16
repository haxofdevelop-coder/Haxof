/**
 * HAXOF GROUP — chatbot.js  v4 FIX (con efectos originales)
 */
document.addEventListener("DOMContentLoaded", () => {

  const style = document.createElement("style");
  style.textContent = `
    #hax-root {
      position: fixed;
      bottom: 28px;
      right: 28px;
      z-index: 999999;
      display: block;
      font-family: 'Inter','Segoe UI',system-ui,sans-serif;
    }

    /* ── Ventana de chat (FIX REAL) ── */
    #hax-window {
      position: absolute;
      bottom: 90px;
      right: 0;

      width: 360px;
      height: 520px;
      background: #0a0e17;
      border: 1px solid rgba(52,134,255,0.22);
      border-radius: 18px;
      box-shadow: 0 0 60px rgba(52,134,255,0.2), 0 24px 60px rgba(0,0,0,0.7);

      overflow: hidden;
      display: flex;
      flex-direction: column;

      transform-origin: bottom right;
      transform: scale(0.6) translateY(24px);
      opacity: 0;
      visibility: hidden;
      pointer-events: none;

      transition: transform .35s cubic-bezier(.34,1.56,.64,1),
                  opacity .25s ease,
                  visibility .25s;
    }

    #hax-window.open {
      transform: scale(1) translateY(0);
      opacity: 1;
      visibility: visible;
      pointer-events: all;
    }

    /* Header ventana */
    #hax-win-head {
      background: linear-gradient(90deg,rgba(52,134,255,.12),rgba(131,56,236,.12));
      border-bottom: 1px solid rgba(52,134,255,.18);
      padding: 12px 14px;
      display: flex; align-items: center; gap: 10px;
      flex-shrink: 0;
    }

    #hax-win-head .hax-logo-img {
      width: 40px; height: 40px;
      object-fit: contain;
      border-radius: 50%;
      background: #000;
      flex-shrink: 0;
    }

    #hax-win-head .hax-init-fallback {
      width: 40px; height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg,#3486FF,#8338EC);
      display: none; align-items: center; justify-content: center;
      font-size: 13px; font-weight: 800; color: #fff;
      flex-shrink: 0;
    }

    .hax-head-info p  { margin:0; font-size:13px; font-weight:700; color:#fff; }
    .hax-head-info span {
      font-size:11px; color:#00d4ff;
      display:flex; align-items:center; gap:4px;
    }

    .hax-dot {
      width:7px; height:7px; background:#22c55e;
      border-radius:50%; display:inline-block;
      animation: hax-blink 2s ease-in-out infinite;
    }

    #hax-frame { flex:1; border:none; width:100%; background:#0a0e17; }

    /* ── Fila inferior ── */
    #hax-bottom-row {
      display: flex;
      align-items: flex-end;
      gap: 10px;
      justify-content: flex-end;
    }

    /* Saludo */
    #hax-greet {
      background: #111827;
      border: 1px solid rgba(52,134,255,0.38);
      color: #fff;
      padding: 11px 32px 11px 15px;
      border-radius: 14px 14px 14px 4px;
      font-size: 13.5px;
      font-weight: 500;
      white-space: nowrap;
      box-shadow: 0 0 24px rgba(52,134,255,0.35);

      position: relative;
      cursor: pointer;

      opacity: 0;
      transform: translateX(10px) scale(0.95);
      transition: opacity .4s ease, transform .4s ease, box-shadow .2s;
      margin-bottom: 11px;
    }

    #hax-greet.visible {
      opacity: 1;
      transform: translateX(0) scale(1);
    }

    #hax-greet:hover {
      box-shadow: 0 0 36px rgba(52,134,255,0.6);
    }

    #hax-greet::before {
      content:'';
      position:absolute; left:0; top:0; bottom:0;
      width:3px;
      background: linear-gradient(135deg,#3486FF,#8338EC);
      border-radius:3px 0 0 3px;
    }

    #hax-greet-close {
      position:absolute; top:6px; right:7px;
      font-size:11px; color:#8892a4;
      cursor:pointer;
    }

    /* Botón */
    #hax-btn {
      width: 62px; height: 62px;
      border-radius: 50%;
      background: transparent;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform .25s cubic-bezier(.34,1.56,.64,1), filter .25s;
      position: relative;
    }

    #hax-btn:hover {
      transform: scale(1.1);
      filter: drop-shadow(0 0 12px rgba(52,134,255,.9));
    }

    #hax-btn:not(.open)::after {
      content:'';
      position:absolute; inset:-5px; border-radius:50%;
      border:2px solid rgba(52,134,255,.4);
      animation: hax-pulse 2.2s ease-out infinite;
    }

    #hax-btn-logo {
      width: 62px; height: 62px;
      object-fit: contain;
      border-radius: 50%;
      background: #000;
    }

    #hax-btn-init {
      width: 62px; height: 62px;
      border-radius: 50%;
      background: linear-gradient(135deg,#3486FF,#8338EC);
      display: none; align-items: center; justify-content: center;
      font-size:18px; font-weight:900; color:#fff;
    }

    #hax-btn-x {
      position:absolute;
      width: 62px; height: 62px;
      border-radius: 50%;
      background: linear-gradient(135deg,#3486FF,#8338EC);
      display: flex; align-items: center; justify-content: center;
      font-size:22px; color:#fff;
      opacity:0; transform:rotate(-90deg) scale(.6);
      transition: transform .3s, opacity .3s;
      box-shadow: 0 0 28px rgba(52,134,255,.55);
    }

    #hax-btn.open #hax-btn-logo,
    #hax-btn.open #hax-btn-init {
      opacity:0; transform:rotate(90deg) scale(.6);
    }

    #hax-btn.open #hax-btn-x {
      opacity:1; transform:rotate(0) scale(1);
    }

    #hax-notif {
      position:absolute; top:0; right:0;
      width:17px; height:17px; background:#ef4444;
      border:2px solid #0a0e17;
      border-radius:50%;
      font-size:9px; color:#fff;
      display:flex; align-items:center; justify-content:center;
    }

    /* Animaciones originales */
    @keyframes hax-pulse {
      0%{ transform:scale(1); opacity:.7; }
      70%{ transform:scale(1.6); opacity:0; }
      100%{ transform:scale(1.6); opacity:0; }
    }

    @keyframes hax-blink {
      0%,100%{ opacity:1; }
      50%{ opacity:.35; }
    }
  `;
  document.head.appendChild(style);

  const LOGO = "/public/images/logo-haxof.png";

  const root = document.createElement("div");
  root.id = "hax-root";
  root.innerHTML = `
    <div id="hax-window">
      <div id="hax-win-head">
        <img class="hax-logo-img" src="${LOGO}">
        <div class="hax-init-fallback">HG</div>
        <div class="hax-head-info">
          <p>HAX · HAXOF Group</p>
          <span><span class="hax-dot"></span>En línea</span>
        </div>
      </div>
      <iframe id="hax-frame" src="/chatbot/chatbot.php"></iframe>
    </div>

    <div id="hax-bottom-row">
      <div id="hax-greet">
        👋 ¡Hola! ¿Necesitas ayuda?
        <span id="hax-greet-close">✕</span>
      </div>

      <button id="hax-btn">
        <img id="hax-btn-logo" src="${LOGO}">
        <div id="hax-btn-init">HG</div>
        <div id="hax-btn-x">✕</div>
        <span id="hax-notif">1</span>
      </button>
    </div>
  `;

  document.body.appendChild(root);

  const btn = document.getElementById("hax-btn");
  const win = document.getElementById("hax-window");
  const greet = document.getElementById("hax-greet");
  const greetClose = document.getElementById("hax-greet-close");
  const notif = document.getElementById("hax-notif");

  let isOpen = false;

  function hideGreet() {
    greet.style.opacity = "0";
    greet.style.transform = "translateX(8px) scale(.95)";
    setTimeout(() => greet.style.display = "none", 380);
  }

  function openChat() {
    if (isOpen) return;
    isOpen = true;
    btn.classList.add("open");
    win.classList.add("open");
    hideGreet();
    notif.style.display = "none";
  }

  function closeChat() {
    isOpen = false;
    btn.classList.remove("open");
    win.classList.remove("open");
  }

  btn.addEventListener("click", () => isOpen ? closeChat() : openChat());
  greet.addEventListener("click", openChat);
  greetClose.addEventListener("click", (e) => {
    e.stopPropagation();
    hideGreet();
  });

  setTimeout(() => greet.classList.add("visible"), 1200);

});