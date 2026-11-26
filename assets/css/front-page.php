<?php get_header(); ?>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__bg"><img src="<?php echo esc_url(wp_get_attachment_image_url(119, 'full') ?: get_template_directory_uri() . '/assets/images/esferas/esfera-cromo.png'); ?>" alt="" fetchpriority="high"></div>
  <div class="container">
    <div>
      <span class="eyebrow">Desde 1954 · Ribeirão Preto/SP</span>
      <h1 id="hero-title">Precisão em <em>esferas de aço</em> para quem não pode parar a produção.</h1>
      <p class="hero__lead">Esferas, rolamentos e componentes industriais com estoque de centenas de toneladas e envio imediato em até 1 dia útil — do protótipo ao volume de linha.</p>
      <div class="hero__actions">
        <a class="btn btn--signal" href="#cotacao">Solicitar cotação <svg><use href="#i-arrow"/></svg></a>
        <a class="btn btn--ghost" href="#engenharia">Encontrar a esfera ideal</a>
      </div>
      <dl class="hero__specs">
        <div><dt>Diâmetros</dt><dd>1–127 mm</dd></div>
        <div><dt>Precisão</dt><dd>G10 → G2000</dd></div>
        <div><dt>Ligas</dt><dd>6 aços</dd></div>
        <div><dt>Envio imediato</dt><dd>≤ 1 dia útil</dd></div>
      </dl>
    </div>

    <!-- ===== SPHERE EXPLORER CARD ===== -->
    <?php $sphx_base = get_template_directory_uri() . '/assets/images/esferas/'; ?>
    <aside class="sphx reveal" style="--d:.3s" aria-label="Explorador de esferas interativo" id="sphx">
      <div class="sphx__head">
        <span class="sphx__label">Buscador de Esfera Emtecorp</span>
        <span class="sphx__badge" id="sphx-badge">EM ESTOQUE</span>
      </div>
      <div class="sphx__types" role="tablist" aria-label="Tipo de esfera" id="sphx-tabs">
        <button class="sphx__type is-active" role="tab" aria-selected="true"  data-type="cromo"      title="Aço Cromo">Cromo</button>
        <button class="sphx__type" role="tab" aria-selected="false" data-type="inox304"   title="Inox 304">Inox 304</button>
        <button class="sphx__type" role="tab" aria-selected="false" data-type="inox316"   title="Inox 316">Inox 316</button>
        <button class="sphx__type" role="tab" aria-selected="false" data-type="inox440"   title="Inox 440C">Inox 440</button>
        <button class="sphx__type" role="tab" aria-selected="false" data-type="carbono"   title="Aço Carbono">Carbono</button>
        <button class="sphx__type" role="tab" aria-selected="false" data-type="forjado"   title="Aço Forjado">Forjado</button>
        <button class="sphx__type" role="tab" aria-selected="false" data-type="tungstenio" title="Tungstênio">Tungstênio</button>
        <button class="sphx__type" role="tab" aria-selected="false" data-type="plastico"  title="Plástico / POM">Plástico</button>
      </div>
      <div class="sphx__stage">
        <svg class="sphx__svg" viewBox="0 0 260 220" role="img" aria-label="Esfera técnica animada" id="sphx-svg">
          <defs>
            <radialGradient id="sphx-grad" cx="35%" cy="28%" r="72%">
              <stop offset="0"   id="sg0" stop-color="#ffffff"/>
              <stop offset=".22" id="sg1" stop-color="#d4d9d6"/>
              <stop offset=".58" id="sg2" stop-color="#6b756f"/>
              <stop offset="1"   id="sg3" stop-color="#1a211d"/>
            </radialGradient>
            <clipPath id="sphx-clip"><circle id="sphx-clip-circle" cx="130" cy="95" r="72"/></clipPath>
          </defs>
          <line class="sphx-axis" x1="130" y1="8"  x2="130" y2="178"/>
          <line class="sphx-axis" x1="18"  y1="95" x2="242" y2="95"/>
          <circle cx="130" cy="95" r="72" id="sphx-fill" fill="url(#sphx-grad)"/>
          <image id="sphx-img" href="" x="58" y="23" width="144" height="144" clip-path="url(#sphx-clip)" preserveAspectRatio="xMidYMid slice" style="display:none"/>
          <circle class="sphx-dim sphx-draw" cx="130" cy="95" r="72" id="sphx-ring"/>
          <line class="sphx-dim" x1="58"  y1="175" x2="58"  y2="202"/>
          <line class="sphx-dim" x1="202" y1="175" x2="202" y2="202"/>
          <line class="sphx-dim sphx-draw" x1="58" y1="193" x2="202" y2="193"/>
          <path class="sphx-dim" d="M66 189l-8 4 8 4M194 189l8 4-8 4"/>
          <rect x="84" y="184" width="92" height="16" fill="#0d1410" rx="2"/>
          <text class="sphx-dim-text" x="130" y="196" text-anchor="middle" id="sphx-diam-label">Ø 6,350 mm</text>
        </svg>
      </div>
      <div class="sphx__slider-wrap">
        <span class="sphx__slider-min">1 mm</span>
        <input class="sphx__slider" type="range" min="1" max="127" step="0.5" value="6.35" id="sphx-slider" aria-label="Diâmetro da esfera em milímetros">
        <span class="sphx__slider-max">127 mm</span>
      </div>
      <p class="sphx__diam-hint" id="sphx-hint">Arraste para escolher o diâmetro</p>
      <dl class="sphx__specs" id="sphx-specs">
        <dt>Material</dt>  <dd id="sp-mat">AISI 52100</dd>
        <dt>Grau</dt>      <dd id="sp-grau">G10 → G1000</dd>
        <dt>Dureza</dt>    <dd id="sp-dur">57–66 HRC</dd>
        <dt>Diâmetro</dt>  <dd id="sp-diam">6,35 mm · 1/4"</dd>
      </dl>
      <div class="sphx__apps" id="sphx-apps">
        <span class="sphx__apps-label">Aplicações:</span>
        <div class="sphx__chips" id="sphx-chips"></div>
      </div>
      <div class="sphx__search-wrap">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.5"/><line x1="10.5" y1="10.5" x2="15" y2="15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        <input class="sphx__search" type="search" placeholder="Buscar esfera ou aplicação…" id="sphx-search" aria-label="Buscar esfera ou aplicação">
      </div>
      <ul class="sphx__results" id="sphx-results" aria-live="polite"></ul>
      <div class="sphx__foot"><span class="statusbar__dot" aria-hidden="true"></span>Estoque pronto para envio imediato hoje</div>
    </aside>

    <style>
    :root{--sphx-accent:#3ecf6e}
    .sphx{position:relative;border-radius:var(--radius-lg);padding:22px 24px 18px;background:linear-gradient(180deg,rgba(22,30,26,.92),rgba(10,14,12,.96));backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.08);font-family:var(--f-mono);font-size:var(--fs-xs);color:var(--steel-400);display:flex;flex-direction:column;gap:12px}
    .sphx__head{display:flex;align-items:center;justify-content:space-between}
    .sphx__label{font-size:.65rem;letter-spacing:.14em;text-transform:uppercase;color:var(--steel-500)}
    .sphx__badge{font-size:.62rem;letter-spacing:.1em;text-transform:uppercase;background:rgba(62,207,110,.12);color:var(--sphx-accent);border:1px solid rgba(62,207,110,.25);border-radius:4px;padding:2px 7px}
    .sphx__types{display:flex;flex-wrap:wrap;gap:6px}
    .sphx__type{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:20px;padding:4px 11px;font:inherit;font-size:.68rem;color:var(--steel-400);cursor:pointer;transition:background .15s,color .15s,border-color .15s}
    .sphx__type.is-active,.sphx__type:hover{background:rgba(62,207,110,.15);color:var(--sphx-accent);border-color:rgba(62,207,110,.35)}
    .sphx__stage{display:flex;justify-content:center}
    .sphx__svg{width:100%;max-width:260px;height:auto;overflow:visible}
    .sphx-axis{stroke:rgba(255,255,255,.12);stroke-width:1;stroke-dasharray:4 4}
    .sphx-dim{stroke:rgba(255,255,255,.25);stroke-width:1;fill:none}
    .sphx-draw{stroke:rgba(255,255,255,.18);stroke-dasharray:5 3;animation:sphxDraw 1.4s ease forwards}
    @keyframes sphxDraw{from{stroke-dashoffset:500}to{stroke-dashoffset:0}}
    .sphx-dim-text{fill:rgba(255,255,255,.5);font-family:var(--f-mono);font-size:9px}
    .sphx__slider-wrap{display:flex;align-items:center;gap:10px}
    .sphx__slider-min,.sphx__slider-max{font-size:.62rem;color:var(--steel-600);white-space:nowrap}
    .sphx__slider{flex:1;-webkit-appearance:none;height:4px;border-radius:2px;background:linear-gradient(to right,var(--sphx-accent) var(--pct,5%),rgba(255,255,255,.12) var(--pct,5%));outline:none;cursor:pointer}
    .sphx__slider::-webkit-slider-thumb{-webkit-appearance:none;width:14px;height:14px;border-radius:50%;background:var(--sphx-accent);border:2px solid #0b0f0d;cursor:pointer}
    .sphx__diam-hint{font-size:.65rem;color:var(--steel-600);margin:0}
    .sphx__specs{display:grid;grid-template-columns:auto 1fr;gap:3px 16px;margin:0}
    .sphx__specs dt{color:var(--steel-600)}
    .sphx__specs dd{color:var(--steel-200);margin:0}
    .sphx__apps{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
    .sphx__apps-label{font-size:.62rem;text-transform:uppercase;letter-spacing:.1em;color:var(--steel-600)}
    .sphx__chips{display:flex;flex-wrap:wrap;gap:4px}
    .sphx__chip{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:2px 9px;font-size:.65rem;color:var(--steel-300);animation:fadeIn .3s ease both}
    @keyframes fadeIn{from{opacity:0;transform:scale(.9)}to{opacity:1;transform:scale(1)}}
    .sphx__search-wrap{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:6px;padding:6px 10px}
    .sphx__search{background:none;border:none;outline:none;font:inherit;font-size:.75rem;color:var(--white);flex:1;min-width:0}
    .sphx__search::placeholder{color:var(--steel-600)}
    .sphx__results{list-style:none;padding:0;margin:0;display:none}
    .sphx__results.has-results{display:flex;flex-direction:column;gap:4px}
    .sphx__result{padding:6px 10px;border-radius:6px;background:rgba(255,255,255,.05);cursor:pointer;font-size:.72rem;color:var(--steel-300);transition:background .15s}
    .sphx__result:hover,.sphx__result:focus{background:rgba(62,207,110,.12);color:var(--sphx-accent)}
    .sphx__result strong{color:var(--white)}
    .sphx__foot{font-size:.62rem;color:var(--steel-600);display:flex;align-items:center;gap:6px;border-top:1px solid rgba(255,255,255,.06);padding-top:10px}
    @media(min-width:1040px){.hero .container{display:grid;grid-template-columns:1fr 480px;gap:48px;align-items:start}}
    </style>

    <script>
    (function(){
      var base = '<?php echo esc_js(get_template_directory_uri()); ?>/assets/images/esferas/';
      var TYPES = {
        cromo:{label:'Aço Cromo',norm:'AISI 52100',grau:'G10 → G1000',dureza:'57–66 HRC',img:'esfera-cromo.png',grad:['#ffffff','#cfd5d1','#6b756f','#1a211d'],apps:['Rolamentos','Válvulas','Bombas','Óleo & gás','Aeroespacial','Automotivo'],url:'<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-cromo/')); ?>'},
        inox304:{label:'Inox 304',norm:'AISI 304',grau:'G25 → G500',dureza:'25–35 HRC',img:'esfera-cromo.png',grad:['#ffffff','#dce8ef','#6ea0b8','#152030'],apps:['Polimento','Tamboreador','Alimentício','Farmacêutico','Decoração'],url:'<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-inox/')); ?>'},
        inox316:{label:'Inox 316',norm:'AISI 316',grau:'G25 → G500',dureza:'24–32 HRC',img:'esfera-cromo.png',grad:['#ffffff','#d2e0f0','#4a7aaa','#0e1a2a'],apps:['Marítimo','Químico','Marinha','Offshore','Alimentos ácidos'],url:'<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-inox/')); ?>'},
        inox440:{label:'Inox 440C',norm:'AISI 440C',grau:'G10 → G500',dureza:'58–65 HRC',img:'esfera-cromo.png',grad:['#ffffff','#d8e0ea','#6a7f95','#101820'],apps:['Rolamentos inox','Alta dureza','Precisão','Instrumentação','Resistência ao desgaste'],url:'<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-inox/')); ?>'},
        carbono:{label:'Aço Carbono',norm:'AISI 1010–1060',grau:'G100 → G1000',dureza:'50–60 HRC',img:'esfera-cromo.png',grad:['#e8d9b0','#b8a070','#6b5030','#1a1008'],apps:['Moagem','Britagem','Polimento grosso','Tintas','Cimento'],url:'<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-carbono/')); ?>'},
        forjado:{label:'Aço Forjado',norm:'C 0,72–0,85% · Mn 0,7–1,2% · Cr 0,42–0,85%',grau:'Ø 15 → 150 mm',dureza:'Forjado a quente',img:'esfera-forjada.png',grad:['#e8c9a0','#b88060','#6b4028','#1a0a04'],apps:['Moagem','Britagem','Mineração','Cimento','Corpos moedores'],url:'<?php echo esc_js(home_url('/produtos/bolas-para-moagem/')); ?>'},
        tungstenio:{label:'Tungstênio',norm:'WC / W',grau:'G25 → G200',dureza:'90+ HRA',img:'esfera-cromo.png',grad:['#e0d8f8','#9888d8','#4a3878','#0e0820'],apps:['Contrapeso','Flow meter','Válvulas HP','Laboratório','Blindagem'],url:'<?php echo esc_js(home_url('/produtos/esferas-de-aco/esferas-tungstenio/')); ?>'},
        plastico:{label:'Plástico POM',norm:'POM (Poliacetal)',grau:'Sob demanda',dureza:'Shore D 80–88',img:'esfera-plastico.png',grad:['#eafaf0','#a8e8c0','#3ea870','#082818'],apps:['Sem lubrificação','Alimentício','Farmacêutico','Electrónica','Válvulas leves'],url:'<?php echo esc_js(home_url('/produtos/poliacetal-pom/')); ?>'}
      };
      var fracs={0.397:'1/64"',0.794:'1/32"',1.588:'1/16"',3.175:'1/8"',4.763:'3/16"',6.35:'1/4"',7.938:'5/16"',9.525:'3/8"',12.7:'1/2"',15.875:'5/8"',19.05:'3/4"',25.4:'1"',31.75:'1-1/4"',38.1:'1-1/2"',50.8:'2"',63.5:'2-1/2"',76.2:'3"',101.6:'4"',127:'5"'};
      function nearFrac(mm){var best=null,bd=999;Object.keys(fracs).forEach(function(k){var d=Math.abs(k-mm);if(d<bd){bd=d;best=k;}});return bd<1.6?fracs[best]:null;}
      var INDEX=[];
      Object.entries(TYPES).forEach(function(e){var k=e[0],t=e[1];INDEX.push({type:k,label:t.label,norm:t.norm,text:t.label+' '+t.norm,url:t.url});t.apps.forEach(function(a){INDEX.push({type:k,label:t.label,app:a,text:a+' '+t.label,url:t.url});});});
      var card=document.getElementById('sphx'),tabs=document.querySelectorAll('.sphx__type'),slider=document.getElementById('sphx-slider'),svgEl=document.getElementById('sphx-svg'),fill=document.getElementById('sphx-fill'),ring=document.getElementById('sphx-ring'),imgEl=document.getElementById('sphx-img'),dimLbl=document.getElementById('sphx-diam-label'),hint=document.getElementById('sphx-hint'),spMat=document.getElementById('sp-mat'),spGrau=document.getElementById('sp-grau'),spDur=document.getElementById('sp-dur'),spDiam=document.getElementById('sp-diam'),chips=document.getElementById('sphx-chips'),search=document.getElementById('sphx-search'),resList=document.getElementById('sphx-results'),sg=[0,1,2,3].map(function(i){return document.getElementById('sg'+i);});
      var current='cromo',diam=6.35;
      function mmToR(mm){return 18+(mm-1)/126*62;}
      function updateGrad(type){var g=TYPES[type].grad;sg[0].setAttribute('stop-color',g[0]);sg[1].setAttribute('stop-color',g[1]);sg[2].setAttribute('stop-color',g[2]);sg[3].setAttribute('stop-color',g[3]);}
      function updateSphere(){var r=mmToR(diam),cx=130,cy=95;fill.setAttribute('r',r);ring.setAttribute('r',r);fill.setAttribute('cx',cx);fill.setAttribute('cy',cy);ring.setAttribute('cx',cx);ring.setAttribute('cy',cy);var clipC=document.getElementById('sphx-clip-circle');if(clipC){clipC.setAttribute('cx',cx);clipC.setAttribute('cy',cy);clipC.setAttribute('r',r);}imgEl.setAttribute('x',cx-r);imgEl.setAttribute('y',cy-r);imgEl.setAttribute('width',r*2);imgEl.setAttribute('height',r*2);var mmStr=diam%1===0?diam.toFixed(0):diam.toFixed(3).replace('.',',');var frac=nearFrac(diam);dimLbl.textContent='Ø '+mmStr.replace('.',',')+'mm';spDiam.textContent=mmStr.replace('.',',')+' mm'+(frac?' · '+frac:'');hint.textContent=diam<10?'Muito usado em rolamentos e válvulas':diam<30?'Faixa industrial — estoque pronto':diam<70?'Peças grandes — consultar prazo':'Sob encomenda — fale com técnico';var pct=((diam-1)/126*100).toFixed(1)+'%';slider.style.setProperty('--pct',pct);}
      function applyType(type){current=type;var t=TYPES[type];card.setAttribute('data-type',type);tabs.forEach(function(b){var a=b.dataset.type===type;b.classList.toggle('is-active',a);b.setAttribute('aria-selected',a);});updateGrad(type);spMat.textContent=t.norm;spGrau.textContent=t.grau;spDur.textContent=t.dureza;chips.innerHTML='';t.apps.forEach(function(a,i){var s=document.createElement('span');s.className='sphx__chip';s.textContent=a;s.style.animationDelay=(i*0.04)+'s';chips.appendChild(s);});if(t.img){imgEl.setAttribute('href',base+t.img);imgEl.style.display='';}else{imgEl.style.display='none';}updateSphere();}
      tabs.forEach(function(b){b.addEventListener('click',function(){applyType(b.dataset.type);});});
      slider.addEventListener('input',function(){diam=parseFloat(slider.value);updateSphere();});
      search.addEventListener('input',function(){var q=search.value.trim().toLowerCase();if(!q){resList.innerHTML='';resList.classList.remove('has-results');return;}var hits=INDEX.filter(function(i){return i.text.toLowerCase().includes(q);}).slice(0,6);resList.innerHTML=hits.map(function(h){return '<li class="sphx__result" tabindex="0" data-type="'+h.type+'" data-url="'+h.url+'"><strong>'+h.label+'</strong>'+(h.app?' · '+h.app:' · '+h.norm)+'</li>';}).join('');resList.classList.toggle('has-results',hits.length>0);});
      resList.addEventListener('click',function(e){var li=e.target.closest('.sphx__result');if(!li)return;applyType(li.dataset.type);search.value='';resList.innerHTML='';resList.classList.remove('has-results');});
      resList.addEventListener('keydown',function(e){if(e.key==='Enter'){var li=e.target.closest('.sphx__result');if(li)li.click();}});
      applyType('cromo');
    })();
    </script>
  </div>
