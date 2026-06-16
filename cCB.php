<?php
$pageTitle = 'HAXOF - Cursos de Ciberseguridad';
include 'components/header.php';
?>

<main>

  <!-- ================================
       HERO — Cursos de Ciberseguridad
  ================================ -->
  <section class="ccb-hero">
    <div class="ccb-hero-imgbg">
      <img src="https://s3.us-east-2.amazonaws.com/mgpanel/7086-hacker-1--CRF.jpg" alt="Cybersecurity" />
      <div class="ccb-img-inner-overlay"></div>
    </div>
    <div class="ccb-overlay-global"></div>
    <div class="ccb-hero-dots"></div>
    <div class="ccb-scanlines"></div>
    <div class="ccb-hero-content">
      <span class="ccb-hero-tag">formación especializada</span>
      <h1 class="ccb-hero-title">Cursos de<br /><span class="ccb-hero-accent">Ciberseguridad</span></h1>
      <p class="ccb-hero-desc">
        Aprende las técnicas reales que usan los profesionales para proteger
        sistemas y aprobar certificaciones internacionales.
      </p>
      <button class="ccb-hero-btn" onclick="scrollToGrid()">
        EXPLORAR CURSOS AHORA
      </button>
    </div>
  </section>


  <!-- ================================
       GRID — 20 Cursos de Ciberseguridad
  ================================ -->
  <section class="ccb-grid-section" id="ccbGrid">

    <div class="c-blob c-blob-1"></div>
    <div class="c-blob c-blob-2"></div>
    <div class="c-blob c-blob-3"></div>

    <div class="ccb-grid-header">
      <span class="cursos-tag">20 programas disponibles</span>
      <h2 class="cursos-titulo">Todos los Cursos</h2>
      <p class="cursos-sub">Desde nivel básico hasta especialización avanzada. Elige tu ruta y obtén las certificaciones que el mercado exige.</p>
    </div>

    <div class="cursos-grid ccb-cards-grid">

      <!-- 1 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1614064641938-3bbee52942c7?w=700&q=80" alt="Hacking Ético" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Básico → Avanzado</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Seguridad Ofensiva</div>
          <h3 class="gc-title">Hacking Ético — Nivel Completo</h3>
          <p class="gc-desc">Domina las técnicas que usan los pentesters profesionales: reconocimiento, explotación, post-explotación y reporte.</p>
          <div class="gc-tags"><span class="gc-tag">Kali Linux</span><span class="gc-tag">Metasploit</span><span class="gc-tag">Nmap</span></div>
          <div class="gc-meta"><span>🕐 160 horas</span><span>👥 1,200+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 2 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=700&q=80" alt="Pentesting Web" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Intermedio</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Web Security</div>
          <h3 class="gc-title">Pentesting de Aplicaciones Web</h3>
          <p class="gc-desc">OWASP Top 10 aplicado, SQLi, XSS, CSRF, SSRF, XXE, insecure deserialization y mucho más en laboratorios reales.</p>
          <div class="gc-tags"><span class="gc-tag">Burp Suite</span><span class="gc-tag">OWASP</span><span class="gc-tag">SQLMap</span></div>
          <div class="gc-meta"><span>🕐 120 horas</span><span>👥 980+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 3 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=700&q=80" alt="Analista SOC" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Certificación</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.8</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Operaciones de Seguridad</div>
          <h3 class="gc-title">Analista SOC — Nivel 1, 2 y 3</h3>
          <p class="gc-desc">Monitoreo de alertas, triaje de incidentes, playbooks de respuesta y operación de centros de seguridad (SOC).</p>
          <div class="gc-tags"><span class="gc-tag">SIEM</span><span class="gc-tag">Playbooks</span><span class="gc-tag">IDS/IPS</span></div>
          <div class="gc-meta"><span>🕐 130 horas</span><span>👥 750+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 4 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1597852074816-d933c7d2b988?w=700&q=80" alt="Análisis Forense" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Especialización</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Digital Forensics</div>
          <h3 class="gc-title">Análisis Forense Digital</h3>
          <p class="gc-desc">Adquisición de evidencia, artefactos en Windows/Linux, memory forensics y cadena de custodia digital.</p>
          <div class="gc-tags"><span class="gc-tag">Autopsy</span><span class="gc-tag">Volatility</span><span class="gc-tag">FTK</span></div>
          <div class="gc-meta"><span>🕐 80 horas</span><span>👥 390+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 5 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700&q=80" alt="Threat Intelligence" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">En Tendencia</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Inteligencia de Amenazas</div>
          <h3 class="gc-title">Threat Intelligence &amp; SIEM</h3>
          <p class="gc-desc">Correlación de eventos, dashboards en Splunk/ELK, MITRE ATT&amp;CK e inteligencia de amenazas actionable.</p>
          <div class="gc-tags"><span class="gc-tag">Splunk</span><span class="gc-tag">ELK</span><span class="gc-tag">MITRE</span></div>
          <div class="gc-meta"><span>🕐 100 horas</span><span>👥 620+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 6 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=700&q=80" alt="Desarrollo Seguro" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Dev + Sec</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.7</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">DevSecOps</div>
          <h3 class="gc-title">Desarrollo Seguro con Python</h3>
          <p class="gc-desc">Código seguro, OWASP Top 10 aplicado, fuzzing y análisis estático para devs que quieren construir sin vulnerabilidades.</p>
          <div class="gc-tags"><span class="gc-tag">Python</span><span class="gc-tag">SAST</span><span class="gc-tag">Fuzzing</span></div>
          <div class="gc-meta"><span>🕐 90 horas</span><span>👥 780+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 7 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1518186285589-2f7649de83e0?w=700&q=80" alt="CTF" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Competitivo</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 5.0</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">CTF Training</div>
          <h3 class="gc-title">CTF — Capture The Flag</h3>
          <p class="gc-desc">Entrenamiento intensivo en competencias CTF: Web, Crypto, Pwn, Reversing y Forensics. Prepárate para competir.</p>
          <div class="gc-tags"><span class="gc-tag">CTF</span><span class="gc-tag">Pwn</span><span class="gc-tag">Reversing</span></div>
          <div class="gc-meta"><span>🕐 160 horas</span><span>👥 310+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 8 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1555066931-4365d14431b9?w=700&q=80" alt="Red Team" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Avanzado</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Red Team Operations</div>
          <h3 class="gc-title">Pentesting Avanzado &amp; Red Team</h3>
          <p class="gc-desc">Post-explotación, pivoting, bypass de AV/EDR y simulación de adversarios APT en entornos reales de empresa.</p>
          <div class="gc-tags"><span class="gc-tag">C2 Frameworks</span><span class="gc-tag">Mimikatz</span><span class="gc-tag">OSCP</span></div>
          <div class="gc-meta"><span>🕐 120 horas</span><span>👥 540+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 9 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=700&q=80" alt="Cloud Security" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Cloud</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.7</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Cloud Security</div>
          <h3 class="gc-title">Seguridad en AWS y Azure</h3>
          <p class="gc-desc">IAM misconfiguration, S3 bucket attacks, Azure AD exploitation y hardening de entornos cloud en producción.</p>
          <div class="gc-tags"><span class="gc-tag">AWS</span><span class="gc-tag">Azure</span><span class="gc-tag">Terraform</span></div>
          <div class="gc-meta"><span>🕐 100 horas</span><span>👥 430+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 10 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=700&q=80" alt="Seguridad en Redes" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Intermedio</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.7</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Network Security</div>
          <h3 class="gc-title">Seguridad en Redes &amp; Firewall</h3>
          <p class="gc-desc">Arquitecturas seguras, segmentación, VPN site-to-site, reglas de firewall y monitoreo de tráfico malicioso.</p>
          <div class="gc-tags"><span class="gc-tag">pfSense</span><span class="gc-tag">VPN</span><span class="gc-tag">DMZ</span></div>
          <div class="gc-meta"><span>🕐 60 horas</span><span>👥 560+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 11 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=700&q=80" alt="Malware Analysis" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Especialización</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.8</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Malware &amp; Reversing</div>
          <h3 class="gc-title">Análisis de Malware</h3>
          <p class="gc-desc">Ingeniería inversa estática y dinámica, análisis de ransomware, troyanos y técnicas de evasión de antivirus.</p>
          <div class="gc-tags"><span class="gc-tag">IDA Pro</span><span class="gc-tag">Ghidra</span><span class="gc-tag">x64dbg</span></div>
          <div class="gc-meta"><span>🕐 110 horas</span><span>👥 280+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 12 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=700&q=80" alt="Ingeniería Social" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Básico</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.6</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Social Engineering</div>
          <h3 class="gc-title">Ingeniería Social &amp; Phishing</h3>
          <p class="gc-desc">Técnicas reales de manipulación psicológica, campañas de phishing, vishing, smishing y contramedidas defensivas.</p>
          <div class="gc-tags"><span class="gc-tag">GoPhish</span><span class="gc-tag">SET</span><span class="gc-tag">OSINT</span></div>
          <div class="gc-meta"><span>🕐 50 horas</span><span>👥 870+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 13 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=700&q=80" alt="Active Directory" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Avanzado</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.9</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Windows &amp; AD</div>
          <h3 class="gc-title">Hacking de Active Directory</h3>
          <p class="gc-desc">Kerberoasting, Pass-the-Hash, DCSync, BloodHound, escalada de privilegios y pivoting en entornos Windows corporativos.</p>
          <div class="gc-tags"><span class="gc-tag">BloodHound</span><span class="gc-tag">Impacket</span><span class="gc-tag">CrackMapExec</span></div>
          <div class="gc-meta"><span>🕐 140 horas</span><span>👥 460+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 14 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=700&q=80" alt="Criptografía" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Fundamental</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.7</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Criptografía Aplicada</div>
          <h3 class="gc-title">Criptografía para Hackers</h3>
          <p class="gc-desc">RSA, AES, hashing, PKI, TLS/SSL, ataques criptográficos clásicos y modernos aplicados a entornos reales.</p>
          <div class="gc-tags"><span class="gc-tag">OpenSSL</span><span class="gc-tag">PKI</span><span class="gc-tag">TLS</span></div>
          <div class="gc-meta"><span>🕐 70 horas</span><span>👥 520+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 15 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1579548122080-c35fd6820ecb?w=700&q=80" alt="Linux Hardening" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Básico</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.6</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Linux &amp; Hardening</div>
          <h3 class="gc-title">Scripting con Bash &amp; Hardening Linux</h3>
          <p class="gc-desc">Automatización de tareas, cron jobs, bastionado de servidores, iptables, auditd y detección de intrusos en Linux.</p>
          <div class="gc-tags"><span class="gc-tag">Bash</span><span class="gc-tag">iptables</span><span class="gc-tag">auditd</span></div>
          <div class="gc-meta"><span>🕐 55 horas</span><span>👥 940+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 16 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=700&q=80" alt="OSINT" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">En Tendencia</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.8</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Inteligencia OSINT</div>
          <h3 class="gc-title">OSINT — Inteligencia en Fuentes Abiertas</h3>
          <p class="gc-desc">Reconocimiento pasivo, doxing ético, recolección de metadatos, footprinting corporativo y geolocalización de objetivos.</p>
          <div class="gc-tags"><span class="gc-tag">Maltego</span><span class="gc-tag">Shodan</span><span class="gc-tag">theHarvester</span></div>
          <div class="gc-meta"><span>🕐 65 horas</span><span>👥 1,100+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 17 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=700&q=80" alt="IoT Security" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Especialización</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.7</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">IoT &amp; Hardware</div>
          <h3 class="gc-title">Seguridad en IoT y Dispositivos Embebidos</h3>
          <p class="gc-desc">Firmware dumping, análisis de protocolos MQTT/Zigbee, ataques hardware y explotación de dispositivos conectados.</p>
          <div class="gc-tags"><span class="gc-tag">Firmware</span><span class="gc-tag">MQTT</span><span class="gc-tag">Binwalk</span></div>
          <div class="gc-meta"><span>🕐 85 horas</span><span>👥 210+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 18 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=700&q=80" alt="ISO 27001" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Certificación</span>
          <span class="gc-rating"><span class="c-stars">★★★★☆</span> 4.6</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Governance &amp; Compliance</div>
          <h3 class="gc-title">ISO 27001 &amp; Gestión de Riesgos</h3>
          <p class="gc-desc">Implementación de SGSI, auditorías internas, análisis de riesgos y preparación para la certificación ISO 27001.</p>
          <div class="gc-tags"><span class="gc-tag">ISO 27001</span><span class="gc-tag">NIST</span><span class="gc-tag">Risk Mgmt</span></div>
          <div class="gc-meta"><span>🕐 75 horas</span><span>👥 340+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 19 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=700&q=80" alt="Mobile Security" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Intermedio</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 4.8</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Mobile Hacking</div>
          <h3 class="gc-title">Pentesting en Aplicaciones Móviles</h3>
          <p class="gc-desc">Análisis estático y dinámico de apps Android/iOS, OWASP Mobile Top 10, interceptación de tráfico y bypass de protecciones.</p>
          <div class="gc-tags"><span class="gc-tag">Frida</span><span class="gc-tag">MobSF</span><span class="gc-tag">ADB</span></div>
          <div class="gc-meta"><span>🕐 95 horas</span><span>👥 490+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

      <!-- 20 -->
      <div class="gc">
        <div class="gc-img">
          <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=700&q=80" alt="Incident Response" />
          <div class="gc-img-ov"></div>
          <span class="gc-badge">Avanzado</span>
          <span class="gc-rating"><span class="c-stars">★★★★★</span> 5.0</span>
        </div>
        <div class="gc-body">
          <div class="gc-cat">Incident Response</div>
          <h3 class="gc-title">Respuesta a Incidentes &amp; Threat Hunting</h3>
          <p class="gc-desc">Detección proactiva de amenazas, contención de brechas, análisis post-incidente, eradication y lecciones aprendidas.</p>
          <div class="gc-tags"><span class="gc-tag">DFIR</span><span class="gc-tag">Hunting</span><span class="gc-tag">SOAR</span></div>
          <div class="gc-meta"><span>🕐 115 horas</span><span>👥 370+ alumnos</span></div>
          <button class="gc-btn">Ver Curso</button>
        </div>
      </div>

    </div><!-- /cursos-grid -->
  </section>

</main>



<?php include 'components/footer.php'; ?>