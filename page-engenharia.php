<?php
/*
 * Template Name: Engenharia
 */
get_header();
?>

<section class="pagehero" aria-labelledby="eng-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">Engenharia</span></li></ol></nav>
    <div class="pagehero__grid">
      <div>
        <span class="eyebrow">Guia técnico</span>
        <h1 id="eng-title">Como escolher <em>o componente certo.</em></h1>
        <p class="pagehero__lead">Material, grau de precisão, tolerância dimensional e carga — entenda os parâmetros que determinam a esfera ideal para cada aplicação.</p>
        <div class="hero__actions">
          <a class="btn btn--signal" href="#cotacao">Consultar especialista <svg><use href="#i-arrow"/></svg></a>
          <a class="btn btn--ghost" href="<?php echo home_url('/catalogos/'); ?>">Baixar catálogos</a>
        </div>
        <dl class="hero__specs">
          <div><dt>Materiais</dt><dd>12+</dd></div>
          <div><dt>Graus</dt><dd>G3 a G1000</dd></div>
          <div><dt>Diâmetros</dt><dd>0,5–100 mm</dd></div>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
        </dl>
      </div>
      <figure class="specimen reveal" style="margin:0">
        <div class="specimen__media" style="overflow:hidden">
          <img src="<?php echo emtecorp_theme_img('informacoes/esferas-de-aco-emtecorp.png'); ?>" alt="Esferas técnicas" width="900" height="675" fetchpriority="high" style="width:100%;height:100%;object-fit:cover">
        </div>
        <dl>
          <div><dt>Material</dt><dd>Cromo SAE 52100</dd></div>
          <div><dt>Grau</dt><dd>G10–G25</dd></div>
          <div><dt>Norma</dt><dd>ABNT/ISO 3290</dd></div>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
        </dl>
      </figure>
    </div>
  </div>
</section>

<?php if (get_the_content()) : ?>
<section class="section">
  <div class="container prose">
    <?php the_content(); ?>
  </div>
</section>
<?php else : ?>

<section class="section">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow">Materiais disponíveis</span><h2>Escolha o material <em>adequado.</em></h2></div>
    </div>
    <div class="eng-grid">
      <?php
      $materiais = [
        ['titulo'=>'Aço Cromo (SAE 52100)','sub'=>'Alta dureza · Longa vida útil','desc'=>'O material mais utilizado em rolamentos e aplicações industriais. Excelente resistência ao desgaste, dureza HRC 60–66, ideal para cargas elevadas e alta velocidade.','tags'=>['Rolamentos','Mancais','Alta carga']],
        ['titulo'=>'Aço Inoxidável (AISI 304/316)','sub'=>'Corrosão · Alimentício · Químico','desc'=>'Resistência superior à corrosão, indicado para ambientes úmidos, indústria alimentícia, médica e química. AISI 316 com maior resistência a cloretos.','tags'=>['Alimentício','Químico','Marinho']],
        ['titulo'=>'Aço Carbono','sub'=>'Custo-benefício','desc'=>'Boa resistência mecânica com custo reduzido. Indicado para aplicações em ambientes secos sem exposição à corrosão.','tags'=>['Baixo custo','Geral']],
        ['titulo'=>'Tungstênio','sub'=>'Alta temperatura · Alta densidade','desc'=>'Densidade 19,3 g/cm³, resistência a temperaturas até 3.400°C. Aplicações em blindagem, contrabalance, válvulas e ambientes de alta temperatura.','tags'=>['Alta temperatura','Alta densidade','Blindagem']],
        ['titulo'=>'Vidro','sub'=>'Inerte · Transparente · Leve','desc'=>'Excelente inércia química, leveza e transparência. Utilizado em instrumentação, cosméticos, decoração e fluxômetros.','tags'=>['Inerte','Decoração','Fluxômetro']],
        ['titulo'=>'Cerâmica (Si₃N₄/ZrO₂)','sub'=>'Ultra leve · Alta velocidade','desc'=>'Menor densidade que o aço, resistência à corrosão, isolante elétrico. Ideal para altas rotações (spindles, turbinas), ambientes hostis.','tags'=>['Alta rotação','Isolante','Ultra leve']],
      ];
      foreach ($materiais as $m) : ?>
      <div class="eng-card reveal">
        <strong><?php echo esc_html($m['titulo']); ?></strong>
        <small><?php echo esc_html($m['sub']); ?></small>
        <p><?php echo esc_html($m['desc']); ?></p>
        <div class="eng-tags">
          <?php foreach ($m['tags'] as $tag) : ?><span class="tag"><?php echo esc_html($tag); ?></span><?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--dark">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow">Precisão dimensional</span><h2>Graus de <em>precisão ISO.</em></h2></div>
    </div>
    <div class="table-wrapper">
      <table class="eng-table">
        <thead>
          <tr><th>Grau</th><th>Desvio máx. forma (µm)</th><th>Rugosidade Ra (µm)</th><th>Aplicação típica</th></tr>
        </thead>
        <tbody>
          <tr><td>G3</td><td>0,08</td><td>0,010</td><td>Rolamentos de precisão, aeronáutica</td></tr>
          <tr><td>G5</td><td>0,13</td><td>0,014</td><td>Rolamentos industriais de precisão</td></tr>
          <tr><td>G10</td><td>0,25</td><td>0,020</td><td>Rolamentos em geral, autopeças</td></tr>
          <tr><td>G16</td><td>0,40</td><td>0,025</td><td>Válvulas, bicicletas</td></tr>
          <tr><td>G25</td><td>0,65</td><td>0,032</td><td>Uso geral industrial</td></tr>
          <tr><td>G40</td><td>1,00</td><td>0,040</td><td>Aplicações menos exigentes</td></tr>
          <tr><td>G100</td><td>2,50</td><td>0,100</td><td>Entretenimento, decoração</td></tr>
          <tr><td>G200+</td><td>>2,50</td><td>>0,100</td><td>Enchimento, lastro</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$prods = get_posts(['post_type'=>'produto','posts_per_page'=>8,'orderby'=>'menu_order','order'=>'ASC']);
if ($prods) : ?>
<section class="section section--brand">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow">Linha Emtecorp</span><h2>Nossos <em>produtos.</em></h2></div>
    </div>
    <div class="mcard-grid">
      <?php foreach ($prods as $p) :
        $pthumb = get_the_post_thumbnail_url($p->ID, 'menu-thumb');
        $psub   = emtecorp_field('subtitulo_menu', '', $p->ID);
      ?>
      <a class="mcard reveal" href="<?php echo get_permalink($p->ID); ?>">
        <?php if ($pthumb) : ?><div class="mcard__thumb"><img src="<?php echo esc_url($pthumb); ?>" alt="" width="56" height="56" loading="lazy"></div><?php endif; ?>
        <div>
          <strong><?php echo esc_html($p->post_title); ?></strong>
          <?php if ($psub) : ?><small><?php echo esc_html($psub); ?></small><?php endif; ?>
        </div>
        <svg class="link-arrow"><use href="#i-arrow"/></svg>
      </a>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