</section>

<!-- ============ PRODUTOS / BENTO ============ -->
<section class="section section--signal" id="produtos" aria-labelledby="prod-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow">01 — Linhas de produto</span>
        <h2 id="prod-title" style="margin-top:20px">Um portfólio completo para manter sua linha girando.</h2>
      </div>
      <p>Esferas técnicas, rolamentos e insumos industriais com marcas próprias, fornecedores auditados e estoque pronto para envio imediato.</p>
    </div>
    <div class="bento">
      <?php
      $bento = [
        ['img'=>119,'xl'=>true, 'idx'=>'01 / CARRO-CHEFE','h3'=>'Esferas de aço de alta precisão','p'=>'Cromo, inox, carbono, tungstênio, alumínio e plástico. Centenas de medidas em estoque, em milímetros e polegadas.','chips'=>['1–127 mm','G10 → G2000','AISI 52100','304 · 316 · 420 · 440C'],'href'=>'/produtos/esferas-de-aco/','label'=>'Ver esferas de aço','d'=>null],
        ['img'=>120,'xl'=>false,'idx'=>'02','h3'=>'Rolamentos','p'=>null,'chips'=>['Linha FANN','Rígidos de esferas'],'href'=>'/produtos/rolamentos/','label'=>'Ver rolamentos','d'=>'.05s'],
        ['img'=>121,'xl'=>false,'idx'=>'03','h3'=>'Mancais de rolamento','p'=>null,'chips'=>['UCP','UCF','UCFL'],'href'=>'/produtos/mancal-de-rolamento/','label'=>'Ver mancais','d'=>'.1s'],
        ['img'=>123,'xl'=>false,'idx'=>'04','h3'=>'Microesferas de vidro','p'=>null,'chips'=>['Jateamento','Demarcação viária'],'href'=>'/produtos/microesferas-de-vidro/','label'=>'Ver microesferas de vidro','d'=>'.05s'],
        ['img'=>122,'xl'=>false,'idx'=>'05','h3'=>'Ímãs de neodímio','p'=>null,'chips'=>['N35','Disco · bloco · furo'],'href'=>'/produtos/imas-de-neodimio/','label'=>'Ver ímãs de neodímio','d'=>'.1s'],
        ['img'=>127,'xl'=>false,'idx'=>'06','h3'=>'Bolas para moagem','p'=>null,'chips'=>['Aço forjado','Mineração · cimento'],'href'=>'/produtos/bolas-para-moagem/','label'=>'Ver bolas para moagem','d'=>null],
        ['img'=>131,'xl'=>false,'idx'=>'07','h3'=>'Bike &amp; Moto','p'=>null,'chips'=>['STS PARTS','FANN'],'href'=>'/produtos/bike-e-moto/','label'=>'Ver linha bike e moto','d'=>'.05s'],
        ['img'=>128,'xl'=>false,'idx'=>'08','h3'=>'BBs para airgun','p'=>null,'chips'=>['4,5 mm','6 mm'],'href'=>'/produtos/bbs-para-airgun/','label'=>'Ver BBs para airgun','d'=>'.1s'],
        ['img'=>129,'xl'=>false,'idx'=>'09','h3'=>'Esferas de decoração','p'=>null,'chips'=>['Inox · metal','Maciça · oca'],'href'=>'/produtos/bolas-de-decoracao/','label'=>'Ver esferas de decoração','d'=>'.05s'],
      ];
      foreach ($bento as $b) :
        $cls = 'pcard reveal' . ($b['xl'] ? ' pcard--xl' : '');
        $img_url = $b['img'] ? wp_get_attachment_image_url($b['img'], 'large') : '';
      ?>
      <article class="<?php echo $cls; ?>"<?php if ($b['d']) echo ' style="--d:'.$b['d'].'"'; ?>>
        <?php if ($img_url) : ?><img src="<?php echo esc_url($img_url); ?>" alt="" loading="lazy"><?php endif; ?>
        <span class="pcard__idx"><?php echo $b['idx']; ?></span>
        <span class="pcard__go" aria-hidden="true"><svg><use href="#i-arrow-ur"/></svg></span>
        <h3><?php echo esc_html($b['h3']); ?></h3>
        <?php if (!empty($b['p'])) : ?><p><?php echo esc_html($b['p']); ?></p><?php endif; ?>
        <?php if (!empty($b['chips'])) : ?><div class="chips"><?php foreach ($b['chips'] as $chip) echo '<span class="chip">'.esc_html($chip).'</span>'; ?></div><?php endif; ?>
        <a class="pcard__cover" href="<?php echo esc_url(home_url($b['href'])); ?>" aria-label="<?php echo esc_attr($b['label']); ?>"></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ ENGENHARIA ============ -->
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
        <button class="selector__tab" role="tab" aria-selected="true"  tabindex="0"  data-material="cromo">  <span><strong>Aço Cromo</strong>  <span>AISI 52100</span></span></button>
        <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox304"><span><strong>Inox 304</strong>    <span>AUSTENÍTICO</span></span></button>
        <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox316"><span><strong>Inox 316</strong>    <span>C/ MOLIBDÊNIO</span></span></button>
        <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox420"><span><strong>Inox 420</strong>    <span>MARTENSÍTICO</span></span></button>
        <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="inox440"><span><strong>Inox 440C</strong>   <span>ALTA DUREZA</span></span></button>
        <button class="selector__tab" role="tab" aria-selected="false" tabindex="-1" data-material="carbono"><span><strong>Aço Carbono</strong> <span>AISI 1010–1060</span></span></button>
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
            <a class="btn btn--ghost btn--sm" data-m="link" href="<?php echo esc_url(home_url('/produtos/esferas-de-aco/')); ?>">Ver produto</a>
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

    <div class="reveal" style="margin-top:48px;padding-top:40px;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap">
      <div>
        <p style="font-family:var(--f-mono);font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--signal);margin:0 0 8px">Dúvidas de especificação?</p>
        <p style="color:var(--steel-300);font-size:var(--fs-sm);margin:0;max-width:48ch">Nossa equipe técnica valida a liga, o grau e a aplicação antes da cotação — sem custo.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn--ghost btn--sm" href="<?php echo esc_url(home_url('/engenharia/')); ?>">Ver guia técnico <svg><use href="#i-arrow"/></svg></a>
        <a class="btn btn--signal btn--sm" href="#cotacao">Falar com um especialista <svg><use href="#i-arrow"/></svg></a>
      </div>
    </div>

    <script>
    (function(){
      var MATERIALS={
        cromo:{name:"Aço Cromo",code:"AISI 52100 · E52100",desc:"A esfera mais utilizada do mercado: alta dureza, ótima resistência a cargas e choques mecânicos e excelente precisão dimensional. Disponível de 1 mm a 127 mm, do G10 ao G1000.",hardness:[95,"57–66 HRC"],corrosion:[20,"Baixa"],cost:[80,"Alto"],magnetic:"Sim",apps:["Rolamentos","Junta homocinética","Automotivo","Agrícola","Guias lineares"],link:"<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-cromo/')); ?>"},
        inox304:{name:"Inox 304",code:"AISI 304 · austenítico",desc:"Ótima resistência à corrosão em ambientes úmidos e alimentícios. Não temperável, com acabamento brilhante — referência para polimento, decoração e contato com alimentos.",hardness:[40,"Não temperável"],corrosion:[80,"Alta"],cost:[65,"Médio"],magnetic:"Baixo",apps:["Alimentício","Polimento / tamboreamento","Válvulas","Decoração","Cosméticos"],link:"<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-inox/')); ?>"},
        inox316:{name:"Inox 316",code:"AISI 316 · com molibdênio",desc:"O inox para ambientes mais agressivos: o molibdênio eleva a resistência a cloretos, ácidos e atmosfera salina. Indicado para química, farmacêutica e aplicações marítimas.",hardness:[40,"Não temperável"],corrosion:[96,"Muito alta"],cost:[50,"Médio"],magnetic:"Não",apps:["Química","Farmacêutica","Naval","Alimentício","Dosadores"],link:"<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-inox/')); ?>"},
        inox420:{name:"Inox 420",code:"AISI 420 · martensítico",desc:"Equilíbrio entre dureza e resistência à corrosão: temperável e magnético, muito usado em válvulas, bombas e componentes sujeitos a desgaste moderado.",hardness:[72,"Temperável"],corrosion:[55,"Moderada"],cost:[65,"Médio"],magnetic:"Sim",apps:["Válvulas","Bombas","Pulverizadores","Instrumentos"],link:"<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-inox/')); ?>"},
        inox440:{name:"Inox 440C",code:"AISI 440C · alta dureza",desc:"Dureza próxima ao aço cromo com a proteção do inox. A escolha para rolamentos de alto desempenho, válvulas de precisão, instrumentação e equipamentos médicos.",hardness:[90,"58–65 HRC"],corrosion:[65,"Boa"],cost:[45,"Premium"],magnetic:"Sim",apps:["Rolamentos especiais","Válvulas de precisão","Instrumentação","Médico-hospitalar"],link:"<?php echo esc_js(home_url('/blog/esferas-de-inox-440c-alta-dureza-precisao-e-resistencia-a-corrosao-para-aplicacoes-exigentes/')); ?>"},
        carbono:{name:"Aço Carbono",code:"AISI 1010 – 1060",desc:"A solução de melhor custo-benefício para aplicações de choque mecânico moderado. Fornecida com ou sem têmpera, conforme a exigência de dureza superficial.",hardness:[80,"59–64 HRC"],corrosion:[15,"Baixa"],cost:[96,"Excelente"],magnetic:"Sim",apps:["Rodízios","Corrediças","Móveis","Solda","Brinquedos"],link:"<?php echo esc_js(home_url('/produtos/esferas-de-aco/aco-carbono/')); ?>"}
      };
      function $(s,p){return (p||document).querySelector(s);}
      function $$(s,p){return Array.from((p||document).querySelectorAll(s));}
      var sel=$('[data-selector]');
      if(sel){
        var tabs=$$('.selector__tab',sel),panel=$('.selector__panel',sel);
        var render=function(key){
          var m=MATERIALS[key];if(!m)return;
          $('[data-m=name]',panel).textContent=m.name;
          $('[data-m=code]',panel).textContent=m.code;
          $('[data-m=desc]',panel).textContent=m.desc;
          $('[data-m=magnetic]',panel).textContent=m.magnetic;
          [['hardness',m.hardness],['corrosion',m.corrosion],['cost',m.cost]].forEach(function(pair){
            var row=$('[data-meter='+pair[0]+']',panel);
            $('b',row).textContent=pair[1][1];
            $('.meter__fill',row).style.setProperty('--v',pair[1][0]+'%');
          });
          $('[data-m=apps]',panel).innerHTML=m.apps.map(function(a){return '<span class="chip chip--signal">'+a+'</span>';}).join('');
          $('[data-m=link]',panel).setAttribute('href',m.link);
          $('[data-m=quote]',panel).setAttribute('data-prefill','Esferas de '+m.name+' ('+m.code+')');
        };
        tabs.forEach(function(tab,i){
          tab.addEventListener('click',function(){
            tabs.forEach(function(t){t.setAttribute('aria-selected','false');t.tabIndex=-1;});
            tab.setAttribute('aria-selected','true');tab.tabIndex=0;
            render(tab.getAttribute('data-material'));
          });
          tab.addEventListener('keydown',function(e){
            var dir=(e.key==='ArrowDown'||e.key==='ArrowRight')?1:(e.key==='ArrowUp'||e.key==='ArrowLeft')?-1:0;
            if(!dir)return;e.preventDefault();
            var next=tabs[(i+dir+tabs.length)%tabs.length];next.focus();next.click();
          });
        });
        render('cromo');
      }
      Array.from(document.querySelectorAll('[data-prefill]')).forEach(function(el){
        el.addEventListener('click',function(){
          var msg=document.getElementById('q-msg'),prod=document.getElementById('q-prod');
          var val=el.getAttribute('data-prefill');
          if(msg)msg.value='Tenho interesse em: '+val+'\nMedida(s): \nGrau de precisão: ';
          if(prod){var opt=Array.from(prod.options).filter(function(o){return val.toLowerCase().indexOf(o.value.toLowerCase())>-1&&o.value;})[0];if(opt)prod.value=opt.value;else prod.value='Esferas de aço';}
        });
      });
    })();
    </script>
  </div>
