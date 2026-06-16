<?php
/**
 * cursos.php
 * Página de Cursos — HAXOF GROUP
 */
$pageTitle = 'Cursos — HAXOF GROUP';
include 'components/header.php';
?>

  <main>
    <section class="cursos-section" id="Cursos">

      <canvas id="cursosCanvas" aria-hidden="true"></canvas>
      <div class="c-blob c-blob-1"></div>
      <div class="c-blob c-blob-2"></div>
      <div class="c-blob c-blob-3"></div>

      <!-- Encabezado -->
      <div class="cursos-header">
        <span class="cursos-tag">formación profesional</span>
        <h1 class="cursos-titulo">Nuestros Cursos</h1>
        <p class="cursos-sub">
          La ciberseguridad es uno de los campos más demandados del mundo digital actual.
          Programas orientados a la carrera con prácticas reales y docentes certificados.
        </p>
      </div>

      <!-- ══ CARRUSEL — 4 áreas generales ══ -->
      <div class="cursos-layout">

        <div>
          <div class="c-rail" id="cRail">

            <div class="c-thumb active" data-index="0">
              <div class="c-thumb-icon">🛡️</div>
              <div class="c-thumb-text">
                <div class="c-thumb-name">Ciberseguridad</div>
                <div class="c-thumb-level">Básico → Avanzado</div>
              </div>
              <span class="c-thumb-arrow">›</span>
            </div>

            <div class="c-thumb" data-index="1">
              <div class="c-thumb-icon">🌐</div>
              <div class="c-thumb-text">
                <div class="c-thumb-name">Redes</div>
                <div class="c-thumb-level">Fundamental</div>
              </div>
              <span class="c-thumb-arrow">›</span>
            </div>

            <div class="c-thumb" data-index="2">
              <div class="c-thumb-icon">💻</div>
              <div class="c-thumb-text">
                <div class="c-thumb-name">Programación</div>
                <div class="c-thumb-level">Intermedio</div>
              </div>
              <span class="c-thumb-arrow">›</span>
            </div>

            <div class="c-thumb" data-index="3">
              <div class="c-thumb-icon">📊</div>
              <div class="c-thumb-text">
                <div class="c-thumb-name">Análisis de Datos</div>
                <div class="c-thumb-level">Básico → Pro</div>
              </div>
              <span class="c-thumb-arrow">›</span>
            </div>

          </div>
          <div class="c-progress-bar"><div class="c-progress-fill" id="cProgressFill"></div></div>
        </div>

        <div class="c-stage" id="cStage">

          <!-- CARD 0 — Ciberseguridad -->
          <div class="c-card visible" data-card="0">
            <div class="c-card-img">
              <img src="https://images.unsplash.com/photo-1614064641938-3bbee52942c7?w=900&q=80" alt="Ciberseguridad" />
              <div class="c-card-img-overlay"></div>
              <span class="c-badge">Área estrella</span>
            </div>
            <div class="c-card-body">
              <div class="c-cat">Seguridad Ofensiva &amp; Defensiva</div>
              <h2 class="c-title">Ciberseguridad</h2>
              <p class="c-desc">
                Desde hacking ético hasta análisis forense digital. Formamos profesionales capaces de
                proteger infraestructuras críticas y responder ante incidentes reales con certificaciones internacionales.
              </p>
              <div class="c-tags">
                <span class="c-tag">Pentesting</span>
                <span class="c-tag">Forense</span>
                <span class="c-tag">SIEM</span>
                <span class="c-tag">CTF</span>
                <span class="c-tag">CEH / OSCP</span>
              </div>
              <div class="c-cta">
                <button class="c-btn-primary" onclick="window.location.href='cCB.php'">Ir allá →</button>
              </div>
            </div>
          </div>

          <!-- CARD 1 — Redes -->
          <div class="c-card" data-card="1">
            <div class="c-card-img">
              <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=900&q=80" alt="Redes" />
              <div class="c-card-img-overlay"></div>
              <span class="c-badge">Fundamental</span>
            </div>
            <div class="c-card-body">
              <div class="c-cat">Infraestructura &amp; Telecomunicaciones</div>
              <h2 class="c-title">Redes</h2>
              <p class="c-desc">
                Diseño, configuración y administración de redes empresariales LAN/WAN. De OSI a SD-WAN
                con equipos Cisco reales. Preparación para CCNA y CompTIA Network+.
              </p>
              <div class="c-tags">
                <span class="c-tag">Cisco</span>
                <span class="c-tag">TCP/IP</span>
                <span class="c-tag">VLAN</span>
                <span class="c-tag">Firewall</span>
                <span class="c-tag">VPN</span>
              </div>
              <div class="c-cta">
                <button class="c-btn-primary" onclick="window.location.href='cRD.php'">Ir allá →</button>
              </div>
            </div>
          </div>

          <!-- CARD 2 — Programación -->
          <div class="c-card" data-card="2">
            <div class="c-card-img">
              <img src="https://concepto.de/wp-content/uploads/2014/08/programacion-2-e1551291144973.jpg" alt="Programación" />
              <div class="c-card-img-overlay"></div>
              <span class="c-badge">Intermedio</span>
            </div>
            <div class="c-card-body">
              <div class="c-cat">Desarrollo &amp; Automatización</div>
              <h2 class="c-title">Programación</h2>
              <p class="c-desc">
                Python y Bash aplicados a ciberseguridad. Desde fundamentos hasta scripting avanzado
                para automatización, análisis y desarrollo de herramientas propias de seguridad.
              </p>
              <div class="c-tags">
                <span class="c-tag">Python</span>
                <span class="c-tag">Bash</span>
                <span class="c-tag">Git</span>
                <span class="c-tag">APIs</span>
                <span class="c-tag">Automatización</span>
              </div>
              <div class="c-cta">
               <button class="c-btn-primary" onclick="window.location.href='cPR.php'">Ir allá →</button>
              </div>
            </div>
          </div>

          <!-- CARD 3 — Análisis de Datos -->
          <div class="c-card" data-card="3">
            <div class="c-card-img">
              <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&q=80" alt="Análisis de Datos" />
              <div class="c-card-img-overlay"></div>
              <span class="c-badge">En Tendencia</span>
            </div>
            <div class="c-card-body">
              <div class="c-cat">Inteligencia &amp; Visualización</div>
              <h2 class="c-title">Análisis de Datos</h2>
              <p class="c-desc">
                De SQL y Power BI a Machine Learning aplicado a threat intelligence. Ideal para entrar
                al análisis forense de datos e inteligencia de amenazas en entornos empresariales.
              </p>
              <div class="c-tags">
                <span class="c-tag">Power BI</span>
                <span class="c-tag">Splunk</span>
                <span class="c-tag">SQL</span>
                <span class="c-tag">SIEM</span>
                <span class="c-tag">ML</span>
              </div>
              <div class="c-cta">
                <button class="c-btn-primary" onclick="window.location.href='cAD.php'">Ir allá →</button>
              </div>
            </div>
          </div>

        </div><!-- /c-stage -->
      </div><!-- /cursos-layout -->

      <!-- Dots -->
      <div class="c-dots" id="cDots">
        <div class="c-dot active" data-dot="0"></div>
        <div class="c-dot" data-dot="1"></div>
        <div class="c-dot" data-dot="2"></div>
        <div class="c-dot" data-dot="3"></div>
      </div>

      <!-- Botón Ver más cursos -->
      <div class="c-ver-mas-wrap">
        <button class="c-btn-ver-mas" id="btnVerMas" onclick="toggleGrid()">
          <span id="btnLabel">Ver cusos</span>
          <svg id="btnIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </button>
      </div>

      <!-- ══ GRID — 10 cursos específicos ══ -->
      <div class="todos-cursos" id="todosGrid">

        <div class="todos-header" id="todosHeader">
          <h2 class="todos-titulo">Cursos mas populares</h2>
          <p class="todos-sub">Algunos cursos que te podrian interesar — elige el que impulsa tu carrera</p>
        </div>

        <div class="cursos-grid">

          <!-- 1 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=700&q=80" alt="Hacking Ético Básico" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Más Popular</span>
              <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Ciberseguridad</div>
              <h3 class="gc-title">Hacking Ético — Nivel Básico</h3>
              <p class="gc-desc">Fundamentos de pentesting, reconocimiento, explotación básica y reportes de vulnerabilidades en entornos controlados.</p>
              <div class="gc-tags"><span class="gc-tag">Kali Linux</span><span class="gc-tag">Nmap</span><span class="gc-tag">Metasploit</span></div>
              <div class="gc-meta"><span>🕐 80 horas</span><span>👥 1,200+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 2 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=700&q=80" alt="Pentesting Avanzado" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Avanzado</span>
              <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.8</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Ciberseguridad</div>
              <h3 class="gc-title">Pentesting Avanzado &amp; Red Team</h3>
              <p class="gc-desc">Post-explotación, pivoting, bypass de AV/EDR y simulación de adversarios APT en entornos reales.</p>
              <div class="gc-tags"><span class="gc-tag">Cobalt Strike</span><span class="gc-tag">Mimikatz</span><span class="gc-tag">OSCP</span></div>
              <div class="gc-meta"><span>🕐 120 horas</span><span>👥 540+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 3 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=700&q=80" alt="Desarrollo Seguro" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Dev + Sec</span>
              <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.6</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Programación</div>
              <h3 class="gc-title">Desarrollo Seguro con Python</h3>
              <p class="gc-desc">Código seguro, OWASP Top 10 aplicado, fuzzing y análisis estático para devs que quieren construir sin vulnerabilidades.</p>
              <div class="gc-tags"><span class="gc-tag">Python</span><span class="gc-tag">OWASP</span><span class="gc-tag">SAST</span></div>
              <div class="gc-meta"><span>🕐 90 horas</span><span>👥 780+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 4 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=700&q=80" alt="Redes CCNA" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">CCNA Prep</span>
              <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.8</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Redes</div>
              <h3 class="gc-title">Redes Empresariales — CCNA</h3>
              <p class="gc-desc">Switches, routers Cisco, VLANs, STP, OSPF y preparación completa para el examen CCNA 200-301.</p>
              <div class="gc-tags"><span class="gc-tag">Cisco</span><span class="gc-tag">OSPF</span><span class="gc-tag">VLAN</span></div>
              <div class="gc-meta"><span>🕐 100 horas</span><span>👥 870+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 5 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1597852074816-d933c7d2b988?w=700&q=80" alt="Análisis Forense" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Especialización</span>
              <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Ciberseguridad</div>
              <h3 class="gc-title">Análisis Forense Digital</h3>
              <p class="gc-desc">Adquisición de evidencia, artefactos en Windows/Linux, memory forensics y cadena de custodia digital.</p>
              <div class="gc-tags"><span class="gc-tag">Autopsy</span><span class="gc-tag">Volatility</span><span class="gc-tag">FTK</span></div>
              <div class="gc-meta"><span>🕐 80 horas</span><span>👥 390+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 6 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700&q=80" alt="Threat Intelligence" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">En Tendencia</span>
              <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Análisis de Datos</div>
              <h3 class="gc-title">Threat Intelligence &amp; SIEM</h3>
              <p class="gc-desc">Correlación de eventos, dashboards en Splunk/ELK, MITRE ATT&amp;CK e inteligencia de amenazas actionable.</p>
              <div class="gc-tags"><span class="gc-tag">Splunk</span><span class="gc-tag">ELK</span><span class="gc-tag">MITRE</span></div>
              <div class="gc-meta"><span>🕐 100 horas</span><span>👥 620+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 7 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1579548122080-c35fd6820ecb?w=700&q=80" alt="Scripting Bash" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Básico</span>
              <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.7</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Programación</div>
              <h3 class="gc-title">Scripting con Bash &amp; Linux</h3>
              <p class="gc-desc">Administración de sistemas, automatización de tareas, cron jobs y hardening básico en entornos Linux.</p>
              <div class="gc-tags"><span class="gc-tag">Bash</span><span class="gc-tag">Linux</span><span class="gc-tag">Cron</span></div>
              <div class="gc-meta"><span>🕐 50 horas</span><span>👥 940+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 8 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=700&q=80" alt="SOC Analyst" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Certificación</span>
              <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.8</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Ciberseguridad</div>
              <h3 class="gc-title">Analista SOC — Nivel 1 y 2</h3>
              <p class="gc-desc">Monitoreo de alertas, triaje de incidentes, playbooks de respuesta y operación de centros de seguridad.</p>
              <div class="gc-tags"><span class="gc-tag">SOC</span><span class="gc-tag">Playbooks</span><span class="gc-tag">IDS/IPS</span></div>
              <div class="gc-meta"><span>🕐 120 horas</span><span>👥 480+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 9 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=700&q=80" alt="Seguridad en Redes" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Intermedio</span>
              <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.7</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Redes</div>
              <h3 class="gc-title">Seguridad en Redes &amp; Firewall</h3>
              <p class="gc-desc">Arquitecturas seguras, segmentación, VPN site-to-site, reglas de firewall y monitoreo de tráfico malicioso.</p>
              <div class="gc-tags"><span class="gc-tag">pfSense</span><span class="gc-tag">VPN</span><span class="gc-tag">DMZ</span></div>
              <div class="gc-meta"><span>🕐 60 horas</span><span>👥 560+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

          <!-- 10 -->
          <div class="gc">
            <div class="gc-img">
              <img src="https://images.unsplash.com/photo-1518186285589-2f7649de83e0?w=700&q=80" alt="CTF" />
              <div class="gc-img-ov"></div>
              <span class="gc-badge">Competitivo</span>
              <span class="gc-rating"><span class="c-stars">★★★★★</span> 5.0</span>
            </div>
            <div class="gc-body">
              <div class="gc-cat">Ciberseguridad</div>
              <h3 class="gc-title">CTF — Capture The Flag</h3>
              <p class="gc-desc">Entrenamiento intensivo en competencias CTF: Web, Crypto, Pwn, Reversing y Forensics. Prepárate para competir.</p>
              <div class="gc-tags"><span class="gc-tag">CTF</span><span class="gc-tag">Pwn</span><span class="gc-tag">Reversing</span></div>
              <div class="gc-meta"><span>🕐 160 horas</span><span>👥 310+ alumnos</span></div>
              <button class="gc-btn">Ver Curso</button>
            </div>
          </div>

        </div><!-- /cursos-grid -->
      </div><!-- /todos-cursos -->

    </section>
  </main>

  <?php include 'components/footer.php'; ?>

