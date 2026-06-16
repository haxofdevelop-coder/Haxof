<?php
$pageTitle = 'HAXOF - Ciberseguridad';
include 'components/header.php';
?>

<main>

  <!-- ================================
       HERO VIDEO
  ================================ -->
  <section class="hero-section" id="Inicio">
    <video autoplay muted loop playsinline class="hero-video">
      <source src="public/images/CiberSecurity.mp4" type="video/mp4" />
    </video>
  </section>


  <!-- ================================
       ¿POR QUÉ CIBERSEGURIDAD ES ESENCIAL?
  ================================ -->
  <section class="why-cyber">
    <div class="why-left">
      <h2>¿POR QUÉ CIBERSEGURIDAD<br />ES ESENCIAL HOY?</h2>
      <p>
        En un mundo cada vez más digitalizado, las empresas no sólo manejan
        datos sino que dependen de sistemas conectados, aplicaciones, redes
        híbridas y tecnologías emergentes. Esto abre puertas para la
        eficiencia… pero también para los riesgos. Una brecha de seguridad ya
        no es sólo un "problema técnico": puede convertirse en una crisis de
        reputación.
      </p>
    </div>
    <div class="why-right">
      <img src="public/images/imagen1.png" alt="Ciberseguridad" />
    </div>
  </section>


  <!-- ================================
       BENEFICIOS DE UNA ESTRATEGIA SÓLIDA
  ================================ -->
  <section class="cybersecurity-section">
    <div class="cybersecurity-container">
      <h1 class="section-title">
        Beneficios de tener una estrategia sólida de ciberseguridad
      </h1>

      <div class="benefits-row">

        <!-- Tarjeta 1: Identificación de vulnerabilidades -->
        <div class="benefit-item">
          <div class="icon-container">
            <div class="benefit-anim-icon benefit-anim-scan">
              <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Lupa cuerpo -->
                <circle class="scan-circle" cx="27" cy="27" r="16" stroke="#3486FF" stroke-width="2.5"/>
                <!-- Lupa interior -->
                <circle class="scan-inner" cx="27" cy="27" r="9" stroke="#00d4ff" stroke-width="1.5" stroke-dasharray="4 3"/>
                <!-- Línea de scan horizontal animada -->
                <line class="scan-beam" x1="13" y1="27" x2="41" y2="27" stroke="#00d4ff" stroke-width="1.5" stroke-linecap="round"/>
                <!-- Mango -->
                <line x1="38" y1="38" x2="52" y2="52" stroke="#3486FF" stroke-width="3" stroke-linecap="round"/>
                <!-- Punto de vulnerabilidad encontrado -->
                <circle class="scan-hit" cx="27" cy="21" r="3" fill="#00d4ff"/>
              </svg>
            </div>
          </div>
          <p class="description">
            <span class="description-title">
              Identificación de vulnerabilidades antes de que se conviertan en amenazas:
            </span>
            <span class="description-text">
              descubrir los puntos débiles de tu infraestructura y procesarlos
              proactivamente evita que los atacantes tomen la delantera.
            </span>
          </p>
        </div>

        <!-- Tarjeta 2: Monitoreo 24/7 -->
        <div class="benefit-item">
          <div class="icon-container">
            <div class="benefit-anim-icon benefit-anim-monitor">
              <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Monitor pantalla -->
                <rect class="mon-screen" x="6" y="8" width="52" height="34" rx="4" stroke="#3486FF" stroke-width="2.5"/>
                <!-- Línea de señal ECG animada -->
                <polyline class="mon-line" points="10,25 18,25 22,14 26,36 30,20 34,25 42,25 46,18 50,25 54,25"
                          stroke="#00d4ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                <!-- Pie del monitor -->
                <line x1="24" y1="42" x2="40" y2="42" stroke="#3486FF" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="32" y1="42" x2="32" y2="52" stroke="#3486FF" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="22" y1="52" x2="42" y2="52" stroke="#3486FF" stroke-width="2" stroke-linecap="round"/>
                <!-- Punto activo parpadeante -->
                <circle class="mon-dot" cx="54" cy="14" r="4" fill="#00d4ff"/>
              </svg>
            </div>
          </div>
          <p class="description">
            <span class="description-title">
              Monitoreo continuo 24/7 y detección temprana de incidentes:
            </span>
            <span class="description-text">
              la vigilancia permanente permite detectar intrusiones o anomalías
              al momento, reduciendo el daño y el tiempo de respuesta.
            </span>
          </p>
        </div>

        <!-- Tarjeta 3: Respuesta ante incidentes -->
        <div class="benefit-item">
          <div class="icon-container">
            <div class="benefit-anim-icon benefit-anim-shield">
              <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Escudo cuerpo -->
                <path class="resp-shield" d="M32 4L8 14v18c0 14 10.5 24.5 24 28 13.5-3.5 24-14 24-28V14L32 4z"
                      stroke="#3486FF" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Check animado -->
                <path class="resp-check" d="M21 32l8 8 14-14"
                      stroke="#00d4ff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <!-- Pulso exterior -->
                <path class="resp-pulse" d="M32 4L8 14v18c0 14 10.5 24.5 24 28 13.5-3.5 24-14 24-28V14L32 4z"
                      stroke="#00d4ff" stroke-width="1" stroke-linejoin="round" opacity="0.4"/>
              </svg>
            </div>
          </div>
          <p class="description">
            <span class="description-title">
              Respuesta profesional ante incidentes y recuperación rápida:
            </span>
            <span class="description-text">
              cuando ocurre algo, contar con un plan, herramientas y equipo
              experto marca la diferencia entre un susto y una catástrofe.
            </span>
          </p>
        </div>

      </div>
    </div>
  </section>


  <!-- ================================
       DATO REAFIRMA
  ================================ -->
  <section class="impact-section">
    <div class="impact-container">
      <h2 class="section-title">
        Una interrupción del negocio o una pérdida económica significativa
      </h2>

      <!-- Metric card -->
      <div class="impact-card" id="impactCard"
           onmouseenter="openImpactHover()" onmouseleave="closeImpactHover()">
        <!-- Estado inicial: número / label -->
        <div class="impact-card-num" id="impactNum">$0M</div>
        <div class="impact-card-label">Un dato que lo reafirma</div>

        <!-- Contenido expandido -->
        <div class="impact-card-details">
          <div class="impact-bar">
            <div class="impact-fill" id="impactFill"></div>
          </div>
          <p class="impact-card-text">
            En 2023, el costo promedio de una violación de datos alcanzó los
            <strong>$4.45 millones de dólares</strong> a nivel mundial.
          </p>
          <div class="impact-list">
            <div class="impact-item">⚙️ Interrupción operativa</div>
            <div class="impact-item">🛠️ Recuperación técnica</div>
            <div class="impact-item">⚠️ Daño reputacional</div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <script>
  (function() {
    const card  = document.getElementById('impactCard');
    const num   = document.getElementById('impactNum');
    const fill  = document.getElementById('impactFill');
    let interval, active = false;

    function reset() {
      clearInterval(interval);
      num.textContent  = '$0M';
      fill.style.width = '0%';
    }

    function animate() {
      let v = 0;
      reset();
      interval = setInterval(() => {
        v += 0.05;
        num.textContent  = '$' + v.toFixed(2) + 'M';
        fill.style.width = (v / 4.45 * 100) + '%';
        if (v >= 4.45) {
          num.textContent  = '$4.45M';
          fill.style.width = '100%';
          clearInterval(interval);
        }
      }, 25);
    }

    window.openImpactHover = function() {
      if (active) return;
      active = true;
      card.classList.add('active');
      animate();
    };

    window.closeImpactHover = function() {
      active = false;
      card.classList.remove('active');
      reset();
    };

    // mantener compatibilidad con posible llamada antigua
    window.toggleImpactCard = function() {
      active ? window.closeImpactHover() : window.openImpactHover();
    };
  })();
  </script>


  <!-- ================================
       CATÁLOGO DE SERVICIOS (carrusel 3D)
  ================================ -->
  <section class="services-section">
    <div class="container">
      <h2 class="section-title">Catálogo de Servicios</h2>
    </div>

    <div class="hx3d-wrapper" id="hx3dCiber">
      <div class="hx3d-container" id="hx3dContainerCiber">
        <div class="hx3d-track" id="hx3dTrackCiber">

          <div class="hx3d-card">
            <span class="hx3d-badge">Diagnóstico</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=700&q=80" alt="Evaluación de vulnerabilidades" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Evaluación de vulnerabilidades</h3>
              <p class="hx3d-desc">Revisamos tus sistemas para encontrar fallas antes que los atacantes y te entregamos un informe de remediación detallado.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">24/7</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=700&q=80" alt="Monitoreo SOC 24h" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Monitoreo y detección de amenazas (SOC/24h)</h3>
              <p class="hx3d-desc">Vigilancia continua de redes, endpoints y alertas de seguridad para detectar intrusiones en tiempo real.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Respuesta</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=700&q=80" alt="Gestión de incidentes" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Gestión de incidentes y respuesta rápida</h3>
              <p class="hx3d-desc">Cuando ocurre algo, actuamos para contener, erradicar y recuperar. La diferencia entre un susto y una catástrofe.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Infraestructura</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=700&q=80" alt="Seguridad de red" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Seguridad de la red y dispositivos</h3>
              <p class="hx3d-desc">Firewalls, segmentación de red, protección de endpoints, IoT y arquitecturas de red seguras para tu organización.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Cloud</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=700&q=80" alt="Cloud y DevSecOps" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Ciberseguridad en la nube y DevSecOps</h3>
              <p class="hx3d-desc">Protegemos tus servicios, datos y aplicaciones en la nube integrando seguridad en cada fase del ciclo de desarrollo.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Red Team</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1614064641938-3bbee52942c7?w=700&q=80" alt="Pentesting" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Pruebas de penetración (Pentesting)</h3>
              <p class="hx3d-desc">Simulamos ataques reales para evaluar la seguridad de tu infraestructura con metodologías OWASP, PTES y NIST.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Cumplimiento</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700&q=80" alt="Auditorías de seguridad" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Auditorías de seguridad informática</h3>
              <p class="hx3d-desc">Evaluación completa de políticas, controles y cumplimiento normativo bajo estándares ISO 27001, NIST y PCI-DSS.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Training</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=700&q=80" alt="Capacitación en ciberseguridad" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Concienciación y capacitación en ciberseguridad</h3>
              <p class="hx3d-desc">Entrenamos a tu equipo para prevenir ataques como phishing, ingeniería social y otras amenazas humanas.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Protección</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1597852074816-d933c7d2b988?w=700&q=80" alt="Protección ransomware" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Protección contra ransomware</h3>
              <p class="hx3d-desc">Implementamos estrategias de prevención, respaldo y recuperación ante ataques de ransomware para minimizar el impacto.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Identidad</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1579548122080-c35fd6820ecb?w=700&q=80" alt="IAM gestión de identidades" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Gestión de identidad y accesos (IAM)</h3>
              <p class="hx3d-desc">Controlamos quién accede a qué recursos dentro de tu organización con principios de mínimo privilegio y Zero Trust.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

        </div>
      </div>

      <div class="hx3d-controls-wrap">
        <div class="hx3d-dots" id="hx3dDotsCiber"></div>
        <div class="hx3d-controls">
          <button class="hx3d-btn" id="hx3dPrevCiber">❮</button>
          <button class="hx3d-btn" id="hx3dNextCiber">❯</button>
        </div>
      </div>
    </div>
  </section>


  <!-- ================================
       METODOLOGÍA DE TRABAJO
  ================================ -->
  <section class="methodology-section">
    <h1 class="section-title">Metodología de trabajo</h1>

    <div class="steps-row">

      <!-- 1 — Diagnóstico -->
      <div class="morph-card" onmouseenter="openMorph(this)" onmouseleave="closeMorph(this)">
        <div class="morph-icon-wrap">
          <img src="public/images/icono5.ico" alt="Diagnóstico" />
        </div>
        <div class="morph-overlay"></div>
        <div class="morph-content">
          <h2>Diagnóstico</h2>
          <p>Analizamos tu infraestructura actual, identificamos vulnerabilidades y evaluamos riesgos críticos.</p>
        </div>
        <h3 class="morph-label">Diagnóstico</h3>
      </div>

      <!-- 2 — Planificación -->
      <div class="morph-card" onmouseenter="openMorph(this)" onmouseleave="closeMorph(this)">
        <div class="morph-icon-wrap">
          <img src="public/images/download.png" alt="Planificación" />
        </div>
        <div class="morph-overlay"></div>
        <div class="morph-content">
          <h2>Planificación de seguridad</h2>
          <p>Diseñamos una estrategia integral adaptada a tus necesidades con protocolos preventivos y correctivos.</p>
        </div>
        <h3 class="morph-label">Planificación de seguridad</h3>
      </div>

      <!-- 3 — Implementación -->
      <div class="morph-card" onmouseenter="openMorph(this)" onmouseleave="closeMorph(this)">
        <div class="morph-icon-wrap">
          <img src="public/images/download (1).png" alt="Implementación" />
        </div>
        <div class="morph-overlay"></div>
        <div class="morph-content">
          <h2>Implementación</h2>
          <p>Aplicamos soluciones tecnológicas, controles y procesos que refuerzan la protección de tu entorno digital.</p>
        </div>
        <h3 class="morph-label">Implementación</h3>
      </div>

      <!-- 4 — Monitorización -->
      <div class="morph-card" onmouseenter="openMorph(this)" onmouseleave="closeMorph(this)">
        <div class="morph-icon-wrap">
          <img src="public/images/icono4.ico" alt="Monitorización" />
        </div>
        <div class="morph-overlay"></div>
        <div class="morph-content">
          <h2>Monitorización y mejora continua</h2>
          <p>Supervisamos constantemente los sistemas para detectar amenazas y optimizar la seguridad de forma continua.</p>
        </div>
        <h3 class="morph-label">Monitorización y mejora continua</h3>
      </div>

    </div>
  </section>

  <script>
  function openMorph(card) {
    card.classList.add('active');
  }
  function closeMorph(card) {
    card.classList.remove('active');
  }
  // mantener compatibilidad
  function toggleMorph(card) {
    const isActive = card.classList.contains('active');
    document.querySelectorAll('.morph-card').forEach(c => c.classList.remove('active'));
    if (!isActive) card.classList.add('active');
  }
  </script>


  <!-- ================================
       CARRUSEL CERTIFICACIONES
  ================================ -->
  <section class="certifications">
    <div class="container">
      <h2 class="section-title">
        Estamos certificados bajo los estándares más estrictos del mercado
      </h2>
    </div>
    <div class="cert-track">
      <div class="cert-item"><img src="/public/images/eCPPT.svg" alt="eCPPT" /></div>
      <div class="cert-item"><img src="/public/images/eJPT.png"  alt="eJPT"  /></div>
      <div class="cert-item"><img src="/public/images/eWPT.png"  alt="eWPT"  /></div>
      <div class="cert-item"><img src="/public/images/eWPTX.png" alt="eWPTX" /></div>
      <div class="cert-item"><img src="/public/images/OSCP.png"  alt="OSCP"  /></div>
      <div class="cert-item"><img src="/public/images/OSWE.png"  alt="OSWE"  /></div>
      <div class="cert-item"><img src="/public/images/CEH.png"   alt="CEH"   /></div>
    </div>
  </section>


  <!-- ================================
       PREGUNTAS FRECUENTES
  ================================ -->
  <section class="faq">
    <div class="container">
      <h2 class="section-title">Preguntas Frecuentes</h2>

      <div class="faq-container">

        <div class="faq-item">
          <div class="faq-question">
            ¿Cuáles son los beneficios de realizar un curso de hacking ético?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Los cursos de hacking ético te preparan para identificar vulnerabilidades en sistemas
              informáticos, proteger organizaciones contra ciberataques, y desarrollar una carrera
              bien remunerada en un sector con alta demanda de profesionales.</p>
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            ¿Qué garantías ofrece HAXOF como servicio de protección?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Garantizamos que la empresa o persona que contrate nuestros servicios no tendrá
              vulnerabilidades en sus portales web o infraestructura tecnológica. Trabajamos para
              mitigar vulnerabilidades críticas y entregamos informes de remediación con seguimiento.</p>
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            ¿Hay laboratorios prácticos en el curso?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Sí, todos los cursos incluyen laboratorios prácticos en entornos controlados donde
              puedes aplicar lo aprendido en situaciones reales sin riesgos.</p>
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            ¿Cómo puedo elegir un curso de ciberseguridad que se alinee con mis objetivos profesionales?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Nuestros asesores académicos pueden ayudarte a identificar el curso más adecuado según
              tus intereses y objetivos profesionales. Ofrecemos orientación personalizada gratuita
              para guiarte en tu camino hacia una carrera en ciberseguridad.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php include 'components/footer.php'; ?>