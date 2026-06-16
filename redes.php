<?php
$pageTitle = 'HAXOF - Servicio de Redes';
include 'components/header.php';
?>

<main>
  <!-- ================================
       HERO — Redes
  ================================ -->
  <section class="net-hero">
    <div class="net-hero-dots" aria-hidden="true"></div>
    <div class="net-hero-blobs" aria-hidden="true">
      <span class="net-blob net-blob-1"></span>
      <span class="net-blob net-blob-2"></span>
    </div>

    <div class="net-hero-bg" aria-hidden="true">
      <!-- Placeholder: reutiliza una imagen existente del proyecto -->
      <img src="/public/images/redes.png" alt="" />
    </div>

    <div class="container net-hero-container">
      <div class="net-hero-left">
        <div class="net-hero-tag">IMPULSANDO TU RED</div>
        <h1 class="net-hero-title">Servicio de Redes</h1>
        <p class="net-hero-sub">
          Diseñamos, optimizamos y aseguramos tu infraestructura para que tu conexión sea rápida,
          estable y lista para crecer.
        </p>

        <div class="net-hero-cta">
          <a href="/contacto.php" class="btn">Cotizar</a>
          <a href="#servicios" class="btn-ghost">
            Ver servicios <i class="fas fa-arrow-down"></i>
          </a>
        </div>
      </div>

      <div class="net-hero-right">
        <div class="net-hero-panel">
          <p class="net-hero-desc">
            Configuración, instalación y mantenimiento de redes. Optimización de conexión,
            seguridad y estabilidad para garantizar un mejor rendimiento.
          </p>

          <div class="net-hero-metrics" role="list">
            <div class="net-metric" role="listitem">
              <span class="net-metric-k">WiFi</span>
              <span class="net-metric-v">Cobertura real</span>
            </div>
            <div class="net-metric" role="listitem">
              <span class="net-metric-k">LAN</span>
              <span class="net-metric-v">Orden y performance</span>
            </div>
            <div class="net-metric" role="listitem">
              <span class="net-metric-k">Seg.</span>
              <span class="net-metric-v">Buenas prácticas</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================================
       ¿POR QUÉ ELEGIRNOS?
  ================================ -->
  <section class="net-why">
    <div class="container">
      <h2 class="section-title section-title--left">¿Por qué elegirnos?</h2>

      <div class="net-why-grid">
        <div class="net-why-item">
          <div class="net-why-icon"><i class="fas fa-satellite-dish"></i></div>
          <div class="net-why-text">
            <span class="net-why-head">Cobertura total sin zonas muertas</span>
            <span class="net-why-sub">Site survey, canalización y ajuste fino.</span>
          </div>
        </div>

        <div class="net-why-item">
          <div class="net-why-icon"><i class="fas fa-gauge-high"></i></div>
          <div class="net-why-text">
            <span class="net-why-head">Alta velocidad y estabilidad</span>
            <span class="net-why-sub">Optimización de tráfico y QoS.</span>
          </div>
        </div>

        <div class="net-why-item">
          <div class="net-why-icon"><i class="fas fa-lock"></i></div>
          <div class="net-why-text">
            <span class="net-why-head">Redes seguras y protegidas</span>
            <span class="net-why-sub">Segmentación, reglas y hardening.</span>
          </div>
        </div>

        <div class="net-why-item">
          <div class="net-why-icon"><i class="fas fa-sliders-h"></i></div>
          <div class="net-why-text">
            <span class="net-why-head">Soluciones personalizadas</span>
            <span class="net-why-sub">Diseño a medida para tu operación.</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================================
       CATÁLOGO DE SERVICIOS (carrusel 3D)
  ================================ -->
  <section class="services-section" id="servicios">
    <div class="container">
      <h2 class="section-title">Catálogo de Servicios</h2>
    </div>

    <div class="hx3d-wrapper" id="hx3dRedes">
      <div class="hx3d-container" id="hx3dContainerRedes">
        <div class="hx3d-track" id="hx3dTrackRedes">

          <div class="hx3d-card">
            <span class="hx3d-badge">LAN/WAN</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=700&q=80" alt="Diseño de Red LAN/WAN" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Diseño de Red LAN/WAN</h3>
              <p class="hx3d-desc">Análisis, diseño y documentación de arquitecturas de red de acuerdo a necesidades reales y estándares locales.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Equipos</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=700&q=80" alt="Configuración de Equipos" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Configuración de Equipos</h3>
              <p class="hx3d-desc">Configuración de switches, routers y access points (Cisco, MikroTik, Ubiquiti) con VLANs y routing.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Seguridad</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=700&q=80" alt="Segmentación de Red" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Segmentación de Red</h3>
              <p class="hx3d-desc">Implementación de VLANs, subnetting y políticas de acceso para optimizar el rendimiento y mejorar la seguridad.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Diagnóstico</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1551703599-6b3e8379aa8c?w=700&q=80" alt="Diagnóstico de Red" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Diagnóstico de Red</h3>
              <p class="hx3d-desc">Análisis de tráfico, detección de cuellos de botella y resolución de fallas en la infraestructura de red.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Infra</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1600267185393-1b51aea03e03?w=700&q=80" alt="Instalación de Servidores" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Instalación de Servidores</h3>
              <p class="hx3d-desc">Montaje, configuración base y puesta a punto de servidores con roles básicos (AD/DNS/DHCP) y hardening.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Soporte</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=700&q=80" alt="Mantenimiento de Hardware" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Mantenimiento de Hardware</h3>
              <p class="hx3d-desc">Limpieza física, revisión de componentes y diagnóstico de fallas en equipos de cómputo y red.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Windows</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=700&q=80" alt="Instalación Windows" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Instalación Windows</h3>
              <p class="hx3d-desc">Instalación, configuración base y optimización de Windows para entornos de trabajo con drivers, updates y hardening básico.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Linux</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1629654297299-c8506221ca97?w=700&q=80" alt="Instalación Linux" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Instalación Linux</h3>
              <p class="hx3d-desc">Instalación y configuración de Linux para servidores o estaciones de trabajo, con usuarios, permisos y SSH seguro.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Preventivo</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?w=700&q=80" alt="Plan Preventivo" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Plan Preventivo</h3>
              <p class="hx3d-desc">Rutinas y calendario de mantenimiento para evitar caídas, con checklist mensual, backups de configuración y reporte ejecutivo.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Mejora</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700&q=80" alt="Optimización Continua" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Optimización Continua</h3>
              <p class="hx3d-desc">Ajustes periódicos de señal, canales y configuración para mantener el rendimiento óptimo de tu red.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

        </div>
      </div>

      <div class="hx3d-controls-wrap">
        <div class="hx3d-dots" id="hx3dDotsRedes"></div>
        <div class="hx3d-controls">
          <button class="hx3d-btn" id="hx3dPrevRedes">❮</button>
          <button class="hx3d-btn" id="hx3dNextRedes">❯</button>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include 'components/footer.php'; ?>