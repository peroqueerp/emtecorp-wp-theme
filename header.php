<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b0f0d">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ============ ICON SPRITE ============ -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-arrow"    viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-arrow-ur" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></symbol>
  <symbol id="i-left"     viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6"/></symbol>
  <symbol id="i-right"    viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></symbol>
  <symbol id="i-chev"     viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></symbol>
  <symbol id="i-menu"     viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h10"/></symbol>
  <symbol id="i-close"    viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></symbol>
  <symbol id="i-star"     viewBox="0 0 24 24"><path fill="currentColor" d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6-4.9-4.6 6.6-.8z"/></symbol>
  <symbol id="i-phone"    viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></symbol>
  <symbol id="i-mail"     viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></g></symbol>
  <symbol id="i-pin"      viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></g></symbol>
  <symbol id="i-wa"       viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></symbol>
  <symbol id="i-box"      viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9"/></g></symbol>
  <symbol id="i-truck"    viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M2 6h11v10H2zM13 9h4.5L21 12.5V16h-8z"/><circle cx="6" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></g></symbol>
  <symbol id="i-shield"   viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M12 3 4 6v5.5c0 4.6 3.4 8.4 8 9.5 4.6-1.1 8-4.9 8-9.5V6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></g></symbol>
  <symbol id="i-download" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 4v11M7 10l5 5 5-5M5 20h14"/></symbol>
  <symbol id="i-grid"     viewBox="0 0 24 24"><g fill="currentColor"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></g></symbol>
  <symbol id="i-ig"       viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/></g></symbol>
  <symbol id="i-fb"       viewBox="0 0 24 24"><path fill="currentColor" d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4A20 20 0 0 0 14.3 4c-2.2 0-3.8 1.4-3.8 3.9v2.6H8v3h2.5V21z"/></symbol>
  <symbol id="i-in"       viewBox="0 0 24 24"><path fill="currentColor" d="M6.5 8.5h-3V20h3zM5 3.5a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6zM20.5 13.4c0-3-1.6-5.2-4.4-5.2a3.7 3.7 0 0 0-3.3 1.8V8.5H10V20h3v-6c0-1.6.7-2.8 2.2-2.8s2.2 1.1 2.2 2.8v6h3z"/></symbol>
  <symbol id="i-yt"       viewBox="0 0 24 24"><path fill="currentColor" d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/></symbol>
  <symbol id="i-x"        viewBox="0 0 24 24"><path fill="currentColor" d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/></symbol>
  <symbol id="i-wa"       viewBox="0 0 24 24"><path fill="currentColor" d="M17.5 14.4c-.3-.1-1.7-.8-1.9-.9-.3-.1-.5-.1-.7.1-.2.3-.7.9-.9 1.1-.2.2-.3.2-.6.1a7.9 7.9 0 0 1-2.3-1.4 8.6 8.6 0 0 1-1.6-2c-.2-.3 0-.5.1-.6l.4-.5.3-.5.1-.5-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4C8.2 7.2 7.3 8 7.3 9.7s1.2 3.4 1.4 3.6c.2.2 2.3 3.6 5.7 5 .8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 1.9-.8 2.1-1.5.3-.7.3-1.3.2-1.5-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.5 15.2L2 22l4.9-1.5A10 10 0 1 0 12 2z"/></symbol>
  <symbol id="i-sun"      viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></g></symbol>
</svg>

<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

<!-- ============ STATUS BAR ============ -->
<div class="statusbar">
  <div class="container">
    <ul class="statusbar__items">
      <?php
      $status_items = function_exists('get_field') ? get_field('status_bar_items', 'option') : null;
      if ($status_items) :
        foreach ($status_items as $item) : ?>
          <li><?php echo esc_html($item['texto']); ?></li>
        <?php endforeach;
      else : ?>
        <li><span class="statusbar__dot" aria-hidden="true"></span>Pronta entrega · envio imediato em até 1 dia útil</li>
        <li>Estoque próprio em Ribeirão Preto/SP</li>
        <li>Atendemos todo o Brasil</li>
        <li>Seg–sex · 08:00–17:30</li>
      <?php endif; ?>
    </ul>
    <div class="statusbar__contact">
      <a href="tel:<?php echo esc_attr(preg_replace('/\D/', '', emtecorp_opt('telefone', '551621113666'))); ?>"><?php echo emtecorp_opt('telefone_exibicao', '(16) 2111-3666'); ?></a>
      <a href="mailto:<?php echo esc_attr(emtecorp_opt('email', 'vendas2@emtecorp.com.br')); ?>"><?php echo emtecorp_opt('email', 'vendas2@emtecorp.com.br'); ?></a>
    </div>
  </div>
</div>