</section>

<!-- ============ CLIENTES / REVIEWS ============ -->
<section class="section section--white" id="clientes" aria-labelledby="rev-title">
  <div class="container reviews">
    <div>
      <span class="eyebrow">06 — Clientes</span>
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
        <?php
        $reviews_acf = function_exists('get_field') ? get_field('home_depoimentos', 'option') : null;
        if ($reviews_acf) :
          foreach ($reviews_acf as $r) : ?>
          <figure class="review">
            <span class="stars"><?php for($i=0;$i<5;$i++) echo '<svg><use href="#i-star"/></svg>'; ?></span>
            <blockquote><?php echo esc_html($r['texto']); ?></blockquote>
            <footer><span class="review__avatar"><?php echo esc_html(mb_substr($r['nome'],0,1)); ?></span><span><strong><?php echo esc_html($r['nome']); ?></strong><span><?php echo esc_html($r['origem']); ?></span></span></footer>
          </figure>
          <?php endforeach;
        else : ?>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Produtos de qualidade e atendimento do Ricardo nota 1000. Entrega muito rápida. Excelente empresa.</blockquote><footer><span class="review__avatar">B</span><span><strong>Belizario Acessórios Têxteis</strong><span>GOOGLE · CLIENTE B2B</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Agradeço o atendimento via WhatsApp, foi rápido, eficiente e pude escolher com precisão as medidas de esferas que precisava.</blockquote><footer><span class="review__avatar">J</span><span><strong>José Roberto Maestro</strong><span>GOOGLE</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Ótimo atendimento, tiraram todas as minhas dúvidas antes da minha compra, super atenciosos, voltarei a fazer negócio!</blockquote><footer><span class="review__avatar">A</span><span><strong>Amanda Campbell</strong><span>GOOGLE</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Excelente atendimento, muito ágeis.</blockquote><footer><span class="review__avatar">Q</span><span><strong>Pós-Vendas Quadri</strong><span>GOOGLE · CLIENTE B2B</span></span></footer></figure>
          <figure class="review"><span class="stars"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></span><blockquote>Agradeço o atendimento via WhatsApp do Ricardo, ele foi muito prestativo, eficiente e atencioso. Recomendo muito.</blockquote><footer><span class="review__avatar">G</span><span><strong>Gizele Costa Ladica</strong><span>GOOGLE</span></span></footer></figure>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<script>
