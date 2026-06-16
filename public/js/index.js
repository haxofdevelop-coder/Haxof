/* =============================================================
   HAXOF GROUP — index.js
   Módulos:
     1. Navbar         → ocultar/mostrar al hacer scroll
     2. FAQ            → acordeón + animación chevron (unificado)
     3. Carrusel       → carrusel infinito de cursos
     4. Modal Talento  → abrir/cerrar detalle de talento
     5. Impact Card    → overlay de dato estadístico
     6. Formulario     → comentarios (index.php)
     6. Mega Menú      → Soluciones (header.php)
============================================================= */


/* ─────────────────────────────────────────────────────────────
   1. NAVBAR — ocultar al bajar, mostrar al subir
───────────────────────────────────────────────────────────── */
(function initNavbar() {
    const header = document.getElementById('mainHeader');
    if (!header) return;

    let lastScrollTop = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

        if (currentScroll > lastScrollTop) {
            header.classList.add('hide');
        } else {
            header.classList.remove('hide');
        }

        lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
    });
})();


/* ─────────────────────────────────────────────────────────────
   2. FAQ — acordeón + rotación de chevron (un solo listener)
───────────────────────────────────────────────────────────── */
(function initFAQ() {
    const questions = document.querySelectorAll('.faq-question');
    if (!questions.length) return;

    questions.forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentNode;
            const icon = question.querySelector('i');
            const isActive = item.classList.contains('active');

            // Cerrar todos los items abiertos
            document.querySelectorAll('.faq-item').forEach(otherItem => {
                otherItem.classList.remove('active');
                const otherIcon = otherItem.querySelector('.faq-question i');
                if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
            });

            // Si no estaba activo, abrirlo
            if (!isActive) {
                item.classList.add('active');
                if (icon) icon.style.transform = 'rotate(180deg)';
            }
        });
    });
})();





/* ─────────────────────────────────────────────────────────────
   3. CARRUSEL DE CURSOS — infinito, pausa en hover
───────────────────────────────────────────────────────────── */
(function initCarrusel() {
    const track = document.getElementById('courseTrack');
    if (!track) return;

    const slides = Array.from(track.children);
    if (!slides.length) return;

    let index = 0;
    let intervalId;

    // Clonar slides al final y al inicio para el efecto infinito
    slides.forEach(slide => track.appendChild(slide.cloneNode(true)));
    slides.forEach(slide => track.insertBefore(slide.cloneNode(true), track.firstChild));

    const slideWidth = slides[0].offsetWidth + 20;

    // Posición inicial en el bloque central
    index = slides.length;
    track.style.transform = `translateX(-${index * slideWidth}px)`;

    function updateActive() {
        const allSlides = track.children;
        const visualIndex = index % slides.length;

        Array.from(allSlides).forEach(s => {
            s.classList.remove('active');
            s.style.pointerEvents = 'none';
        });

        const centerSlide = allSlides[visualIndex + slides.length + 1];
        if (centerSlide) {
            centerSlide.classList.add('active');
            centerSlide.style.pointerEvents = 'auto';
        }
    }

    function moveCarousel() {
        track.style.transition = 'transform 0.5s ease';
        track.style.transform = `translateX(-${index * slideWidth}px)`;
        updateActive();
    }

    function startCarousel() {
        clearInterval(intervalId);
        intervalId = setInterval(() => {
            index++;
            moveCarousel();
        }, 3000);
    }

    // Salto invisible al llegar al final del loop
    track.addEventListener('transitionend', () => {
        if (index >= slides.length * 2) {
            track.style.transition = 'none';
            index = slides.length;
            track.style.transform = `translateX(-${index * slideWidth}px)`;
            track.offsetHeight; // forzar reflow
            track.style.transition = 'transform 0.5s ease';
        }
        updateActive();
    });

    // Pausa solo cuando el cursor está sobre el slide activo
    track.addEventListener('mouseover', e => {
        const active = track.querySelector('.active');
        if (active && (e.target === active || active.contains(e.target))) {
            clearInterval(intervalId);
        }
    });

    track.addEventListener('mouseout', e => {
        const active = track.querySelector('.active');
        if (active && (e.target === active || active.contains(e.target))) {
            startCarousel();
        }
    });

    updateActive();
    startCarousel();
})();


