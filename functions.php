<?php
/**
 * Emtecorp v2 — tema "Precision Industrial".
 *
 * Tudo o que a equipe precisa editar sem código:
 *  - Aparência › Personalizar › "Emtecorp — Contato e números": telefone, WhatsApp, e-mail,
 *    endereço, horário, redes sociais, números da faixa de prova, textos do topo da home.
 *  - Banners (menu lateral): slides do carrossel da home, com imagem desktop/mobile e agendamento.
 *  - Catálogos (menu lateral): PDFs da Central de catálogos e dos blocos de download.
 *  - Aparência › Menus: menu principal e menu do rodapé.
 *  - Páginas e Posts: conteúdo no editor de blocos (posts no layout de artigo v2).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EMT_VERSION', '2.0.0' );

// Load additional theme helpers (emtecorp_opt, CPTs, ACF setup, etc.)
if ( file_exists( get_template_directory() . '/inc/functions.php' ) ) {
	require_once get_template_directory() . '/inc/functions.php';
}

/**
 * Card-size and description override for each produto slug.
 * size: 'xl', 'wide', or '' (normal). desc: texto para cards xl/wide.
 * chips: pipe-separated, substitui subtitulo_menu.
 */
function emt_produto_bento_config( $slug ) {
	$cfg = array(
		'esferas-de-aco'      => array( 'size' => 'xl', 'desc' => 'Cromo, inox, carbono, tungstênio, alumínio e plástico. Centenas de medidas em estoque, em milímetros e polegadas.', 'chips' => '1–127 mm|G10 → G1000|AISI 52100|304 · 316 · 420 · 440C' ),
		'mancal-de-rolamento' => array( 'size' => '',   'desc' => '', 'chips' => 'UCP|UCF|UCFL' ),
		'bike-e-moto'         => array( 'size' => 'wide', 'desc' => 'Rolamentos, movimentos central e de direção, câmaras de ar, kits de relação e colares.', 'chips' => 'STS PARTS|FANN' ),
	);
	return isset( $cfg[ $slug ] ) ? $cfg[ $slug ] : array( 'size' => '', 'desc' => '', 'chips' => '' );
}

/* -------------------------------------------------------------------------
 * Setup
 * ---------------------------------------------------------------------- */
function emt_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/v2.css' );
	// Tipografia padronizada no editor: só as fontes do design system (PLANO-V2.md, fase 7.1).
	add_theme_support( 'disable-custom-font-sizes' );
	add_theme_support( 'editor-font-sizes', array() );

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'emtecorp' ),
			'footer'  => __( 'Menu do rodapé', 'emtecorp' ),
		)
	);
}
add_action( 'after_setup_theme', 'emt_setup' );