(function(){
  var track = document.querySelector('.reviews__track');
  if (!track) return;
  var cards = Array.prototype.slice.call(track.querySelectorAll('.review'));
  if (cards.length < 2) return;
  var idx = 0, timer;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function scrollTo(i) {
    idx = (i + cards.length) % cards.length;
    track.scrollTo({ left: cards[idx].offsetLeft - track.offsetLeft, behavior: reduce ? 'auto' : 'smooth' });
  }
  function start() { timer = setInterval(function(){ scrollTo(idx + 1); }, 3500); }
  function stop()  { clearInterval(timer); }
  start();
  track.addEventListener('mouseenter', function(){ stop(); });
  track.addEventListener('mouseleave', function(){ start(); });
  track.addEventListener('focusin',    function(){ stop(); });
  track.addEventListener('focusout',   function(){ start(); });
})();
</script>

<!-- ============ NEWSLETTER ============ -->
<section class="section section--graphite newsletter-section" id="newsletter" aria-labelledby="nl-title">
  <div class="container">
    <div class="newsletter-wrap">
      <div class="newsletter-text">
        <span class="eyebrow">Newsletter</span>
        <h2 id="nl-title">Receba novidades e lançamentos em primeira mão.</h2>
        <p>Atualizações técnicas, novos produtos e ofertas exclusivas direto no seu WhatsApp ou e-mail.</p>
      </div>
      <form class="newsletter-form" id="form-newsletter" novalidate>
        <div class="newsletter-fields">
          <div class="newsletter-field"><label for="nl-email">E-mail</label><input id="nl-email" type="email" name="email" placeholder="seu@email.com.br" required></div>
          <div class="newsletter-field"><label for="nl-phone">WhatsApp / Telefone</label><input id="nl-phone" type="tel" name="telefone" placeholder="(00) 00000-0000"></div>
        </div>
        <button class="btn btn--signal" type="submit">Quero receber <svg width="16" height="16"><use href="#i-arrow"/></svg></button>
        <span class="form-newsletter__msg" aria-live="polite"></span>
      </form>
    </div>
  </div>