/* ─────────────────────────────────────────────────────────────
   4. CARRUSEL TALENTOS HAXOF — 3D con modal y lightbox
───────────────────────────────────────────────────────────── */
(function initHxCarrusel() {

  const talentos = [
    {
      nombre: "Mario González",
      rol: "Penetration Tester",
      foto: "/public/images/MarioG.jpeg",
      descripcion: "Especialista en Pentesting Web, Mobile y APIs, con enfoque en Infraestructura y Controles de Seguridad.",
      tecnologias: ["Web Pentesting", "Mobile Pentesting", "API Security", "Infraestructura"],
      certificaciones: [
        { titulo: "eJPTv2", organizacion: "eLearnSecurity" },
        { titulo: "eWPTv2", organizacion: "eLearnSecurity" },
        { titulo: "eWPTXv3", organizacion: "eLearnSecurity" },
        { titulo: "CEHPC", organizacion: "EC-Council" },
        { titulo: "CC", organizacion: "ISC2" },
        { titulo: "BSCP", organizacion: "PortSwigger" },
        { titulo: "OSWE (In progress)", organizacion: "Offensive Security" }
      ],
      habilidades: ["Ethical Hacking", "Vulnerability Assessment", "Security Auditing"]
    },
    {
      nombre: "Luis Pérez",
      rol: "Backend Developer",
      foto: "https://i.pravatar.cc/150?u=2",
      descripcion: "Arquitectura de servidores y bases de datos robustas para aplicaciones empresariales.",
      tecnologias: ["Node.js", "SQL", "REST APIs", "Microservices"],
      certificaciones: [
        { titulo: "Node.js Certified Developer", organizacion: "OpenJS Foundation" }
      ],
      habilidades: ["Server Architecture", "Database Design", "API Development"]
    },
    {
      nombre: "Marta Rivas",
      rol: "Data Scientist",
      foto: "https://i.pravatar.cc/150?u=3",
      descripcion: "Análisis predictivo y visualización de datos para la toma de decisiones estratégicas.",
      tecnologias: ["Python", "R", "Pandas", "TensorFlow"],
      certificaciones: [
        { titulo: "IBM Data Science Professional", organizacion: "IBM" }
      ],
      habilidades: ["Predictive Modeling", "Data Visualization", "Statistical Analysis"]
    },
    {
      nombre: "Juan Doe",
      rol: "Product Manager",
      foto: "https://i.pravatar.cc/150?u=4",
      descripcion: "Gestión de productos digitales y equipos ágiles con enfoque en entrega de valor.",
      tecnologias: ["Agile", "Jira", "Scrum", "OKRs"],
      certificaciones: [
        { titulo: "Certified Scrum Master", organizacion: "Scrum Alliance" }
      ],
      habilidades: ["Product Strategy", "Team Leadership", "Roadmap Planning"]
    },
    {
      nombre: "Elena Soler",
      rol: "Arquitecta de Soluciones",
      foto: "https://i.pravatar.cc/150?u=5",
      descripcion: "Diseño de estructuras tecnológicas sostenibles y modernas para entornos empresariales.",
      tecnologias: ["BIM", "CAD", "Cloud Architecture", "Azure"],
      certificaciones: [
        { titulo: "Azure Solutions Architect", organizacion: "Microsoft" }
      ],
      habilidades: ["System Design", "Cloud Migration", "Technical Documentation"]
    },
    {
      nombre: "Marco Polo",
      rol: "Fullstack Developer",
      foto: "https://i.pravatar.cc/150?u=6",
      descripcion: "Desarrollo integral de aplicaciones web desde el frontend hasta la infraestructura.",
      tecnologias: ["React", "Go", "Docker", "PostgreSQL"],
      certificaciones: [
        { titulo: "AWS Certified Developer", organizacion: "Amazon Web Services" }
      ],
      habilidades: ["Full Stack Development", "CI/CD", "Performance Optimization"]
    },
    {
      nombre: "Sofía Luna",
      rol: "Marketing Digital",
      foto: "https://i.pravatar.cc/150?u=7",
      descripcion: "Estrategia digital, SEO y campañas de contenido para marcas tecnológicas.",
      tecnologias: ["Google Ads", "Content Strategy", "SEO", "Analytics"],
      certificaciones: [
        { titulo: "Google Digital Marketing", organizacion: "Google" }
      ],
      habilidades: ["Digital Strategy", "SEO/SEM", "Content Creation"]
    },
    {
      nombre: "Ricardo Sanz",
      rol: "Business Analyst",
      foto: "https://i.pravatar.cc/150?u=8",
      descripcion: "Modelos de negocio basados en datos para optimizar operaciones y resultados.",
      tecnologias: ["Tableau", "Excel", "Power BI", "SQL"],
      certificaciones: [
        { titulo: "Certified Business Analyst", organizacion: "IIBA" }
      ],
      habilidades: ["Business Intelligence", "Data Analysis", "Process Optimization"]
    },
    {
      nombre: "Lucía Paz",
      rol: "DevOps Engineer",
      foto: "https://i.pravatar.cc/150?u=9",
      descripcion: "Infraestructura cloud, CI/CD y automatización para equipos de desarrollo.",
      tecnologias: ["Docker", "AWS", "Kubernetes", "Terraform"],
      certificaciones: [
        { titulo: "AWS DevOps Engineer", organizacion: "Amazon Web Services" }
      ],
      habilidades: ["Infrastructure as Code", "Site Reliability", "Cloud Automation"]
    },
    {
      nombre: "Pedro Pic",
      rol: "UX/UI Designer",
      foto: "https://i.pravatar.cc/150?u=10",
      descripcion: "Ilustración y diseño editorial con enfoque en experiencia de usuario.",
      tecnologias: ["Adobe Illustrator", "Photoshop", "Figma", "Sketch"],
      certificaciones: [
        { titulo: "Google UX Design Certificate", organizacion: "Google" }
      ],
      habilidades: ["UI Design", "User Research", "Prototyping"]
    }
  ];

  const track        = document.getElementById('hx-carousel-track');
  const dotsWrap     = document.getElementById('hx-dots');
  const prevBtn      = document.getElementById('hx-prev-btn');
  const nextBtn      = document.getElementById('hx-next-btn');
  const container    = document.getElementById('hx-carousel-container');
  const modalOverlay = document.getElementById('hx-modal-overlay');
  const lightbox     = document.getElementById('hx-lightbox');

  if (!track) return;

  const origCount   = talentos.length;
  let currentIndex  = origCount;  // arranca en el primer "real" (tras los clones de inicio)
  let isTransiting  = false;
  let autoTimer     = null;

  // ── 1. Crear tarjetas DOM desde datos
  function makeCard(t, realIdx) {
    const card = document.createElement('div');
    card.className = 'hx-card';
    card.dataset.realIndex = realIdx;
    card.innerHTML = `
      <div class="hx-card-img-wrap">
        <img src="${t.foto}" alt="${t.nombre}" class="hx-card-img" loading="lazy">
        <button class="hx-card-expand-btn" aria-label="Ver imagen">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
        </button>
      </div>
      <div class="hx-card-body">
        <h3 class="hx-card-name">${t.nombre}</h3>
        <p class="hx-card-role">${t.rol}</p>
        <span class="hx-card-hint">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          Ver perfil completo
        </span>
      </div>
    `;
    card.querySelector('.hx-card-expand-btn').addEventListener('click', (e) => {
      e.stopPropagation();
      openLightbox(t.foto);
    });
    card.addEventListener('click', () => {
      const active = track.querySelector('.hx-card-active');
      if (active && active === card) {
        openModal(t);
      } else {
        // calcular cuántos pasos llegar a esta tarjeta
        const targetReal = parseInt(card.dataset.realIndex);
        const currReal   = currentIndex % origCount;
        let diff = targetReal - currReal;
        if (diff > origCount / 2)  diff -= origCount;
        if (diff < -origCount / 2) diff += origCount;
        goTo(currentIndex + diff);
        resetAuto();
      }
    });
    return card;
  }

  // ── 2. Construir track con clones (patrón hx3d)
  track.innerHTML = '';
  const origCards = talentos.map((t, i) => makeCard(t, i));
  // Clonar: añadir al final y anteponer al inicio
  origCards.forEach(c => track.appendChild(c.cloneNode(true)));
  origCards.slice().reverse().forEach(c => track.insertBefore(c.cloneNode(true), track.firstChild));
  origCards.forEach(c => {
    // Insertar originales en la posición central
    const ref = track.children[origCount]; // tras los clones de inicio
    track.insertBefore(c, ref || null);
  });
  // Resultado: [origCount clones-fin-del-loop] [origCount reales] [origCount clones-inicio-del-loop]
  // Reconstruimos más limpio:
  track.innerHTML = '';
  const allSegments = [
    ...talentos.map((t, i) => makeCard(t, i)),  // clones prepend
    ...talentos.map((t, i) => makeCard(t, i)),  // originales
    ...talentos.map((t, i) => makeCard(t, i)),  // clones append
  ];
  allSegments.forEach(c => track.appendChild(c));
  const allCards = Array.from(track.children);

  // ── 3. Dots
  dotsWrap.innerHTML = '';
  talentos.forEach((_, i) => {
    const d = document.createElement('button');
    d.className = 'hx-dot';
    d.setAttribute('aria-label', `Ir al talento ${i + 1}`);
    d.addEventListener('click', () => { goTo(origCount + i); resetAuto(); });
    dotsWrap.appendChild(d);
  });
  const dots = Array.from(dotsWrap.children);

  // ── 4. Render: calcula translateX y aplica clases activas/inactivas
  function render(animate) {
    const cardW   = (allCards[0].offsetWidth || 370) + 30;
    const contW   = container.offsetWidth;
    const centerX = (contW - (allCards[0].offsetWidth || 370)) / 2;
    const tx      = -(currentIndex * cardW) + centerX;

    track.style.transition = animate
      ? 'transform 0.52s cubic-bezier(0.25, 1, 0.5, 1)'
      : 'none';
    track.style.transform = `translateX(${tx}px)`;

    // clases activo / inactivo con efecto escala+blur
    allCards.forEach((c, i) => {
      const dist = Math.abs(i - currentIndex);
      const isActive = dist === 0;
      c.classList.toggle('hx-card-active',   isActive);
      c.classList.toggle('hx-card-inactive', !isActive);
      // escala y opacidad según distancia
      const scale   = isActive ? 1.04 : Math.max(0.80, 1 - dist * 0.09);
      const opacity = isActive ? 1    : Math.max(0.30, 1 - dist * 0.28);
      const blur    = isActive ? 0    : Math.min(dist * 1.5, 4);
      c.style.transform = `scale(${scale})`;
      c.style.opacity   = opacity;
      c.style.filter    = blur > 0 ? `blur(${blur}px)` : '';
      c.style.zIndex    = isActive ? 10 : Math.max(1, 10 - dist);
      c.style.pointerEvents = isActive ? 'auto' : (dist <= 1 ? 'auto' : 'none');
    });

    const realIdx = (currentIndex % origCount + origCount) % origCount;
    dots.forEach((d, i) => d.classList.toggle('hx-dot-active', i === realIdx));
  }

  function goTo(idx) {
    if (isTransiting) return;
    isTransiting = true;
    currentIndex = idx;
    render(true);
  }

  // Loop infinito sin salto visible
  track.addEventListener('transitionend', () => {
    isTransiting = false;
    if (currentIndex >= origCount * 2) { currentIndex -= origCount; render(false); }
    if (currentIndex < origCount)      { currentIndex += origCount; render(false); }
  });

  function startAuto() {
    clearInterval(autoTimer);
    autoTimer = setInterval(() => goTo(currentIndex + 1), 4500);
  }
  function resetAuto() { clearInterval(autoTimer); startAuto(); }
  function stopAP()    { clearInterval(autoTimer); autoTimer = null; }

  // ── Event listeners
  if (prevBtn) prevBtn.addEventListener('click', () => { goTo(currentIndex - 1); resetAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', () => { goTo(currentIndex + 1); resetAuto(); });

  container.addEventListener('mouseenter', () => clearInterval(autoTimer));
  container.addEventListener('mouseleave', startAuto);

  // ── Modal
  function openModal(t) {
    document.getElementById('hx-modal-img').src = t.foto;
    document.getElementById('hx-modal-img').alt = t.nombre;
    document.getElementById('hx-modal-nombre').textContent = t.nombre;
    document.getElementById('hx-modal-rol').textContent    = t.rol;
    document.getElementById('hx-modal-desc').textContent   = t.descripcion;
    document.getElementById('hx-modal-tecnologias').innerHTML =
      t.tecnologias.map(x => `<span class="hx-tech-tag">${x}</span>`).join('');
    document.getElementById('hx-modal-certs').innerHTML =
      t.certificaciones.map(c =>
        `<div class="hx-cert-item"><span class="hx-cert-title">${c.titulo}</span><span class="hx-cert-org">${c.organizacion}</span></div>`
      ).join('');
    document.getElementById('hx-modal-habilidades').innerHTML =
      t.habilidades.map(h => `<span class="hx-skill-pill">${h}</span>`).join('');
    modalOverlay.classList.add('hx-modal-visible');
    document.body.style.overflow = 'hidden';
    stopAP();
  }

  function closeModal() {
    modalOverlay.classList.remove('hx-modal-visible');
    document.body.style.overflow = '';
    startAuto();
  }

  function openLightbox(url) {
    document.getElementById('hx-lightbox-img').src = url;
    lightbox.classList.add('hx-lightbox-visible');
    stopAP();
  }

  function closeLightbox() {
    lightbox.classList.remove('hx-lightbox-visible');
    if (!modalOverlay.classList.contains('hx-modal-visible')) startAuto();
  }

  document.getElementById('hx-modal-close').addEventListener('click', closeModal);
  modalOverlay.addEventListener('click', (e) => { if (e.target === modalOverlay) closeModal(); });
  document.getElementById('hx-modal-img-wrap').addEventListener('click', () => {
    const realIdx = (currentIndex % origCount + origCount) % origCount;
    openLightbox(talentos[realIdx].foto);
  });
  document.getElementById('hx-lightbox-close').addEventListener('click', closeLightbox);
  lightbox.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape')     { closeModal(); closeLightbox(); }
    if (e.key === 'ArrowLeft')  { goTo(currentIndex - 1); resetAuto(); }
    if (e.key === 'ArrowRight') { goTo(currentIndex + 1); resetAuto(); }
  });

  // Swipe táctil
  let touchStartX = 0;
  container.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; stopAP(); });
  container.addEventListener('touchend',   (e) => {
    const diff = touchStartX - e.changedTouches[0].screenX;
    if (Math.abs(diff) > 50) diff > 0 ? goTo(currentIndex + 1) : goTo(currentIndex - 1);
    startAuto();
  });

  // Inicio
  setTimeout(() => { render(false); startAuto(); }, 60);
})();


