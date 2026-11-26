<?php
defined('ABSPATH') || exit;

// Remove admin bar do frontend para não interferir no layout
add_filter('show_admin_bar', '__return_false');

require_once get_template_directory() . '/inc/acf-fields.php';

/* ============================================================
   ASSETS
============================================================ */
function emtecorp_assets() {
    $v   = '1.0.0';
    $uri = get_template_directory_uri();
    wp_enqueue_style('emtecorp-fonts', $uri . '/assets/css/fonts.css', [], $v);
    wp_enqueue_style('emtecorp-main',  $uri . '/assets/css/v2.css',    ['emtecorp-fonts'], $v);
    wp_enqueue_script('emtecorp-main', $uri . '/assets/js/v2.js',      [], $v, true);
}
add_action('wp_enqueue_scripts', 'emtecorp_assets');

/* ============================================================
   FAVICON
============================================================ */
add_action('wp_head', function () {
    $uri = get_template_directory_uri();
    echo '<link rel="icon" type="image/svg+xml" href="' . esc_url($uri) . '/assets/images/favicon.svg">' . "\n";
    echo '<link rel="icon" type="image/png" sizes="48x48" href="' . esc_url($uri) . '/assets/images/favicon.ico">' . "\n";
    echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url($uri) . '/assets/images/apple-touch-icon.png">' . "\n";
}, 1);

/* ============================================================
   THEME SUPPORTS
============================================================ */
function emtecorp_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','script','style']);
    add_theme_support('custom-logo');
    add_image_size('catalog-cover', 800, 800, true);
    add_image_size('blog-thumb',    800, 500, true);
    add_image_size('segment-hero',  900, 675, true);
    add_image_size('menu-thumb',     56,  56, true);

    register_nav_menus([
        'primary'         => 'Menu Principal',
        'footer-produtos' => 'Rodapé — Produtos',
        'footer-empresa'  => 'Rodapé — Empresa',
    ]);
}
add_action('after_setup_theme', 'emtecorp_setup');

/* ============================================================
   CUSTOM POST TYPES
============================================================ */
function emtecorp_cpts() {

    register_post_type('catalogo', [
        'label'  => 'Catálogos',
        'labels' => ['name'=>'Catálogos','singular_name'=>'Catálogo','add_new_item'=>'Novo catálogo','edit_item'=>'Editar catálogo'],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-media-document',
        'menu_position'=> 5,
        'supports'     => ['title','thumbnail','page-attributes'],
        'rewrite'      => false,
    ]);

    register_post_type('produto', [
        'label'  => 'Produtos',
        'labels' => ['name'=>'Produtos','singular_name'=>'Produto','add_new_item'=>'Novo produto','edit_item'=>'Editar produto'],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => true,
        'rewrite'      => ['slug'=>'produtos'],
        'menu_icon'    => 'dashicons-archive',
        'menu_position'=> 6,
        'supports'     => ['title','editor','thumbnail','excerpt','page-attributes'],
    ]);

    register_post_type('segmento', [
        'label'  => 'Segmentos',
        'labels' => ['name'=>'Segmentos','singular_name'=>'Segmento','add_new_item'=>'Novo segmento','edit_item'=>'Editar segmento'],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => true,
        'rewrite'      => ['slug'=>'segmentos'],
        'menu_icon'    => 'dashicons-category',
        'menu_position'=> 7,
        'supports'     => ['title','editor','thumbnail','excerpt','page-attributes'],
    ]);
}
add_action('init', 'emtecorp_cpts');

/* ============================================================
   ACF OPTIONS PAGE
============================================================ */
add_action('acf/init', function () {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title' => 'Configurações do Site',
            'menu_title' => 'Config. do Site',
            'menu_slug'  => 'emtecorp-options',
            'capability' => 'manage_options',
            'icon_url'   => 'dashicons-admin-generic',
            'position'   => 3,
        ]);
    }
});

/* ============================================================
   HELPERS
============================================================ */
function emtecorp_field(string $key, string $fallback = '', $post_id = false): string {
    if (!function_exists('get_field')) return $fallback;
    $val = get_field($key, $post_id ?: null);
    return ($val !== false && $val !== null && $val !== '') ? (string)$val : $fallback;
}

function emtecorp_opt(string $key, string $fallback = ''): string {
    if (!function_exists('get_field')) return $fallback;
    $val = get_field($key, 'option');
    return $val ? (string)$val : $fallback;
}

function emtecorp_wa_link(): string {
    return 'https://www.whatszone.app.br/api/track-click?uid=wA9Wu0bufYdzvga94TpGHF65Tpz1&utm_id=6d63d624-ec06-4487-9b07-80aa937d7f3b&text=Ol%C3%A1%2C+gostaria+de+fazer+uma+cota%C3%A7%C3%A3o';
}