</section>

<!-- ============ CATÁLOGOS ============ -->
<section class="section section--brand" id="catalogos" aria-labelledby="cat-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow">07 — Catálogos 2026</span>
        <h2 id="cat-title" style="margin-top:20px">Tudo o que seu time de compras precisa, em PDF.</h2>
      </div>
      <p>Tabelas de medidas, tolerâncias e aplicações para baixar e compartilhar com engenharia e suprimentos.</p>
    </div>
    <div class="cat-grid">
      <?php
      $cats_cpt = get_posts(['post_type'=>'catalogo','posts_per_page'=>10,'orderby'=>'menu_order','order'=>'ASC']);
      foreach ($cats_cpt as $c) :
        $pdf   = function_exists('get_field') ? get_field('pdf_file', $c->ID) : null;
        $cover = get_the_post_thumbnail_url($c->ID, 'catalog-cover');
        $sub   = function_exists('get_field') ? get_field('subtitulo', $c->ID) : '';
        $href  = $pdf ? (is_array($pdf) ? $pdf['url'] : $pdf) : '#';
      ?>
      <a class="cat-card reveal" href="<?php echo esc_url($href); ?>" target="_blank" rel="noopener">
        <?php if ($cover) : ?><div class="cat-card__cover"><img src="<?php echo esc_url($cover); ?>" alt="Capa <?php echo esc_attr($c->post_title); ?>" loading="lazy"></div><?php endif; ?>
        <div class="cat-card__info">
          <strong><?php echo esc_html($c->post_title); ?></strong>
          <?php if ($sub) : ?><small><?php echo esc_html($sub); ?></small><?php endif; ?>
        </div>
        <span class="cat-card__btn"><svg><use href="#i-download"/></svg> Baixar PDF</span>
      </a>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
    <?php $total_cats = wp_count_posts('catalogo')->publish; ?>
    <a class="link-arrow" href="<?php echo esc_url(home_url('/catalogos/')); ?>" style="margin-top:28px">Ver os <?php echo esc_html($total_cats); ?> catálogos 2026 <svg><use href="#i-arrow"/></svg></a>
  </div>
