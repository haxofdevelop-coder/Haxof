<?php
$pageTitle = 'HAXOF - Home';
include 'components/header.php';
?>

<main>

  <!-- ================================
       HERO
  ================================ -->
  <section class="hero" id="Inicio">

    <div class="hero-bg-image">
      <img src="/public/images/heroindex.png" alt="" aria-hidden="true" />
    </div>

    <div class="container hero-container">

      <div class="hero-content">
        <div class="hero-tag">DEFIENDE TU FUTURO</div>

        <h1 class="hero-title">
          HAXOF: We attack to protect
        </h1>

        <p class="hero-sub">
          Formación práctica en hacking ético, laboratorios reales y
          certificaciones internacionales. Aprende atacando para poder
          defender mejor.
        </p>

<div class="hero-cta">
          <a href="/contacto.php" class="btn">Contáctanos</a>
        </div>
      </div>

      <div class="hero-image-placeholder" aria-hidden="true"></div>

    </div>
  </section>


  <!-- ================================
       ¿QUIÉNES SOMOS? + MISIÓN Y VISIÓN
  ================================ -->
  <section class="hx-about" id="Empresa">
    <div class="hx-about-container">

      <!-- Bloque intro + imagen -->
      <div class="hx-about-grid">

        <div class="hx-about-text">
          <span class="hx-about-label">HAXOF GROUP</span>
          <h2 class="hx-about-title">¿Quiénes<br>Somos?</h2>
          <p class="hx-about-p">
            HAXOF es un grupo de personas comprometidas con la protección de la
            información y la seguridad de las organizaciones. Sabemos que los datos
            son uno de los activos más valiosos y sensibles que una empresa posee,
            y estamos dedicados a garantizar que se mantengan seguros.
          </p>
          <p class="hx-about-p">
            Trabajamos para blindar tu infraestructura tanto de amenazas internas
            como externas, combinando experiencia técnica avanzada con una visión
            estratégica enfocada en la innovación, la formación de talento y la
            entrega de soluciones reales.
          </p>
        </div>

        <div class="hx-about-img-wrap">
          <img src="/public/images/equipo_haxof.png" alt="Equipo HAXOF" class="hx-about-img" />
          <div class="hx-about-img-overlay"></div>
          <div class="hx-about-img-caption">
            <p>Nuestro equipo de expertos comprometido con la seguridad digital</p>
          </div>
        </div>

      </div>

      <!-- Tarjetas Misión y Visión -->
      <div class="hx-mv-grid">

        <!-- Tarjeta Misión -->
        <div class="hx-mv-card">
          <div class="hx-mv-card-top">
            <div class="hx-mv-icon-anim hx-mv-icon-mission">
              <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Círculos del blanco -->
                <circle cx="40" cy="40" r="36" stroke="#3486FF" stroke-width="1.5" opacity="0.4"/>
                <circle cx="40" cy="40" r="27" stroke="#3486FF" stroke-width="1.8" opacity="0.6"/>
                <circle cx="40" cy="40" r="18" stroke="#00d4ff" stroke-width="2"/>
                <circle cx="40" cy="40" r="9"  stroke="#00d4ff" stroke-width="2"/>
                <!-- Punto central: pulso al impacto -->
                <circle cx="40" cy="40" r="4" fill="#00d4ff" class="mv-target-dot"/>
                <!-- Flecha diagonal desde arriba-derecha → centro -->
                <line class="mv-arrow-line" x1="70" y1="10" x2="44" y2="36"
                      stroke="#00d4ff" stroke-width="2.8" stroke-linecap="round"/>
                <!-- Punta de la flecha: triángulo apuntando al centro -->
                <polygon class="mv-arrow-tip"
                         points="44,36  37,32  41,44"
                         fill="#00d4ff"/>
              </svg>
            </div>
            <h3 class="hx-mv-title">Nuestra Misión</h3>
          </div>
          <p class="hx-mv-text">
            Brindar servicios de ciberseguridad de alta calidad que protejan la
            integridad, confidencialidad y disponibilidad de los sistemas
            informáticos, asegurando la continuidad operativa de nuestros clientes.
          </p>
        </div>

        <!-- Elemento central: Huella digital -->
        <div class="hx-mv-center">
          <div class="hx-mv-center-ring hx-mv-center-ring--3"></div>
          <div class="hx-mv-center-ring hx-mv-center-ring--2"></div>
          <div class="hx-mv-center-ring hx-mv-center-ring--1"></div>
          <div class="hx-mv-center-core">
            <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
              <!-- Núcleo: espiral de arcos concéntricos — huella dactilar estilizada -->
              <!-- Arco 0: núcleo oval central -->
              <ellipse class="fp-c0" cx="40" cy="43" rx="5" ry="7"
                       stroke="#00d4ff" stroke-width="2.2" stroke-linecap="round"/>
              <!-- Arco 1 -->
              <path class="fp-c1"
                    d="M30 56 Q25 43 30 30 Q35 19 40 18 Q45 19 50 30 Q55 43 50 56"
                    stroke="#00d4ff" stroke-width="2" stroke-linecap="round" fill="none"/>
              <!-- Arco 2 -->
              <path class="fp-c2"
                    d="M23 62 Q14 47 18 28 Q26 10 40 10 Q54 10 62 28 Q66 47 57 62"
                    stroke="#3486FF" stroke-width="2" stroke-linecap="round" fill="none"/>
              <!-- Arco 3 — sale por el lado izquierdo, curva rota como dedo real -->
              <path class="fp-c3"
                    d="M16 67 Q5 50 9 26 Q19 3 40 3 Q61 3 71 26 Q75 50 64 67"
                    stroke="#00d4ff" stroke-width="1.8" stroke-linecap="round" fill="none"/>
              <!-- Línea vertical central del valle -->
              <path class="fp-c5"
                    d="M40 18 Q38 30 40 43 Q42 56 40 66"
                    stroke="#00d4ff" stroke-width="2" stroke-linecap="round" fill="none"/>
            </svg>
          </div>
          <div class="hx-mv-center-label">HAXOF</div>
        </div>

        <!-- Tarjeta Visión -->
        <div class="hx-mv-card">
          <div class="hx-mv-card-top">
            <div class="hx-mv-icon-anim hx-mv-icon-vision">
              <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Párpado superior: curva hacia arriba -->
                <path class="mv-eyelid-top"
                      d="M8 40 Q20 12 40 12 Q60 12 72 40"
                      stroke="#3486FF" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                <!-- Párpado inferior: curva hacia abajo -->
                <path class="mv-eyelid-bot"
                      d="M8 40 Q20 68 40 68 Q60 68 72 40"
                      stroke="#3486FF" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                <!-- Iris -->
                <circle class="mv-iris" cx="40" cy="40" r="14" stroke="#3486FF" stroke-width="2.2"/>
                <!-- Anillo interior iris -->
                <circle class="mv-iris" cx="40" cy="40" r="9"  stroke="#3486FF" stroke-width="1" opacity="0.5"/>
                <!-- Pupila -->
                <circle class="mv-pupil" cx="40" cy="40" r="6" fill="#00d4ff"/>
                <!-- Reflejo -->
                <circle cx="45" cy="34" r="2.8" fill="white" opacity="0.85" class="mv-shine"/>
                <circle cx="41" cy="46" r="1.2" fill="white" opacity="0.35" class="mv-shine"/>
              </svg>
            </div>
            <h3 class="hx-mv-title">Nuestra Visión</h3>
          </div>
          <p class="hx-mv-text">
            Ser reconocidos como una empresa que, partiendo desde abajo, transformó
            el panorama de la ciberseguridad ofensiva — formando talento, aportando
            soluciones reales y marcando una diferencia en cada organización que
            confía en nosotros.
          </p>
        </div>

      </div>

    </div>
  </section>


  <!-- ================================
       ¿POR QUÉ ELEGIR HAXOF?
  ================================ -->
  <section class="features">
    <div class="container">
      <h2 class="section-title">¿Por qué elegir HAXOF?</h2>
      <div class="features-grid features-grid--3">

        <!-- Tarjeta 1: 100% Protección -->
        <div class="feature-card">
          <div class="feature-card-inner">
            <div class="feature-card-front">
              <div class="feature-anim-icon feature-anim-shield">
                <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path class="shield-body" d="M32 4L8 14v18c0 14 10.5 24.5 24 28 13.5-3.5 24-14 24-28V14L32 4z" stroke="#3486FF" stroke-width="2.5" stroke-linejoin="round"/>
                  <path class="shield-check" d="M22 32l7 7 13-13" stroke="#00d4ff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                  <circle class="shield-pulse" cx="32" cy="32" r="28" stroke="#3486FF" stroke-width="1" stroke-dasharray="4 4"/>
                </svg>
              </div>
              <h3>100% de Protección Asegurada</h3>
            </div>
            <div class="feature-card-back">
              <p>Protegemos tu empresa de vulnerabilidades críticas. Análisis de seguridad, simulaciones de ataques y soporte continuo para tu equipo.</p>
            </div>
          </div>
        </div>

        <!-- Tarjeta 2: Certificaciones -->
        <div class="feature-card">
          <div class="feature-card-inner">
            <div class="feature-card-front">
              <div class="feature-anim-icon feature-anim-cert">
                <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect class="cert-card" x="6" y="10" width="52" height="36" rx="4" stroke="#3486FF" stroke-width="2.5"/>
                  <path class="cert-lines" d="M14 22h20M14 30h14" stroke="#00d4ff" stroke-width="2.5" stroke-linecap="round"/>
                  <circle class="cert-badge" cx="48" cy="46" r="10" fill="#0a0e17" stroke="#3486FF" stroke-width="2"/>
                  <path class="cert-star" d="M48 40l1.8 3.6 4 .6-2.9 2.8.7 4L48 49l-3.6 1.9.7-4-2.9-2.8 4-.6z" fill="#00d4ff"/>
                </svg>
              </div>
              <h3>Certificaciones Internacionales</h3>
            </div>
            <div class="feature-card-back">
              <p>Preparación para certificaciones globales reconocidas. Apoyo completo para aprobar exámenes oficiales y vinculación laboral.</p>
            </div>
          </div>
        </div>

        <!-- Tarjeta 3: Infraestructura -->
        <div class="feature-card">
          <div class="feature-card-inner">
            <div class="feature-card-front">
              <div class="feature-anim-icon feature-anim-server">
                <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect class="server-1" x="8" y="8" width="48" height="14" rx="3" stroke="#3486FF" stroke-width="2.5"/>
                  <rect class="server-2" x="8" y="26" width="48" height="14" rx="3" stroke="#3486FF" stroke-width="2.5"/>
                  <rect class="server-3" x="8" y="44" width="48" height="12" rx="3" stroke="#3486FF" stroke-width="2.5"/>
                  <circle class="server-dot-1" cx="48" cy="15" r="3" fill="#00d4ff"/>
                  <circle class="server-dot-2" cx="48" cy="33" r="3" fill="#00d4ff"/>
                  <circle class="server-dot-3" cx="48" cy="50" r="3" fill="#3486FF"/>
                </svg>
              </div>
              <h3>Infraestructura Avanzada</h3>
            </div>
            <div class="feature-card-back">
              <p>Laboratorios especializados y tecnología de última generación para un aprendizaje realista y efectivo.</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- ================================
       CARRUSEL CERTIFICACIONES
  ================================ -->
  <section class="certifications">
    <div class="container">
      <h2 class="section-title">Certificaciones</h2>
    </div>
    <div class="cert-track">
      <div class="cert-item"><img src="/public/images/eCPPT.svg"    alt="eCPPT"    /></div>
      <div class="cert-item"><img src="/public/images/eJPT.png"     alt="eJPT"     /></div>
      <div class="cert-item"><img src="/public/images/eWPT.png"     alt="eWPT"     /></div>
      <div class="cert-item"><img src="/public/images/eWPTX.png"    alt="eWPTX"    /></div>
      <div class="cert-item"><img src="/public/images/OSCP.png"     alt="OSCP"     /></div>
      <div class="cert-item"><img src="/public/images/OSWE.png"     alt="OSWE"     /></div>
      <div class="cert-item"><img src="/public/images/iso27001.png" alt="ISO 27001" /></div>
      <div class="cert-item"><img src="/public/images/CEH.png"      alt="CEH"      /></div>
    </div>
  </section>


  <!-- ================================
       TALENTOS HAXOF
  ================================ -->
  <section class="hx-talentos" id="Talentos">

    <!-- Header -->
    <div class="hx-talentos-header">
      <span class="hx-talentos-subtitle">NUESTRO EQUIPO</span>
      <h2 class="section-title">Talentos HAXOF</h2>
      <p class="hx-talentos-desc">Profesionales expertos comprometidos con la ciberseguridad y la innovación tecnológica</p>
    </div>

    <!-- Carrusel 3D -->
    <div class="hx-carousel-wrap" id="hx-carousel-container">
      <div class="hx-carousel-track" id="hx-carousel-track"></div>
    </div>

    <!-- Dots + Flechas -->
    <div class="hx-dots" id="hx-dots"></div>
    <div class="hx-nav-row">
      <button class="hx-nav-btn hx-nav-prev" id="hx-prev-btn" aria-label="Anterior">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      </button>
      <button class="hx-nav-btn hx-nav-next" id="hx-next-btn" aria-label="Siguiente">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
      </button>
    </div>

  </section>

  <!-- Modal Talento -->
  <div class="hx-modal-overlay" id="hx-modal-overlay">
    <div class="hx-modal-content">
      <div class="hx-modal-header">
        <div class="hx-modal-img-wrap" id="hx-modal-img-wrap">
          <img id="hx-modal-img" src="" alt="" class="hx-modal-img" />
          <div class="hx-modal-img-overlay">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
            <span>Ver imagen</span>
          </div>
        </div>
        <div class="hx-modal-header-text">
          <h3 id="hx-modal-nombre" class="hx-modal-nombre"></h3>
          <p id="hx-modal-rol" class="hx-modal-rol"></p>
        </div>
        <button class="hx-modal-close" id="hx-modal-close" aria-label="Cerrar">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
      <div class="hx-modal-body">
        <div class="hx-modal-left">
          <div class="hx-modal-section">
            <h4 class="hx-modal-section-title">Acerca de</h4>
            <p id="hx-modal-desc" class="hx-modal-desc"></p>
          </div>
          <div class="hx-modal-section">
            <h4 class="hx-modal-section-title">Tecnologías</h4>
            <div id="hx-modal-tecnologias" class="hx-modal-tags"></div>
          </div>
        </div>
        <div class="hx-modal-right">
          <div class="hx-modal-section">
            <h4 class="hx-modal-section-title">Certificaciones</h4>
            <div id="hx-modal-certs" class="hx-modal-certs-list"></div>
          </div>
          <div class="hx-modal-section">
            <h4 class="hx-modal-section-title">Habilidades</h4>
            <div id="hx-modal-habilidades" class="hx-modal-skills"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Lightbox -->
  <div class="hx-lightbox" id="hx-lightbox">
    <button class="hx-lightbox-close" id="hx-lightbox-close" aria-label="Cerrar imagen">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
    <img id="hx-lightbox-img" src="" alt="" class="hx-lightbox-img" />
  </div>

  </section>


  <!-- ================================
       PREGUNTAS FRECUENTES + FORMULARIO
  ================================ -->
  <section class="faq" id="Pasantias">
    <div class="container">
      <h2 class="section-title">Preguntas Frecuentes &amp; Contacto</h2>

      <div class="faq-container">

        <div class="faq-item">
          <div class="faq-question">
            ¿Cuáles son los beneficios de realizar un curso de hacking ético?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Los cursos de hacking ético te preparan para identificar vulnerabilidades en sistemas
              informáticos, proteger organizaciones contra ciberataques, y desarrollar una carrera bien
              remunerada en un sector con alta demanda de profesionales.</p>
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            ¿Qué garantías ofrece HAXOF como servicio de protección?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Garantizamos que la empresa o persona que contrate nuestros servicios no tendrá vulnerabilidades
              en sus portales web o infraestructura tecnológica. Trabajamos para mitigar vulnerabilidades
              críticas y entregamos informes de remediación con seguimiento.</p>
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            ¿Hay laboratorios prácticos en el curso?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Sí, todos los cursos incluyen laboratorios prácticos en entornos controlados (nuestro Garaje
              de Pruebas) donde puedes aplicar lo aprendido en situaciones reales sin riesgos.</p>
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            ¿Cómo puedo elegir un curso de ciberseguridad que se alinee con mis objetivos profesionales?
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Nuestros asesores académicos pueden ayudarte a identificar el curso más adecuado según tus
              intereses y objetivos profesionales. Ofrecemos orientación personalizada gratuita para guiarte
              en tu camino hacia una carrera en ciberseguridad.</p>
          </div>
        </div>

      </div><!-- /.faq-container -->




    </div>
  </section>

</main>

<?php include 'components/footer.php'; ?>