add_action('wp_head', function() {
    echo '<script>window.WZ_TRACKER_UID=\'wA9Wu0bufYdzvga94TpGHF65Tpz1\';</script>' . "\n";
    echo '<script>(function(){var s=document.createElement(\'script\');s.src=\'https://www.whatszone.app.br/whatszone.tracker.js\';s.async=true;document.head.appendChild(s);}());</script>' . "\n";
});

/* Aviso de tamanho na imagem destacada dos posts do blog */
add_action('admin_footer-post.php', function() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'post') return;
    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var label = document.querySelector("#postimagediv .inside");
        if (!label) return;
        var msg = document.createElement("p");
        msg.style = "margin:8px 0 0;font-size:11px;color:#646970;line-height:1.5";
        msg.innerHTML = "📐 <strong>Imagem destacada (blog):</strong><br>Tamanho ideal: 800 × 500 px (proporção 16:10)<br>Formato: .webp ou .jpg · Peso máximo: 120 KB";
        label.appendChild(msg);
    });
    </script>';
});
add_action('admin_footer-post-new.php', function() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'post') return;
    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var label = document.querySelector("#postimagediv .inside");
        if (!label) return;
        var msg = document.createElement("p");
        msg.style = "margin:8px 0 0;font-size:11px;color:#646970;line-height:1.5";
        msg.innerHTML = "📐 <strong>Imagem destacada (blog):</strong><br>Tamanho ideal: 800 × 500 px (proporção 16:10)<br>Formato: .webp ou .jpg · Peso máximo: 120 KB";
        label.appendChild(msg);
    });
    </script>';
});

function emtecorp_theme_img(string $filename): string {
    return get_template_directory_uri() . '/assets/images/' . ltrim($filename, '/');
}

/* ============================================================
   BODY CLASS
============================================================ */
add_filter('body_class', function ($classes) {
    if (is_singular()) $classes[] = 'page--' . get_post_field('post_name', get_queried_object_id());
    return $classes;
});

add_filter('excerpt_length', fn() => 25);
add_filter('excerpt_more',   fn() => '…');

/* ============================================================
   BLOG ADMIN — Restringe blocos do Gutenberg (só o essencial)
============================================================ */
add_filter('allowed_block_types_all', function ($allowed, $context) {
    if (!isset($context->post) || $context->post->post_type !== 'post') return $allowed;
    return [
        'core/paragraph',
        'core/heading',
        'core/list',
        'core/list-item',
        'core/image',
        'core/quote',
        'core/separator',
        'core/table',
        'core/embed',
    ];
}, 10, 2);

/* ============================================================
   BLOG ADMIN — Checklist de publicação (meta box)
============================================================ */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'emtecorp_post_checklist',
        '✅ Checklist de Publicação',
        'emtecorp_render_post_checklist',
        'post',
        'side',
        'high'
    );
});