</section>

<!-- ============ BLOG ============ -->
<section class="section" id="blog" aria-labelledby="blog-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow">08 — Blog</span>
        <h2 id="blog-title" style="margin-top:20px"><span style="color:rgb(16,86,24)">Blog:</span> conhecimento de quem vive esferas há 70 anos.</h2>
      </div>
      <a class="link-arrow" href="<?php echo esc_url(home_url('/blog/')); ?>" style="justify-self:end">Ver todos os artigos <svg><use href="#i-arrow"/></svg></a>
    </div>
    <div class="posts">
      <?php
      $posts_blog = get_posts(['post_type'=>'post','posts_per_page'=>3,'orderby'=>'date','order'=>'DESC']);
      foreach ($posts_blog as $p) :
        $thumb    = get_the_post_thumbnail_url($p->ID, 'blog-thumb') ?: get_the_post_thumbnail_url($p->ID, 'large') ?: get_the_post_thumbnail_url($p->ID, 'medium_large');
        $cat      = get_the_category($p->ID);
        $cat_name = $cat ? $cat[0]->name : '';
      ?>
      <a class="post reveal" href="<?php echo esc_url(get_permalink($p->ID)); ?>">
        <?php if ($thumb) : ?><div class="post__img"><img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy"></div><?php endif; ?>
        <div>
          <div class="post__meta"><b><?php echo esc_html($cat_name); ?></b><span><?php echo get_the_date('d M Y', $p->ID); ?></span></div>
          <h3 style="margin-top:10px"><?php echo esc_html($p->post_title); ?></h3>
        </div>
      </a>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<!-- ============ COTAÇÃO ============ -->
