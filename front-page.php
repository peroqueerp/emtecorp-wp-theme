<?php
/**
 * Home. Hero/números: Personalizar. Carrossel: Banners. Demais seções: v2 (regenerar com tools/build_wp_theme.py).
 */
get_header();
?>
  <!-- ============ HERO (Aparência › Personalizar › Emtecorp — Topo da home) ============ -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero__bg"><img src="<?php echo esc_url( emt_opt( 'hero_image' ) ? emt_opt( 'hero_image' ) : home_url( '/doutor/uploads/6/categorias/2025/06/categoria-esferas-1569da5514.png' ) ); ?>" alt="" fetchpriority="high"></div>
    <div class="container">
      <div>
        <span class="eyebrow"><?php echo esc_html( emt_opt( 'hero_eyebrow' ) ); ?></span>
        <h1 id="hero-title"><?php echo wp_kses( emt_opt( 'hero_title' ), array( 'em' => array() ) ); ?></h1>
        <p class="hero__lead"><?php echo esc_html( emt_opt( 'hero_lead' ) ); ?></p>
<div class="hero__actions">
          <a class="btn btn--signal" href="#cotacao">Solicitar cotação <svg><use href="#i-arrow"/></svg></a>
          <a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>#engenharia">Encontrar a esfera ideal</a>
        </div>
        <dl class="hero__specs">
          <div><dt>Diâmetros</dt><dd>1–127 mm</dd></div>
          <div><dt>Precisão</dt><dd>G10 → G1000</dd></div>
          <div><dt>Ligas</dt><dd>6 aços</dd></div>
          <div><dt>Envio imediato</dt><dd>≤ 1 dia útil</dd></div>
        </dl>
      </div>

      <aside class="specsheet reveal" style="--d:.3s" aria-label="Exemplo de ficha técnica">
        <div class="specsheet__head"><span>Ficha técnica · EMT</span><span class="specsheet__badge">EM ESTOQUE</span></div>
        <svg class="specsheet__drawing" viewBox="0 0 260 220" role="img" aria-label="Desenho técnico de esfera com cota de diâmetro">
          <defs>
            <radialGradient id="sph" cx="35%" cy="30%" r="75%">
              <stop offset="0" stop-color="#ffffff"/>
              <stop offset=".25" stop-color="#cfd5d1"/>
              <stop offset=".6" stop-color="#6b756f"/>
              <stop offset="1" stop-color="#1a211d"/>
            </radialGradient>
          </defs>
          <line class="axis" x1="130" y1="10" x2="130" y2="180"/>
          <line class="axis" x1="20" y1="95" x2="240" y2="95"/>
          <circle cx="130" cy="95" r="72" fill="url(#sph)"/>
          <circle class="dim draw" cx="130" cy="95" r="72"/>
          <line class="dim" x1="58" y1="175" x2="58" y2="200"/>
          <line class="dim" x1="202" y1="175" x2="202" y2="200"/>
          <line class="dim draw" x1="58" y1="192" x2="202" y2="192"/>
          <path class="dim" d="M66 188l-8 4 8 4M194 188l8 4-8 4"/>
          <rect x="88" y="183" width="84" height="16" fill="#121815"/>
          <text class="dim-text" x="130" y="195" text-anchor="middle">Ø 6,350 mm</text>
        </svg>
        <dl>
          <dt>Material</dt><dd>AISI 52100</dd>
          <dt>Grau</dt><dd>G10</dd>
          <dt>Esfericidade</dt><dd>≤ 0,25 µm</dd>
          <dt>Dureza</dt><dd>57–66 HRC</dd>
          <dt>Equivalência</dt><dd>1/4"</dd>
        </dl>
        <div class="specsheet__foot"><span class="statusbar__dot" aria-hidden="true"></span>Disponível para envio imediato hoje</div>
      </aside>
    </div>
  </section>

  <section class="proof" aria-label="Números da Emtecorp">
    <div class="container">
      <div class="proof__item"><span class="proof__value"><span data-count="<?php echo esc_attr( emt_opt( 'years' ) ); ?>"><?php echo esc_html( emt_opt( 'years' ) ); ?></span><small>+ anos</small></span><span class="proof__label">de mercado, desde 1954</span></div>
      <div class="proof__item"><span class="proof__value"><span data-count="<?php echo esc_attr( str_replace( ',', '.', emt_opt( 'rating' ) ) ); ?>"><?php echo esc_html( emt_opt( 'rating' ) ); ?></span><span class="stars" aria-label="5 estrelas"><?php echo str_repeat( emt_icon( 'star' ), 5 ); ?></span></span><span class="proof__label"><?php echo esc_html( emt_opt( 'reviews' ) ); ?> avaliações no Google</span></div>
      <div class="proof__item"><span class="proof__value"><span data-count="1">1</span><small>dia útil</small></span><span class="proof__label">prazo máximo de envio imediato</span></div>
      <div class="proof__item"><span class="proof__value"><span data-count="100">100</span><small>%</small></span><span class="proof__label">energia solar de geração própria</span></div>
    </div>
  </section>