/* ─────────────────────────────────────────────────────────────
   5. IMPACT CARD — overlay de dato estadístico
───────────────────────────────────────────────────────────── */
function openImpactCard() {
    const overlay = document.getElementById('impactOverlay');
    if (overlay) overlay.classList.add('active');
}

function closeImpactCard(event) {
    const overlay = document.getElementById('impactOverlay');
    if (!overlay) return;
    if (!event || event.target === overlay) {
        overlay.classList.remove('active');
    }
}






/* ─────────────────────────────────────────────────────────────
   7. CARRUSEL VERTICAL DE CURSOS — tabs + progress bar
───────────────────────────────────────────────────────────── */
(function initCarruselCursos() {
    const thumbs = document.querySelectorAll('.c-thumb');
    const cards  = document.querySelectorAll('.c-card');
    const dots   = document.querySelectorAll('.c-dot');
    const fill   = document.getElementById('cProgressFill');
    const TOTAL  = thumbs.length;
    const DELAY  = 5000;

    if (!TOTAL) return;

    let cur = 0, aTimer = null, fTimer = null, fStart = null;

    function show(i) {
        thumbs.forEach(t => t.classList.remove('active'));
        cards.forEach(c  => c.classList.remove('visible'));
        dots.forEach(d   => d.classList.remove('active'));
        thumbs[i].classList.add('active');
        cards[i].classList.add('visible');
        dots[i].classList.add('active');
        if (fill) fill.style.width = ((i + 1) / TOTAL * 100) + '%';
        cur = i;
    }

    function animFill() {
        cancelAnimationFrame(fTimer);
        if (!fill) return;
        fill.style.transition = 'none';
        fill.style.width = ((cur / TOTAL) * 100) + '%';
        fStart = performance.now();

        function step(now) {
            const p = Math.min((now - fStart) / DELAY, 1);
            fill.style.width = ((cur / TOTAL) * 100 + p * (100 / TOTAL)) + '%';
            if (p < 1) fTimer = requestAnimationFrame(step);
        }

        fTimer = requestAnimationFrame(step);
    }

    function startAuto() {
        clearInterval(aTimer);
        animFill();
        aTimer = setInterval(() => { show((cur + 1) % TOTAL); animFill(); }, DELAY);
    }

    function stopAuto() {
        clearInterval(aTimer);
        cancelAnimationFrame(fTimer);
    }

    // Clicks en tabs y dots
    thumbs.forEach(t => t.addEventListener('click', () => { stopAuto(); show(+t.dataset.index); startAuto(); }));
    dots.forEach(d   => d.addEventListener('click', () => { stopAuto(); show(+d.dataset.dot);   startAuto(); }));

    // Pausa en hover de la tarjeta activa
    const stage = document.getElementById('cStage');
    if (stage) {
        stage.addEventListener('mouseenter', stopAuto);
        stage.addEventListener('mouseleave', startAuto);

        // Soporte táctil
        let tx = 0;
        stage.addEventListener('touchstart', e => { tx = e.changedTouches[0].clientX; }, { passive: true });
        stage.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].clientX - tx;
            if (Math.abs(dx) < 40) return;
            stopAuto();
            show(dx < 0 ? (cur + 1) % TOTAL : (cur - 1 + TOTAL) % TOTAL);
            startAuto();
        });
    }

    show(0);
    startAuto();
})();


