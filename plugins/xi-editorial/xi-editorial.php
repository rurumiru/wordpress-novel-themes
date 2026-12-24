<?php
/**
 * Plugin Name: XI Editorial
 * Description: Publication checks for XI Studio and WordPress Tools.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined('ABSPATH') || exit;

function xie_text($ru,$en,$pt) {
    $lang = !is_admin() && function_exists('xv_current_lang') ? xv_current_lang() : substr(get_user_locale(),0,2);
    return array('ru'=>$ru,'pt'=>$pt)[$lang] ?? $en;
}

function xie_issues($book) {
    $issues = array();
    if (!has_post_thumbnail($book)) $issues[] = xie_text('Нет обложки','Missing cover','Sem capa');
    if (!trim(wp_strip_all_tags($book->post_excerpt.$book->post_content))) $issues[] = xie_text('Нет описания','Missing synopsis','Sem sinopse');
    if (!has_term('', 'genre', $book)) $issues[] = xie_text('Нет жанра','Missing genre','Sem gênero');
    if (!xv_chapter_index($book->ID,false)) $issues[] = xie_text('Нет опубликованных глав','No published chapters','Sem capítulos publicados');
    return $issues;
}

add_action('xv_work_checks',static function ($book) {
    if (!current_user_can('edit_post',$book->ID)) return;
    $issues = xie_issues($book);
    if ($issues) {
        echo '<p class="xie-issues">'.esc_html(implode(' · ',$issues)).'</p>';
    }
});

add_action('admin_menu',static function () {
    add_management_page('XI Editorial','XI Editorial','manage_options','xi-editorial','xie_report');
});

function xie_report() {
    if (!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>XI Editorial</h1>';
    if (!function_exists('xv_chapter_index') || !function_exists('xv_page_url')) {
        echo '<p>'.esc_html(xie_text('Активируйте тему XI Novels','Activate XI Novels','Ative XI Novels')).'</p></div>';
        return;
    }
    echo '<h2>'.esc_html(xie_text('Настройки сайта','Site settings','Configurações do site')).'</h2><ul>';
    $checks = array(
        xie_text('Постоянные ссылки','Permalinks','Links permanentes') => (bool)get_option('permalink_structure'),
        'PHP GD' => function_exists('imagecreatetruecolor'),
        'ZIP' => class_exists('ZipArchive'),
    );
    foreach (array('library','ranking','author','auth') as $slug) {
        $template = 'template-'.$slug.'.php';
        $checks[$template] = (bool)get_posts(array('post_type'=>'page','post_status'=>'publish','fields'=>'ids','numberposts'=>1,'meta_key'=>'_wp_page_template','meta_value'=>$template));
    }
    foreach ($checks as $label=>$ok) {
        echo '<li>'.($ok ? '✓ ' : '⚠ ').esc_html($label).'</li>';
    }
    $page = max(1,absint($_GET['paged'] ?? 1));
    $query = new WP_Query(array('post_type'=>'novel','post_status'=>array('publish','draft','pending','future'),'posts_per_page'=>25,'paged'=>$page,'orderby'=>'ID','order'=>'DESC'));
    echo '</ul><h2>'.esc_html(xie_text('Проверка книг','Book checks','Verificação dos livros')).' · '.(int)$query->found_posts.'</h2>';
    echo '<table class="widefat striped"><thead><tr><th>'.esc_html(xie_text('Книга','Book','Livro')).'</th><th>'.esc_html(xie_text('Что проверить','Review','Revisão')).'</th></tr></thead><tbody>';
    foreach ($query->posts as $book) {
        if (!current_user_can('edit_post',$book->ID)) continue;
        $issues = xie_issues($book);
        echo '<tr><td><a href="'.esc_url(get_edit_post_link($book->ID)).'">'.esc_html(get_the_title($book)).'</a></td><td>'.esc_html($issues ? implode(' · ',$issues) : '✓').'</td></tr>';
    }
    echo '</tbody></table>';
    echo wp_kses_post(paginate_links(array('base'=>admin_url('tools.php?page=xi-editorial&paged=%#%'),'format'=>'','current'=>$page,'total'=>$query->max_num_pages)));
    echo '</div>';
}
