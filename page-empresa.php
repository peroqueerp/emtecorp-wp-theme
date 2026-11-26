<?php
/*
 * Template Name: Empresa
 */
get_header();

$slides = [];
for ($i = 1; $i <= 5; $i++) {
    $titulo = emtecorp_field("emp_slide{$i}_titulo");
    $texto  = emtecorp_field("emp_slide{$i}_texto");
    if ($titulo || $texto) {
        $slides[] = [
            'titulo' => $titulo,
            'texto'  => $texto,
            'imagem' => function_exists('get_field') ? get_field("emp_slide{$i}_imagem") : null,
        ];
    }
}
?>

<section class="pagehero" aria-labelledby="page-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">Empresa</span></li></ol></nav>
    <div class="pagehero__grid">
      <div>
        <span class="eyebrow">Desde 1954</span>
        <h1 id="page-title"><?php echo wp_kses_post(get_the_title()); ?></h1>
        <p class="pagehero__lead"><?php echo wp_kses_post(get_the_excerpt()); ?></p>
        <div class="hero__actions">
          <a class="btn btn--signal" href="#cotacao">Falar com um especialista <svg><use href="#i-arrow"/></svg></a>
          <a class="btn btn--ghost" href="<?php echo home_url('/catalogos/'); ?>">Ver catálogos</a>
        </div>
        <dl class="hero__specs">
          <div><dt>Fundação</dt><dd>1954</dd></div>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
          <div><dt>Localização</dt><dd>Ribeirão Preto/SP</dd></div>
          <div><dt>Atendimento</dt><dd>Nacional</dd></div>
        </dl>
      </div>

      <?php if (!empty($slides)) : ?>
      <figure class="specimen reveal" style="margin:0">
        <div class="specimen__media specimen__media--slide" id="emp-slideshow" style="position:relative;overflow:hidden">
          <span class="specimen__tag" id="emp-tag">Linha do tempo</span>
          <?php $first = true; foreach ($slides as $s) :
            $cls = 'emp-slide';
            if ($s['imagem']) $cls .= ' seg-slide';
            $style = '';
            if ($s['imagem'] && isset($s['imagem']['url'])) {
                $style = 'background-image:url(' . esc_url($s['imagem']['url']) . ');background-size:cover;background-position:center;';
            }
          ?>
            <div class="<?php echo esc_attr($cls); ?><?php echo $first ? ' slide-active' : ''; ?>"
                 style="position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;padding:28px;<?php echo $style; ?><?php echo ($s['imagem'] ? '' : 'background:linear-gradient(160deg,#1a3d1f,#0b0f0d);'); ?>">
              <?php if (!$s['imagem']) : ?>
              <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;opacity:.08;font-size:clamp(5rem,12vw,9rem);font-weight:900;color:#fff;letter-spacing:-.04em;user-select:none;"><?php echo esc_html($s['titulo']); ?></div>
              <?php endif; ?>
              <div style="position:relative;z-index:1">
                <p id="emp-marco" style="font-family:var(--f-mono);font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;color:var(--signal);margin:0 0 6px"><?php echo esc_html($s['titulo']); ?></p>
                <p id="emp-destaque" style="font-size:1rem;font-weight:600;color:#fff;margin:0;line-height:1.4"><?php echo esc_html($s['texto']); ?></p>
              </div>
            </div>
          <?php $first = false; endforeach; ?>
          <div class="slide-dots" id="emp-dots"></div>
        </div>
        <dl>
          <div><dt>Marco</dt><dd id="emp-marco-dl"><?php echo esc_html($slides[0]['titulo'] ?? ''); ?></dd></div>
          <div><dt>Destaque</dt><dd id="emp-destaque-dl" style="white-space:normal;font-size:.8rem;line-height:1.4"><?php echo esc_html($slides[0]['texto'] ?? ''); ?></dd></div>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
          <div><dt>Fundação</dt><dd>1954</dd></div>
        </dl>
      </figure>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php the_content(); ?>
  </div>
</section>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
