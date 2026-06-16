<?php
$pageTitle = 'HAXOF - Programación';
include 'components/header.php';
?>

<main>

  <!-- ================================
       HERO — Programación
  ================================ -->
  <section class="prog-hero">
    <div class="prog-hero-imgbg"></div>
    <div class="prog-overlay-global"></div>
    <div class="prog-hero-dots"></div>
    <div class="prog-scanlines"></div>

    <div class="prog-hero-content">

      <!-- Columna izquierda: texto -->
      <div class="prog-hero-left">
        <span class="prog-hero-tag">desarrollo profesional</span>
        <h1 class="prog-hero-title">Desarrollo y <br /><span class="prog-hero-accent">Programación</span></h1>
        <p class="prog-hero-desc">
          Desarrollamos soluciones digitales a medida usando metodología Scrum,
          garantizando calidad, eficiencia y resultados adaptados a cada proyecto.
        </p>
        <button class="prog-hero-btn" onclick="scrollToServicios()">
          VER SERVICIOS
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 8H15M15 8L8 1M15 8L8 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>

      <!-- Columna derecha: terminal -->
      <div class="prog-hero-visual">
        <div class="prog-terminal">
          <div class="prog-terminal-header">
            <div class="prog-tdot r"></div>
            <div class="prog-tdot y"></div>
            <div class="prog-tdot g"></div>
            <div class="prog-terminal-title">~/projects/haxof/deploy.sh</div>
          </div>
          <div class="prog-terminal-body">
            <div><span class="tc"># Iniciando ciclo de desarrollo...</span></div>
            <div>$ <span class="tk">scrum</span> sprint --start</div>
            <br>
            <div><span class="tc">[1/4]</span> Analizando requerimientos... <span class="tg">✓</span></div>
            <div><span class="tc">[2/4]</span> Diseñando arquitectura... <span class="tg">✓</span></div>
            <div><span class="tc">[3/4]</span> Desarrollando solución... <span class="tg">✓</span></div>
            <div><span class="tc">[4/4]</span> Desplegando en producción...</div>
            <br>
            <div class="tg">🚀 ¡Entrega exitosa al cliente!</div>
            <div>URL: <span class="ts">https://app.cliente.dev</span></div>
            <div>Stack: <span class="tv">PHP · MySQL · Docker</span></div>
            <div>$ <span class="prog-tcursor"></span></div>
          </div>
        </div>

        <div class="prog-hero-stat">
          <div class="prog-stat-icon">⚡</div>
          <div>
            <div class="prog-hero-stat-num">+50</div>
            <div class="prog-hero-stat-label">Proyectos entregados</div>
          </div>
        </div>
      </div>

    </div>
  </section>


  <!-- ================================
       ¿POR QUÉ ELEGIR NUESTRO EQUIPO?
  ================================ -->
  <section class="why-cyber">
    <div class="why-left">
      <h2>¿POR QUÉ ELEGIR<br />NUESTRO EQUIPO?</h2>
      <p>
        Trabajamos con metodología ágil Scrum para garantizar entregas rápidas,
        comunicación constante y productos de calidad. Desde aplicaciones web hasta
        integraciones en la nube, nuestro equipo cubre todo el ciclo de desarrollo.
      </p>
    </div>
    <div class="why-right">
      <div class="prog-tech-icons">
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/csharp/csharp-original.svg" alt="C#" /><span>C#</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python" /><span>Python</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js" /><span>Node.js</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript" /><span>JavaScript</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP" /><span>PHP</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="MySQL" /><span>MySQL</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/dot-net/dot-net-original-wordmark.svg" alt=".NET" /><span>.NET</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" alt="Laravel" /><span>Laravel</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg" alt="Docker" /><span>Docker</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/amazonwebservices/amazonwebservices-original-wordmark.svg" alt="AWS" /><span>AWS</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg" alt="Git" /><span>Git</span></div>
        <div class="prog-tech-icon-item"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg" alt="Vue.js" /><span>Vue.js</span></div>
      </div>
    </div>
  </section>


  <!-- ================================
       CATÁLOGO DE SERVICIOS (carrusel 3D)
  ================================ -->
  <section class="services-section" id="serviciosProg">
    <div class="container">
      <h2 class="section-title">Catálogo de Servicios</h2>
    </div>

    <div class="hx3d-wrapper" id="hx3dProg">
      <div class="hx3d-container" id="hx3dContainerProg">
        <div class="hx3d-track" id="hx3dTrackProg">

          <div class="hx3d-card">
            <span class="hx3d-badge">A Medida</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1555066931-4365d14431b9?w=700&q=80" alt="Desarrollo de Software" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Desarrollo de Software a Medida</h3>
              <p class="hx3d-desc">Diseño y creación de aplicaciones personalizadas para computadoras personales o empresariales.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Web</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1547658719-da2b51169166?w=700&q=80" alt="Desarrollo Web" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Desarrollo Web</h3>
              <p class="hx3d-desc">Creación de sitios web, plataformas e-commerce y aplicaciones web modernas y responsivas.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Datos</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=700&q=80" alt="Bases de Datos" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Desarrollo de Bases de Datos</h3>
              <p class="hx3d-desc">Diseño, implementación y optimización de estructuras para el almacenamiento seguro de información.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Integración</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=700&q=80" alt="Integración de Sistemas" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Integración de Sistemas</h3>
              <p class="hx3d-desc">Conexión de aplicaciones y software existente mediante API y middleware para mejorar la interoperabilidad.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">API</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700&q=80" alt="APIs" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Creación y Diseño de APIs</h3>
              <p class="hx3d-desc">Diseño, desarrollo y documentación de APIs REST y GraphQL para la comunicación entre sistemas.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Soporte</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=700&q=80" alt="Mantenimiento de Software" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Mantenimiento de Software</h3>
              <p class="hx3d-desc">Actualizaciones, parches y soporte preventivo/correctivo de programas y aplicaciones de usuario.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Arquitectura</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=700&q=80" alt="Arquitectura de Sistemas" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Arquitectura de Sistemas</h3>
              <p class="hx3d-desc">Diseño de la estructura tecnológica interna para garantizar la seguridad y eficiencia del sistema.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Mobile</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=700&q=80" alt="Aplicaciones Móviles" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Desarrollo de Aplicaciones Móviles</h3>
              <p class="hx3d-desc">Diseño y creación de aplicaciones para iOS y Android, tanto nativas como multiplataforma.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Automatización</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1579548122080-c35fd6820ecb?w=700&q=80" alt="Automatización" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Automatización y Scripting</h3>
              <p class="hx3d-desc">Desarrollo de scripts y bots para automatizar tareas repetitivas: reportes, transferencia de datos y flujos internos.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">Cloud</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=700&q=80" alt="Cloud Computing" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Trabajo en la Nube</h3>
              <p class="hx3d-desc">Despliegue y administración de aplicaciones en AWS, Azure y Google Cloud, incluyendo serverless y contenedores.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

          <div class="hx3d-card">
            <span class="hx3d-badge">QA</span>
            <div class="hx3d-img"><img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700&q=80" alt="QA Testing" /></div>
            <div class="hx3d-body">
              <h3 class="hx3d-title">Pruebas y Control de Calidad</h3>
              <p class="hx3d-desc">Diseño e implementación de pruebas automatizadas unitarias, de integración y end-to-end para garantizar la estabilidad.</p>
              <a href="/contacto.php" class="gc-btn">Reservar demostración</a>
            </div>
          </div>

        </div>
      </div>

      <div class="hx3d-controls-wrap">
        <div class="hx3d-dots" id="hx3dDotsProg"></div>
        <div class="hx3d-controls">
          <button class="hx3d-btn" id="hx3dPrevProg">❮</button>
          <button class="hx3d-btn" id="hx3dNextProg">❯</button>
        </div>
      </div>
    </div>
  </section>





  <!-- ================================
       ¿QUÉ TÉCNICAS / TECNOLOGÍAS?
  ================================ -->
  <section class="prog-tech-section">
    <div class="container">
      <h2 class="section-title">¿Qué técnicas / tecnologías puedes usar?</h2>
      <div class="prog-tech-grid">

        <div class="prog-tech-card">
          <div class="prog-tech-icon"><i class="fas fa-code"></i></div>
          <h3>Maquetado usando HTML + CSS + JavaScript</h3>
          <p>Para el front-end (estructura, estilo, interactividad).</p>
        </div>

        <div class="prog-tech-card">
          <div class="prog-tech-icon"><i class="fas fa-server"></i></div>
          <h3>Programación del lado del servidor</h3>
          <p>Cuando se requiera lógica, bases de datos, gestión de contenido / usuarios / datos dinámicos.</p>
        </div>

        <div class="prog-tech-card">
          <div class="prog-tech-icon"><i class="fas fa-database"></i></div>
          <h3>Gestión de bases de datos</h3>
          <p>MySQL, PostgreSQL, MongoDB para almacenar y recuperar información de forma eficiente.</p>
        </div>

        <div class="prog-tech-card">
          <div class="prog-tech-icon"><i class="fas fa-cloud"></i></div>
          <h3>Despliegue en la nube</h3>
          <p>AWS, Azure, Google Cloud para escalabilidad, disponibilidad y rendimiento óptimo.</p>
        </div>

      </div>
    </div>
  </section>


  <!-- ================================
       BENEFICIOS PARA EL CLIENTE
  ================================ -->
  <section class="prog-benefits-section">
    <div class="container">
      <h2 class="section-title">Beneficios para el cliente</h2>
      <div class="prog-benefits-grid">

        <!-- Web Básica -->
        <div class="prog-benefit-card">
          <div class="prog-benefit-inner"></div>
          <div class="prog-benefit-img">
            <img src="public/images/prograb1.png" alt="Web Básica" />
          </div>
          <div class="prog-benefit-front">
            <h3>Web Básica</h3>
          </div>
          <div class="prog-benefit-back">
            <p>Página simple e informativa. Ideal para presencia digital inicial con diseño profesional y carga rápida.</p>
          </div>
        </div>

        <!-- Web Estándar -->
        <div class="prog-benefit-card">
          <div class="prog-benefit-inner"></div>
          <div class="prog-benefit-img">
            <img src="public/images/prograb2.png" alt="Web Estándar" />
          </div>
          <div class="prog-benefit-front">
            <h3>Web Estándar</h3>
          </div>
          <div class="prog-benefit-back">
            <p>Incluye funcionalidades extra: formularios, diseño responsive y mantenimiento básico.</p>
          </div>
        </div>

        <!-- Web Avanzada -->
        <div class="prog-benefit-card">
          <div class="prog-benefit-inner"></div>
          <div class="prog-benefit-img">
            <img src="public/images/prograb3.png" alt="Web Avanzada" />
          </div>
          <div class="prog-benefit-front">
            <h3>Web Avanzada</h3>
          </div>
          <div class="prog-benefit-back">
            <p>Incluye funcionalidades complejas: base de datos, panel administrativo, comercio e integración con otros servicios.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php include 'components/footer.php'; ?>

<script>
function scrollToServicios() {
    document.getElementById('serviciosProg').scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>