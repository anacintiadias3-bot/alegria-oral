<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Contactos';
$active_page = 'contactos';
require __DIR__ . '/includes/header.php';
?>

<!-- ================= HERO DE CONTACTOS (fundo cheio) ================= -->
<?php $contactos_bg = encontrar_imagem('', 'contactos-hero-bg'); ?>
<section class="contact-hero<?= $contactos_bg ? '' : ' no-image' ?>" <?= $contactos_bg ? "style=\"background-image:url('" . BASE_URL . "/assets/img/{$contactos_bg}');\"" : '' ?>>
  <div class="contact-hero-overlay" aria-hidden="true"></div>
  <div class="contact-hero-shapes" aria-hidden="true">
    <span class="pattern-shape s1"></span>
    <span class="pattern-shape s2"></span>
    <span class="pattern-shape s3"></span>
  </div>
  <div class="container contact-hero-content">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Início</a> <span>/</span> <span>Contactos</span></div>
    <h1>Vamos falar sobre o seu sorriso</h1>
    <p>Estamos prontos para o receber. Marque a sua consulta, tire dúvidas ou visite-nos em Tete.</p>

    <div class="contact-status-badge" id="statusBadge">
      <span class="status-dot" id="statusDot"></span>
      <span id="statusText">A verificar horário...</span>
    </div>
  </div>
</section>

<!-- ================= INFO + FORMULÁRIO ================= -->
<section class="contact-main">
  <div class="container contact-main-grid">

    <!-- Cartões de contacto -->
    <div class="contact-info-col reveal-left">
      <a href="tel:<?= CLINICA_TELEFONE_LINK ?>" class="contact-glass-card" data-copy="<?= CLINICA_TELEFONE ?>">
        <span class="contact-glass-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.12.9.32 1.78.6 2.63a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.45-1.45a2 2 0 012.11-.45c.85.28 1.73.48 2.63.6A2 2 0 0122 16.92z"/></svg>
        </span>
        <div>
          <span class="contact-glass-label">Telefone</span>
          <strong><?= CLINICA_TELEFONE ?></strong>
        </div>
        <span class="contact-glass-arrow">→</span>
      </a>

      <a href="mailto:<?= CLINICA_EMAIL ?>" class="contact-glass-card" data-copy="<?= CLINICA_EMAIL ?>">
        <span class="contact-glass-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><path d="M22 6l-10 7L2 6"/></svg>
        </span>
        <div>
          <span class="contact-glass-label">E-mail</span>
          <strong><?= CLINICA_EMAIL ?></strong>
        </div>
        <span class="contact-glass-arrow">→</span>
      </a>

      <a href="<?= LINK_WHATSAPP ?>" target="_blank" rel="noopener" class="contact-glass-card">
        <span class="contact-glass-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.35A10 10 0 1012 2zm0 1.8a8.2 8.2 0 014.9 14.8l-.35.26.32 1.9-1.94-.5-.32.2a8.2 8.2 0 11-2.6-16.66z"/></svg>
        </span>
        <div>
          <span class="contact-glass-label">WhatsApp</span>
          <strong>Falar agora</strong>
        </div>
        <span class="contact-glass-arrow">→</span>
      </a>

      <div class="contact-glass-card contact-glass-static">
        <span class="contact-glass-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </span>
        <div>
          <span class="contact-glass-label">Localização</span>
          <strong><?= CLINICA_ENDERECO ?></strong>
        </div>
      </div>

      <div class="contact-hours-card">
        <h4>Horário de atendimento</h4>
        <div class="contact-hours-row"><span>Segunda – Sexta</span><span><?= CLINICA_HORARIO_SEMANA ?></span></div>
        <div class="contact-hours-row"><span>Sábado</span><span><?= CLINICA_HORARIO_SABADO ?></span></div>
        <div class="contact-hours-row"><span>Domingo</span><span>Fechado</span></div>
      </div>

      <div class="social-links contact-socials">
        <a href="<?= LINK_FACEBOOK ?>" target="_blank" rel="noopener" aria-label="Facebook">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14C17.17 2.1 15.95 2 14.66 2 11.95 2 10 3.66 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
        </a>
        <a href="<?= LINK_INSTAGRAM ?>" target="_blank" rel="noopener" aria-label="Instagram">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.2c3.2 0 3.6 0 4.85.07 1.17.05 2.1.25 2.6.45.65.25 1.1.55 1.6 1.05.5.5.8.95 1.05 1.6.2.5.4 1.43.45 2.6.07 1.25.07 1.65.07 4.85s0 3.6-.07 4.85c-.05 1.17-.25 2.1-.45 2.6-.25.65-.55 1.1-1.05 1.6-.5.5-.95.8-1.6 1.05-.5.2-1.43.4-2.6.45-1.25.07-1.65.07-4.85.07s-3.6 0-4.85-.07c-1.17-.05-2.1-.25-2.6-.45-.65-.25-1.1-.55-1.6-1.05-.5-.5-.8-.95-1.05-1.6-.2-.5-.4-1.43-.45-2.6C2.2 15.6 2.2 15.2 2.2 12s0-3.6.07-4.85c.05-1.17.25-2.1.45-2.6.25-.65.55-1.1 1.05-1.6.5-.5.95-.8 1.6-1.05.5-.2 1.43-.4 2.6-.45C8.4 2.2 8.8 2.2 12 2.2zm0 1.8c-3.15 0-3.52 0-4.76.07-.96.04-1.48.2-1.83.34-.46.18-.79.4-1.13.74-.34.34-.56.67-.74 1.13-.14.35-.3.87-.34 1.83C3.13 8.85 3.13 9.22 3.13 12s0 3.15.07 4.4c.04.95.2 1.47.34 1.82.18.46.4.79.74 1.13.34.34.67.56 1.13.74.35.14.87.3 1.83.34C8.48 20.5 8.85 20.5 12 20.5s3.52 0 4.76-.07c.96-.04 1.48-.2 1.83-.34.46-.18.79-.4 1.13-.74.34-.34.56-.67.74-1.13.14-.35.3-.87.34-1.82.07-1.25.07-1.62.07-4.4s0-3.15-.07-4.4c-.04-.96-.2-1.48-.34-1.83a3.04 3.04 0 00-.74-1.13 3.04 3.04 0 00-1.13-.74c-.35-.14-.87-.3-1.83-.34C15.52 4 15.15 4 12 4zm0 3.4a4.6 4.6 0 110 9.2 4.6 4.6 0 010-9.2zm0 1.8a2.8 2.8 0 100 5.6 2.8 2.8 0 000-5.6zm4.8-2a1.08 1.08 0 110 2.16 1.08 1.08 0 010-2.16z"/></svg>
        </a>
      </div>
    </div>

    <!-- Formulário -->
    <div class="contact-form-col reveal-right">
      <div class="contact-form-card">
        <span class="eyebrow">Envie uma mensagem</span>
        <h2>Prefere escrever? Estamos a ouvir</h2>
        <p class="contact-form-sub">Preencha o formulário e entraremos em contacto o mais rápido possível pelo WhatsApp ou e-mail.</p>

     <form id="contactForm" class="contact-form" novalidate data-whatsapp-numero="<?= preg_replace('/\D/', '', CLINICA_TELEFONE_LINK) ?>">
          <div class="form-row">
            <div class="form-field">
              <input type="text" id="cfNome" name="nome" placeholder=" " required>
              <label for="cfNome">Nome completo</label>
            </div>