<!-- ============ HEADER ============ -->
<header class="header">
  <div class="container">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Emtecorp — página inicial">
      <?php
      $logo = get_theme_mod('custom_logo');
      if ($logo) :
        $logo_url = wp_get_attachment_image_url($logo, 'full');
        ?>
        <img src="<?php echo esc_url($logo_url); ?>" alt="Emtecorp — Esferas e Componentes" height="60" style="width:auto">
      <?php else : ?>
        <picture>
          <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/logo-horizontal.webp" type="image/webp">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-horizontal.png" alt="Emtecorp — Esferas e Componentes" height="60" style="width:auto">
        </picture>
      <?php endif; ?>
    </a>

    <nav class="nav" aria-label="Menu principal">
      <ul class="nav__list">

        <!-- PRODUTOS -->
        <li class="nav__item">
          <a class="nav__link" href="<?php echo esc_url(home_url('/produtos/')); ?>" aria-haspopup="true">Produtos <svg><use href="#i-chev"/></svg></a>
          <div class="mega">
            <div class="container mega__inner">
              <div class="mega__grid">
                <?php
                $produtos = get_posts(['post_type' => 'produto', 'posts_per_page' => 11, 'orderby' => 'menu_order', 'order' => 'ASC']);
                foreach ($produtos as $p) :
                  $thumb = get_the_post_thumbnail_url($p->ID, 'thumbnail');
                  $sub   = function_exists('get_field') ? get_field('subtitulo_menu', $p->ID) : '';
                ?>
                <a class="mega__card" href="<?php echo esc_url(get_permalink($p->ID)); ?>">
                  <?php if ($thumb) : ?><img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy"><?php endif; ?>
                  <span><strong><?php echo esc_html($p->post_title); ?></strong><?php if ($sub) : ?><span><?php echo esc_html($sub); ?></span><?php endif; ?></span>
                </a>
                <?php endforeach; wp_reset_postdata(); ?>
              </div>
              <div class="mega__feature">
                <span class="eyebrow">Guia técnico</span>
                <h3>Qual esfera sua aplicação exige?</h3>
                <p>Compare ligas, dureza e graus de precisão em segundos.</p>
                <a class="link-arrow" href="<?php echo esc_url(home_url('/engenharia/')); ?>">Abrir guia técnico <svg><use href="#i-arrow"/></svg></a>
              </div>
            </div>
          </div>
        </li>

        <!-- SEGMENTOS -->
        <li class="nav__item">
          <a class="nav__link" href="<?php echo esc_url(home_url('/segmentos/')); ?>" aria-haspopup="true">Segmentos <svg><use href="#i-chev"/></svg></a>
          <div class="mega">
            <div class="container mega__inner">
              <div class="mega__grid mega__grid--2">
                <?php
                $segs = get_posts(['post_type' => 'segmento', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC']);
                foreach ($segs as $s) :
                  $thumb = get_the_post_thumbnail_url($s->ID, 'thumbnail');
                  $sub   = function_exists('get_field') ? get_field('subtitulo_menu', $s->ID) : '';
                ?>
                <a class="mega__card" href="<?php echo esc_url(get_permalink($s->ID)); ?>">
                  <?php if ($thumb) : ?><img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy"><?php endif; ?>
                  <span><strong><?php echo esc_html($s->post_title); ?></strong><?php if ($sub) : ?><span><?php echo esc_html($sub); ?></span><?php endif; ?></span>
                </a>
                <?php endforeach; wp_reset_postdata(); ?>
              </div>
              <div class="mega__feature">
                <span class="eyebrow">Revenda &amp; OEM</span>
                <h3>Condições para distribuidores e indústrias</h3>
                <p>Volumes, prazos e tabela dedicada para o seu canal.</p>
                <a class="link-arrow" href="#cotacao">Falar com comercial <svg><use href="#i-arrow"/></svg></a>
              </div>
            </div>
          </div>
        </li>

        <li class="nav__item"><a class="nav__link" href="<?php echo esc_url(home_url('/empresa/')); ?>">Empresa</a></li>
        <li class="nav__item"><a class="nav__link" href="<?php echo esc_url(home_url('/catalogos/')); ?>">Catálogos</a></li>
        <li class="nav__item"><a class="nav__link" href="<?php echo esc_url(home_url('/engenharia/')); ?>">Engenharia</a></li>
        <li class="nav__item"><a class="nav__link" href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a></li>
        <li class="nav__item"><a class="nav__link" href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a></li>
      </ul>
    </nav>

    <div class="header__cta">
      <a class="icon-btn" href="<?php echo esc_url(home_url('/produtos/')); ?>" aria-label="Todos os produtos">
        <svg><use href="#i-grid"/></svg>
      </a>
      <a class="icon-btn" href="<?php echo esc_url(emtecorp_wa_link()); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
        <svg><use href="#i-wa"/></svg>
      </a>
      <a class="btn btn--primary" href="#cotacao">Solicitar cotação <svg><use href="#i-arrow"/></svg></a>
    </div>

    <button class="burger" aria-label="Abrir menu" aria-expanded="false" aria-controls="drawer">
      <svg><use href="#i-menu"/></svg>
    </button>
  </div>
</header>

<!-- ============ DRAWER (mobile) ============ -->
<div class="drawer" id="drawer" aria-hidden="true">
  <div class="drawer__head">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
      <picture>
        <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/logo-horizontal.webp" type="image/webp">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-horizontal.png" alt="Emtecorp" height="48" style="width:auto">
      </picture>
    </a>
    <button class="drawer__close" aria-label="Fechar menu"><svg><use href="#i-close"/></svg></button>
  </div>
  <nav class="drawer__nav">
    <a href="<?php echo esc_url(home_url('/produtos/')); ?>">Produtos</a>
    <a href="<?php echo esc_url(home_url('/segmentos/')); ?>">Segmentos</a>
    <a href="<?php echo esc_url(home_url('/empresa/')); ?>">Empresa</a>
    <a href="<?php echo esc_url(home_url('/catalogos/')); ?>">Catálogos</a>
    <a href="<?php echo esc_url(home_url('/engenharia/')); ?>">Engenharia</a>
    <a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a>
    <a href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a>
  </nav>
  <div class="drawer__foot">
    <a class="btn btn--signal btn--block" href="#cotacao">Solicitar cotação</a>
    <a class="btn btn--ghost btn--block" href="<?php echo esc_url(emtecorp_wa_link()); ?>" target="_blank" rel="noopener">
      <svg><use href="#i-wa"/></svg> WhatsApp <?php echo emtecorp_opt('telefone_exibicao','(16) 2111-3666'); ?>
    </a>
  </div>
</div>

<main id="conteudo">