function emtecorp_render_post_checklist($post) {
    $has_thumb    = has_post_thumbnail($post->ID);
    $has_excerpt  = !empty($post->post_excerpt);
    $has_category = !empty(get_the_category($post->ID));
    $has_content  = !empty(trim(strip_tags($post->post_content)));
    $leitura      = get_post_meta($post->ID, '_tempo_leitura', true) ?: (function_exists('get_field') ? get_field('tempo_leitura', $post->ID) : '');
    $has_leitura  = !empty($leitura);

    $items = [
        [$has_content,  'Conteúdo do artigo',              'Escreva o texto no editor abaixo'],
        [$has_excerpt,  'Resumo (Trecho)',                  'Painel lateral → "Trecho" — 1 ou 2 frases que descrevem o post'],
        [$has_thumb,    'Imagem de capa',                   'Painel lateral → "Imagem destacada" — foto principal do post'],
        [$has_category, 'Categoria',                        'Painel lateral → "Categorias" — ex: Esferas de Aço, Rolamentos'],
        [$has_leitura,  'Tempo de leitura',                 'Painel lateral → "Blog — Dados extras" → campo Tempo (ex: 5)'],
    ];

    echo '<style>
    .em-check { display:flex; align-items:flex-start; gap:8px; padding:7px 0; border-bottom:1px solid #f0f0f0; font-size:13px; }
    .em-check:last-child { border-bottom:0; }
    .em-check .icon { font-size:16px; line-height:1.3; flex-shrink:0; }
    .em-check .label { font-weight:600; display:block; }
    .em-check .hint  { color:#888; font-size:12px; margin-top:2px; }
    .em-check--ok .label { color:#1a7c34; }
    .em-check--nok .label { color:#b32d2e; }
    .em-progress { background:#e8f5e9; border-radius:6px; padding:10px 12px; margin-bottom:10px; font-size:13px; }
    .em-progress strong { font-size:15px; }
    </style>';

    $done = count(array_filter(array_column($items, 0)));
    $total = count($items);
    $pct = round($done / $total * 100);
    $color = $pct === 100 ? '#1a7c34' : ($pct >= 60 ? '#7c5c00' : '#b32d2e');

    echo "<div class='em-progress'><strong style='color:{$color}'>{$done}/{$total} itens preenchidos ({$pct}%)</strong><br><small>Complete todos antes de publicar.</small></div>";

    foreach ($items as [$ok, $label, $hint]) {
        $cls  = $ok ? 'em-check--ok' : 'em-check--nok';
        $icon = $ok ? '✅' : '⬜';
        echo "<div class='em-check {$cls}'><span class='icon'>{$icon}</span><div><span class='label'>" . esc_html($label) . "</span><span class='hint'>" . esc_html($hint) . "</span></div></div>";
    }
}

/* ============================================================
   BLOG ADMIN — Coluna "Checklist" na lista de posts
============================================================ */
add_filter('manage_posts_columns', function ($cols) {
    $cols['em_checklist'] = 'Status';
    return $cols;
});

add_action('manage_posts_custom_column', function ($col, $post_id) {
    if ($col !== 'em_checklist') return;
    $ok = has_post_thumbnail($post_id)
       && !empty(get_post_field('post_excerpt', $post_id))
       && !empty(get_the_category($post_id));
    echo $ok
        ? '<span style="color:#1a7c34;font-weight:700">✅ Pronto</span>'
        : '<span style="color:#b32d2e;font-weight:700">⚠ Incompleto</span>';
}, 10, 2);

/* ============================================================
   REWRITE FLUSH (roda apenas uma vez na ativação)
============================================================ */
function emtecorp_activate() { flush_rewrite_rules(); }
register_activation_hook(__FILE__, 'emtecorp_activate');

/* ============================================================
   RD STATION — Script de rastreamento
============================================================ */
add_action('wp_head', function () {
    $token = emtecorp_opt('rd_station_token');
    if (!$token) return;
    ?>
<script type="text/javascript" async>
  !function(e,t,n,i,u,a,c){e.RDStationForms=u,e[u]=e[u]||{},e[u].q=e[u].q||[];
  var r=function(){for(var e=arguments.length,t=new Array(e),n=0;n<e;n++)t[n]=arguments[n];
  e[u].q.push(t)};r.apply(this,arguments);var s=t.createElement(n);s.async=1,s.src=i;
  var f=t.getElementsByTagName(n)[0];f.parentNode.insertBefore(s,f)}
  (window,document,'script','https://d335luupugsy2.cloudfront.net/js/loader-scripts/<?php echo esc_js($token); ?>-rdstation-forms.js','rdstation-forms');
</script>
    <?php
}, 99);

/* ============================================================
   RD STATION — Endpoint AJAX para envio de lead
============================================================ */
add_action('wp_ajax_emtecorp_rd_lead',        'emtecorp_rd_lead_handler');
add_action('wp_ajax_nopriv_emtecorp_rd_lead', 'emtecorp_rd_lead_handler');

function emtecorp_rd_lead_handler() {
    // Verifica nonce
    check_ajax_referer('emtecorp_rd_nonce', 'nonce');

    $token      = emtecorp_opt('rd_station_token');
    $identifier = emtecorp_opt('rd_station_identifier', 'cotacao-site');

    if (!$token) {
        wp_send_json_error(['message' => 'Token RD Station não configurado.']);
    }

    $nome     = sanitize_text_field($_POST['nome']     ?? '');
    $email    = sanitize_email($_POST['email']         ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');
    $empresa  = sanitize_text_field($_POST['empresa']  ?? '');
    $mensagem = sanitize_textarea_field($_POST['mensagem'] ?? '');
    $produto  = sanitize_text_field($_POST['produto']  ?? '');

    if (!$email || !is_email($email)) {
        wp_send_json_error(['message' => 'E-mail inválido.']);
    }

    // Monta identificador com contexto (produto/página se disponível)
    if ($produto) {
        $identifier .= '-' . sanitize_title($produto);
    }

    $payload = [
        'event_type' => 'CONVERSION',
        'event_family' => 'CDP',
        'payload' => [
            'conversion_identifier' => $identifier,
            'name'  => $nome,
            'email' => $email,
            'mobile_phone' => $telefone,
            'company_name' => $empresa,
            'cf_produto_interesse' => $produto,
            'cf_mensagem'          => $mensagem,
            'traffic_source' => 'Site Emtecorp',
        ],
    ];

    $response = wp_remote_post('https://api.rd.services/platform/conversions?api_key=' . urlencode($token), [
        'headers' => ['Content-Type' => 'application/json'],
        'body'    => wp_json_encode($payload),
        'timeout' => 15,
    ]);

    if (is_wp_error($response)) {
        wp_send_json_error(['message' => 'Erro de conexão com RD Station.']);
    }

    $code = wp_remote_retrieve_response_code($response);
    if ($code >= 200 && $code < 300) {
        wp_send_json_success(['message' => 'Lead enviado com sucesso.']);
    } else {
        wp_send_json_error(['message' => 'Erro RD Station: HTTP ' . $code, 'body' => wp_remote_retrieve_body($response)]);
    }
}

/* ============================================================
   RD STATION — Endpoint AJAX newsletter
============================================================ */
add_action('wp_ajax_emtecorp_rd_newsletter',        'emtecorp_rd_newsletter_handler');
add_action('wp_ajax_nopriv_emtecorp_rd_newsletter', 'emtecorp_rd_newsletter_handler');

function emtecorp_rd_newsletter_handler() {
    check_ajax_referer('emtecorp_rd_nonce', 'nonce');

    $token = emtecorp_opt('rd_station_token');
    if (!$token) {
        wp_send_json_error(['message' => 'Token RD Station não configurado.']);
    }

    $nome  = sanitize_text_field($_POST['nome']  ?? '');
    $email = sanitize_email($_POST['email']       ?? '');

    if (!$email || !is_email($email)) {
        wp_send_json_error(['message' => 'E-mail inválido.']);
    }

    $payload = [
        'event_type'   => 'CONVERSION',
        'event_family' => 'CDP',
        'payload' => [
            'conversion_identifier' => 'newsletter-site',
            'name'  => $nome,
            'email' => $email,
            'tags'  => ['newsletter'],
        ],
    ];

    $response = wp_remote_post('https://api.rd.services/platform/conversions?api_key=' . urlencode($token), [
        'headers' => ['Content-Type' => 'application/json'],
        'body'    => wp_json_encode($payload),
        'timeout' => 15,
    ]);

    if (is_wp_error($response)) {
        wp_send_json_error(['message' => 'Erro de conexão.']);
    }

    $code = wp_remote_retrieve_response_code($response);
    if ($code >= 200 && $code < 300) {
        wp_send_json_success(['message' => 'Obrigado! Você está na lista.']);
    } else {
        wp_send_json_error(['message' => 'Erro ao cadastrar. Tente novamente.']);
    }
}

/* ============================================================
   RD STATION — Injeta nonce, ajaxurl e JS do newsletter no frontend
============================================================ */
add_action('wp_enqueue_scripts', function () {
    wp_localize_script('emtecorp-main', 'emtecorp_ajax', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('emtecorp_rd_nonce'),
        'rd_ok' => !empty(emtecorp_opt('rd_station_token')),
    ]);
}, 20);

add_action('wp_footer', function () { ?>
<script>
(function() {
  var form = document.getElementById('form-newsletter');
  if (!form) return;
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    var msg = form.querySelector('.form-newsletter__msg');
    var btn = form.querySelector('button');
    if (!form.email.value) return;

    btn.disabled = true;
    btn.textContent = 'Enviando…';

    var fd = new FormData();
    fd.append('action', 'emtecorp_rd_newsletter');
    fd.append('nonce',  typeof emtecorp_ajax !== 'undefined' ? emtecorp_ajax.nonce : '');
    fd.append('nome',   form.nome.value);
    fd.append('email',  form.email.value);

    fetch(typeof emtecorp_ajax !== 'undefined' ? emtecorp_ajax.url : '/wp-admin/admin-ajax.php', {
      method: 'POST', body: fd
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
      msg.textContent = data.data && data.data.message ? data.data.message : (data.success ? 'Obrigado! ✓' : 'Erro. Tente novamente.');
      msg.style.color = data.success ? '#7bd88f' : '#e74c3c';
      if (data.success) { form.nome.value = ''; form.email.value = ''; }
      btn.disabled = false;
      btn.textContent = 'Quero receber';
    })
    .catch(function() {
      msg.textContent = 'Erro de conexão. Tente novamente.';
      msg.style.color = '#e74c3c';
      btn.disabled = false;
      btn.textContent = 'Quero receber';
    });
  });
})();
</script>
<?php }, 20);
