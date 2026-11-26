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

      <!-- ===== SPHERE EXPLORER (Buscador interativo) ===== -->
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
          <button class="sphx__arrow" id="sphx-prev" aria-label="Diminuir diâmetro">&#8249;</button>
          <span class="sphx__slider-min">1 mm</span>
          <input class="sphx__slider" type="range" min="1" max="127" step="0.5" value="6.35"
                 id="sphx-slider" aria-label="Diâmetro da esfera em milímetros">
          <span class="sphx__slider-max">127 mm</span>
          <button class="sphx__arrow" id="sphx-next" aria-label="Aumentar diâmetro">&#8250;</button>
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

      <?php $base = home_url('/'); ?>
      <style>
      :root{--sphx-accent:#3ecf6e}
      .sphx{position:relative;border-radius:var(--radius-lg);padding:22px 24px 18px;background:linear-gradient(180deg,rgba(22,30,26,.92),rgba(10,14,12,.96));backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.08);font-family:var(--f-mono);font-size:var(--fs-xs);color:var(--steel-400);display:flex;flex-direction:column;gap:14px;box-shadow:0 24px 56px rgba(0,0,0,.55);transition:border-color .3s}
      .sphx__head{display:flex;justify-content:space-between;align-items:center;padding-bottom:14px;border-bottom:1px dashed rgba(255,255,255,.12);letter-spacing:.1em;text-transform:uppercase}
      .sphx__badge{color:var(--ink);background:var(--sphx-accent);padding:3px 8px;border-radius:4px;font-weight:700;letter-spacing:.06em;font-size:.65rem;transition:background .4s}
      .sphx__types{display:flex;flex-wrap:wrap;gap:6px}
      .sphx__type{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:var(--steel-400);border-radius:20px;padding:4px 11px;font-family:var(--f-mono);font-size:.65rem;letter-spacing:.08em;cursor:pointer;transition:all .22s;white-space:nowrap}
      .sphx__type:hover{background:rgba(255,255,255,.12);color:var(--white)}
      .sphx__type.is-active{background:var(--sphx-accent);color:var(--ink);border-color:var(--sphx-accent);font-weight:700}
      .sphx__stage{display:flex;justify-content:center;align-items:center}
      .sphx__svg{width:100%;max-width:240px;transition:filter .4s}
      .sphx-axis{stroke:rgba(255,255,255,.18);stroke-dasharray:4 4}
      .sphx-dim{stroke:var(--sphx-accent);stroke-width:1;fill:none;transition:stroke .4s}
      .sphx-dim-text{fill:var(--sphx-accent);font-family:var(--f-mono);font-size:10px;transition:fill .4s}
      .sphx-draw{stroke-dasharray:800;stroke-dashoffset:800;animation:sphxDraw 2s .3s ease forwards}
      @keyframes sphxDraw{to{stroke-dashoffset:0}}
      #sphx-fill,#sphx-ring,#sphx-clip-circle{transition:r .25s ease,cx .25s ease,cy .25s ease}
      #sphx-img{transition:x .25s ease,y .25s ease,width .25s ease,height .25s ease}
      .sphx__slider-wrap{display:flex;align-items:center;gap:10px}
      .sphx__arrow{flex-shrink:0;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.15);color:var(--sphx-accent);font-size:1.2rem;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s,transform .1s;padding:0}
      .sphx__arrow:hover{background:rgba(62,207,110,.18);border-color:var(--sphx-accent)}
      .sphx__arrow:active{transform:scale(.88)}
      .sphx__arrow:disabled{opacity:.3;cursor:not-allowed}
      .sphx__slider-min,.sphx__slider-max{font-size:.62rem;color:var(--steel-500);white-space:nowrap}
      .sphx__slider{flex:1;-webkit-appearance:none;appearance:none;height:4px;background:linear-gradient(90deg,var(--sphx-accent) var(--pct,10%),rgba(255,255,255,.12) var(--pct,10%));border-radius:2px;outline:none;cursor:pointer;transition:background .1s}
      .sphx__slider::-webkit-slider-thumb{-webkit-appearance:none;width:16px;height:16px;border-radius:50%;background:var(--sphx-accent);border:2px solid var(--ink);box-shadow:0 0 0 3px rgba(62,207,110,.25);cursor:grab;transition:transform .15s}
      .sphx__slider::-webkit-slider-thumb:active{cursor:grabbing;transform:scale(1.2)}
      .sphx__slider::-moz-range-thumb{width:16px;height:16px;border-radius:50%;background:var(--sphx-accent);border:2px solid var(--ink);cursor:grab}
      .sphx__diam-hint{font-size:.62rem;color:var(--steel-500);text-align:center;margin:-8px 0 0;letter-spacing:.06em}
      .sphx__specs{display:grid;grid-template-columns:1fr auto;row-gap:8px;margin:0}
      .sphx__specs dt{color:var(--steel-400)}
      .sphx__specs dd{margin:0;color:var(--white);text-align:right;transition:color .3s}
      .sphx__apps{display:flex;flex-wrap:wrap;align-items:baseline;gap:6px}
      .sphx__apps-label{font-size:.62rem;text-transform:uppercase;letter-spacing:.1em;color:var(--steel-500);white-space:nowrap}
      .sphx__chips{display:flex;flex-wrap:wrap;gap:5px}
      .sphx__chip{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:3px 9px;font-size:.62rem;color:var(--steel-300);letter-spacing:.05em;animation:fadeChip .2s ease both}
      @keyframes fadeChip{from{opacity:0;transform:scale(.85)}to{opacity:1;transform:scale(1)}}
      .sphx__search-wrap{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:7px 12px;transition:border-color .2s}
      .sphx__search-wrap:focus-within{border-color:var(--sphx-accent)}
      .sphx__search-wrap svg{color:var(--steel-400);flex-shrink:0}
      .sphx__search{background:none;border:none;outline:none;color:var(--white);font-family:var(--f-mono);font-size:.72rem;width:100%;letter-spacing:.04em}
      .sphx__search::placeholder{color:var(--steel-500)}
      .sphx__results{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:4px;max-height:0;overflow:hidden;transition:max-height .3s ease}
      .sphx__results.has-results{max-height:160px}
      .sphx__result{padding:7px 10px;border-radius:6px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);cursor:pointer;transition:background .15s;font-size:.68rem;color:var(--steel-300)}
      .sphx__result:hover,.sphx__result:focus{background:rgba(62,207,110,.12);border-color:var(--sphx-accent);color:var(--white);outline:none}
      .sphx__result strong{color:var(--white)}
      .sphx__foot{display:flex;align-items:center;gap:8px;padding-top:14px;border-top:1px dashed rgba(255,255,255,.1);color:var(--sphx-accent);font-size:.68rem}
      .sphx[data-type="inox304"]  {--sphx-accent:#5bc8f5}
      .sphx[data-type="inox316"]  {--sphx-accent:#7fb3f5}
      .sphx[data-type="inox440"]  {--sphx-accent:#a8c5e0}
      .sphx[data-type="carbono"]  {--sphx-accent:#f5a623}
      .sphx[data-type="forjado"]  {--sphx-accent:#d87a3a}
      .sphx[data-type="tungstenio"]{--sphx-accent:#c8b8ff}
      .sphx[data-type="plastico"] {--sphx-accent:#6ee7b7}
      </style>
      <script>
      (function(){
        const BASE='<?php echo esc_js( home_url('/') ); ?>';
        const TYPES={
          cromo:{label:'Aço Cromo',norm:'AISI 52100',grau:'G10 → G1000',dureza:'57–66 HRC',img:BASE+'imagens/esferas/esfera-cromo.png',grad:['#ffffff','#cfd5d1','#6b756f','#1a211d'],apps:['Rolamentos','Válvulas','Bombas','Óleo & gás','Aeroespacial','Automotivo'],url:BASE+'produtos/esferas-de-aco/aco-cromo/',min:1,max:127,def:6.35,sizes:[1,1.588,2,3.175,4.763,5,6,6.35,7.938,8,9.525,10,12,12.7,14,15,15.875,16,18,19.05,20,22,25,25.4,28,30,31.75,35,38.1,40,44,50,50.8,55,60,63.5,70,76.2,80,90,101.6,110,120,127]},
          inox304:{label:'Inox 304',norm:'AISI 304',grau:'G25 → G500',dureza:'25–35 HRC',img:BASE+'imagens/esferas/esfera-cromo.png',grad:['#ffffff','#dce8ef','#6ea0b8','#152030'],apps:['Polimento','Tamboreador','Alimentício','Farmacêutico','Decoração'],url:BASE+'produtos/esferas-de-aco/aco-inox/',min:1,max:101.6,def:6.35,sizes:[1,1.588,2,3.175,4.763,5,6,6.35,7.938,8,9.525,10,12,12.7,14,15,15.875,16,18,19.05,20,22,25,25.4,28,30,31.75,35,38.1,40,44,50,50.8,55,60,63.5,70,76.2,80,90,101.6]},
          inox316:{label:'Inox 316',norm:'AISI 316',grau:'G25 → G500',dureza:'24–32 HRC',img:BASE+'imagens/esferas/esfera-cromo.png',grad:['#ffffff','#d2e0f0','#4a7aaa','#0e1a2a'],apps:['Marítimo','Químico','Marinha','Offshore','Alimentos ácidos'],url:BASE+'produtos/esferas-de-aco/aco-inox/',min:1,max:101.6,def:6.35,sizes:[1,1.588,2,3.175,4.763,5,6,6.35,7.938,8,9.525,10,12,12.7,14,15,15.875,16,18,19.05,20,22,25,25.4,28,30,31.75,35,38.1,40,44,50,50.8,55,60,63.5,70,76.2,80,90,101.6]},
          inox440:{label:'Inox 440C',norm:'AISI 440C',grau:'G10 → G500',dureza:'58–65 HRC',img:BASE+'imagens/esferas/esfera-cromo.png',grad:['#ffffff','#d8e0ea','#6a7f95','#101820'],apps:['Rolamentos inox','Alta dureza','Precisão','Instrumentação','Resistência ao desgaste'],url:BASE+'produtos/esferas-de-aco/aco-inox/',min:1,max:101.6,def:6.35,sizes:[1,1.588,2,3.175,4.763,5,6,6.35,7.938,8,9.525,10,12,12.7,14,15,15.875,16,18,19.05,20,22,25,25.4,28,30,31.75,35,38.1,40,44,50,50.8,55,60,63.5,70,76.2,80,90,101.6]},
          carbono:{label:'Aço Carbono',norm:'AISI 1010–1060',grau:'G100 → G1000',dureza:'50–60 HRC',img:BASE+'imagens/esferas/esfera-cromo.png',grad:['#e8d9b0','#b8a070','#6b5030','#1a1008'],apps:['Moagem','Britagem','Polimento grosso','Tintas','Cimento'],url:BASE+'produtos/esferas-de-aco/aco-carbono/',min:1,max:80,def:6.35,sizes:[1,1.588,2,3.175,4.763,5,6,6.35,7.938,8,9.525,10,12,12.7,14,15,15.875,16,18,19.05,20,22,25,25.4,28,30,31.75,35,38.1,40,44,50,50.8,55,60,63.5,70,76.2,80]},
          forjado:{label:'Aço Forjado',norm:'C 0,72–0,85% · Mn 0,7–1,2%',grau:'Ø 15 → 150 mm',dureza:'Forjado a quente',img:BASE+'imagens/esferas/esfera-forjada.png',grad:['#e8c9a0','#b88060','#6b4028','#1a0a04'],apps:['Moagem','Britagem','Mineração','Cimento','Corpos moedores'],url:BASE+'produtos/bolas-para-moagem/',min:15,max:150,def:50,sizes:[15,25,25.4,30,31.75,38.1,40,50.8,60,63.5,70,76.2,80,88.9,101.6,120,150]},
          tungstenio:{label:'Tungstênio',norm:'WC / W',grau:'G25 → G200',dureza:'90+ HRA',img:BASE+'imagens/esferas/esfera-cromo.png',grad:['#e0d8f8','#9888d8','#4a3878','#0e0820'],apps:['Contrapeso','Flow meter','Válvulas HP','Laboratório','Blindagem'],url:BASE+'produtos/esferas-de-aco/esferas-tungstenio/',min:1,max:15.875,def:6.35,sizes:[1,1.588,2,2.381,3.175,4.763,6,6.35,7.938,9.525,12.7,14.288,15.875]},
          plastico:{label:'Plástico POM',norm:'POM (Poliacetal)',grau:'Sob demanda',dureza:'Shore D 80–88',img:BASE+'imagens/esferas/esfera-plastico.png',grad:['#eafaf0','#a8e8c0','#3ea870','#082818'],apps:['Sem lubrificação','Alimentício','Farmacêutico','Electrónica','Válvulas leves'],url:BASE+'produtos/esferas-de-aco/esferas-plastico/',min:1.588,max:25.4,def:6.35,sizes:[1.588,2,3.175,3.969,4.763,5.556,6,6.35,7.144,7.938,9.525,12.7,14.288,15.875,19.05,25.4]}
        };
        const fracs={0.397:'1/64"',0.794:'1/32"',1.588:'1/16"',3.175:'1/8"',4.763:'3/16"',6.35:'1/4"',7.938:'5/16"',9.525:'3/8"',12.7:'1/2"',15.875:'5/8"',19.05:'3/4"',25.4:'1"',31.75:'1-1/4"',38.1:'1-1/2"',50.8:'2"',63.5:'2-1/2"',76.2:'3"',101.6:'4"',127:'5"'};
        function nearFrac(mm){let best=null,bd=999;Object.keys(fracs).forEach(k=>{let d=Math.abs(k-mm);if(d<bd){bd=d;best=k;}});return bd<1.6?fracs[best]:null;}
        const INDEX=[];
        Object.entries(TYPES).forEach(([k,t])=>{INDEX.push({type:k,label:t.label,norm:t.norm,text:t.label+' '+t.norm,url:t.url});t.apps.forEach(a=>INDEX.push({type:k,label:t.label,app:a,text:a+' '+t.label,url:t.url}));});
        const card=document.getElementById('sphx'),tabs=document.querySelectorAll('.sphx__type'),slider=document.getElementById('sphx-slider'),svgEl=document.getElementById('sphx-svg'),fill=document.getElementById('sphx-fill'),ring=document.getElementById('sphx-ring'),imgEl=document.getElementById('sphx-img'),dimLbl=document.getElementById('sphx-diam-label'),hint=document.getElementById('sphx-hint'),spMat=document.getElementById('sp-mat'),spGrau=document.getElementById('sp-grau'),spDur=document.getElementById('sp-dur'),spDiam=document.getElementById('sp-diam'),chips=document.getElementById('sphx-chips'),search=document.getElementById('sphx-search'),resList=document.getElementById('sphx-results'),sg=[0,1,2,3].map(i=>document.getElementById('sg'+i));
        let current='cromo',diam=6.35;
        const sliderMinLbl=document.querySelector('.sphx__slider-min'),sliderMaxLbl=document.querySelector('.sphx__slider-max'),btnPrev=document.getElementById('sphx-prev'),btnNext=document.getElementById('sphx-next');
        function fmtMm(mm){return mm%1===0?mm.toFixed(0):mm.toFixed(mm<10?3:1).replace('.',',');}
        function getSizes(){return TYPES[current].sizes;}
        function stepArrow(dir){const sizes=getSizes();let idx=sizes.findIndex(s=>Math.abs(s-diam)<0.01);if(idx===-1){idx=sizes.findIndex(s=>s>=diam);if(idx===-1)idx=sizes.length-1;}idx=Math.max(0,Math.min(sizes.length-1,idx+dir));diam=sizes[idx];slider.value=diam;updateSphere();updateArrows();}
        function updateArrows(){const sizes=getSizes();btnPrev.disabled=Math.abs(diam-sizes[0])<0.01;btnNext.disabled=Math.abs(diam-sizes[sizes.length-1])<0.01;}
        btnPrev.addEventListener('click',()=>stepArrow(-1));
        btnNext.addEventListener('click',()=>stepArrow(1));
        function mmToR(mm){const t=TYPES[current];return 18+(mm-t.min)/(t.max-t.min)*62;}
        function updateGrad(type){const g=TYPES[type].grad;sg[0].setAttribute('stop-color',g[0]);sg[1].setAttribute('stop-color',g[1]);sg[2].setAttribute('stop-color',g[2]);sg[3].setAttribute('stop-color',g[3]);}
        function updateSphere(){const r=mmToR(diam),cx=130,cy=95;fill.setAttribute('r',r);ring.setAttribute('r',r);fill.setAttribute('cx',cx);fill.setAttribute('cy',cy);ring.setAttribute('cx',cx);ring.setAttribute('cy',cy);const clipC=document.getElementById('sphx-clip-circle');if(clipC){clipC.setAttribute('cx',cx);clipC.setAttribute('cy',cy);clipC.setAttribute('r',r);}imgEl.setAttribute('x',cx-r);imgEl.setAttribute('y',cy-r);imgEl.setAttribute('width',r*2);imgEl.setAttribute('height',r*2);const mmStr=diam%1===0?diam.toFixed(0):diam.toFixed(3).replace('.',',');const frac=nearFrac(diam);dimLbl.textContent='Ø '+mmStr.replace('.',',')+' mm';spDiam.textContent=mmStr.replace('.',',')+' mm'+(frac?' · '+frac:'');hint.textContent=diam<10?'Muito usado em rolamentos e válvulas':diam<30?'Faixa industrial — estoque pronto':diam<70?'Peças grandes — consultar prazo':'Sob encomenda — fale com técnico';const t2=TYPES[current];slider.style.setProperty('--pct',((diam-t2.min)/(t2.max-t2.min)*100).toFixed(1)+'%');}
        function applyType(type){current=type;const t=TYPES[type];card.setAttribute('data-type',type);tabs.forEach(b=>{const a=b.dataset.type===type;b.classList.toggle('is-active',a);b.setAttribute('aria-selected',a);});updateGrad(type);spMat.textContent=t.norm;spGrau.textContent=t.grau;spDur.textContent=t.dureza;chips.innerHTML='';t.apps.forEach((a,i)=>{const s=document.createElement('span');s.className='sphx__chip';s.textContent=a;s.style.animationDelay=(i*0.04)+'s';chips.appendChild(s);});if(t.img){imgEl.setAttribute('href',t.img);imgEl.style.display='';}else{imgEl.style.display='none';}slider.min=t.min;slider.max=t.max;slider.step=t.max<=10?0.1:0.5;if(diam<t.min||diam>t.max)diam=t.def;slider.value=diam;if(sliderMinLbl)sliderMinLbl.textContent=fmtMm(t.min)+' mm';if(sliderMaxLbl)sliderMaxLbl.textContent=fmtMm(t.max)+' mm';updateSphere();updateArrows();}
        tabs.forEach(b=>b.addEventListener('click',()=>applyType(b.dataset.type)));
        slider.addEventListener('input',()=>{diam=parseFloat(slider.value);updateSphere();updateArrows();});
        search.addEventListener('input',()=>{const q=search.value.trim().toLowerCase();if(!q){resList.innerHTML='';resList.classList.remove('has-results');return;}const hits=INDEX.filter(i=>i.text.toLowerCase().includes(q)).slice(0,6);resList.innerHTML=hits.map(h=>`<li class="sphx__result" tabindex="0" data-type="${h.type}" data-url="${h.url}"><strong>${h.label}</strong>${h.app?' · '+h.app:' · '+h.norm}</li>`).join('');resList.classList.toggle('has-results',hits.length>0);});
        resList.addEventListener('click',e=>{const li=e.target.closest('.sphx__result');if(!li)return;applyType(li.dataset.type);search.value='';resList.innerHTML='';resList.classList.remove('has-results');});
        resList.addEventListener('keydown',e=>{if(e.key==='Enter'){const li=e.target.closest('.sphx__result');if(li)li.click();}});
        applyType('cromo');
      })();
      </script>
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