<div class="form-field-phone">
  <div class="phone-code-dropdown" id="phoneCodeDropdown">
    <button type="button" class="phone-code-btn" id="phoneCodeBtn">
      <img src="https://flagcdn.com/24x18/mz.png" alt="Moçambique" id="phoneCodeFlag">
      <span id="phoneCodeValue">+258</span>
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
    </button>
    <input type="hidden" id="cfCodigoPais" value="+258">
    <div class="phone-code-list" id="phoneCodeList">
      <div class="phone-code-item" data-code="+258" data-flag="mz">
        <img src="https://flagcdn.com/24x18/mz.png" alt="Moçambique"> <span>Moçambique +258</span>
      </div>
      <div class="phone-code-item" data-code="+351" data-flag="pt">
        <img src="https://flagcdn.com/24x18/pt.png" alt="Portugal"> <span>Portugal +351</span>
      </div>
      <div class="phone-code-item" data-code="+27" data-flag="za">
        <img src="https://flagcdn.com/24x18/za.png" alt="África do Sul"> <span>África do Sul +27</span>
      </div>
      <div class="phone-code-item" data-code="+55" data-flag="br">
        <img src="https://flagcdn.com/24x18/br.png" alt="Brasil"> <span>Brasil +55</span>
      </div>
      <div class="phone-code-item" data-code="+44" data-flag="gb">
        <img src="https://flagcdn.com/24x18/gb.png" alt="Reino Unido"> <span>Reino Unido +44</span>
      </div>
      <div class="phone-code-item" data-code="+1" data-flag="us">
        <img src="https://flagcdn.com/24x18/us.png" alt="Estados Unidos"> <span>Estados Unidos +1</span>
      </div>
    </div>
  </div>
  <input type="tel" id="cfTelefone" name="telefone" placeholder=" " required>
  <label for="cfTelefone" class="label-phone">Número de telefone</label>
</div>
          </div>

          <div class="form-field">
            <input type="email" id="cfEmail" name="email" placeholder=" ">
            <label for="cfEmail">E-mail (opcional)</label>
          </div>

          <div class="form-field">
            <select id="cfAssunto" name="assunto" required>
              <option value="" disabled selected hidden></option>
              <option value="Marcação de consulta">Marcação de consulta</option>
              <option value="Dúvida sobre serviços">Dúvida sobre serviços</option>
              <option value="Parcerias / Seguradoras">Parcerias / Seguradoras</option>
              <option value="Outro assunto">Outro assunto</option>
            </select>
            <label for="cfAssunto" class="label-select">Assunto</label>
          </div>

          <div class="form-field">
            <textarea id="cfMensagem" name="mensagem" rows="4" placeholder=" " required></textarea>
            <label for="cfMensagem">A sua mensagem</label>
          </div>

          <button type="submit" class="btn btn-primary contact-submit-btn">
            <span>Enviar via WhatsApp</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
          <p class="contact-form-note">Ao enviar, será direcionado ao WhatsApp com a sua mensagem já preenchida.</p>
        </form>
      </div>
    </div>

  </div>
</section>

<!-- ================= MAPA ================= -->
<!-- ================= MAPA ================= -->
<section class="contact-map-section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Onde estamos</span>
      <h2>Venha conhecer a nossa clínica</h2>
    </div>

    <div class="contact-map-frame reveal">

      <iframe
        src="https://www.google.com/maps?q=-16.141827680638762,33.62524646984858&z=18&output=embed"
        width="100%"
        height="420"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Localização da <?= CLINICA_NOME ?>">
      </iframe>

    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>