function emt_assets() {
	$dir = get_template_directory_uri() . '/assets';
	wp_enqueue_style( 'emt-fonts', 'https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'emt-v2', $dir . '/css/v2.css', array(), EMT_VERSION );
	wp_enqueue_script( 'emt-v2', $dir . '/js/v2.js', array(), EMT_VERSION, true );
	wp_script_add_data( 'emt-v2', 'strategy', 'defer' );
}
add_action( 'wp_enqueue_scripts', 'emt_assets' );

/* -------------------------------------------------------------------------
 * Global options (Customizer)
 * ---------------------------------------------------------------------- */
function emt_defaults() {
	return array(
		'phone'        => '(16) 2111-3666',
		'phone_raw'    => '551621113666',
		'email'        => 'vendas2@emtecorp.com.br',
		'address'      => 'R. Coelho Neto, 379 · Campos Elísios · Ribeirão Preto/SP',
		'cep'          => '14080-630',
		'hours'        => 'Segunda a sexta, das 08:00 às 17:30',
		'hours_short'  => 'Seg–sex · 08:00–17:30',
		'instagram'    => 'https://www.instagram.com/emtecorpesferas/',
		'facebook'     => 'https://www.facebook.com/emtecorp',
		'linkedin'     => 'https://www.linkedin.com/company/emtecorp-esferas-e-componentes-ltda/',
		'youtube'      => 'https://www.youtube.com/channel/UC2EEiY6zUJo3d3WU9exhk3Q',
		'x'            => 'https://x.com/EEsferas',
		'years'        => '70',
		'rating'       => '5,0',
		'reviews'      => '214',
		'hero_eyebrow' => 'Desde 1954 · Ribeirão Preto/SP',
		'hero_title'   => 'Precisão em <em>esferas de aço</em> para quem não pode parar a produção.',
		'hero_lead'    => 'Esferas, rolamentos e componentes industriais com estoque de centenas de toneladas e envio imediato em até 1 dia útil — do protótipo ao volume de linha.',
		'hero_image'   => '',
		'head_scripts' => '',
		'foot_scripts' => '',
	);
}

/** Read a global option (Customizer value, falling back to the default). */
function emt_opt( $key ) {
	$d = emt_defaults();
	return get_theme_mod( 'emt_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function emt_wa_url( $text = '' ) {
	return 'https://wa.me/' . preg_replace( '/\D/', '', emt_opt( 'phone_raw' ) ) . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

function emt_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'emt_contact', array( 'title' => __( 'Emtecorp — Contato e números', 'emtecorp' ), 'priority' => 30 ) );
	$wp_customize->add_section( 'emt_home', array( 'title' => __( 'Emtecorp — Topo da home', 'emtecorp' ), 'priority' => 31 ) );
	$wp_customize->add_section( 'emt_scripts', array( 'title' => __( 'Emtecorp — Scripts (GTM, GA4, Pixel)', 'emtecorp' ), 'priority' => 32 ) );

	$fields = array(
		'emt_contact' => array(
			'phone'       => 'Telefone (exibição)',
			'phone_raw'   => 'WhatsApp (só números, com DDI)',
			'email'       => 'E-mail comercial',
			'address'     => 'Endereço',
			'cep'         => 'CEP',
			'hours'       => 'Horário de atendimento',
			'hours_short' => 'Horário (versão curta, barra superior)',
			'instagram'   => 'Instagram (URL)',
			'facebook'    => 'Facebook (URL)',
			'linkedin'    => 'LinkedIn (URL)',
			'youtube'     => 'YouTube (URL)',
			'x'           => 'X / Twitter (URL)',
			'years'       => 'Anos de mercado',
			'rating'      => 'Nota no Google',
			'reviews'     => 'Total de avaliações no Google',
		),
		'emt_home'    => array(
			'hero_eyebrow' => 'Sobretítulo',
			'hero_title'   => 'Título (use <em>…</em> para o destaque cromado)',
			'hero_lead'    => 'Texto de apoio',
		),
	);
	$d = emt_defaults();
	foreach ( $fields as $section => $items ) {
		foreach ( $items as $key => $label ) {
			$wp_customize->add_setting( 'emt_' . $key, array( 'default' => $d[ $key ], 'sanitize_callback' => 'wp_kses_post' ) );
			$wp_customize->add_control( 'emt_' . $key, array( 'label' => $label, 'section' => $section, 'type' => 'hero_title' === $key || 'hero_lead' === $key ? 'textarea' : 'text' ) );
		}
	}
	$wp_customize->add_setting( 'emt_hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'emt_hero_image', array( 'label' => 'Imagem de fundo do topo', 'section' => 'emt_home' ) ) );

	foreach ( array( 'head_scripts' => 'Scripts no <head>', 'foot_scripts' => 'Scripts antes de </body>' ) as $key => $label ) {
		$wp_customize->add_setting( 'emt_' . $key, array( 'default' => '', 'sanitize_callback' => 'emt_raw' ) );
		$wp_customize->add_control( 'emt_' . $key, array( 'label' => $label, 'section' => 'emt_scripts', 'type' => 'textarea' ) );
	}
}
add_action( 'customize_register', 'emt_customize_register' );

function emt_raw( $v ) {
	return current_user_can( 'unfiltered_html' ) ? $v : wp_kses_post( $v );
}
add_action( 'wp_head', function () { echo emt_opt( 'head_scripts' ); }, 99 ); // phpcs:ignore
add_action( 'wp_footer', function () { echo emt_opt( 'foot_scripts' ); }, 99 ); // phpcs:ignore

/* -------------------------------------------------------------------------
 * Post types: Banners and Catálogos
 * ---------------------------------------------------------------------- */
function emt_post_types() {
	register_post_type(
		'emt_banner',
		array(
			'label'         => 'Banners',
			'labels'        => array( 'singular_name' => 'Banner', 'add_new_item' => 'Novo banner', 'edit_item' => 'Editar banner' ),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-images-alt2',
			'menu_position' => 21,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
	register_post_type(
		'emt_catalogo',
		array(
			'label'         => 'Catálogos',
			'labels'        => array( 'singular_name' => 'Catálogo', 'add_new_item' => 'Novo catálogo', 'edit_item' => 'Editar catálogo' ),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-media-document',
			'menu_position' => 22,
			'supports'      => array( 'title', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'emt_post_types' );

/** Meta fields per post type: key => [label, type]. */
function emt_meta_fields( $type ) {
	$f = array(
		'emt_banner'   => array(
			'_emt_tag'        => array( 'Etiqueta (ex.: Lançamento · Polimento)', 'text' ),
			'_emt_text'       => array( 'Texto de apoio', 'textarea' ),
			'_emt_cta_label'  => array( 'Botão principal — texto', 'text' ),
			'_emt_cta_url'    => array( 'Botão principal — link', 'url' ),
			'_emt_cta2_label' => array( 'Botão secundário — texto', 'text' ),
			'_emt_cta2_url'   => array( 'Botão secundário — link', 'url' ),
			'_emt_tab'        => array( 'Nome curto na aba do carrossel', 'text' ),
			'_emt_img_desktop' => array( 'Imagem do computador (URL — usada se não houver imagem destacada)', 'url' ),
			'_emt_img_mobile' => array( 'Imagem para celular (URL, opcional)', 'url' ),
			'_emt_start'      => array( 'Exibir a partir de (AAAA-MM-DD, opcional)', 'date' ),
			'_emt_end'        => array( 'Exibir até (AAAA-MM-DD, opcional)', 'date' ),
		),
		'emt_catalogo' => array(
			'_emt_pdf'     => array( 'Arquivo PDF (URL da biblioteca de mídia)', 'url' ),
			'_emt_caption' => array( 'Legenda (ex.: Cromo · carbono · inox)', 'text' ),
			'_emt_edition' => array( 'Edição (ex.: 2026)', 'text' ),
			'_emt_line'    => array( 'Linha de produto (slug, ex.: esferas-de-aco)', 'text' ),
			'_emt_legacy'  => array( 'Edição anterior? (1 = sim)', 'text' ),
		),
	);
	return isset( $f[ $type ] ) ? $f[ $type ] : array();
}

add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'emt_banner', 'emt_catalogo' ) as $type ) {
			add_meta_box( 'emt_fields', 'Conteúdo', 'emt_meta_box', $type, 'normal', 'high' );
		}
	}
);

function emt_meta_box( $post ) {
	wp_nonce_field( 'emt_meta', 'emt_meta_nonce' );
	echo '<table class="form-table"><tbody>';
	foreach ( emt_meta_fields( $post->post_type ) as $key => $def ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $def[0] ) . '</label></th><td>';
		if ( 'textarea' === $def[1] ) {
			echo '<textarea class="large-text" rows="3" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $val ) . '</textarea>';
		} else {
			echo '<input class="large-text" type="' . esc_attr( $def[1] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	if ( 'emt_banner' === $post->post_type ) {
		echo '<p class="description">A <strong>imagem destacada</strong> é a imagem do banner no computador. O <strong>título</strong> do banner é o título exibido (use &lt;em&gt;…&lt;/em&gt; para o destaque cromado). A <strong>ordem</strong> fica em "Atributos".</p>';
	}
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['emt_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['emt_meta_nonce'] ) ), 'emt_meta' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( emt_meta_fields( get_post_type( $post_id ) ) as $key => $def ) {
			if ( isset( $_POST[ $key ] ) ) {
				$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore
				update_post_meta( $post_id, $key, 'url' === $def[1] ? esc_url_raw( $raw ) : sanitize_textarea_field( $raw ) );
			}
		}
	}
);

/** Active banners (respects start/end dates), ordered by "Ordem". */
function emt_banners() {
	$today = current_time( 'Y-m-d' );
	$all   = get_posts( array( 'post_type' => 'emt_banner', 'numberposts' => 12, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	return array_values(
		array_filter(
			$all,
			function ( $b ) use ( $today ) {
				$s = get_post_meta( $b->ID, '_emt_start', true );
				$e = get_post_meta( $b->ID, '_emt_end', true );
				return ( ! $s || $s <= $today ) && ( ! $e || $e >= $today );
			}
		)
	);
}

/** Catalogs, optionally filtered by product line slug. */
function emt_catalogos( $line = '', $legacy = false ) {
	$q = array( 'post_type' => 'emt_catalogo', 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC', 'meta_query' => array() );
	if ( $line ) {
		$q['meta_query'][] = array( 'key' => '_emt_line', 'value' => $line );
	}
	$items = get_posts( $q );
	return array_values(
		array_filter(
			$items,
			function ( $c ) use ( $legacy ) {
				return (bool) get_post_meta( $c->ID, '_emt_legacy', true ) === $legacy;
			}
		)
	);
}

/** Shortcode [emt_catalogos linha="esferas-de-aco"] — download cards anywhere in the editor. */
add_shortcode(
	'emt_catalogos',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'linha' => '', 'anteriores' => '0' ), $atts );
		ob_start();
		get_template_part( 'template-parts/catalog-list', null, array( 'items' => emt_catalogos( $atts['linha'], '1' === $atts['anteriores'] ) ) );
		return ob_get_clean();
	}
);

/** Shortcode [emt_banners] — the rotating carousel, usable on any page. */
add_shortcode(
	'emt_banners',
	function () {
		ob_start();
		get_template_part( 'template-parts/promo' );
		return ob_get_clean();
	}
);

/* -------------------------------------------------------------------------
 * SEO parity helpers
 * ---------------------------------------------------------------------- */
// The live site has no trailing slash: keep the permalink structure "/blog/%postname%"
// (Configurações › Links permanentes) and never redirect to the slash variant.
add_filter(
	'user_trailingslashit',
	function ( $url, $type ) {
		return 'single' === $type || 'page' === $type ? untrailingslashit( $url ) : $url;
	},
	10,
	2
);

/** Imported pages keep their full v2 markup: the "page-v2" template prints it untouched. */
function emt_is_v2_markup( $content ) {
	return false !== strpos( $content, 'class="pagehero' ) || false !== strpos( $content, 'class="section' );
}

/** Cover image of a post: featured image, or the URL kept from the import. */
function emt_cover( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, 'large' );
	}
	$url = get_post_meta( $post_id, '_emt_cover', true );
	return $url ? $url : get_template_directory_uri() . '/assets/img/placeholder.png';
}

/** Arrow icon from the sprite. */
function emt_icon( $id ) {
	return '<svg><use href="#i-' . esc_attr( $id ) . '"/></svg>';
}
