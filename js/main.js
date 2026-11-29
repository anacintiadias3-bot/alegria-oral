document.addEventListener('DOMContentLoaded', function () {


/* ---------- Parallax do padrão de fundo + imagem do banner ---------- */
  const camadasParallax = document.querySelectorAll('[data-parallax]');
  const bgsParallax = document.querySelectorAll('[data-parallax-bg]');
  if (camadasParallax.length || bgsParallax.length) {
    function aplicarParallax() {
      camadasParallax.forEach(camada => {
        const secao = camada.closest('section, footer');
        if (!secao) return;
        const rect = secao.getBoundingClientRect();
        if (rect.bottom > -200 && rect.top < window.innerHeight + 200) {
          const deslocamento = rect.top * 0.15;
          camada.style.transform = `translateY(${deslocamento}px)`;
        }
      });
      bgsParallax.forEach(bg => {
        const rect = bg.getBoundingClientRect();
        if (rect.bottom > -200 && rect.top < window.innerHeight + 200) {
          const deslocamento = rect.top * 0.08;
          bg.style.transform = `translateY(${deslocamento}px) scale(1.1)`;
        }
      });
    }
    window.addEventListener('scroll', aplicarParallax, { passive: true });
    aplicarParallax();
  }



  /* ---------- Seletor de código de país (bandeiras) ---------- */
  const phoneDropdown = document.getElementById('phoneCodeDropdown');
  if (phoneDropdown) {
    const btn = document.getElementById('phoneCodeBtn');
    const flagImg = document.getElementById('phoneCodeFlag');
    const valueSpan = document.getElementById('phoneCodeValue');
    const hiddenInput = document.getElementById('cfCodigoPais');
    const list = document.getElementById('phoneCodeList');

    btn.addEventListener('click', () => phoneDropdown.classList.toggle('open'));

    list.querySelectorAll('.phone-code-item').forEach(item => {
      item.addEventListener('click', () => {
        const codigo = item.getAttribute('data-code');
        const flag = item.getAttribute('data-flag');
        valueSpan.textContent = codigo;
        flagImg.src = `https://flagcdn.com/24x18/${flag}.png`;
        hiddenInput.value = codigo;
        phoneDropdown.classList.remove('open');
      });
    });

    document.addEventListener('click', (e) => {
      if (!phoneDropdown.contains(e.target)) phoneDropdown.classList.remove('open');
    });
  }


/* ---------- Seletor de idioma (Google Translate escondido) ---------- */
  const langSwitcher = document.getElementById('langSwitcher');
  if (langSwitcher) {
    const langBtn = document.getElementById('langBtn');
    const langFlag = document.getElementById('langFlag');
    const langList = document.getElementById('langList');

    langBtn.addEventListener('click', () => langSwitcher.classList.toggle('open'));

    document.addEventListener('click', (e) => {
      if (!langSwitcher.contains(e.target)) langSwitcher.classList.remove('open');
    });

    function trocarIdioma(lang) {
      // Define o cookie que o Google Translate usa para saber o idioma escolhido
      const dominio = window.location.hostname;
      document.cookie = `googtrans=/pt/${lang}; path=/`;
      document.cookie = `googtrans=/pt/${lang}; domain=${dominio}; path=/`;
      window.location.reload();
    }

    langList.querySelectorAll('.lang-item').forEach(item => {
      item.addEventListener('click', () => {
        const lang = item.getAttribute('data-lang');
        const flag = item.getAttribute('data-flag');
        trocarIdioma(lang);
      });
    });

    // Marca o idioma ativo e atualiza a bandeira do botão ao carregar
    (function () {
      const match = document.cookie.match(/googtrans=\/pt\/([a-z]{2})/);
      const langAtual = match ? match[1] : 'pt';
      const mapaFlags = { pt: 'pt', en: 'gb', fr: 'fr', es: 'es', sw: 'tz', de: 'de' };
      langFlag.src = `https://flagcdn.com/24x18/${mapaFlags[langAtual] || 'pt'}.png`;
      langList.querySelectorAll('.lang-item').forEach(item => {
        item.classList.toggle('active', item.getAttribute('data-lang') === langAtual);
      });
    })();
  }

  /* ---------- Header com sombra ao rolar ---------- */
  const header = document.getElementById('siteHeader');
  const onScroll = () => {
    if (window.scrollY > 12) header.classList.add('scrolled');
    else header.classList.remove('scrolled');
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---------- Menu mobile ---------- */
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      const isOpen = mainNav.classList.toggle('open');
      navToggle.classList.toggle('open', isOpen);
      navToggle.setAttribute('aria-expanded', isOpen);
    });
    mainNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        mainNav.classList.remove('open');
        navToggle.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }


/* ---------- Menu flutuante (WhatsApp / Ligar / Maps) ---------- */
  const fabMenu = document.getElementById('fabMenu');
  const fabMainBtn = document.getElementById('fabMainBtn');
  if (fabMenu && fabMainBtn) {
    fabMainBtn.addEventListener('click', () => {
      const aberto = fabMenu.classList.toggle('open');
      fabMainBtn.setAttribute('aria-expanded', aberto);
    });
    document.addEventListener('click', (e) => {
      if (!fabMenu.contains(e.target)) {
        fabMenu.classList.remove('open');
        fabMainBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }


  /* ---------- Slideshow de fundo do Hero ---------- */
  const heroSlides = document.querySelectorAll('#heroBgSlides .hero-bg-slide');
  if (heroSlides.length > 1) {
    let slideIndex = 0;
    setInterval(() => {
      heroSlides[slideIndex].classList.remove('active');
      slideIndex = (slideIndex + 1) % heroSlides.length;
      heroSlides[slideIndex].classList.add('active');
    }, 5000);
  }

  /* ---------- Revelar elementos ao rolar ---------- */
  const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  /* ---------- Revelar (repetível ao subir e descer) ---------- */
  const revealRepeatEls = document.querySelectorAll('.reveal-repeat');
  if ('IntersectionObserver' in window && revealRepeatEls.length) {
    const ioRepeat = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        entry.target.classList.toggle('is-visible', entry.isIntersecting);
      });
    }, { threshold: 0.2 });
    revealRepeatEls.forEach(el => ioRepeat.observe(el));
  } else {
    revealRepeatEls.forEach(el => el.classList.add('is-visible'));
  }




  /* ---------- Vídeos da secção de doutores (tocam só quando visíveis) ---------- */
  const videosMedia = document.querySelectorAll('.media-card video');
  if (videosMedia.length && 'IntersectionObserver' in window) {
    const ioVideos = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.play().catch(() => {});
        } else {
          entry.target.pause();
        }
      });
    }, { threshold: 0.5 });
    videosMedia.forEach(v => ioVideos.observe(v));
  }


  /* ---------- Cartões de média: clicar para ampliar ---------- */
  const mediaCards = Array.from(document.querySelectorAll('.media-card'));
  const mediaLb = document.getElementById('mediaLightbox');
  if (mediaCards.length && mediaLb) {
    const lbImg = document.getElementById('mediaLbImg');
    const lbVideo = document.getElementById('mediaLbVideo');
    const lbCaption = document.getElementById('mediaLbCaption');
    const lbCounter = document.getElementById('mediaLbCounter');
    let mIndice = 0;

    function abrirMedia(i) {
      mIndice = (i + mediaCards.length) % mediaCards.length;
      const card = mediaCards[mIndice];
      const video = card.querySelector('video');
      const img = card.querySelector('img');

      lbVideo.pause();

      if (video) {
        lbVideo.src = video.currentSrc || video.src;
        lbVideo.style.display = 'block';
        lbImg.style.display = 'none';
        lbVideo.play().catch(() => {});
      } else {
        lbImg.src = img.src;
        lbImg.alt = img.alt;
        lbImg.style.display = 'block';
        lbVideo.style.display = 'none';
      }
      lbCaption.textContent = card.querySelector('figcaption').textContent;
      lbCounter.textContent = (mIndice + 1) + ' / ' + mediaCards.length;
      mediaLb.classList.add('ativo');
    }

    function fecharMedia() {
      mediaLb.classList.remove('ativo');
      lbVideo.pause();
    }

    mediaCards.forEach((card, i) => card.addEventListener('click', () => abrirMedia(i)));
    document.getElementById('mediaLbPrev').addEventListener('click', () => abrirMedia(mIndice - 1));
    document.getElementById('mediaLbNext').addEventListener('click', () => abrirMedia(mIndice + 1));
    document.getElementById('mediaLbClose').addEventListener('click', fecharMedia);
    mediaLb.addEventListener('click', (e) => { if (e.target === mediaLb) fecharMedia(); });
    document.addEventListener('keydown', (e) => {
      if (!mediaLb.classList.contains('ativo')) return;
      if (e.key === 'Escape') fecharMedia();
      if (e.key === 'ArrowLeft') abrirMedia(mIndice - 1);
      if (e.key === 'ArrowRight') abrirMedia(mIndice + 1);
    });
  }



  /* ---------- Carrossel de depoimentos ---------- */
  const track = document.querySelector('.testimonial-slides');
  if (track) {
    const slides = track.querySelectorAll('.testimonial-slide');
    const dotsWrap = document.querySelector('.testimonial-controls');
    const prevBtn = document.querySelector('.testimonial-arrow.prev');
    const nextBtn = document.querySelector('.testimonial-arrow.next');
    let index = 0;
    let timer;

    slides.forEach((_, i) => {
      const dot = document.createElement('button');
      dot.className = 'testimonial-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Ir para depoimento ' + (i + 1));
      dot.addEventListener('click', () => goTo(i));
      dotsWrap.appendChild(dot);
    });
    const dots = dotsWrap.querySelectorAll('.testimonial-dot');

    function goTo(i) {
      index = (i + slides.length) % slides.length;
      track.style.transform = `translateX(-${index * 100}%)`;
      dots.forEach((d, di) => d.classList.toggle('active', di === index));
    }
    function next() { goTo(index + 1); }
    function prev() { goTo(index - 1); }
    function startAuto() { timer = setInterval(next, 6000); }
    function stopAuto() { clearInterval(timer); }

    nextBtn.addEventListener('click', () => { next(); stopAuto(); startAuto(); });
    prevBtn.addEventListener('click', () => { prev(); stopAuto(); startAuto(); });
    startAuto();
  }

  /* ---------- Acordeão FAQ ---------- */
  document.querySelectorAll('.faq-item').forEach(item => {
    const question = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');
    question.addEventListener('click', () => {
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach(openItem => {
        if (openItem !== item) {
          openItem.classList.remove('open');
          openItem.querySelector('.faq-answer').style.maxHeight = null;
        }
      });
      item.classList.toggle('open', !isOpen);
      answer.style.maxHeight = !isOpen ? answer.scrollHeight + 'px' : null;
    });
  });
