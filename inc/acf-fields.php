<?php
defined('ABSPATH') || exit;

add_action('acf/init', 'emtecorp_register_acf_fields');
function emtecorp_register_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) return;

    /* ============================================================
       1. CONFIGURAÇÕES GLOBAIS (Options Page)
    ============================================================ */
    acf_add_local_field_group([
        'key'    => 'group_opcoes_globais',
        'title'  => 'Configurações Globais',
        'fields' => [

            // ---- Contato ----
            ['key'=>'field_telefone',         'label'=>'Telefone (com DDI)',    'name'=>'telefone',          'type'=>'text',  'default_value'=>'551621113666',         'instructions'=>'Somente números. Ex: 551621113666'],
            ['key'=>'field_telefone_exibicao','label'=>'Telefone (exibição)',   'name'=>'telefone_exibicao', 'type'=>'text',  'default_value'=>'(16) 2111-3666'],
            ['key'=>'field_whatsapp_numero',  'label'=>'WhatsApp (com DDI)',    'name'=>'whatsapp_numero',   'type'=>'text',  'default_value'=>'551621113666'],
            ['key'=>'field_email',            'label'=>'E-mail',                'name'=>'email',             'type'=>'email', 'default_value'=>'vendas2@emtecorp.com.br'],
            ['key'=>'field_endereco',         'label'=>'Endereço (HTML ok)',    'name'=>'endereco',          'type'=>'textarea','default_value'=>"R. Coelho Neto, 379\nCampos Elísios · Ribeirão Preto/SP\nCEP 14080-630", 'rows'=>3],
            ['key'=>'field_horario',          'label'=>'Horário de atendimento','name'=>'horario',           'type'=>'text',  'default_value'=>'Segunda a sexta, das 08:00 às 17:30'],

            // ---- Redes sociais ----
            ['key'=>'field_instagram_url',    'label'=>'Instagram URL',  'name'=>'instagram_url',   'type'=>'url'],
            ['key'=>'field_facebook_url',     'label'=>'Facebook URL',   'name'=>'facebook_url',    'type'=>'url'],
            ['key'=>'field_linkedin_url',     'label'=>'LinkedIn URL',   'name'=>'linkedin_url',    'type'=>'url'],
            ['key'=>'field_youtube_url',      'label'=>'YouTube URL',    'name'=>'youtube_url',     'type'=>'url'],
            ['key'=>'field_tiktok_url',       'label'=>'TikTok URL',     'name'=>'tiktok_url',      'type'=>'url'],

            // ---- Rodapé ----
            ['key'=>'field_razao_social',     'label'=>'Razão social',      'name'=>'razao_social',    'type'=>'text', 'default_value'=>'Emtecorp Esferas e Componentes Ltda'],
            ['key'=>'field_footer_descricao', 'label'=>'Texto rodapé',      'name'=>'footer_descricao','type'=>'textarea','default_value'=>'Importadora e distribuidora de esferas de aço, rolamentos e componentes industriais. Fundada em 1954 em Casa Branca/SP, hoje em Ribeirão Preto, atendendo todo o Brasil.','rows'=>3],
            ['key'=>'field_footer_tagline',   'label'=>'Tagline rodapé',    'name'=>'footer_tagline',  'type'=>'text', 'default_value'=>'EST. 1954 · RIBEIRÃO PRETO · BRASIL'],

            // ---- Status bar ----
            ['key'=>'field_sb1','label'=>'Status Bar — Item 1','name'=>'status_bar_1','type'=>'text','default_value'=>'Pronta entrega · envio imediato em até 1 dia útil'],
            ['key'=>'field_sb2','label'=>'Status Bar — Item 2','name'=>'status_bar_2','type'=>'text','default_value'=>'Estoque próprio em Ribeirão Preto/SP'],
            ['key'=>'field_sb3','label'=>'Status Bar — Item 3','name'=>'status_bar_3','type'=>'text','default_value'=>'Atendemos todo o Brasil'],
            ['key'=>'field_sb4','label'=>'Status Bar — Item 4','name'=>'status_bar_4','type'=>'text','default_value'=>'Seg–sex · 08:00–17:30'],

            // ---- Formulário ----
            ['key'=>'field_cf7_cotacao_id','label'=>'Contact Form 7 — ID do formulário de cotação','name'=>'cf7_cotacao_id','type'=>'text','instructions'=>'Deixe vazio para usar o formulário via WhatsApp padrão'],

            // ---- RD Station ----
            ['key'=>'field_rd_token','label'=>'RD Station — Token Público','name'=>'rd_station_token','type'=>'text','instructions'=>'RD Station → Configurações → Integração → Dados da conta → Token Público'],
            ['key'=>'field_rd_identifier','label'=>'RD Station — Identificador do formulário','name'=>'rd_station_identifier','type'=>'text','default_value'=>'cotacao-site','instructions'=>'Identificador livre para a conversão aparecer no RD. Ex: cotacao-site'],

            // ---- Homepage: Hero ----
            ['key'=>'field_home_hero_eyebrow', 'label'=>'Home Hero — Eyebrow',     'name'=>'home_hero_eyebrow','type'=>'text','default_value'=>'72 anos · ISO 9001 · Estoque próprio'],
            ['key'=>'field_home_hero_h1',      'label'=>'Home Hero — Título (H1)', 'name'=>'home_hero_h1',    'type'=>'text','default_value'=>'Componentes que não param.','instructions'=>'Use <em>palavra</em> para itálico/destaque'],
            ['key'=>'field_home_hero_lead',    'label'=>'Home Hero — Lead',        'name'=>'home_hero_lead',  'type'=>'textarea','rows'=>2,'default_value'=>'Esferas de aço, rolamentos, mancais, ímãs e microesferas com pronta entrega de Ribeirão Preto para todo o Brasil.'],
            ['key'=>'field_home_hero_cta1',    'label'=>'Home Hero — Botão 1',     'name'=>'home_hero_cta1',  'type'=>'text','default_value'=>'Solicitar cotação'],
            ['key'=>'field_home_hero_cta2',    'label'=>'Home Hero — Botão 2',     'name'=>'home_hero_cta2',  'type'=>'text','default_value'=>'Ver produtos'],
            ['key'=>'field_home_hero_spec1_label','label'=>'Home Hero — Destaque 1 Rótulo','name'=>'home_hero_spec1_label','type'=>'text','default_value'=>'Diâmetros'],
            ['key'=>'field_home_hero_spec1',   'label'=>'Home Hero — Destaque 1 Valor', 'name'=>'home_hero_spec1', 'type'=>'text','default_value'=>'1–127 mm'],
            ['key'=>'field_home_hero_spec2_label','label'=>'Home Hero — Destaque 2 Rótulo','name'=>'home_hero_spec2_label','type'=>'text','default_value'=>'Precisão'],
            ['key'=>'field_home_hero_spec2',   'label'=>'Home Hero — Destaque 2 Valor', 'name'=>'home_hero_spec2', 'type'=>'text','default_value'=>'G10 → G2000'],
            ['key'=>'field_home_hero_spec3_label','label'=>'Home Hero — Destaque 3 Rótulo','name'=>'home_hero_spec3_label','type'=>'text','default_value'=>'Ligas'],
            ['key'=>'field_home_hero_spec3',   'label'=>'Home Hero — Destaque 3 Valor', 'name'=>'home_hero_spec3', 'type'=>'text','default_value'=>'6 aços'],
            ['key'=>'field_home_hero_spec4_label','label'=>'Home Hero — Destaque 4 Rótulo','name'=>'home_hero_spec4_label','type'=>'text','default_value'=>'Envio imediato'],
            ['key'=>'field_home_hero_spec4',   'label'=>'Home Hero — Destaque 4 Valor', 'name'=>'home_hero_spec4', 'type'=>'text','default_value'=>'≤ 1 dia útil'],
            ['key'=>'field_home_hero_imagem',  'label'=>'Home Hero — Imagem de fundo',      'name'=>'home_hero_imagem','type'=>'image','return_format'=>'array','preview_size'=>'medium','instructions'=>'📐 Tamanho ideal: 1920 × 1080 px (proporção 16:9) | Formato: .webp ou .jpg | Peso máximo: 300 KB | A imagem cobre toda a tela e fica escurecida por um overlay — prefira fotos com área escura na esquerda para não cobrir o texto.'],

            // ---- Homepage: Seção Qualidade ----
            ['key'=>'field_home_quality_eyebrow','label'=>'Qualidade — Eyebrow','name'=>'home_quality_eyebrow','type'=>'text','default_value'=>'Padrão de qualidade'],
            ['key'=>'field_home_quality_h2',    'label'=>'Qualidade — Título', 'name'=>'home_quality_h2',   'type'=>'text','default_value'=>'72 anos de padrão de qualidade.','instructions'=>'Use <em>palavra</em> para itálico'],
            ['key'=>'field_home_quality_texto',  'label'=>'Qualidade — Texto',  'name'=>'home_quality_texto','type'=>'textarea','rows'=>3,'default_value'=>'72 anos fornecendo componentes para indústria, agricultura, bike, moagem e aplicações de precisão. Certificação ISO 9001 e estoque próprio para entrega imediata.'],
            ['key'=>'field_home_quality_imagem', 'label'=>'Qualidade — Imagem', 'name'=>'home_quality_imagem','type'=>'image','return_format'=>'array','preview_size'=>'medium','instructions'=>'📐 Tamanho ideal: 900 × 675 px (proporção 4:3) | Formato: .webp ou .jpg | Peso máximo: 150 KB'],

            // ---- Homepage: Seção Produtos ----
            ['key'=>'field_home_produtos_h2','label'=>'Produtos — Título','name'=>'home_produtos_h2','type'=>'text','default_value'=>'Do micro ao industrial.','instructions'=>'Use <em>palavra</em> para itálico'],

            // ---- Homepage: Carrossel promo ----
            [
                'key'          => 'field_home_promo_slides',
                'label'        => 'Carrossel promo — Slides',
                'name'         => 'home_promo_slides',
                'type'         => 'repeater',
                'min'          => 0,
                'max'          => 10,
                'layout'       => 'block',
                'button_label' => 'Adicionar slide',
                'sub_fields'   => [
                    ['key'=>'field_promo_imagem',    'label'=>'Imagem',                    'name'=>'imagem',    'type'=>'image','return_format'=>'array','preview_size'=>'medium','instructions'=>'📐 1600 × 900 px | .webp ou .jpg | máx. 300 KB'],
                    ['key'=>'field_promo_video_url', 'label'=>'URL embed YouTube (opcional, substitui imagem)', 'name'=>'video_url','type'=>'url'],
                    ['key'=>'field_promo_tag',       'label'=>'Tag / Eyebrow',              'name'=>'tag',       'type'=>'text'],
                    ['key'=>'field_promo_titulo',    'label'=>'Título (use <em> para itálico)', 'name'=>'titulo', 'type'=>'text'],
                    ['key'=>'field_promo_texto',     'label'=>'Texto',                      'name'=>'texto',     'type'=>'textarea','rows'=>2],
                    ['key'=>'field_promo_cta1_label','label'=>'Botão 1 — Texto',            'name'=>'cta1_label','type'=>'text'],
                    ['key'=>'field_promo_cta1_href', 'label'=>'Botão 1 — Link',             'name'=>'cta1_href', 'type'=>'text'],
                    ['key'=>'field_promo_cta2_label','label'=>'Botão 2 — Texto (opcional)', 'name'=>'cta2_label','type'=>'text'],
                    ['key'=>'field_promo_cta2_href', 'label'=>'Botão 2 — Link (opcional)',  'name'=>'cta2_href', 'type'=>'text'],
                ],
            ],

            // ---- Homepage: Depoimentos ----
            [
                'key'        => 'field_home_depoimentos',
                'label'      => 'Depoimentos de clientes',
                'name'       => 'home_depoimentos',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 10,
                'layout'     => 'block',
                'button_label' => 'Adicionar depoimento',
                'sub_fields' => [
                    ['key'=>'field_dep_nome',  'label'=>'Nome',    'name'=>'nome',  'type'=>'text'],
                    ['key'=>'field_dep_cargo', 'label'=>'Cargo / Empresa','name'=>'cargo', 'type'=>'text'],
                    ['key'=>'field_dep_texto', 'label'=>'Depoimento','name'=>'texto','type'=>'textarea','rows'=>3],
                    ['key'=>'field_dep_nota',  'label'=>'Nota (1–5)','name'=>'nota', 'type'=>'number','default_value'=>5,'min'=>1,'max'=>5],
                ],
            ],

            // ---- Homepage: Cotação ----
            ['key'=>'field_home_cotacao_h2','label'=>'Cotação — Título','name'=>'home_cotacao_h2','type'=>'text','default_value'=>'Precisa de um componente? A gente resolve.','instructions'=>'Use <em>palavra</em> para itálico'],
        ],
        'location' => [[['param'=>'options_page','operator'=>'==','value'=>'emtecorp-options']]],
    ]);

    /* ============================================================
       2. CATÁLOGO (CPT)
    ============================================================ */
    acf_add_local_field_group([
        'key'    => 'group_catalogo',
        'title'  => 'Dados do Catálogo',
        'fields' => [
            [
                'key'           => 'field_pdf_file',
                'label'         => 'Arquivo PDF',
                'name'          => 'pdf_file',
                'type'          => 'file',
                'return_format' => 'array',
                'library'       => 'all',
                'mime_types'    => 'pdf',
                'instructions'  => 'Faça upload do PDF do catálogo',
            ],
            [
                'key'          => 'field_catalogo_subtitulo',
                'label'        => 'Subtítulo (exibido embaixo do nome)',
                'name'         => 'subtitulo',
                'type'         => 'text',
                'instructions' => 'Ex: CROMO · CARBONO · INOX · TUNGSTÊNIO',
            ],
        ],
        'location' => [[['param'=>'post_type','operator'=>'==','value'=>'catalogo']]],
    ]);

    /* ============================================================
       3. PRODUTO (CPT)
    ============================================================ */
    acf_add_local_field_group([
        'key'    => 'group_produto',
        'title'  => 'Dados do Produto',
        'fields' => [
            ['key'=>'field_prod_subtitulo_menu','label'=>'Subtítulo no menu','name'=>'subtitulo_menu','type'=>'text','instructions'=>'Ex: CROMO · INOX · CARBONO'],
            ['key'=>'field_prod_eyebrow',       'label'=>'Eyebrow (hero)',   'name'=>'eyebrow',      'type'=>'text'],
            [
                'key'           => 'field_prod_hero_slides',
                'label'         => 'Slideshow do hero (imagens)',
                'name'          => 'hero_slides',
                'type'          => 'gallery',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Selecione as fotos do slideshow. Arraste para reordenar. | 📐 Tamanho ideal: 900 × 675 px (proporção 4:3) | Formato: .webp ou .jpg | Peso máximo: 150 KB por imagem',
                'min'           => 1,
            ],
            ['key'=>'field_prod_spec_1_label','label'=>'Spec 1 — Label','name'=>'spec_1_label','type'=>'text','default_value'=>'Material'],
            ['key'=>'field_prod_spec_1_valor','label'=>'Spec 1 — Valor','name'=>'spec_1_valor','type'=>'text'],
            ['key'=>'field_prod_spec_2_label','label'=>'Spec 2 — Label','name'=>'spec_2_label','type'=>'text','default_value'=>'Diâmetro'],
            ['key'=>'field_prod_spec_2_valor','label'=>'Spec 2 — Valor','name'=>'spec_2_valor','type'=>'text'],
            ['key'=>'field_prod_spec_3_label','label'=>'Spec 3 — Label','name'=>'spec_3_label','type'=>'text','default_value'=>'Norma'],
            ['key'=>'field_prod_spec_3_valor','label'=>'Spec 3 — Valor','name'=>'spec_3_valor','type'=>'text'],
            ['key'=>'field_prod_spec_4_label','label'=>'Spec 4 — Label','name'=>'spec_4_label','type'=>'text','default_value'=>'Certificação'],
            ['key'=>'field_prod_spec_4_valor','label'=>'Spec 4 — Valor','name'=>'spec_4_valor','type'=>'text','default_value'=>'ISO 9001'],
            [
                'key'           => 'field_prod_catalogo',
                'label'         => 'Catálogo PDF relacionado',
                'name'          => 'catalogo_relacionado',
                'type'          => 'post_object',
                'post_type'     => ['catalogo'],
                'return_format' => 'id',
                'allow_null'    => 1,
                'instructions'  => 'Selecione o catálogo que aparece no botão de download',
            ],
        ],
        'location' => [[['param'=>'post_type','operator'=>'==','value'=>'produto']]],
    ]);

    /* ============================================================
       4. SEGMENTO (CPT)
    ============================================================ */
    acf_add_local_field_group([
        'key'    => 'group_segmento',
        'title'  => 'Dados do Segmento',
        'fields' => [
            ['key'=>'field_seg_subtitulo_menu','label'=>'Subtítulo no menu','name'=>'subtitulo_menu','type'=>'text','instructions'=>'Ex: BICICLETAS · MOTOS'],
            ['key'=>'field_seg_eyebrow',       'label'=>'Eyebrow (hero)',   'name'=>'eyebrow',      'type'=>'text'],
            [
                'key'           => 'field_seg_hero_slides',
                'label'         => 'Slideshow do hero (imagens)',
                'name'          => 'hero_slides',
                'type'          => 'gallery',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Selecione as fotos. Arraste para reordenar. | 📐 Tamanho ideal: 900 × 675 px (proporção 4:3) | Formato: .webp ou .jpg | Peso máximo: 150 KB por imagem',
                'min'           => 0,
            ],
            ['key'=>'field_seg_produtos_relacionados','label'=>'Produtos relacionados','name'=>'produtos_relacionados','type'=>'post_object','post_type'=>['produto'],'return_format'=>'id','multiple'=>1,'allow_null'=>1,'instructions'=>'Selecione os produtos que aparecem nos mcards desta página'],
        ],
        'location' => [[['param'=>'post_type','operator'=>'==','value'=>'segmento']]],
    ]);

    /* ============================================================
       5. PÁGINA EMPRESA
    ============================================================ */
    acf_add_local_field_group([
        'key'    => 'group_empresa',
        'title'  => 'Empresa — Linha do Tempo',
        'fields' => [
            ['key'=>'field_emp_slide1_titulo','label'=>'Slide 1 — Título','name'=>'emp_slide1_titulo','type'=>'text','default_value'=>'1954'],
            ['key'=>'field_emp_slide1_texto', 'label'=>'Slide 1 — Texto', 'name'=>'emp_slide1_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Fundada em Casa Branca/SP como importadora de componentes industriais.'],
            ['key'=>'field_emp_slide1_imagem','label'=>'Slide 1 — Imagem (opcional)','name'=>'emp_slide1_imagem','type'=>'image','return_format'=>'array','allow_null'=>1],

            ['key'=>'field_emp_slide2_titulo','label'=>'Slide 2 — Título','name'=>'emp_slide2_titulo','type'=>'text','default_value'=>'Marcas'],
            ['key'=>'field_emp_slide2_texto', 'label'=>'Slide 2 — Texto', 'name'=>'emp_slide2_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Representação de marcas líderes mundiais em esferas e componentes.'],
            ['key'=>'field_emp_slide2_imagem','label'=>'Slide 2 — Imagem (opcional)','name'=>'emp_slide2_imagem','type'=>'image','return_format'=>'array','allow_null'=>1],

            ['key'=>'field_emp_slide3_titulo','label'=>'Slide 3 — Título','name'=>'emp_slide3_titulo','type'=>'text','default_value'=>'72 anos'],
            ['key'=>'field_emp_slide3_texto', 'label'=>'Slide 3 — Texto', 'name'=>'emp_slide3_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Mais de 7 décadas de experiência no mercado de componentes industriais.'],
            ['key'=>'field_emp_slide3_imagem','label'=>'Slide 3 — Imagem (opcional)','name'=>'emp_slide3_imagem','type'=>'image','return_format'=>'array','allow_null'=>1],

            ['key'=>'field_emp_slide4_titulo','label'=>'Slide 4 — Título','name'=>'emp_slide4_titulo','type'=>'text','default_value'=>'Energia solar'],
            ['key'=>'field_emp_slide4_texto', 'label'=>'Slide 4 — Texto', 'name'=>'emp_slide4_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Planta industrial com geração própria de energia solar.'],
            ['key'=>'field_emp_slide4_imagem','label'=>'Slide 4 — Imagem (opcional)','name'=>'emp_slide4_imagem','type'=>'image','return_format'=>'array','allow_null'=>1],

            ['key'=>'field_emp_slide5_titulo','label'=>'Slide 5 — Título','name'=>'emp_slide5_titulo','type'=>'text','default_value'=>'ISO 9001'],
            ['key'=>'field_emp_slide5_texto', 'label'=>'Slide 5 — Texto', 'name'=>'emp_slide5_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Certificação ISO 9001 garantindo qualidade em todos os processos.'],
            ['key'=>'field_emp_slide5_imagem','label'=>'Slide 5 — Imagem (opcional)','name'=>'emp_slide5_imagem','type'=>'image','return_format'=>'array','allow_null'=>1],
        ],
        'location' => [[['param'=>'page_template','operator'=>'==','value'=>'page-empresa.php']]],
    ]);

    /* ============================================================
       6. PÁGINA FAQ
    ============================================================ */
    // Monta os campos: pergunta 1 + resposta 1, pergunta 2 + resposta 2, ...
    $faq_fields = [
        ['key'=>'field_faq_hero_imagem','label'=>'Imagem do hero','name'=>'faq_hero_imagem','type'=>'image','return_format'=>'array','instructions'=>'Foto que aparece no card à direita do título | 📐 Tamanho ideal: 900 × 675 px (proporção 4:3) | Formato: .webp ou .jpg | Peso máximo: 150 KB'],
    ];
    for ($i = 1; $i <= 15; $i++) {
        $faq_fields[] = ['key'=>"field_faq_q{$i}_pergunta",'label'=>"Pergunta {$i}",'name'=>"faq_q{$i}_pergunta",'type'=>'text','wrapper'=>['width'=>'100']];
        $faq_fields[] = ['key'=>"field_faq_q{$i}_resposta",'label'=>"Resposta {$i}",'name'=>"faq_q{$i}_resposta",'type'=>'textarea','rows'=>3,'instructions'=>'Deixe em branco para não exibir esta pergunta'];
    }
    acf_add_local_field_group([
        'key'    => 'group_faq',
        'title'  => 'FAQ — Perguntas e Respostas',
        'fields' => $faq_fields,
        'location' => [[['param'=>'page_template','operator'=>'==','value'=>'page-faq.php']]],
    ]);

    /* ============================================================
       7. POSTS DO BLOG — campos extras
    ============================================================ */
    acf_add_local_field_group([
        'key'    => 'group_post_blog',
        'title'  => 'Blog — Dados extras',
        'fields' => [
            ['key'=>'field_blog_tempo_leitura','label'=>'Tempo de leitura (min)','name'=>'tempo_leitura','type'=>'number','default_value'=>5,'min'=>1,'max'=>60],
        ],
        'location' => [[['param'=>'post_type','operator'=>'==','value'=>'post']]],
    ]);
}
