<?php
/**
 * components/header.php
 * Header compartido — HAXOF GROUP
 */
$pageTitle = $pageTitle ?? 'HAXOF GROUP';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&family=Poppins:wght@600;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
  <link rel="stylesheet" href="/public/css/tokens.css" />
  <link rel="stylesheet" href="/public/css/global.css" />
  <link rel="stylesheet" href="/public/css/layout.css" />
  <link rel="stylesheet" href="/public/css/style.css" />
</head>

<body>

<header id="mainHeader">
  <div class="container header-container">
    <a href="/index.php">
      <img src="/public/images/logo-haxof.png" alt="HAXOF Logo" class="logo-img" />
    </a>
    <nav>
      <ul class="main-nav">
        <li><a href="/index.php#Inicio">Inicio</a></li>
        <li><a href="/index.php#Empresa">Sobre Nosotros</a></li>
        <li>
          <button id="solucionesToggle" class="nav-mega-btn" aria-expanded="false" aria-controls="mm-wrap">
            Soluciones
            <svg class="mm-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M6 9l6 6 6-6"/>
            </svg>
          </button>
        </li>
        <li><a href="/cursos.php#Cursos">Cursos</a></li>
        <li><a href="/contacto.php">Contacto</a></li>
      </ul>
    </nav>
  </div>
</header>

<div id="mm-overlay" class="mm-overlay"></div>