<?php get_template_part( 'template-parts/promo' ); ?>

<!-- ============ PRODUCTS ============ -->
  <section class="section" id="produtos" aria-labelledby="prod-title">
    <div class="container">
      <div class="section-head section-head--split">
        <div>
          <span class="eyebrow">01 — Linhas de produto</span>
          <h2 id="prod-title" style="margin-top:20px">Um portfólio completo para manter sua linha girando.</h2>
        </div>
        <p>Esferas técnicas, rolamentos e insumos industriais com marcas próprias, fornecedores auditados e estoque pronto para envio imediato.</p>
      </div>

      <div class="bento">
        <article class="pcard pcard--xl reveal">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/06/categoria-esferas-1569da5514.png' ) ); ?>" alt="Esferas de aço cromadas de diversos diâmetros" loading="lazy">
          <span class="pcard__idx">01 / CARRO-CHEFE</span>
          <span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>Esferas de aço de alta precisão</h3>
          <p>Cromo, inox, carbono, tungstênio, alumínio e plástico. Centenas de medidas em estoque, em milímetros e polegadas.</p>
          <div class="chips"><span class="chip">1–127 mm</span><span class="chip">G10 → G1000</span><span class="chip">AISI 52100</span><span class="chip">304 · 316 · 420 · 440C</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/esferas-de-aco' ) ); ?>" aria-label="Ver esferas de aço"></a>
        </article>
        <article class="pcard reveal" style="--d:.05s">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/06/categoria-rolamentos-3929f826b4.png' ) ); ?>" alt="Rolamentos rígidos de esferas" loading="lazy">
          <span class="pcard__idx">02</span><span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>Rolamentos</h3>
          <div class="chips"><span class="chip">Linha FANN</span><span class="chip">Rígidos de esferas</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/rolamentos' ) ); ?>" aria-label="Ver rolamentos"></a>
        </article>
        <article class="pcard reveal" style="--d:.1s">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/produtos/2025/06/cover-mancal-de-rolamento-edf7581faf.png' ) ); ?>" alt="Mancais de rolamento UCP, UCF e UCFL" loading="lazy">
          <span class="pcard__idx">03</span><span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>Mancais de rolamento</h3>
          <div class="chips"><span class="chip">UCP</span><span class="chip">UCF</span><span class="chip">UCFL</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/mancal-de-rolamento' ) ); ?>" aria-label="Ver mancais"></a>
        </article>
        <article class="pcard reveal" style="--d:.05s">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/06/categoria-microesferas-de-vidro-f819a8441c.png' ) ); ?>" alt="Microesferas de vidro" loading="lazy">
          <span class="pcard__idx">04</span><span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>Microesferas de vidro</h3>
          <div class="chips"><span class="chip">Jateamento</span><span class="chip">Demarcação viária</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/microesferas-de-vidro' ) ); ?>" aria-label="Ver microesferas de vidro"></a>
        </article>
        <article class="pcard reveal" style="--d:.1s">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/produtos/2025/06/cover-imas-de-neodimio-onde-comprar-0ca601d61b.png' ) ); ?>" alt="Ímãs de neodímio" loading="lazy">
          <span class="pcard__idx">05</span><span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>Ímãs de neodímio</h3>
          <div class="chips"><span class="chip">N35</span><span class="chip">Disco · bloco · furo</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/imas-de-neodimio' ) ); ?>" aria-label="Ver ímãs de neodímio"></a>
        </article>
        <article class="pcard reveal">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/produtos/2025/06/cover-bolas-para-moagem-bfae6258d3.png' ) ); ?>" alt="Bolas de aço forjado para moagem" loading="lazy">
          <span class="pcard__idx">06</span><span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>Bolas para moagem</h3>
          <div class="chips"><span class="chip">Aço forjado</span><span class="chip">Mineração · cimento</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/bolas-para-moagem' ) ); ?>" aria-label="Ver bolas para moagem"></a>
        </article>
        <article class="pcard pcard--wide reveal" style="--d:.05s">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/07/categoria-bike-e-moto-95f2260aac.png' ) ); ?>" alt="Componentes para bicicletas e motos" loading="lazy">
          <span class="pcard__idx">07</span><span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>Bike &amp; Moto</h3>
          <p>Rolamentos, movimentos central e de direção, câmaras de ar, kits de relação e colares.</p>
          <div class="chips"><span class="chip">STS PARTS</span><span class="chip">FANN</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/bike-e-moto' ) ); ?>" aria-label="Ver linha bike e moto"></a>
        </article>
        <article class="pcard reveal" style="--d:.1s">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/07/categoria-bbs-para-airgun-22b6ffa328.jpg' ) ); ?>" alt="BBs de aço para airgun" loading="lazy">
          <span class="pcard__idx">08</span><span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
          <h3>BBs para airgun</h3>
          <div class="chips"><span class="chip">4,5 mm</span><span class="chip">6 mm</span></div>
          <a class="pcard__cover" href="<?php echo esc_url( home_url( '/produtos/bbs-para-airgun' ) ); ?>" aria-label="Ver BBs para airgun"></a>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ ENGINEERING / SELECTOR ============ -->
  <section class="section section--dark" id="engenharia" aria-labelledby="eng-title">
    <div class="container">
      <div class="section-head section-head--split">
        <div>
          <span class="eyebrow">02 — Engenharia de aplicação</span>
          <h2 id="eng-title" style="margin-top:20px">Escolha a liga certa antes de pedir a cotação.</h2>
        </div>
        <p>Compare dureza, resistência à corrosão e custo das ligas que mantemos em estoque. Nossa equipe técnica valida a especificação com você.</p>
      </div>

      <div class="selector reveal" data-selector>
        <div class="selector__tabs" role="tablist" aria-label="Materiais">
          <button class="selector__tab" role="tab" aria-selected="true" tabindex="0" data-material="cromo"><span><strong>Aço Cromo</strong><span>AISI 52100</span></span></button>
          <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox304"><span><strong>Inox 304</strong><span>AUSTENÍTICO</span></span></button>
          <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox316"><span><strong>Inox 316</strong><span>C/ MOLIBDÊNIO</span></span></button>
          <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox420"><span><strong>Inox 420</strong><span>MARTENSÍTICO</span></span></button>
          <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox440"><span><strong>Inox 440C</strong><span>ALTA DUREZA</span></span></button>
          <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="carbono"><span><strong>Aço Carbono</strong><span>AISI 1010–1060</span></span></button>
        </div>

        <div class="selector__panel" role="tabpanel" aria-live="polite">
          <div>
            <div class="selector__title">
              <span class="mono" data-m="code">AISI 52100 · E52100</span>
              <h3 data-m="name">Aço Cromo</h3>
            </div>
            <p class="selector__desc" data-m="desc"></p>
            <div class="selector__apps" data-m="apps"></div>
          </div>
          <div class="meters">
            <div data-meter="hardness"><div class="meter__row"><span>Dureza</span><b></b></div><div class="meter__bar"><div class="meter__fill"></div></div></div>
            <div data-meter="corrosion"><div class="meter__row"><span>Resist. à corrosão</span><b></b></div><div class="meter__bar"><div class="meter__fill"></div></div></div>
            <div data-meter="cost"><div class="meter__row"><span>Custo-benefício</span><b></b></div><div class="meter__bar"><div class="meter__fill"></div></div></div>
            <div class="meter__row" style="margin-top:6px"><span>Magnético</span><b data-m="magnetic"></b></div>
          </div>
          <div class="selector__actions">
            <p class="selector__note">Valores de referência típicos. A especificação final é confirmada pela ficha técnica do lote.</p>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
              <a class="btn btn--ghost btn--sm" data-m="link" href="<?php echo esc_url( home_url( '/produtos/esferas-de-aco' ) ); ?>">Ver produto</a>
              <a class="btn btn--signal btn--sm" data-m="quote" href="#cotacao" data-prefill="Esferas de Aço Cromo">Cotar esta liga <svg><use href="#i-arrow"/></svg></a>
            </div>
          </div>
        </div>
      </div>

      <div class="grades reveal">
        <div class="grades__head">
          <h3>Graus de precisão</h3>
          <span class="mono" style="font-size:.75rem;color:var(--steel-400)">AFBMA · ESFERICIDADE POR PEÇA</span>
        </div>
        <div class="grades__scale">
          <div class="grade" style="--o:1"><b>G10</b><em>≤ 0,25 µm</em><span>Rolamentos de alta rotação</span></div>
          <div class="grade" style="--o:.85"><b>G60</b><em>≤ 1,5 µm</em><span>Rolamentos</span></div>
          <div class="grade" style="--o:.7"><b>G100</b><em>≤ 2,54 µm</em><span>Automotivo e industrial</span></div>
          <div class="grade" style="--o:.55"><b>G200</b><em>≤ 5 µm</em><span>Industrial não crítico</span></div>
          <div class="grade" style="--o:.4"><b>G500</b><em>≤ 12,7 µm</em><span>Bicicletas e rodízios</span></div>
          <div class="grade" style="--o:.25"><b>G1000</b><em>≤ 25,4 µm</em><span>Aplicações gerais e baixo custo</span></div>
        </div>
        <div class="grades__axis"><span>← Maior precisão</span><span>Maior economia →</span></div>
      </div>
    </div>
  </section>

  <!-- ============ SEGMENTS ============ -->
  <section class="section section--white" aria-labelledby="seg-title">
    <div class="container">
      <div class="section-head section-head--split">
        <div>
          <span class="eyebrow">03 — Segmentos</span>
          <h2 id="seg-title" style="margin-top:20px">Soluções por mercado, não só por catálogo.</h2>
        </div>
        <p>Atendemos indústrias, distribuidores e grandes varejistas com mix e condições pensadas para cada cadeia.</p>
      </div>
      <div class="segments">
        <a class="seg is-active" href="<?php echo esc_url( home_url( '/segmentos/industria' ) ); ?>">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/02/categoria-industria-e0992e95b0.webp' ) ); ?>" alt="" loading="lazy">
          <span class="seg__num">SEG / 01</span>
          <h3>Indústria</h3>
          <div class="seg__body"><p>Esferas de inox, cromo e carbono, bolas de moagem e graxas especiais para manutenção e produção.</p><span class="link-arrow">Explorar <svg><use href="#i-arrow"/></svg></span></div>
        </a>
        <a class="seg" href="<?php echo esc_url( home_url( '/segmentos/duas-rodas' ) ); ?>">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/02/categoria-duas-rodas-8224882e23.webp' ) ); ?>" alt="" loading="lazy">
          <span class="seg__num">SEG / 02</span>
          <h3>Duas Rodas</h3>
          <div class="seg__body"><p>Rolamentos, esferas, movimentos central e de direção, câmaras de ar e kits de relação para bikes e motos.</p><span class="link-arrow">Explorar <svg><use href="#i-arrow"/></svg></span></div>
        </a>
        <a class="seg" href="<?php echo esc_url( home_url( '/segmentos/agricola' ) ); ?>">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/02/categoria-agricola-3411e08524.webp' ) ); ?>" alt="" loading="lazy">
          <span class="seg__num">SEG / 03</span>
          <h3>Agrícola</h3>
          <div class="seg__body"><p>Rolamentos de aço cromo, correias em V e graxas à base de lítio para máquinas e implementos.</p><span class="link-arrow">Explorar <svg><use href="#i-arrow"/></svg></span></div>
        </a>
        <a class="seg" href="<?php echo esc_url( home_url( '/segmentos/autopecas' ) ); ?>">
          <img src="<?php echo esc_url( home_url( '/doutor/uploads/6/categorias/2025/02/categoria-autopecas-23fbed066f.webp' ) ); ?>" alt="" loading="lazy">
          <span class="seg__num">SEG / 04</span>
          <h3>Autopeças</h3>
          <div class="seg__body"><p>Esferas para homocinética e rolamentos, esferas de tungstênio e de poliacetal (POM) para sistemas automotivos.</p><span class="link-arrow">Explorar <svg><use href="#i-arrow"/></svg></span></div>
        </a>
      </div>
    </div>
  </section>

  <!-- ============ OPERATIONS ============ -->
  <section class="section" aria-labelledby="ops-title">
    <div class="container ops">
      <div class="ops__media reveal">
        <img src="<?php echo esc_url( home_url( '/imagens/quem-somos.webp' ) ); ?>" alt="Galpão de estoque da Emtecorp em Ribeirão Preto" loading="lazy">
        <div class="ops__float"><b>Centenas</b><span>de toneladas em estoque, prontas para envio imediato</span></div>
        <span class="ops__tag"><i></i>Centro de distribuição · Ribeirão Preto/SP</span>
      </div>
      <div>
        <span class="eyebrow">04 — Operação</span>
        <h2 id="ops-title" style="margin-top:20px;font-size:var(--fs-h2)">Sua produção não para por falta de componente.</h2>
        <ul class="ops__list">
          <li class="reveal"><span class="ops__icon"><svg><use href="#i-box"/></svg></span><div><h3>Estoque de verdade</h3><p>Galpão próprio com centenas de toneladas de produtos disponíveis — sem depender de importação para atender seu pedido.</p></div></li>
          <li class="reveal" style="--d:.05s"><span class="ops__icon"><svg><use href="#i-truck"/></svg></span><div><h3>Envio imediato no mesmo dia</h3><p>A maioria dos pedidos sai no dia do recebimento; o prazo máximo é de 1 dia útil, para todo o Brasil.</p></div></li>
          <li class="reveal" style="--d:.1s"><span class="ops__icon"><svg><use href="#i-shield"/></svg></span><div><h3>Fornecedores auditados</h3><p>Trabalhamos só com fábricas certificadas, auditadas continuamente — muitas com décadas de relação.</p></div></li>
          <li class="reveal" style="--d:.15s"><span class="ops__icon"><svg><use href="#i-sun"/></svg></span><div><h3>Operação sustentável</h3><p>Geração própria de energia solar: consumimos apenas a energia que produzimos.</p></div></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ============ PROCESS ============ -->
  <section class="section section--white" aria-labelledby="proc-title">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">05 — Como comprar</span>
        <h2 id="proc-title">Da especificação à entrega, sem atrito.</h2>
      </div>
      <ol class="process">
        <li class="step reveal"><span class="step__n">01</span><h3>Envie a especificação</h3><p>Material, diâmetro, grau de precisão e volume — pelo formulário ou WhatsApp.</p><span class="step__meta">Formulário · WhatsApp</span></li>
        <li class="step reveal" style="--d:.08s"><span class="step__n">02</span><h3>Validação técnica</h3><p>Conferimos a aplicação e sugerimos a alternativa de melhor custo-benefício.</p><span class="step__meta">Equipe comercial</span></li>
        <li class="step reveal" style="--d:.16s"><span class="step__n">03</span><h3>Proposta comercial</h3><p>Preço, prazo e condições de pagamento claros, para revenda ou consumo.</p><span class="step__meta">Retorno ágil</span></li>
        <li class="step reveal" style="--d:.24s"><span class="step__n">04</span><h3>Envio imediato</h3><p>Separação, embalagem e envio em até 1 dia útil após a confirmação.</p><span class="step__meta">Todo o Brasil</span></li>
      </ol>
    </div>
  </section>

  <!-- ============ BRANDS ============ -->
  <section class="section" aria-labelledby="brands-title">
    <div class="container">
      <div class="section-head section-head--split">
        <div>
          <span class="eyebrow">06 — Marcas próprias</span>
          <h2 id="brands-title" style="margin-top:20px">Qualidade com nome e sobrenome.</h2>
        </div>
        <p>Trabalhamos apenas com marcas próprias e garantia de qualidade — controle total da cadeia, do fornecedor à sua bancada.</p>
      </div>
      <div class="brands">
        <article class="brandcard reveal"><div class="brandcard__mark">EMT<small>ESFERAS DE AÇO</small></div><p>A abreviação de Emtecorp e a marca que dá nome às nossas esferas de aço — referência nacional no segmento.</p><div class="chips"><span class="chip chip--light">Cromo</span><span class="chip chip--light">Inox</span><span class="chip chip--light">Carbono</span></div></article>
        <article class="brandcard reveal" style="--d:.08s"><div class="brandcard__mark">FANN<small>ROLAMENTOS · MOTOPEÇAS</small></div><p>Sinônimo de qualidade no mercado de motopeças e rolamentos, com linha completa de mancais UCP, UCF e UCFL.</p><div class="chips"><span class="chip chip--light">Rolamentos</span><span class="chip chip--light">Mancais</span></div></article>
        <article class="brandcard reveal" style="--d:.16s"><div class="brandcard__mark">STS PARTS<small>BICICLETAS</small></div><p>Atende lojistas e distribuidores de bicicletas com alta qualidade e preços competitivos.</p><div class="chips"><span class="chip chip--light">Movimentos</span><span class="chip chip--light">Peças</span></div></article>
      </div>
    </div>
  </section>

  <!-- ============ REVIEWS ============ -->
  <section class="section section--white" aria-labelledby="rev-title">
    <div class="container reviews">
      <div>
        <span class="eyebrow">07 — Clientes</span>
        <h2 id="rev-title" style="margin:20px 0 28px;font-size:var(--fs-h2)">Quem compra, recomenda.</h2>
        <div class="reviews__score">
          <b>5,0</b>
          <span class="stars" aria-label="5 de 5 estrelas"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span>
          <p>Média de <strong>214 avaliações</strong> no Google.</p>
          <a class="link-arrow" href="https://www.google.com/search?q=emtecorp#lrd=0x94b9bfaf552eb855:0x450f93bb2cc39bec,1,,,," target="_blank" rel="noopener">Ver todas no Google <svg><use href="#i-arrow"/></svg></a>
        </div>
      </div>
      <div>
        <div class="reviews__track" tabindex="0" aria-label="Depoimentos de clientes">
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Produtos de qualidade e atendimento do Ricardo nota 1000. Entrega muito rápida. Excelente empresa.</blockquote><footer><span class="review__avatar">B</span><span><strong>Belizario Acessórios Têxteis</strong><span>GOOGLE · CLIENTE B2B</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Agradeço o atendimento via WhatsApp, foi rápido, eficiente e pude escolher com precisão as medidas de esferas que precisava.</blockquote><footer><span class="review__avatar">J</span><span><strong>José Roberto Maestro</strong><span>GOOGLE</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Ótimo atendimento, tiraram todas as minhas dúvidas antes da minha compra, super atenciosos, voltarei a fazer negócio!</blockquote><footer><span class="review__avatar">A</span><span><strong>Amanda Campbell</strong><span>GOOGLE</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Excelente atendimento, muito ágeis.</blockquote><footer><span class="review__avatar">Q</span><span><strong>Pós-Vendas Quadri</strong><span>GOOGLE · CLIENTE B2B</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Agradeço o atendimento via WhatsApp do Ricardo, ele foi muito prestativo, eficiente e atencioso. Recomendo muito.</blockquote><footer><span class="review__avatar">G</span><span><strong>Gizele Costa Ladica</strong><span>GOOGLE</span></span></footer></figure>
        </div>
        <div class="reviews__nav">
          <button type="button" data-reviews="-1" aria-label="Depoimento anterior"><svg><use href="#i-left"/></svg></button>
          <button type="button" data-reviews="1" aria-label="Próximo depoimento"><svg><use href="#i-right"/></svg></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ CATALOGS ============ -->
  <section class="section section--graphite" id="catalogos" aria-labelledby="cat-title">
    <div class="container">
      <div class="section-head section-head--split">
        <div>
          <span class="eyebrow">08 — Catálogos 2026</span>
          <h2 id="cat-title" style="margin-top:20px">Tudo o que seu time de compras precisa, em PDF.</h2>
        </div>
        <p>Tabelas de medidas, tolerâncias e aplicações para baixar e compartilhar com engenharia e suprimentos.</p>
      </div>
      <div class="catalogs">
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/catalogo-esferas-de-aco-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Esferas de aço</strong><span>2026 · CROMO · CARBONO · INOX</span></span><svg><use href="#i-download"/></svg></a>
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/portfolio-produtos-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Portfólio de produtos</strong><span>2026 · TODAS AS LINHAS</span></span><svg><use href="#i-download"/></svg></a>
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/catalogo-rolamentos-industriais-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Rolamentos industriais</strong><span>2026 · FANN</span></span><svg><use href="#i-download"/></svg></a>
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/catalogo-mancal-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Mancais de rolamento</strong><span>2026 · UCP · UCF · UCFL</span></span><svg><use href="#i-download"/></svg></a>
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/catalogo-imas-neodimio-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Ímãs de neodímio</strong><span>2026 · N35 · TABELA DE FORÇA</span></span><svg><use href="#i-download"/></svg></a>
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/catalogo-polimento-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Polimento</strong><span>2026 · INOX 304 · MÍDIAS</span></span><svg><use href="#i-download"/></svg></a>
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/catalogo-microesferas-de-vidro-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Microesferas de vidro</strong><span>2026 · JATEAMENTO · VIÁRIO</span></span><svg><use href="#i-download"/></svg></a>
        <a class="catalog reveal" href="<?php echo esc_url( home_url( '/pdf/2026/catalogo-bolas-moagem-emtecorp-2026.pdf' ) ); ?>" target="_blank" rel="noopener"><span class="catalog__icon">PDF</span><span><strong>Bolas para moagem</strong><span>2026 · AÇO FORJADO</span></span><svg><use href="#i-download"/></svg></a>
      </div>
      <a class="link-arrow" href="<?php echo esc_url( home_url( '/catalogos' ) ); ?>" style="margin-top:28px">Ver os 13 catálogos 2026 <svg><use href="#i-arrow"/></svg></a>
    </div>
  </section>

  <!-- ============ BLOG ============ -->
  <section class="section" aria-labelledby="blog-title">
    <div class="container">
      <div class="section-head section-head--split">
        <div>
          <span class="eyebrow">09 — Conteúdo técnico</span>
          <h2 id="blog-title" style="margin-top:20px">Conhecimento de quem vive esferas há 70 anos.</h2>
        </div>
        <a class="link-arrow" href="<?php echo esc_url( home_url( '/blog' ) ); ?>" style="justify-self:end">Ver todos os artigos <svg><use href="#i-arrow"/></svg></a>
      </div>
      <div class="posts">
        <a class="post reveal" href="<?php echo esc_url( home_url( '/blog/esfera-de-metal-tipos-aplicacoes-e-como-escolher-emtecorp' ) ); ?>">
          <div class="post__img"><img src="<?php echo esc_url( home_url( '/doutor/uploads/6/blog/2026/08/blog-esfera-de-metal-tipos-aplicacoes-e-como-escolher-emtecorp-c659b697be.png' ) ); ?>" alt="" loading="lazy"></div>
          <div><div class="post__meta"><b>Guia</b><span>05 ago 2026</span></div><h3 style="margin-top:10px">Esfera de metal: tipos, aplicações e como escolher</h3></div>
        </a>
        <a class="post reveal" style="--d:.08s" href="<?php echo esc_url( home_url( '/blog/tamboreador-para-polimento-como-escolher-a-maquina-e-os-meios-ideais-emtecorp' ) ); ?>">
          <div class="post__img"><img src="<?php echo esc_url( home_url( '/doutor/uploads/6/blog/2026/07/blog-tamboreador-para-polimento-como-escolher-a-maquina-e-os-meios-ideais-emtecorp-500ad52552.png' ) ); ?>" alt="" loading="lazy"></div>
          <div><div class="post__meta"><b>Processos</b><span>06 jul 2026</span></div><h3 style="margin-top:10px">Tamboreador para polimento: como escolher a máquina e os meios ideais</h3></div>
        </a>
        <a class="post reveal" style="--d:.16s" href="<?php echo esc_url( home_url( '/blog/como-escolher-fornecedor-de-esferas-de-aco-com-pronta-entrega-para-sua-revenda' ) ); ?>">
          <div class="post__img"><img src="<?php echo esc_url( home_url( '/doutor/uploads/6/blog/2026/06/blog-como-escolher-fornecedor-de-esferas-de-aco-com-pronta-entrega-para-sua-revenda-610f1a8a9b.png' ) ); ?>" alt="" loading="lazy"></div>
          <div><div class="post__meta"><b>Revenda</b><span>09 jun 2026</span></div><h3 style="margin-top:10px">Como escolher fornecedor de esferas de aço com pronta-entrega para sua revenda</h3></div>
        </a>
      </div>
    </div>
  </section>

  
<?php get_template_part( 'template-parts/quote' ); ?>
<?php get_footer(); ?>
