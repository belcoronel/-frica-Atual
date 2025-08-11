<?php
/**
 * OceanWP Child Theme Functions
 * Text Domain: oceanwp
 */

/* Carrega o style.css do child depois do do tema */
function oceanwp_child_enqueue_parent_style() {
    $theme   = wp_get_theme( 'OceanWP' );
    $version = $theme->get( 'Version' );
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'oceanwp-style' ),
        $version
    );
}
add_action( 'wp_enqueue_scripts', 'oceanwp_child_enqueue_parent_style' );

/* Busca: navegação completa (sem AJAX) + remove cabeçalhos duplicados */
add_action('wp_footer', function () {
  if ( is_admin() ) return; ?>
  <script>
  (function () {
    /* 1) Força a busca a carregar por navegação normal (sem AJAX/PJAX) */
    const formsSel = 'form.searchform, form[role="search"], form.search-form';
    function fullSearch(e){
      const form = e.target.closest && e.target.closest(formsSel);
      if (!form) return;
      const q = form.querySelector('input[name="s"], input[type="search"]');
      if (!q) return;
      e.preventDefault(); e.stopImmediatePropagation(); e.stopPropagation();
      const action = (form.getAttribute('action') || '/').split('#')[0].replace(/\?.*$/,'') || '/';
      const url = action + '?s=' + encodeURIComponent(q.value || '');
      window.location.assign(url);
    }
    document.addEventListener('submit', fullSearch, true);
    document.addEventListener('click', function(e){
      const isBtn = e.target.closest && e.target.closest(formsSel + ' [type="submit"]');
      if (isBtn) fullSearch(e);
    }, true);

    /* 2) Remove QUALQUER header/menu duplicado que seja injetado no conteúdo */
    function killDupHeaders(){
      const keep = document.querySelector('header#site-header'); // o oficial
      // remove qualquer outro <header id="site-header">
      document.querySelectorAll('header#site-header').forEach(el => { if (el !== keep) el.remove(); });

      // remove blocos do cabeçalho/menus que surjam fora do header oficial
      ['#site-header-inner','#site-navigation-wrap','#mobile-dropdown','.oceanwp-mobile-menu','.top-bar-wrap']
        .forEach(sel => {
          document.querySelectorAll(sel).forEach(el => {
            if (!keep || !keep.contains(el)) {
              if (el !== document.querySelector(sel)) el.remove();
            }
          });
        });
    }
    killDupHeaders();
    new MutationObserver(killDupHeaders).observe(document.body, {childList:true, subtree:true});
  })();
  </script>
  <?php
}, 999);

/* Excerpt limpo nas páginas de busca */
add_filter('the_content', function ($content) {
  if ( is_search() && in_the_loop() && ! is_singular() ) {
    $excerpt = get_the_excerpt();
    if ( empty($excerpt) ) {
      $raw = wp_strip_all_tags( get_post_field('post_content', get_the_ID()) );
      $excerpt = wp_trim_words($raw, 30, '…');
    }
    return esc_html( wp_strip_all_tags($excerpt) );
  }
  return $content;
}, 1);

add_filter('excerpt_length', function($l){ return is_search() ? 30 : $l; }, 999);
add_filter('excerpt_more',   function($m){ return is_search() ? '…' : $m; }, 999);

/* includes que você já usa */
require_once get_stylesheet_directory() . '/inc/africa_paises_dados.php';
require_once get_stylesheet_directory() . '/inc/mapa-africa-shortcode.php';