<section class="section section--dark quote" id="cotacao" aria-labelledby="quote-title">
  <div class="container quote__grid">
    <div>
      <span class="eyebrow">09 — Cotação</span>
      <h2 id="quote-title">Envie sua especificação. Respondemos rápido.</h2>
      <p class="quote__lead">Indústria, revenda ou manutenção: informe material, medida e volume e receba uma proposta com preço, prazo e condições.</p>
      <div class="quote__contacts">
        <a href="<?php echo esc_url(emtecorp_wa_link()); ?>" target="_blank" rel="noopener"><svg><use href="#i-wa"/></svg><span><small>WhatsApp comercial</small><?php echo emtecorp_opt('telefone_exibicao','(16) 2111-3666'); ?></span></a>
        <a href="mailto:<?php echo esc_attr(emtecorp_opt('email','vendas2@emtecorp.com.br')); ?>"><svg><use href="#i-mail"/></svg><span><small>E-mail</small><?php echo emtecorp_opt('email','vendas2@emtecorp.com.br'); ?></span></a>
        <a href="https://maps.google.com/?q=R.+Coelho+Neto,+379+Ribeirão+Preto" target="_blank" rel="noopener"><svg><use href="#i-pin"/></svg><span><small>Endereço</small>R. Coelho Neto, 379 · Campos Elísios · Ribeirão Preto/SP</span></a>
        <span class="quote__hours"><svg><use href="#i-clock"/></svg><span><small>Horário de atendimento</small><?php echo emtecorp_opt('horario','Segunda a sexta, das 08:00 às 17:30'); ?></span></span>
      </div>
    </div>
    <form class="form reveal" id="quote-form" novalidate>
      <div class="form__head"><h3>Solicitar cotação</h3><span class="chip chip--light mono">RESPOSTA ÁGIL</span></div>
      <div class="form__grid">
        <div class="field"><label for="q-nome">Nome</label><input id="q-nome" name="nome" autocomplete="name" required></div>
        <div class="field"><label for="q-emp">Empresa</label><input id="q-emp" name="empresa" autocomplete="organization" required></div>
        <div class="field"><label for="q-mail">E-mail corporativo</label><input id="q-mail" name="email" type="email" autocomplete="email" required></div>
        <div class="field"><label for="q-tel">Telefone / WhatsApp</label><input id="q-tel" name="telefone" type="tel" autocomplete="tel" inputmode="tel" required></div>
        <div class="field">
          <label for="q-prod">Produto</label>
          <select id="q-prod" name="produto" required>
            <option value="Esferas de aço">Esferas de aço</option>
            <option value="Rolamentos">Rolamentos</option>
            <option value="Mancais">Mancais de rolamento</option>
            <option value="Microesferas de vidro">Microesferas de vidro</option>
            <option value="Ímãs de neodímio">Ímãs de neodímio</option>
            <option value="Bolas para moagem">Bolas para moagem</option>
            <option value="Bike e Moto">Bike &amp; Moto</option>
            <option value="BBs para airgun">BBs para airgun</option>
            <option value="Polimento">Polimento e vibroacabamento</option>
            <option value="Esferas de vidro">Esferas de vidro</option>
            <option value="Outro">Outro</option>
          </select>
        </div>
        <div class="field"><label for="q-qtd">Quantidade <i>(opcional)</i></label><input id="q-qtd" name="quantidade" placeholder="ex.: 50 kg ou 10.000 un."></div>
        <div class="field field--full"><label for="q-cnpj">CNPJ <i>(opcional)</i></label><input id="q-cnpj" name="cnpj" inputmode="numeric" placeholder="00.000.000/0000-00"></div>
        <div class="field field--full"><label for="q-msg">Especificação</label><textarea id="q-msg" name="mensagem" placeholder="Material, diâmetro (mm ou pol.), grau de precisão, aplicação…"></textarea></div>
      </div>
      <div class="form__foot">
        <p class="form__legal">Ao enviar, você concorda em ser contatado pela equipe comercial. Seus dados não são compartilhados.</p>
        <button class="btn btn--primary" type="submit">Enviar pelo WhatsApp <svg><use href="#i-arrow"/></svg></button>
      </div>
      <p class="form__ok" role="status">Pronto! Abrimos o WhatsApp com sua solicitação preenchida — é só enviar.</p>
    </form>
  </div>
</section>

<?php get_footer(); ?>
