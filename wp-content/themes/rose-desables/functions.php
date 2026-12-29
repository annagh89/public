<?php
/**
 * Rose DeSables թեմայի հիմնական ֆունկցիաները
 */

// Անվտանգություն՝ արգելում է ֆայլի ուղիղ բացումը բրաուզերից
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Միացնում է թեմայի CSS-ը նաև WordPress-ի խմբագրիչի (Site Editor) մեջ,
 * որպեսզի խմբագրելիս տեսնեք նույն դիզայնը, ինչ կայքում։
 */
function rose_desables_theme_setup() {
    add_theme_support( 'wp-block-styles' );
    add_editor_style( 'style.css' );

    if ( file_exists( get_theme_file_path( 'assets/css/custom.css' ) ) ) {
        add_editor_style( 'assets/css/custom.css' );
    }
}
add_action( 'after_setup_theme', 'rose_desables_theme_setup' );

/**
 * 2. Միացնում է CSS և JavaScript ֆայլերը կայքի հիմնական էջերում (Frontend)։
 * filemtime()-ը ավտոմատ թարմացնում է քեշը ամեն անգամ, երբ փոփոխություն եք անում։
 */
function rose_desables_enqueue_assets() {
    // Հիմնական style.css ֆայլը
    $style_path = get_theme_file_path( 'style.css' );
    if ( file_exists( $style_path ) ) {
        wp_enqueue_style(
            'rose-desables-style',
            get_stylesheet_uri(),
            array(),
            filemtime( $style_path )
        );
    }

    // Լրացուցիչ CSS ֆայլ՝ assets/css/custom.css (եթե ստեղծեք)
    $custom_css_path = get_theme_file_path( 'assets/css/custom.css' );
    if ( file_exists( $custom_css_path ) ) {
        wp_enqueue_style(
            'rose-desables-custom-css',
            get_theme_file_uri( 'assets/css/custom.css' ),
            array( 'rose-desables-style' ),
            filemtime( $custom_css_path )
        );
    }

    // Հիմնական JavaScript ֆայլ՝ assets/js/main.js
    $main_js_path = get_theme_file_path( 'assets/js/main.js' );
    if ( file_exists( $main_js_path ) ) {
        wp_enqueue_script(
            'rose-desables-main-js',
            get_theme_file_uri( 'assets/js/main.js' ),
            array(),
            filemtime( $main_js_path ),
            array(
                'in_footer' => true,
                'strategy'  => 'defer',
            )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'rose_desables_enqueue_assets' );

/**
 * 3. Ավելացնում է միայն սլաքները (‹ ›) կարուսելի համար՝ առանց կրկնվող հղման։
 */
add_action( 'wp_footer', function () {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const list = document.querySelector('.wp-block-post-template.carrousel-evenements');
        if (!list) return;

        const container = list.closest('.wp-block-query');
        if (!container || container.querySelector('.carrousel-nav')) return;

        const nav = document.createElement('div');
        nav.className = 'carrousel-nav';
        nav.innerHTML =
            '<button type="button" class="carrousel-btn" aria-label="Précédent">&#8249;</button>' +
            '<button type="button" class="carrousel-btn" aria-label="Suivant">&#8250;</button>';

        container.prepend(nav);

        const [prevBtn, nextBtn] = nav.querySelectorAll('button');
        const getStep = () => {
            const card = list.querySelector('li');
            return card ? card.offsetWidth + 20 : 300;
        };

        prevBtn.addEventListener('click', () => {
    list.scrollBy({ left: -getStep(), behavior: 'smooth' });
    prevBtn.classList.add('is-active');
    nextBtn.classList.remove('is-active');
});

nextBtn.addEventListener('click', () => {
    list.scrollBy({ left: getStep(), behavior: 'smooth' });
    nextBtn.classList.add('is-active');
    prevBtn.classList.remove('is-active');
});
    });
    </script>
    <?php
} );
/* Connecte nativement le champ ACF « Source de publication » à l'API Block Bindings de WordPress */
add_action( 'init', function () {
    add_post_type_support( 'haiku', 'custom-fields' );
    register_post_meta( 'haiku', 'source_de_publication', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'label'        => 'Source de publication',
    ) );
} );
/**
 * Met en évidence le thème de haïku actif dans le bloc Nuage d'étiquettes (UX + RGAA).
 */
add_filter( 'wp_generate_tag_cloud_data', function ( $tags_data ) {
    if ( ! is_tax( 'theme-haiku' ) ) {
        return $tags_data;
    }

    $current_id = get_queried_object_id();
    foreach ( $tags_data as $key => $tag ) {
        if ( (int) $tag['id'] === (int) $current_id ) {
            $tags_data[ $key ]['class']     .= ' is-active-theme';
            $tags_data[ $key ]['aria_label'] = $tag['name'] . ' (thème actif)';
        }
    }

    return $tags_data;
} );