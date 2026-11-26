<?php get_header(); ?>

<?php while (have_posts()) : the_post();
  $cats    = get_the_category();
  $leitura = function_exists('get_field') ? get_field('tempo_leitura', get_the_ID()) : 5;
  $thumb   = get_the_post_thumbnail_url(get_the_ID(), 'full');
  $thumb_m = get_the_post_thumbnail_url(get_the_ID(), 'blog-thumb');
?>

<article>
  <section class="pagehero pagehero--blog" aria-labelledby="post-title">
    <div class="container">
      <nav class="crumbs" aria-label="Você está em"><ol>
        <li><a href="<?php echo home_url('/'); ?>">Início</a></li>
        <li><a href="<?php echo home_url('/blog/'); ?>">Blog</a></li>
        <?php if ($cats) : ?><li><a href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>"><?php echo esc_html($cats[0]->name); ?></a></li><?php endif; ?>
        <li><span aria-current="page"><?php the_title(); ?></span></li>
      </ol></nav>

      <div class="pagehero__grid">
        <div>
          <?php if ($cats) : ?><span class="eyebrow"><?php echo esc_html($cats[0]->name); ?></span><?php endif; ?>
          <h1 id="post-title"><?php the_title(); ?></h1>
          <?php if (has_excerpt()) : ?><p class="pagehero__lead"><?php the_excerpt(); ?></p><?php endif; ?>
          <dl class="hero__specs">
            <div><dt>Publicado</dt><dd><time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('d M Y'); ?></time></dd></div>
            <div><dt>Autor</dt><dd><?php the_author(); ?></dd></div>
            <?php if ($leitura) : ?><div><dt>Leitura</dt><dd><?php echo esc_html($leitura); ?> min</dd></div><?php endif; ?>
          </dl>
        </div>

        <?php if ($thumb_m) : ?>
        <figure class="specimen reveal" style="margin:0">
          <div class="specimen__media" style="overflow:hidden">
            <img src="<?php echo esc_url($thumb_m); ?>" alt="<?php the_title_attribute(); ?>" width="800" height="500" fetchpriority="high" style="width:100%;height:100%;object-fit:cover">
          </div>
        </figure>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="post-content prose prose--article">
        <?php the_content(); ?>
        <?php wp_link_pages(['before'=>'<nav class="page-links">','after'=>'</nav>']); ?>
      </div>

      <footer class="post-footer">
        <?php
        $tags = get_the_tags();
        if ($tags) : ?>
        <div class="post-tags">
          <?php foreach ($tags as $tag) : ?>
          <a class="tag" href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"><?php echo esc_html($tag->name); ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="post-share">
          <span>Compartilhar:</span>
          <a href="https://wa.me/?text=<?php echo rawurlencode(get_the_title() . ' — ' . get_permalink()); ?>" target="_blank" rel="noopener" aria-label="Compartilhar no WhatsApp"><svg><use href="#i-whatsapp"/></svg></a>
          <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo rawurlencode(get_permalink()); ?>&title=<?php echo rawurlencode(get_the_title()); ?>" target="_blank" rel="noopener" aria-label="Compartilhar no LinkedIn"><svg><use href="#i-linkedin"/></svg></a>
        </div>
      </footer>
    </div>
  </section>
</article>

<?php
$prev = get_previous_post();
$next = get_next_post();
if ($prev || $next) : ?>
<nav class="post-nav section section--brand" aria-label="Navegação entre artigos">
  <div class="container post-nav__inner">
    <?php if ($prev) : ?>
    <a class="post-nav__item post-nav__item--prev" href="<?php echo get_permalink($prev->ID); ?>">
      <span class="post-nav__label">← Artigo anterior</span>
      <span class="post-nav__title"><?php echo esc_html($prev->post_title); ?></span>
    </a>
    <?php endif; ?>
    <?php if ($next) : ?>
    <a class="post-nav__item post-nav__item--next" href="<?php echo get_permalink($next->ID); ?>">
      <span class="post-nav__label">Próximo artigo →</span>
      <span class="post-nav__title"><?php echo esc_html($next->post_title); ?></span>
    </a>
    <?php endif; ?>
  </div>
</nav>
<?php endif; ?>

<?php endwhile; ?>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