/* ---------- Galeria: filtros + lightbox com navegação (fotos e vídeos) ---------- */
  const galleryGrid = document.getElementById('galleryGrid');
  if (galleryGrid) {
    const filterBtns = document.querySelectorAll('.gallery-filter-btn');
    const items = Array.from(galleryGrid.querySelectorAll('.gallery-item'));

    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filtro = btn.getAttribute('data-filter');

        items.forEach(item => {
          const mostrar = filtro === 'todos' || item.getAttribute('data-category') === filtro;
          item.classList.toggle('filtered-out', !mostrar);
          if (mostrar) item.classList.add('is-visible');
        });
      });
    });

    const lightbox = document.getElementById('galleryLightbox');
    const lightboxImg = document.getElementById('galleryLightboxImg');
    const lightboxVideo = document.getElementById('galleryLightboxVideo');
    const lightboxCaption = document.getElementById('galleryLightboxCaption');
    const lightboxCounter = document.getElementById('galleryLightboxCounter');
    const lightboxClose = document.getElementById('galleryLightboxClose');
    const btnPrev = document.getElementById('galleryPrev');
    const btnNext = document.getElementById('galleryNext');
    let indiceAtual = 0;

    function getVisiveis() {
      return items.filter(item => !item.classList.contains('filtered-out'));
    }

    function abrirLightbox(index) {
      const visiveis = getVisiveis();
      indiceAtual = index;
      const item = visiveis[indiceAtual];
      const tipo = item.getAttribute('data-type');

      lightboxVideo.pause();

      if (tipo === 'video') {
        const videoEl = item.querySelector('video');
        lightboxVideo.src = videoEl.currentSrc || videoEl.src;
        lightboxVideo.style.display = 'block';
        lightboxImg.style.display = 'none';
        lightboxCaption.textContent = item.querySelector('.gallery-item-caption').textContent;
      } else {
        const img = item.querySelector('img');
        lightboxImg.src = img.src;
        lightboxImg.alt = img.alt;
        lightboxImg.style.display = 'block';
        lightboxVideo.style.display = 'none';
        lightboxCaption.textContent = img.alt;
      }
      lightboxCounter.textContent = `${indiceAtual + 1} / ${visiveis.length}`;
      lightbox.classList.add('ativo');
    }

    items.forEach((item) => {
      item.addEventListener('click', () => {
        const visiveis = getVisiveis();
        const idx = visiveis.indexOf(item);
        abrirLightbox(idx);
      });
      // Preview do vídeo ao passar o mouse
      if (item.getAttribute('data-type') === 'video') {
        const v = item.querySelector('video');
        item.addEventListener('mouseenter', () => v.play());
        item.addEventListener('mouseleave', () => { v.pause(); v.currentTime = 0; });
      }
    });

    btnPrev.addEventListener('click', () => {
      const visiveis = getVisiveis();
      abrirLightbox((indiceAtual - 1 + visiveis.length) % visiveis.length);
    });
    btnNext.addEventListener('click', () => {
      const visiveis = getVisiveis();
      abrirLightbox((indiceAtual + 1) % visiveis.length);
    });
    lightboxClose.addEventListener('click', () => { lightbox.classList.remove('ativo'); lightboxVideo.pause(); });
    lightbox.addEventListener('click', (e) => { if (e.target === lightbox) { lightbox.classList.remove('ativo'); lightboxVideo.pause(); } });
    document.addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('ativo')) return;
      if (e.key === 'Escape') { lightbox.classList.remove('ativo'); lightboxVideo.pause(); }
      if (e.key === 'ArrowLeft') btnPrev.click();
      if (e.key === 'ArrowRight') btnNext.click();
    });
  }