/* ─────────────────────────────────────────────────────────────
   8. GRID DE CURSOS — toggle mostrar/ocultar + scroll
───────────────────────────────────────────────────────────── */
let gridOpen = false;

function irAlGrid() {
    if (!gridOpen) toggleGrid(true);
    setTimeout(() => document.getElementById('todosGrid').scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
}

function toggleGrid(forceOpen) {
    const grid   = document.getElementById('todosGrid');
    const label  = document.getElementById('btnLabel');
    const btn    = document.getElementById('btnVerMas');
    const header = document.getElementById('todosHeader');

    gridOpen = forceOpen !== undefined ? forceOpen : !gridOpen;

    if (gridOpen) {
        grid.style.display = 'block';
        label.textContent  = 'Ocultar cursos';
        btn.classList.add('open');

        requestAnimationFrame(() => header.classList.add('vis'));

        grid.querySelectorAll('.gc').forEach((t, i) => {
            t.style.transition = `opacity .4s ease ${i * 60}ms, transform .4s ease ${i * 60}ms`;
            requestAnimationFrame(() => t.classList.add('vis'));
        });
    } else {
        label.textContent = 'Ver más cursos';
        btn.classList.remove('open');
        header.classList.remove('vis');
        grid.querySelectorAll('.gc').forEach(t => t.classList.remove('vis'));
        setTimeout(() => { grid.style.display = 'none'; }, 400);
    }
}


/* ─────────────────────────────────────────────────────────────
   9. CURSOS CIBERSEGURIDAD (cCB.php) — scroll al grid + entrada
───────────────────────────────────────────────────────────── */

/* Scroll suave al grid de cursos */
function scrollToGrid() {
    document.getElementById('ccbGrid').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/* Animación de entrada de tarjetas con IntersectionObserver */
(function initCCBCards() {
    const cards = document.querySelectorAll('.ccb-cards-grid .gc');
    if (!cards.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const idx = Array.from(cards).indexOf(entry.target);
                entry.target.style.transitionDelay = (idx % 3) * 80 + 'ms';
                entry.target.classList.add('vis');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });

    cards.forEach(card => observer.observe(card));
})();

/* ─────────────────────────────────────────────────────────────
   7. MEGA MENÚ — Soluciones
   Clases HTML usadas: mm-overlay, mm-wrap, mm-cat-item,
   mm-panel, mm-panel-title, mm-panel-badge, mm-card
───────────────────────────────────────────────────────────── */
(function initMegaMenu() {
    var toggle  = document.getElementById('solucionesToggle');
    var wrap    = document.getElementById('mm-wrap');
    var overlay = document.getElementById('mm-overlay');

    if (!toggle || !wrap || !overlay) return;

    var catItems   = document.querySelectorAll('.mm-cat-item');
    var panels     = document.querySelectorAll('.mm-panel');

    var isOpen    = false;
    var hoverTimer;

    /* ── abrir / cerrar ── */
    function openMenu() {
        isOpen = true;
        wrap.classList.add('is-open');
        overlay.classList.add('is-open');
        toggle.classList.add('active');
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        isOpen = false;
        wrap.classList.remove('is-open');
        overlay.classList.remove('is-open');
        toggle.classList.remove('active');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    /* ── cambiar panel activo ── */
    function setPanel(key) {
        catItems.forEach(function(item) {
            var active = item.dataset.cat === key;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-selected', active ? 'true' : 'false');

            // Actualizar título y enlace del header del panel
            if (active) {
                var titleEl = document.getElementById('mm-panels-title');
                var verTodosEl = document.getElementById('mm-panels-ver-todos');
                if (titleEl)    titleEl.textContent = item.dataset.title || '';
                if (verTodosEl) verTodosEl.href     = item.dataset.url   || '#';
            }
        });

        panels.forEach(function(panel) {
            if (panel.dataset.panel === key) {
                panels.forEach(function(p) { p.classList.remove('is-active'); });
                panel.style.opacity   = '0';
                panel.style.transform = 'translateX(20px)';
                panel.classList.add('is-active');
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        panel.style.opacity   = '';
                        panel.style.transform = '';
                    });
                });
            }
        });
    }

    /* ── toggle click ── */
    toggle.addEventListener('click', function(e) {
        e.preventDefault();
        isOpen ? closeMenu() : openMenu();
    });

    /* ── overlay click ── */
    overlay.addEventListener('click', closeMenu);

    /* ── categorías ── */
    catItems.forEach(function(item) {
        item.addEventListener('mouseenter', function() { setPanel(item.dataset.cat); });
        item.addEventListener('click',      function() { setPanel(item.dataset.cat); });
        item.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault(); setPanel(item.dataset.cat);
            }
            var all = Array.from(catItems);
            var idx = all.indexOf(item);
            if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
                e.preventDefault();
                var next = all[(idx + 1) % all.length];
                next.focus(); setPanel(next.dataset.cat);
            }
            if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
                e.preventDefault();
                var prev = all[(idx - 1 + all.length) % all.length];
                prev.focus(); setPanel(prev.dataset.cat);
            }
        });
    });

    /* ── Escape y click fuera ── */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isOpen) { closeMenu(); toggle.focus(); }
    });

    document.addEventListener('click', function(e) {
        if (isOpen && !wrap.contains(e.target) && !toggle.contains(e.target)) {
            closeMenu();
        }
    });

    /* ── hover suave ── */
    toggle.addEventListener('mouseenter', function() {
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(function() { if (!isOpen) openMenu(); }, 180);
    });
    toggle.addEventListener('mouseleave', function() { clearTimeout(hoverTimer); });

    wrap.addEventListener('mouseenter', function() { clearTimeout(hoverTimer); });
    wrap.addEventListener('mouseleave', function() {
        hoverTimer = setTimeout(closeMenu, 280);
    });

    /* ── hover tarjetas ── */
    document.querySelectorAll('.mm-card').forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            card.style.transform = 'translateY(-3px) scale(1.01)';
        });
        card.addEventListener('mouseleave', function() {
            card.style.transform = '';
        });
    });

    /* ── bloquear scroll del body, permitir solo en el grid de tarjetas ── */
    wrap.addEventListener('wheel', function(e) {
        var grid = e.target.closest('.mm-cards-grid');
        if (grid) {
            var atTop    = grid.scrollTop === 0;
            var atBottom = grid.scrollTop + grid.clientHeight >= grid.scrollHeight - 1;
            if ((atTop && e.deltaY < 0) || (atBottom && e.deltaY > 0)) {
                e.preventDefault();
            }
            // si no está en límite, dejar que el grid haga scroll normalmente
        } else {
            e.preventDefault();
        }
    }, { passive: false });

    console.log('✅ HAXOF Mega Menú listo');
})();

