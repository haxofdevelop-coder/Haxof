<?php
$pageTitle = 'HAXOF - Contacto';
include 'components/header.php';
?>

<main>

  <!-- ================================
       CONTACTO
  ================================ -->
  <section id="Contacto" class="contact-section">
    <div class="container contact-wrapper">

      <!-- Columna izquierda: info -->
      <div class="contact-info">
        <h2 class="contact-title">Contáctanos</h2>
        <p class="contact-desc">
          Estamos aquí para ayudarte en seguridad, programación, redes y datos.<br />
          Cuéntanos cómo podemos colaborar.
        </p>

        <div class="contact-details">

          <div class="detail-item">
            <div class="detail-icon">
              <i class="fas fa-mobile-alt"></i>
            </div>
            <div class="detail-line"></div>
            <div class="detail-text">
              <span class="label">TELÉFONO</span>
              <span class="value">722-759-2414</span>
            </div>
          </div>

          <div class="detail-item">
            <div class="detail-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="detail-line"></div>
            <div class="detail-text">
              <span class="label">EMAIL</span>
              <span class="value">haxofgroup@gmail.com</span>
            </div>
          </div>

        </div>
      </div>

      <!-- Columna derecha: formulario -->
      <div class="contact-form-card">
        <h3>Formulario de contacto</h3>

        <form id="contactoForm">

          <div class="form-group">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required />
          </div>

          <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" required />
          </div>

          <div class="form-group">
            <label for="empresa">Empresa / Organización</label>
            <input type="text" id="empresa" name="empresa" required />
          </div>

          <div class="form-group">
            <label for="mensaje">Mensaje / Comentario</label>
            <textarea id="mensaje" name="mensaje" rows="4" placeholder="Escribe tu mensaje aquí... (opcional)"></textarea>
          </div>

          <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono-input" required placeholder="722 759 2414" />
            <input type="hidden" id="telefono-full" name="telefono" />
          </div>

          <div class="form-group">
            <div class="captcha-container">
              <div class="g-recaptcha"
                data-sitekey="6Ld7UNksAAAAALba5Y4C4u77xGIQEdQ2VoW8uLCw"></div>
            </div>
          </div>

          <button type="submit" class="btn-submit">ENVIAR</button>

        </form>
      </div>

    </div>
  </section>

</main>

<?php include 'components/footer.php'; ?>

<!-- intl-tel-input -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

<!-- Handler exclusivo del formulario de contacto -->
<script>
(function initFormContacto() {
    const form = document.getElementById('contactoForm');
    if (!form) return;

    // ── Inicializar intl-tel-input ──────────────────────────
    const telInput = document.getElementById('telefono');
    const iti = window.intlTelInput(telInput, {
        initialCountry: 'mx',
        preferredCountries: ['mx', 'us', 'es', 'ar', 'co'],
        separateDialCode: true,
        utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js'
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const submitBtn       = form.querySelector('button[type="submit"]');
        const originalContent = submitBtn.innerHTML;

        const nombre   = form.nombre.value.trim();
        const email    = form.email.value.trim();
        const empresa  = form.empresa.value.trim();
        const mensaje  = form.mensaje.value.trim();
        const recaptcha = grecaptcha.getResponse();

        // Construir número completo con extensión
        const telefonoFull = iti.getNumber();
        document.getElementById('telefono-full').value = telefonoFull;

        // ── Limpiar errores previos ─────────────────────────
        form.querySelectorAll('.field-error').forEach(el => el.remove());
        form.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));

        let hasError = false;

        function showError(inputId, msg) {
            const input = document.getElementById(inputId);
            input.classList.add('input-error');
            const span = document.createElement('span');
            span.className = 'field-error';
            span.textContent = msg;
            input.closest('.form-group').appendChild(span);
            hasError = true;
        }

        // ── Validaciones ────────────────────────────────────
        if (!nombre)  showError('nombre',   'El nombre es obligatorio.');
        if (!email)   showError('email',     'El correo es obligatorio.');
        if (!empresa) showError('empresa',   'La empresa es obligatoria.');

        if (nombre && !/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+$/.test(nombre))
            showError('nombre', 'El nombre no puede contener números.');

        if (!telInput.value.trim()) {
            showError('telefono', 'El teléfono es obligatorio.');
        } else if (!iti.isValidNumber()) {
            showError('telefono', 'El número no es válido para el país seleccionado.');
        }

        if (hasError) return;

        if (!recaptcha) {
            Swal.fire({
                icon: 'error',
                title: 'Captcha requerido',
                text: 'Por favor verifica que no eres un robot.'
            });
            return;
        }

        // ── Deshabilitar botón ──────────────────────────────
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="button-spinner"></span> Enviando...';

        const formData = new FormData();
        formData.append('nombre',               nombre);
        formData.append('email',                email);
        formData.append('empresa',              empresa);
        formData.append('mensaje',              mensaje);
        formData.append('telefono',             telefonoFull);
        formData.append('g-recaptcha-response', recaptcha);

        try {
            const response = await fetch('config/enviarcomentario.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Mensaje enviado!',
                    text: result.message || 'Gracias por contactarnos. Te responderemos pronto.'
                });
                form.reset();
                iti.setCountry('mx');
                grecaptcha.reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: result.error || 'Ocurrió un error al enviar el formulario.'
                });
            }
        } catch (err) {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Ocurrió un error al enviar el formulario.'
            });
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalContent;
        }
    });
})();
</script>