/* EMTECORP v2 — interactions (no dependencies) */
(function () {
  "use strict";
  document.documentElement.classList.remove("no-js");

  var WHATSAPP = "551621113666";
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ---------- Header state ---------- */
  var header = $(".header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 24); };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ---------- Mobile drawer ---------- */
  var drawer = $("#drawer");
  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle("is-open", open);
    drawer.setAttribute("aria-hidden", String(!open));
    document.body.classList.toggle("no-scroll", open);
    $$("[data-drawer-open]").forEach(function (b) { b.setAttribute("aria-expanded", String(open)); });
    if (open) { var f = $("a, button", drawer); if (f) f.focus(); }
  }
  $$("[data-drawer-open]").forEach(function (b) { b.addEventListener("click", function () { setDrawer(true); }); });
  $$("[data-drawer-close], #drawer a").forEach(function (b) { b.addEventListener("click", function () { setDrawer(false); }); });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") setDrawer(false); });

  /* ---------- Reveal + counters ---------- */
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  function countUp(el) {
    var target = parseFloat(el.getAttribute("data-count"));
    var decimals = (el.getAttribute("data-count").split(".")[1] || "").length;
    if (reduce) { el.textContent = target.toFixed(decimals).replace(".", ","); return; }
    var start = performance.now(), dur = 1600;
    (function tick(now) {
      var p = Math.min((now - start) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
      el.textContent = (target * eased).toFixed(decimals).replace(".", ",");
      if (p < 1) requestAnimationFrame(tick);
    })(start);
  }
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        en.target.classList.add("is-in");
        $$("[data-count]", en.target).forEach(countUp);
        if (en.target.hasAttribute("data-count")) countUp(en.target);
        io.unobserve(en.target);
      });
    }, { threshold: .15, rootMargin: "0px 0px -40px 0px" });
    $$(".reveal, .proof").forEach(function (el) { io.observe(el); });
  } else {
    $$(".reveal").forEach(function (el) { el.classList.add("is-in"); });
  }

  /* Title shimmer: one metallic sweep when a section title enters the viewport */
  if ("IntersectionObserver" in window && !reduce) {
    var shine = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        en.target.classList.add("is-shine");
        shine.unobserve(en.target);
      });
    }, { threshold: .6 });
    $$(".section-head h2, .prose h2, .ctaband h2, .quote h2").forEach(function (h) { shine.observe(h); });
  }

  /* Reading illumination: body-copy text dims when off-screen, lights up as it enters */
  if ("IntersectionObserver" in window && !reduce) {
    var READ_SEL = [
      ".prose p", ".prose li", ".prose h2", ".prose h3", ".prose h4",
      ".pagehero__lead", ".hero__lead",
      ".section-head p", ".section p", ".section h3", ".section li",
      ".quote__lead", ".selector__desc", ".faq summary", ".faq p",
      ".variant p", ".variant h3", ".variant li",
      ".app p", ".app h3",
      ".post h3", ".promo__body p",
      ".step p", ".step h3"
    ].join(",");
    var readTargets = $$(READ_SEL);
    readTargets.forEach(function (el) { el.classList.add("readlit"); });
    var readIo = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        en.target.classList.toggle("is-lit", en.isIntersecting && en.intersectionRatio > 0.18);
      });
    }, { threshold: [0, 0.2, 0.4], rootMargin: "0px 0px -8% 0px" });
    readTargets.forEach(function (el) { readIo.observe(el); });
  }

  /* ---------- Material selector ---------- */
  var MATERIALS = {
    cromo: {
      name: "Aço Cromo", code: "AISI 52100 · E52100",
      desc: "A esfera mais utilizada do mercado: alta dureza, ótima resistência a cargas e choques mecânicos e excelente precisão dimensional. Disponível de 1 mm a 127 mm, do G10 ao G1000.",
      hardness: [95, "57–66 HRC"], corrosion: [20, "Baixa"], cost: [80, "Alto"], magnetic: "Sim",
      apps: ["Rolamentos", "Junta homocinética", "Automotivo", "Agrícola", "Guias lineares"],
      link: "produtos/esferas-de-aco/aco-cromo/"
    },
    inox304: {
      name: "Inox 304", code: "AISI 304 · austenítico",
      desc: "Ótima resistência à corrosão em ambientes úmidos e alimentícios. Não temperável, com acabamento brilhante — referência para polimento, decoração e contato com alimentos.",
      hardness: [40, "Não temperável"], corrosion: [80, "Alta"], cost: [65, "Médio"], magnetic: "Baixo",
      apps: ["Alimentício", "Polimento / tamboreamento", "Válvulas", "Decoração", "Cosméticos"],
      link: "produtos/esferas-de-aco/aco-inox/"
    },
    inox316: {
      name: "Inox 316", code: "AISI 316 · com molibdênio",
      desc: "O inox para ambientes mais agressivos: o molibdênio eleva a resistência a cloretos, ácidos e atmosfera salina. Indicado para química, farmacêutica e aplicações marítimas.",
      hardness: [40, "Não temperável"], corrosion: [96, "Muito alta"], cost: [50, "Médio"], magnetic: "Não",
      apps: ["Química", "Farmacêutica", "Naval", "Alimentício", "Dosadores"],
      link: "produtos/esferas-de-aco/aco-inox/"
    },
    inox420: {
      name: "Inox 420", code: "AISI 420 · martensítico",
      desc: "Equilíbrio entre dureza e resistência à corrosão: temperável e magnético, muito usado em válvulas, bombas e componentes sujeitos a desgaste moderado.",
      hardness: [72, "Temperável"], corrosion: [55, "Moderada"], cost: [65, "Médio"], magnetic: "Sim",
      apps: ["Válvulas", "Bombas", "Pulverizadores", "Instrumentos"],
      link: "produtos/esferas-de-aco/aco-inox/"
    },
    inox440: {
      name: "Inox 440C", code: "AISI 440C · alta dureza",
      desc: "Dureza próxima ao aço cromo com a proteção do inox. A escolha para rolamentos de alto desempenho, válvulas de precisão, instrumentação e equipamentos médicos.",
      hardness: [90, "58–65 HRC"], corrosion: [65, "Boa"], cost: [45, "Premium"], magnetic: "Sim",
      apps: ["Rolamentos especiais", "Válvulas de precisão", "Instrumentação", "Médico-hospitalar"],
      link: "blog/esferas-de-inox-440c-alta-dureza-precisao-e-resistencia-a-corrosao-para-aplicacoes-exigentes/"
    },
    carbono: {
      name: "Aço Carbono", code: "AISI 1010 – 1060",
      desc: "A solução de melhor custo-benefício para aplicações de choque mecânico moderado. Fornecida com ou sem têmpera, conforme a exigência de dureza superficial.",
      hardness: [80, "59–64 HRC"], corrosion: [15, "Baixa"], cost: [96, "Excelente"], magnetic: "Sim",
      apps: ["Rodízios", "Corrediças", "Móveis", "Solda", "Brinquedos"],
      link: "produtos/esferas-de-aco/aco-carbono/"
    }
  };

  var selector = $("[data-selector]");
  if (selector) {
    var tabs = $$(".selector__tab", selector);
    var panel = $(".selector__panel", selector);
    var render = function (key) {
      var m = MATERIALS[key]; if (!m) return;
      $("[data-m=name]", panel).textContent = m.name;
      $("[data-m=code]", panel).textContent = m.code;
      $("[data-m=desc]", panel).textContent = m.desc;
      $("[data-m=magnetic]", panel).textContent = m.magnetic;
      [["hardness", m.hardness], ["corrosion", m.corrosion], ["cost", m.cost]].forEach(function (p) {
        var row = $("[data-meter=" + p[0] + "]", panel);
        $("b", row).textContent = p[1][1];
        $(".meter__fill", row).style.setProperty("--v", p[1][0] + "%");
      });
      $("[data-m=apps]", panel).innerHTML = m.apps.map(function (a) { return '<span class="chip chip--signal">' + a + "</span>"; }).join("");
      $("[data-m=link]", panel).setAttribute("href", m.link);
      $("[data-m=quote]", panel).setAttribute("data-prefill", "Esferas de " + m.name + " (" + m.code + ")");
    };
    tabs.forEach(function (tab, i) {
      tab.addEventListener("click", function () {
        tabs.forEach(function (t) { t.setAttribute("aria-selected", "false"); t.tabIndex = -1; });
        tab.setAttribute("aria-selected", "true"); tab.tabIndex = 0;
        render(tab.getAttribute("data-material"));
      });
      tab.addEventListener("keydown", function (e) {
        var dir = (e.key === "ArrowDown" || e.key === "ArrowRight") ? 1 : (e.key === "ArrowUp" || e.key === "ArrowLeft") ? -1 : 0;
        if (!dir) return;
        e.preventDefault();
        var next = tabs[(i + dir + tabs.length) % tabs.length];
        next.focus(); next.click();
      });
    });
    render("cromo");
  }

  /* ---------- Prefill quote from anywhere ---------- */
  $$("[data-prefill]").forEach(function (el) {
    el.addEventListener("click", function () {
      var msg = $("#q-msg"), prod = $("#q-prod");
      var val = el.getAttribute("data-prefill");
      if (msg) msg.value = "Tenho interesse em: " + val + "\nMedida(s): \nGrau de precisão: ";
      if (prod) {
        var opt = $$("option", prod).filter(function (o) { return val.toLowerCase().indexOf(o.value.toLowerCase()) > -1 && o.value; })[0];
        if (opt) prod.value = opt.value; else prod.value = "Esferas de aço";
      }
    });
  });

  /* ---------- Segments ---------- */
  var segs = $$(".seg");
  segs.forEach(function (s) {
    var activate = function () { segs.forEach(function (x) { x.classList.toggle("is-active", x === s); }); };
    s.addEventListener("mouseenter", activate);
    s.addEventListener("focusin", activate);
  });

  /* ---------- Reviews autoplay ---------- */
  (function() {
    var track = $(".reviews__track");
    if (!track) return;
    var cards = $$(".review", track);
    if (cards.length < 2) return;
    var idx = 0, timer, paused = false;
    function scrollTo(i) {
      idx = (i + cards.length) % cards.length;
      var card = cards[idx];
      track.scrollTo({ left: card.offsetLeft - track.offsetLeft, behavior: reduce ? "auto" : "smooth" });
    }
    function next() { scrollTo(idx + 1); }
    function start() { timer = setInterval(next, 3500); }
    function stop() { clearInterval(timer); }
    start();
    track.addEventListener("mouseenter", function() { paused = true; stop(); });
    track.addEventListener("mouseleave", function() { paused = false; start(); });
    track.addEventListener("focusin",    function() { paused = true; stop(); });
    track.addEventListener("focusout",   function() { paused = false; start(); });
  })();

  /* ---------- Quote form → WhatsApp ---------- */
  var form = $("#quote-form");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }
      var d = new FormData(form);
      var lines = [
        "*Solicitação de cotação — site Emtecorp*",
        "Nome: " + d.get("nome"),
        "Empresa: " + d.get("empresa") + (d.get("cnpj") ? " (CNPJ " + d.get("cnpj") + ")" : ""),
        "E-mail: " + d.get("email"),
        "Telefone: " + d.get("telefone"),
        "Produto: " + d.get("produto"),
        "Quantidade: " + (d.get("quantidade") || "a definir"),
        "",
        String(d.get("mensagem") || "")
      ];
      var btn = form.querySelector('[type="submit"]');
      if (btn) { btn.setAttribute('data-loading', '1'); btn.disabled = true; }
      window.open("https://wa.me/" + WHATSAPP + "?text=" + encodeURIComponent(lines.join("\n")), "_blank", "noopener");
      setTimeout(function() {
        form.classList.add("is-sent");
        if (btn) { btn.removeAttribute('data-loading'); btn.disabled = false; }
        var ok = form.querySelector('.form__ok');
        if (ok) ok.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }, 800);
    });
  }

  /* ---------- Promo carousel ----------
     The active tab's progress bar is the timer: its CSS animation ends → next slide.
     Pausing freezes the animation, so timing and visuals never drift apart. */
  $$("[data-carousel]").forEach(function (frame) {
    var slides = $$(".promo__slide", frame), tabs = $$(".promo__tabs button", frame);
    var count = $(".promo__count b", frame), playBtn = $("[data-play]", frame);
    var n = slides.length, cur = 0, userPaused = reduce, hovering = false;
    frame.style.setProperty("--promo-ms", (frame.getAttribute("data-interval") || 6500) + "ms");

    var sync = function () {
      var paused = userPaused || hovering || document.hidden;
      frame.classList.toggle("is-paused", paused);
      if (playBtn) playBtn.setAttribute("aria-label", userPaused ? "Retomar rotação" : "Pausar rotação");
    };
    var go = function (i, focusTab) {
      cur = (i + n) % n;
      slides.forEach(function (s, k) {
        var on = k === cur;
        s.classList.toggle("is-active", on);
        s.setAttribute("aria-hidden", String(!on));
        if ("inert" in s) s.inert = !on;
      });
      tabs.forEach(function (t, k) {
        t.setAttribute("aria-selected", String(k === cur));
        t.tabIndex = k === cur ? 0 : -1;
        t.classList.toggle("is-done", k < cur);
        var bar = $("i", t); bar.style.animation = "none"; void bar.offsetWidth; bar.style.animation = "";
      });
      if (count) count.textContent = (cur < 9 ? "0" : "") + (cur + 1);
      if (focusTab) tabs[cur].focus();
    };

    tabs.forEach(function (t, k) {
      t.addEventListener("click", function () { go(k); });
      t.addEventListener("keydown", function (e) {
        var d = e.key === "ArrowRight" ? 1 : e.key === "ArrowLeft" ? -1 : 0;
        if (d) { e.preventDefault(); go(cur + d, true); }
      });
      $("i", t).addEventListener("animationend", function () { if (k === cur && !reduce) go(cur + 1); });
    });
    $$("[data-dir]", frame).forEach(function (b) {
      b.addEventListener("click", function () { go(cur + Number(b.getAttribute("data-dir"))); });
    });
    if (playBtn) playBtn.addEventListener("click", function () { userPaused = !userPaused; sync(); });
    frame.addEventListener("mouseenter", function () { hovering = true; sync(); });
    frame.addEventListener("mouseleave", function () { hovering = false; sync(); });
    frame.addEventListener("focusin", function () { hovering = true; sync(); });
    frame.addEventListener("focusout", function (e) { if (!frame.contains(e.relatedTarget)) { hovering = false; sync(); } });
    document.addEventListener("visibilitychange", sync);

    // Touch swipe
    var x0 = null;
    frame.addEventListener("pointerdown", function (e) { if (e.pointerType !== "mouse") x0 = e.clientX; });
    frame.addEventListener("pointerup", function (e) {
      if (x0 === null) return;
      var dx = e.clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1));
    });

    go(0); sync();
  });

  /* ---------- Sizes finder ---------- */
  $$("[data-sizes]").forEach(function (box) {
    var input = $("input", box), items = $$(".size", box), count = $(".sizes__count", box), empty = $(".sizes__empty", box);
    var norm = function (s) { return s.toLowerCase().replace(/,/g, ".").replace(/\s+/g, ""); };
    var update = function () {
      var q = norm(input.value), shown = 0;
      items.forEach(function (it) {
        var hit = !q || norm(it.getAttribute("data-q")).indexOf(q) > -1;
        it.hidden = !hit; if (hit) shown++;
      });
      if (count) count.textContent = shown + (shown === 1 ? " medida" : " medidas");
      if (empty) empty.classList.toggle("is-on", shown === 0);
    };
    if (input) input.addEventListener("input", update);
    update();
  });

  /* ---------- Technical tables: text filter ---------- */
  $$("[data-tablefilter]").forEach(function (box) {
    var input = $("input", box), rows = $$("tbody tr", box), count = $(".sizes__count", box), empty = $(".sizes__empty", box);
    var norm = function (s) { return s.toLowerCase().replace(/,/g, ".").replace(/[×x]/g, "x").replace(/\s+/g, ""); };
    var keys = rows.map(function (r) { return norm(r.textContent); });
    var update = function () {
      var q = norm(input.value), shown = 0;
      rows.forEach(function (r, i) { var hit = !q || keys[i].indexOf(q) > -1; r.hidden = !hit; if (hit) shown++; });
      if (count) count.textContent = shown + (shown === 1 ? " item" : " itens");
      if (empty) empty.classList.toggle("is-on", shown === 0);
    };
    input.addEventListener("input", update);
    update();
  });

  /* ---------- Card listing filter (blog) ---------- */
  $$("[data-cardfilter]").forEach(function (box) {
    var input = $("input", box), cards = $$("[data-q]", box), count = $(".sizes__count", box), empty = $(".sizes__empty", box);
    var update = function () {
      var q = input.value.trim().toLowerCase(), shown = 0;
      cards.forEach(function (c) { var hit = !q || c.getAttribute("data-q").indexOf(q) > -1; c.hidden = !hit; if (hit) shown++; });
      if (count) count.textContent = shown + (shown === 1 ? " artigo" : " artigos");
      if (empty) empty.classList.toggle("is-on", shown === 0);
    };
    input.addEventListener("input", update);
    update();
  });

  /* ---------- mm ↔ inch converter ---------- */
  $$("[data-converter]").forEach(function (box) {
    var mmIn = $("[data-conv=mm]", box), inIn = $("[data-conv=in]", box), out = $("[data-conv-out]", box);
    var STD = [1, 1.5, 1.588, 2, 2.381, 2.5, 3, 3.175, 3.5, 3.969, 4, 4.5, 4.763, 5, 5.556, 6, 6.35, 7, 7.144, 7.938, 8, 8.731, 9, 9.525, 10,
      11.112, 12, 12.7, 14.288, 15, 15.875, 17.462, 19.05, 20, 22.225, 25.4, 30, 31.75, 38.1, 44.45, 50.8, 63.5, 76.2, 101.6, 127];
    var num = function (s) { return parseFloat(String(s).replace(",", ".")); };
    var fmt = function (v, d) { return v.toFixed(d).replace(".", ","); };
    var frac = function (inch) {                       // nearest 1/64"
      var whole = Math.floor(inch), n = Math.round((inch - whole) * 64), d = 64;
      if (n === 64) { whole++; n = 0; }
      while (n && n % 2 === 0) { n /= 2; d /= 2; }
      return (whole ? whole + (n ? "." : "") : "") + (n ? n + "/" + d : (whole ? "" : "0")) + '"';
    };
    var parseInch = function (s) {
      s = s.trim().replace(/["″]/g, "");
      var m = s.match(/^(\d+)[ .-](\d+)\/(\d+)$/);
      if (m) return +m[1] + m[2] / m[3];
      m = s.match(/^(\d+)\/(\d+)$/);
      if (m) return m[1] / m[2];
      return num(s);
    };
    var nearest = function (mm) {
      var best = STD[0];
      STD.forEach(function (v) { if (Math.abs(v - mm) < Math.abs(best - mm)) best = v; });
      return best;
    };
    var show = function (mm) {
      if (!(mm > 0)) { out.textContent = "Medida padrão mais próxima: —"; return; }
      var n = nearest(mm);
      out.textContent = "Medida padrão mais próxima: Ø " + fmt(n, n % 0.5 ? 3 : 1).replace(/,0$/, "") + " mm (" + frac(n / 25.4) + ")";
    };
    mmIn.addEventListener("input", function () {
      var mm = num(mmIn.value);
      inIn.value = mm > 0 ? fmt(mm / 25.4, 4) + " · " + frac(mm / 25.4) : "";
      show(mm);
    });
    inIn.addEventListener("input", function () {
      var inch = parseInch(inIn.value);
      mmIn.value = inch > 0 ? fmt(inch * 25.4, 3) : "";
      show(inch * 25.4);
    });
  });

  /* ---------- Sub navigation: active section ---------- */
  var subLinks = $$(".subnav a[href^='#']");
  if (subLinks.length && "IntersectionObserver" in window) {
    var byId = {};
    subLinks.forEach(function (a) { byId[a.getAttribute("href").slice(1)] = a; });
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        subLinks.forEach(function (a) { a.classList.remove("is-active"); });
        var a = byId[en.target.id];
        if (a) { a.classList.add("is-active"); }
      });
    }, { rootMargin: "-45% 0px -50% 0px" });
    Object.keys(byId).forEach(function (id) { var s = document.getElementById(id); if (s) spy.observe(s); });
  }

  /* ---------- Local preview: folder links → index.html when opened from disk ---------- */
  if (location.protocol === "file:") {
    $$("a[href]").forEach(function (a) {
      var h = a.getAttribute("href");
      if (/^([a-z]+:|#|\/\/)/i.test(h)) return;
      var parts = h.split("#"), path = parts[0];
      if (path === "" ) return;
      if (/\/$/.test(path) || path === "." || path === "..") path = path.replace(/\/?$/, "/") + "index.html";
      a.setAttribute("href", path + (parts.length > 1 ? "#" + parts[1] : ""));
    });
  }

  /* ---------- Year ---------- */
  $$("[data-year]").forEach(function (el) { el.textContent = new Date().getFullYear(); });

  /* ---------- Sticky CTA produto (mobile) ---------- */
  (function() {
    var pagehero = $(".pagehero");
    if (!pagehero) return; // só em páginas de produto
    var cotacaoLink = $("[href='#cotacao'], [href*='#cotacao']");
    if (!cotacaoLink) return;
    // Pega o texto do produto do <h1> ou do data-prefill mais próximo
    var h1 = $("h1");
    var productName = h1 ? h1.textContent.replace(/\s+/g, ' ').trim().slice(0, 40) : 'este produto';
    var prefill = encodeURIComponent("Olá, tenho interesse em cotar: " + productName);
    var bar = document.createElement('div');
    bar.className = 'sticky-cta';
    bar.innerHTML =
      '<a href="#cotacao">Solicitar cotação <svg><use href="#i-arrow"/></svg></a>' +
      '<span class="sticky-cta__sep">|</span>' +
      '<a href="https://wa.me/' + WHATSAPP + '?text=' + prefill + '" target="_blank" rel="noopener"><svg><use href="#i-wa"/></svg> WhatsApp</a>';
    document.body.appendChild(bar);
    document.body.classList.add('has-sticky-cta');
    // Esconde quando o form de cotação estiver visível
    var cotacaoSection = document.getElementById('cotacao');
    if (cotacaoSection && 'IntersectionObserver' in window) {
      new IntersectionObserver(function(entries) {
        bar.style.transform = entries[0].isIntersecting ? 'translateY(100%)' : '';
        bar.style.transition = 'transform .3s ease';
      }).observe(cotacaoSection);
    }
  })();

  /* ---------- Breadcrumb auto-gerado ---------- */
  (function() {
    var pagehero = $(".pagehero");
    if (!pagehero) return;
    var path = location.pathname.replace(/\/index\.html$/, '/').split('/').filter(Boolean);
    if (path.length < 2) return;
    var labels = {
      'produtos': 'Produtos', 'esferas-de-aco': 'Esferas de Aço', 'aco-cromo': 'Aço Cromo',
      'aco-inox': 'Aço Inox', 'aco-carbono': 'Aço Carbono', 'esferas-tungstenio': 'Tungstênio',
      'esferas-plastico': 'Plástico', 'rolamentos': 'Rolamentos', 'mancal-de-rolamento': 'Mancais',
      'imas-de-neodimio': 'Ímãs de Neodímio', 'microesferas-de-vidro': 'Microesferas de Vidro',
      'esferas-de-vidro': 'Esferas de Vidro', 'bolas-para-moagem': 'Bolas para Moagem',
      'bbs-para-airgun': 'BBs para Airgun', 'polimento': 'Polimento',
      'bolas-de-decoracao': 'Bolas de Decoração', 'empresa': 'Empresa', 'blog': 'Blog',
      'engenharia': 'Engenharia', 'catalogos': 'Catálogos', 'segmentos': 'Segmentos'
    };
    var nav = document.createElement('nav');
    nav.setAttribute('aria-label', 'Localização');
    var ol = document.createElement('ol');
    ol.className = 'breadcrumb';
    var homeItem = '<li><a href="' + '../'.repeat(path.length) + '">Home</a></li>';
    var items = homeItem;
    var href = '';
    path.forEach(function(seg, i) {
      href += '../';
      var label = labels[seg] || seg.replace(/-/g, ' ').replace(/\b\w/g, function(c){ return c.toUpperCase(); });
      if (i < path.length - 1) {
        items += '<li><a href="' + '../'.repeat(path.length - 1 - i) + '">' + label + '</a></li>';
      } else {
        items += '<li>' + label + '</li>';
      }
    });
    ol.innerHTML = items;
    nav.appendChild(ol);
    // Insere antes do eyebrow/h1 dentro do pagehero
    var eyebrow = pagehero.querySelector('.eyebrow, h1');
    if (eyebrow) pagehero.insertBefore(nav, eyebrow);
  })();

})();