/* ─────────────────────────────────────────────────────────────
   11. CARRUSEL 3D SERVICIOS — profundidad + dots + autoplay
   Usado en: ciberseguridad.php y programacion.php
───────────────────────────────────────────────────────────── */
(function initHx3DCarousels() {

  function buildCarousel(trackId, containerId, dotsId, prevId, nextId) {
    const track     = document.getElementById(trackId);
    const container = document.getElementById(containerId);
    const dotsWrap  = document.getElementById(dotsId);
    const prevBtn   = document.getElementById(prevId);
    const nextBtn   = document.getElementById(nextId);
    if (!track || !container || !dotsWrap || !prevBtn || !nextBtn) return;

    const origCards   = Array.from(track.children);
    const origCount   = origCards.length;
    let currentIndex  = origCount;   // start at first real card
    let isTransiting  = false;
    let autoTimer;

    /* dots */
    origCards.forEach((_, i) => {
      const d = document.createElement('div');
      d.className = 'hx3d-dot';
      d.addEventListener('click', () => { goTo(origCount + i); resetAuto(); });
      dotsWrap.appendChild(d);
    });
    const dots = Array.from(dotsWrap.children);

    /* clone: append + prepend for infinite loop */
    origCards.forEach(c => track.appendChild(c.cloneNode(true)));
    origCards.slice().reverse().forEach(c => track.insertBefore(c.cloneNode(true), track.firstChild));

    const allCards = Array.from(track.children);

    function render(animate) {
      const cardW      = allCards[0].offsetWidth + 30;
      const contW      = container.offsetWidth;
      const centerOff  = (contW - allCards[0].offsetWidth) / 2;
      const tx         = -(currentIndex * cardW) + centerOff;

      track.style.transition = animate
        ? 'transform 0.5s cubic-bezier(0.25,1,0.5,1)'
        : 'none';
      track.style.transform  = `translateX(${tx}px)`;

      allCards.forEach((c, i) => c.classList.toggle('hx3d-active', i === currentIndex));

      const realIdx = currentIndex % origCount;
      dots.forEach((d, i) => d.classList.toggle('hx3d-dot-active', i === realIdx));
    }

    function goTo(idx) {
      if (isTransiting) return;
      isTransiting = true;
      currentIndex = idx;
      render(true);
    }

    track.addEventListener('transitionend', () => {
      isTransiting = false;
      if (currentIndex >= origCount * 2) { currentIndex -= origCount; render(false); }
      if (currentIndex < origCount)       { currentIndex += origCount; render(false); }
    });

    nextBtn.addEventListener('click', () => { goTo(currentIndex + 1); resetAuto(); });
    prevBtn.addEventListener('click', () => { goTo(currentIndex - 1); resetAuto(); });
    window.addEventListener('resize', () => render(false));

    container.addEventListener('mouseenter', () => clearInterval(autoTimer));
    container.addEventListener('mouseleave', startAuto);

    function startAuto() { autoTimer = setInterval(() => goTo(currentIndex + 1), 3500); }
    function resetAuto()  { clearInterval(autoTimer); startAuto(); }

    setTimeout(() => { render(false); startAuto(); }, 60);
  }

  /* Ciberseguridad */
  buildCarousel('hx3dTrackCiber', 'hx3dContainerCiber', 'hx3dDotsCiber', 'hx3dPrevCiber', 'hx3dNextCiber');
  /* Programación */
  buildCarousel('hx3dTrackProg',  'hx3dContainerProg',  'hx3dDotsProg',  'hx3dPrevProg',  'hx3dNextProg');
  /* Redes */
  buildCarousel('hx3dTrackRedes', 'hx3dContainerRedes', 'hx3dDotsRedes', 'hx3dPrevRedes', 'hx3dNextRedes');

})();