<script>
(function () {
  const canvas = document.getElementById('cursosCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  const PARTICLE_COUNT = 72;
  const MAX_DIST       = 140;
  const COLORS         = ['#3486FF', '#8338EC', '#00d4ff', '#5b6bff'];

  let W, H, particles = [];

  function resize() {
    const sec = canvas.parentElement;
    W = canvas.width  = sec.offsetWidth;
    H = canvas.height = sec.offsetHeight;
  }

  function rand(min, max) { return Math.random() * (max - min) + min; }

  function createParticle() {
    return {
      x:  rand(0, W),
      y:  rand(0, H),
      vx: rand(-0.35, 0.35),
      vy: rand(-0.35, 0.35),
      r:  rand(1.2, 2.5),
      color: COLORS[Math.floor(Math.random() * COLORS.length)],
      alpha: rand(0.4, 0.9)
    };
  }

  function init() {
    resize();
    particles = Array.from({ length: PARTICLE_COUNT }, createParticle);
  }

  function draw() {
    ctx.clearRect(0, 0, W, H);

    // Líneas de conexión
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const a = particles[i], b = particles[j];
        const dx = a.x - b.x, dy = a.y - b.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < MAX_DIST) {
          const opacity = (1 - dist / MAX_DIST) * 0.18;
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.strokeStyle = `rgba(100,140,255,${opacity})`;
          ctx.lineWidth = 0.8;
          ctx.stroke();
        }
      }
    }

    // Puntos
    particles.forEach(p => {
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = p.color;
      ctx.globalAlpha = p.alpha;
      ctx.fill();
      ctx.globalAlpha = 1;

      // Mover
      p.x += p.vx;
      p.y += p.vy;

      // Rebotar en bordes
      if (p.x < 0 || p.x > W) p.vx *= -1;
      if (p.y < 0 || p.y > H) p.vy *= -1;
    });

    requestAnimationFrame(draw);
  }

  window.addEventListener('resize', () => { resize(); });
  init();
  draw();
})();
</script>