<div id="mm-wrap" class="mm-wrap" role="dialog" aria-label="Menú de soluciones">
  <div class="mm-inner">

    <!-- Sidebar izquierdo -->
    <aside class="mm-cats">
      <p class="mm-cats-label">Nuestras Soluciones</p>
      <ul class="mm-cat-list" role="tablist">

        <li class="mm-cat-item is-active" role="tab" tabindex="0" aria-selected="true"
            data-cat="prog" data-title="Programación" data-badge="Tendencia" data-url="/programacion.php">
          <div class="mm-cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg>
          </div>
          <div class="mm-cat-info">
            <div class="mm-cat-name">Programación</div>
            <div class="mm-cat-count">10 servicios</div>
          </div>
          <svg class="mm-cat-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        </li>

        <li class="mm-cat-item" role="tab" tabindex="0" aria-selected="false"
            data-cat="seg" data-title="Ciberseguridad" data-badge="Crítico" data-url="/ciberseguridad.php">
          <div class="mm-cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <div class="mm-cat-info">
            <div class="mm-cat-name">Ciberseguridad</div>
            <div class="mm-cat-count">10 servicios</div>
          </div>
          <svg class="mm-cat-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        </li>

        <li class="mm-cat-item" role="tab" tabindex="0" aria-selected="false"
            data-cat="redes" data-title="Redes" data-badge="Esencial" data-url="/redes.php">
          <div class="mm-cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="2"/>
              <path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"/>
            </svg>
          </div>
          <div class="mm-cat-info">
            <div class="mm-cat-name">Redes</div>
            <div class="mm-cat-count">10 servicios</div>
          </div>
          <svg class="mm-cat-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        </li>

        <li class="mm-cat-item" role="tab" tabindex="0" aria-selected="false"
            data-cat="datos" data-title="Análisis de Datos" data-badge="Popular" data-url="/servicios.php">
          <div class="mm-cat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
          </div>
          <div class="mm-cat-info">
            <div class="mm-cat-name">Análisis de Datos</div>
            <div class="mm-cat-count">10 servicios</div>
          </div>
          <svg class="mm-cat-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        </li>

      </ul>
    </aside>

    <!-- Panel derecho -->
    <section class="mm-panels">
      <div class="mm-panels-header">
        <span class="mm-panels-title" id="mm-panels-title">Programación</span>
        <a class="mm-panels-ver-todos" id="mm-panels-ver-todos" href="/programacion.php">Ver todos →</a>
      </div>

      <!-- Programación -->
      <div id="mm-panel-prog" class="mm-panel mm-panel--prog is-active" role="tabpanel" data-panel="prog">
        <div class="mm-cards-grid">
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Desarrollo Web</div><p class="mm-card-desc">Aplicaciones modernas con React, Vue y Angular</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><div class="mm-card-body"><div class="mm-card-name">APIs REST &amp; GraphQL <span class="mm-badge-new">HOT</span></div><p class="mm-card-desc">APIs escalables, documentadas y listas para producción</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Automatización</div><p class="mm-card-desc">Scripts, bots y flujos para optimizar tus operaciones</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12H2V6c0-1.1.9-2 2-2z"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Sistemas a Medida</div><p class="mm-card-desc">Software empresarial personalizado a tus necesidades</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Aplicaciones Móviles</div><p class="mm-card-desc">Apps nativas y multiplataforma con React Native y Flutter</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Bases de Datos</div><p class="mm-card-desc">Diseño y optimización SQL/NoSQL para alta demanda</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4-7 4A2 2 0 0 0 3 8v8l7 4 7-4a2 2 0 0 0 1-1.73z"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Microservicios</div><p class="mm-card-desc">Arquitectura escalable con Docker, Kubernetes y CI/CD</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Integración de IA <span class="mm-badge-new">NEW</span></div><p class="mm-card-desc">Chatbots, LLMs y automatización inteligente</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div><div class="mm-card-body"><div class="mm-card-name">E-commerce</div><p class="mm-card-desc">Tiendas online de alto rendimiento con pasarelas de pago</p></div></a>
          <a href="/programacion.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Dashboards</div><p class="mm-card-desc">Paneles de control interactivos para monitoreo en tiempo real</p></div></a>
        </div>
      </div>

      <!-- Ciberseguridad -->
      <div id="mm-panel-seg" class="mm-panel mm-panel--seg" role="tabpanel" data-panel="seg">
        <div class="mm-cards-grid">
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Pentesting Web</div><p class="mm-card-desc">Pruebas de penetración éticas para identificar vulnerabilidades</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Auditorías de Seguridad</div><p class="mm-card-desc">Evaluación completa de tu infraestructura con reportes</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Hardening de Servidores <span class="mm-badge-new">NEW</span></div><p class="mm-card-desc">Fortificación de sistemas y configuraciones seguras</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Monitoreo SIEM 24/7</div><p class="mm-card-desc">SOC dedicado con detección y respuesta en tiempo real</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Análisis de Vulnerabilidades</div><p class="mm-card-desc">Escaneo automatizado y manual de activos expuestos</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Red Team</div><p class="mm-card-desc">Simulación de ataques reales para medir tu defensa</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16h16V8z"/><path d="M14 2v6h6"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Normativa &amp; Compliance</div><p class="mm-card-desc">Alineación con ISO 27001, NIST, GDPR y regulaciones</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Respuesta a Incidentes</div><p class="mm-card-desc">Contención, análisis forense y recuperación ante brechas</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Phishing Simulado <span class="mm-badge-new">HOT</span></div><p class="mm-card-desc">Campañas controladas para elevar la conciencia del equipo</p></div></a>
          <a href="/ciberseguridad.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Seguridad en la Nube</div><p class="mm-card-desc">Evaluación y protección de entornos AWS, Azure y GCP</p></div></a>
        </div>
      </div>

      <!-- Redes -->
      <div id="mm-panel-redes" class="mm-panel mm-panel--redes" role="tabpanel" data-panel="redes">
        <div class="mm-cards-grid">
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><path d="M6 6h.01M6 18h.01"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Infraestructura TI</div><p class="mm-card-desc">Data centers, servidores físicos y virtuales, storage y backup</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v4M12 16h.01"/></svg></div><div class="mm-card-body"><div class="mm-card-name">VPN Empresarial <span class="mm-badge-new">NEW</span></div><p class="mm-card-desc">Conexiones seguras para trabajo remoto y oficinas distribuidas</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01"/></svg></div><div class="mm-card-body"><div class="mm-card-name">WiFi Corporativo</div><p class="mm-card-desc">Cobertura total sin zonas muertas con gestión centralizada</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Soporte Empresarial 24/7</div><p class="mm-card-desc">Mesa de ayuda con SLAs garantizados y atención continua</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Monitoreo de Red</div><p class="mm-card-desc">Supervisión proactiva del tráfico y alertas en tiempo real</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="2"/><path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Diseño LAN/WAN</div><p class="mm-card-desc">Arquitectura de red optimizada para tu operación</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10M12 20V4M6 20v-6"/></svg></div><div class="mm-card-body"><div class="mm-card-name">QoS &amp; Optimización</div><p class="mm-card-desc">Gestión de ancho de banda y priorización de tráfico crítico</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Firewall &amp; UTM</div><p class="mm-card-desc">Implementación y gestión de perímetro de seguridad de red</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Cableado Estructurado</div><p class="mm-card-desc">Instalación certificada Cat6/6A y fibra óptica</p></div></a>
          <a href="/redes.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16h16V8z"/><path d="M14 2v6h6"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Documentación de Red</div><p class="mm-card-desc">Inventario, diagramas y procedimientos actualizados</p></div></a>
        </div>
      </div>

      <!-- Análisis de Datos -->
      <div id="mm-panel-datos" class="mm-panel mm-panel--datos" role="tabpanel" data-panel="datos">
        <div class="mm-cards-grid">
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Dashboards Interactivos <span class="mm-badge-new">NEW</span></div><p class="mm-card-desc">Visualizaciones en tiempo real con KPIs personalizados</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4-7 4A2 2 0 0 0 3 8v8l7 4 7-4a2 2 0 0 0 1-1.73z"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Business Intelligence</div><p class="mm-card-desc">Insights accionables para decisiones estratégicas</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96-.46 2.5 2.5 0 0 1-2.96-3.08"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Machine Learning</div><p class="mm-card-desc">Modelos predictivos para automatizar procesos complejos</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16h16V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg></div><div class="mm-card-body"><div class="mm-card-name">ETL &amp; Limpieza de Datos</div><p class="mm-card-desc">Normalización y preparación de datasets para análisis avanzado</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Data Warehouse</div><p class="mm-card-desc">Centralización y gobernanza de datos empresariales</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Análisis Predictivo</div><p class="mm-card-desc">Forecasting y modelos estadísticos para anticipar tendencias</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Web Scraping <span class="mm-badge-new">HOT</span></div><p class="mm-card-desc">Extracción automatizada de datos desde fuentes públicas</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Reportería Automatizada</div><p class="mm-card-desc">Generación y distribución automática de reportes ejecutivos</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><div class="mm-card-body"><div class="mm-card-name">Seguridad de Datos</div><p class="mm-card-desc">Clasificación, cifrado y control de acceso a datos sensibles</p></div></a>
          <a href="/servicios.php" class="mm-card"><div class="mm-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10M12 20V4M6 20v-6"/></svg></div><div class="mm-card-body"><div class="mm-card-name">KPIs &amp; Métricas</div><p class="mm-card-desc">Definición y seguimiento de indicadores clave de desempeño</p></div></a>
        </div>
      </div>
    </section>
  </div>




  <!-- CTA inferior -->
  <footer class="mm-cta">
    <div class="mm-cta-text">
      <p class="mm-cta-heading">¿No encuentras lo que buscas?</p>
      <p class="mm-cta-sub">Podemos crear una solución personalizada para ti</p>
    </div>
    <a href="/contacto.php" class="mm-cta-btn">
      Solicitar solución personalizada
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M5 12h14M12 5l7 7-7 7"/>
      </svg>
    </a>
  </footer>

</div><!-- /mm-wrap -->