/* ---------- Antes e Depois automático ---------- */

const pares = document.querySelectorAll(".ba-pair");
const badge = document.getElementById("baBadge");

if(pares.length){

let indice = 0;
let mostrandoDepois = false;


setInterval(()=>{


const atual = pares[indice];

const before = atual.querySelector(".before-wrapper");
const line = atual.querySelector(".slider-line");
const handle = atual.querySelector(".slider-handle");


if(!mostrandoDepois){


before.style.transition="width 1.6s ease";
line.style.transition="left 1.6s ease";


before.style.width="0%";

line.style.left="0%";


badge.innerHTML="Depois";
badge.classList.add("is-depois");


mostrandoDepois=true;


}else{


before.style.transition="none";


before.style.width="100%";

line.style.left="100%";


atual.classList.remove("active");


indice=(indice+1)%pares.length;


pares[indice].classList.add("active");


badge.innerHTML="Antes";
badge.classList.remove("is-depois");


mostrandoDepois=false;


}


},3200);


}

/*const pares = document.querySelectorAll(".ba-pair");
const badge = document.getElementById("baBadge");

if(pares.length){

let indice = 0;
let mostrandoDepois = false;


setInterval(()=>{


const atual = pares[indice];

const before = atual.querySelector(".before-wrapper");
const line = atual.querySelector(".slider-line");
const handle = atual.querySelector(".slider-handle");


if(!mostrandoDepois){


before.style.transition="width 1s";
line.style.transition="left 1s";
handle.style.transition="left 1s";


before.style.width="0%";

line.style.left="0%";

handle.style.left="0%";


badge.innerHTML="Depois";


mostrandoDepois=true;


}else{


before.style.transition="none";


before.style.width="50%";

line.style.left="50%";

handle.style.left="50%";


atual.classList.remove("active");


indice=(indice+1)%pares.length;


pares[indice].classList.add("active");


badge.innerHTML="Antes";


mostrandoDepois=false;


}


},3000);


}*/
/* ---------- Números dinâmicos (contagem ao aparecer) ---------- */
  const statsDynamic = document.querySelectorAll('.hero-stat strong[data-count]');
  if (statsDynamic.length && 'IntersectionObserver' in window) {
    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry, ordem) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const alvo = parseInt(el.getAttribute('data-count'), 10);
        const sufixo = el.getAttribute('data-suffix') || '';
        const duracao = 2600;
        const atraso = ordem * 200;

        function easeOutQuad(t) { return 1 - (1 - t) * (1 - t); }

        setTimeout(() => {
          const inicio = performance.now();
          function passo(agora) {
            const progressoLinear = Math.min((agora - inicio) / duracao, 1);
            const progresso = easeOutQuad(progressoLinear);
            const valorAtual = Math.floor(progresso * alvo);
            el.textContent = valorAtual + sufixo;
            if (progressoLinear < 1) requestAnimationFrame(passo);
            else el.textContent = alvo + sufixo;
          }
          requestAnimationFrame(passo);
        }, atraso);

        statsObserver.unobserve(el);
      });
    }, { threshold: 0.4 });
    statsDynamic.forEach(el => statsObserver.observe(el));
  }

  /* ---------- Página de Contactos ---------- */
  const statusDot = document.getElementById('statusDot');
  const statusText = document.getElementById('statusText');
  if (statusDot && statusText) {
    const agora = new Date();
    const dia = agora.getDay(); // 0=Dom, 6=Sáb
    const hora = agora.getHours() + agora.getMinutes() / 60;
    let aberto = false;
    if (dia >= 1 && dia <= 5) aberto = hora >= 8.5 && hora < 18;
    else if (dia === 6) aberto = hora >= 8.5 && hora < 13;

    statusDot.classList.add(aberto ? 'open' : 'closed');
    statusText.textContent = aberto ? 'Estamos abertos agora' : 'Estamos fechados no momento';
  }

  // Copiar telefone/e-mail ao clicar
  let toastEl = document.querySelector('.copy-toast');
  if (!toastEl) {
    toastEl = document.createElement('div');
    toastEl.className = 'copy-toast';
    document.body.appendChild(toastEl);
  }
  document.querySelectorAll('.contact-glass-card[data-copy]').forEach(card => {
    card.addEventListener('click', function (e) {
      const valor = this.getAttribute('data-copy');
      if (!valor || !navigator.clipboard) return;
      navigator.clipboard.writeText(valor).then(() => {
        toastEl.textContent = 'Copiado: ' + valor;
        toastEl.classList.add('show');
        setTimeout(() => toastEl.classList.remove('show'), 2200);
      });
    });
  });

  // Formulário → WhatsApp
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const nome = document.getElementById('cfNome').value.trim();
   const codigoPais = document.getElementById('cfCodigoPais').value;
      const telefone = codigoPais + document.getElementById('cfTelefone').value.trim();
      const assunto = document.getElementById('cfAssunto').value;
      const mensagem = document.getElementById('cfMensagem').value.trim();

      if (!nome || !telefone || !assunto || !mensagem) return;

      const texto = `Olá! Meu nome é ${nome}.%0AAssunto: ${assunto}%0ATelefone: ${telefone}%0A%0A${encodeURIComponent(mensagem)}`;
      const numero = contactForm.getAttribute('data-whatsapp-numero') || '';
      window.open(`https://wa.me/${numero}?text=${texto}`, '_blank');
    });

    // Ativa o "flutuar" do label do select ao escolher algo
    const selectAssunto = document.getElementById('cfAssunto');
    if (selectAssunto) {
      selectAssunto.addEventListener('change', function () {
        this.classList.toggle('has-value', this.value !== '');
      });
    }
  }

});
/* ---------- Ano actual no rodapé ---------- */
(function () {
  var anoEl = document.getElementById('anoAtual');
  if (anoEl) anoEl.textContent = new Date().getFullYear();
})();
