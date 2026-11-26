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
            ['key'=>'field_home_hero_eyebrow', 'label'=>'Home Hero — Eyebrow', 'name'=>'home_hero_eyebrow','type'=>'text','default_value'=>'72 anos · ISO 9001 · Estoque próprio'],
            ['key'=>'field_home_hero_h1',      'label'=>'Home Hero — Título (H1)','name'=>'home_hero_h1',  'type'=>'text','default_value'=>'Componentes que não param.'],
            ['key'=>'field_home_hero_lead',    'label'=>'Home Hero — Lead',     'name'=>'home_hero_lead',  'type'=>'textarea','rows'=>2,'default_value'=>'Esferas de aço, rolamentos, mancais, ímãs e microesferas com pronta entrega de Ribeirão Preto para todo o Brasil.'],
            ['key'=>'field_home_hero_imagem',  'label'=>'Home Hero — Imagem',   'name'=>'home_hero_imagem','type'=>'image','return_format'=>'array','preview_size'=>'medium'],

            // ---- Homepage: Seção Qualidade ----
            ['key'=>'field_home_quality_h2',    'label'=>'Qualidade — Título','name'=>'home_quality_h2',   'type'=>'text','default_value'=>'72 anos de padrão de qualidade.'],
            ['key'=>'field_home_quality_texto',  'label'=>'Qualidade — Texto', 'name'=>'home_quality_texto','type'=>'textarea','rows'=>3],
            ['key'=>'field_home_quality_imagem', 'label'=>'Qualidade — Imagem','name'=>'home_quality_imagem','type'=>'image','return_format'=>'array','preview_size'=>'medium'],

            // ---- Homepage: Cotação ----
            ['key'=>'field_home_cotacao_h2','label'=>'Cotação — Título','name'=>'home_cotacao_h2','type'=>'text','default_value'=>'Precisa de um componente? A gente resolve.'],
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
                'instructions'  => 'Selecione as fotos do slideshow. Arraste para reordenar.',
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
                'instructions'  => 'Selecione as fotos. Arraste para reordenar.',
                'min'           => 1,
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

            ['key'=>'field_emp_slide3_titulo','label'=>'Slide 3 — Título','name'=>'emp_slide3_titulo','type'=>'text','default_value'=>'72 anos'],
            ['key'=>'field_emp_slide3_texto', 'label'=>'Slide 3 — Texto', 'name'=>'emp_slide3_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Mais de 7 décadas de experiência no mercado de componentes industriais.'],

            ['key'=>'field_emp_slide4_titulo','label'=>'Slide 4 — Título','name'=>'emp_slide4_titulo','type'=>'text','default_value'=>'Energia solar'],
            ['key'=>'field_emp_slide4_texto', 'label'=>'Slide 4 — Texto', 'name'=>'emp_slide4_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Planta industrial com geração própria de energia solar.'],

            ['key'=>'field_emp_slide5_titulo','label'=>'Slide 5 — Título','name'=>'emp_slide5_titulo','type'=>'text','default_value'=>'ISO 9001'],
            ['key'=>'field_emp_slide5_texto', 'label'=>'Slide 5 — Texto', 'name'=>'emp_slide5_texto', 'type'=>'textarea','rows'=>2,'default_value'=>'Certificação ISO 9001 garantindo qualidade em todos os processos.'],
        ],
        'location' => [[['param'=>'page_template','operator'=>'==','value'=>'page-empresa.php']]],
    ]);

    /* ============================================================
       6. PÁGINA FAQ
    ============================================================ */
    acf_add_local_field_group([
        'key'    => 'group_faq',
        'title'  => 'FAQ — Conteúdo',
        'fields' => [
            ['key'=>'field_faq_hero_imagem','label'=>'Imagem do hero','name'=>'faq_hero_imagem','type'=>'image','return_format'=>'array','instructions'=>'Foto que aparece no card à direita do título'],
            // Perguntas (fixas — até 20)
            ...array_map(fn($i) => [
                'key'   => "field_faq_q{$i}_pergunta",
                'label' => "Pergunta {$i}",
                'name'  => "faq_q{$i}_pergunta",
                'type'  => 'text',
            ], range(1, 10)),
            ...array_map(fn($i) => [
                'key'   => "field_faq_q{$i}_resposta",
                'label' => "Resposta {$i}",
                'name'  => "faq_q{$i}_resposta",
                'type'  => 'textarea',
                'rows'  => 3,
            ], range(1, 10)),
        ],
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
