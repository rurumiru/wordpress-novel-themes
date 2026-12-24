<?php
/**
 * Plugin Name: XI Shelves
 * Description: Personal reading lists and progress for XI Novels.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

function xis_text( $ru, $en, $pt ) {
    $lang = function_exists('xv_current_lang') ? xv_current_lang() : substr(get_locale(), 0, 2);
    return array('ru'=>$ru,'pt'=>$pt)[$lang] ?? $en;
}

function xis_labels() {
    return array(
        'planned' => xis_text('В планах','Want to read','Quero ler'),
        'reading' => xis_text('Читаю','Reading','Lendo'),
        'done'    => xis_text('Прочитано','Finished','Concluído'),
        'paused'  => xis_text('Отложено','On hold','Em pausa'),
    );
}

function xis_lists() {
    $value = get_user_meta(get_current_user_id(), '_xis_lists', true);
    return is_array($value) ? $value : array();
}

function xis_set( $id, $state ) {
    if ( !is_user_logged_in() || !$id || get_post_type($id) !== 'novel' || get_post_status($id) !== 'publish'
        || !current_user_can('read_post',$id) || ($state !== 'remove' && !isset(xis_labels()[$state])) ) {
        return false;
    }
    $lists = xis_lists();
    unset($lists[$id]);
    if ($state !== 'remove') {
        $lists = array($id=>$state) + $lists;
    }
    return $lists === xis_lists() || (bool) update_user_meta(get_current_user_id(), '_xis_lists', $lists);
}

add_action('admin_post_xis_save', static function () {
    $id = absint($_POST['book'] ?? 0);
    check_admin_referer('xis_save_'.$id,'_xis_'.$id);
    $state = $_POST['shelf'] ?? '';
    if (!is_string($state) || !xis_set($id,$state)) {
        wp_die(esc_html(xis_text('Не удалось сохранить','Could not save','Não foi possível salvar')), '', array('response'=>400));
    }
    wp_safe_redirect(wp_get_referer() ?: get_permalink($id),303);
    exit;
});

function xis_control( $id ) {
    if (get_post_status($id) !== 'publish') return;
    if (!is_user_logged_in()) {
        echo '<a class="xis-login" href="'.esc_url(xv_login_url(get_permalink($id))).'">'.esc_html(xis_text('Войдите, чтобы выбрать полку','Sign in to choose a shelf','Entre para escolher uma estante')).'</a>';
        return;
    }
    $current = xis_lists()[$id] ?? '';
    ?>
    <form class="xis-control" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
        <input type="hidden" name="action" value="xis_save">
        <input type="hidden" name="book" value="<?php echo (int)$id; ?>">
        <?php wp_nonce_field('xis_save_'.$id,'_xis_'.$id); ?>
        <select name="shelf" required aria-label="<?php echo esc_attr(xis_text('Полка','Shelf','Estante')); ?>">
            <?php if (!$current): ?><option value=""><?php echo esc_html(xis_text('На полку','Add to shelf','Adicionar à estante')); ?></option><?php endif; ?>
            <?php foreach (xis_labels() as $key=>$name): ?>
                <option value="<?php echo esc_attr($key); ?>" <?php selected($key,$current); ?>><?php echo esc_html($name); ?></option>
            <?php endforeach; ?>
            <?php if ($current): ?><option value="remove"><?php echo esc_html(xis_text('Убрать с полки','Remove from shelf','Remover da estante')); ?></option><?php endif; ?>
        </select>
        <button class="xv-btn" type="submit"><?php echo esc_html(xis_text('Сохранить','Save','Salvar')); ?></button>
    </form>
    <?php
}
add_action('xv_shelf_control','xis_control');

add_action('xv_library_lists',static function () {
    if (!is_user_logged_in()) return;
    $lists = xis_lists();
    $labels = xis_labels();
    $filter = isset($_GET['shelf']) && is_string($_GET['shelf']) ? sanitize_key($_GET['shelf']) : '';
    if (!isset($labels[$filter])) $filter = '';
    $ids = array_keys($lists);
    $books = $ids ? get_posts(array(
        'post_type'=>'novel', 'post_status'=>'publish', 'post__in'=>$ids,
        'orderby'=>'post__in', 'posts_per_page'=>-1, 'fields'=>'ids',
    )) : array();
    $counts = array_count_values(array_map(static function($book) use ($lists){return $lists[$book];},$books));
    if ($filter) {
        $books = array_values(array_filter($books,static function($id) use ($filter,$lists) {
            return $lists[$id] === $filter;
        }));
    }
    $pages = max(1,(int)ceil(count($books)/12));
    $page = min($pages,max(1,absint($_GET['shelf_page'] ?? 1)));
    $base = get_permalink();
    ?>
    <section class="xis-panel" id="shelves">
        <h2><?php echo esc_html(xis_text('Мои полки','My shelves','Minhas estantes')); ?></h2>
        <nav class="xis-tabs">
        <?php foreach (array(''=>xis_text('Все','All','Todos')) + $labels as $key=>$name): ?>
            <a href="<?php echo esc_url(($key ? add_query_arg('shelf',$key,$base) : $base).'#shelves'); ?>" <?php if ($filter===$key) echo 'aria-current="page"'; ?>><?php echo esc_html($name).' · '.($key ? ($counts[$key] ?? 0) : array_sum($counts)); ?></a>
        <?php endforeach; ?>
        </nav>
        <?php if (!$books || ($filter && empty($counts[$filter]))): ?>
            <a class="xv-btn" href="<?php echo esc_url(get_post_type_archive_link('novel')); ?>"><?php echo esc_html(xis_text('Выбрать книгу в каталоге','Browse the catalog','Explorar o catálogo')); ?> →</a>
        <?php endif; ?>
        <div class="xis-grid">
        <?php foreach (xv_posts_by_ids(array_slice($books,($page-1)*12,12),'novel') as $book):
            $id = $book->ID;

            $chapters = xv_chapter_index($id,false);
            $position = array_search(xv_progress($id),array_map('intval',$chapters),true);
            $at = false === $position ? 0 : $position+1;
            ?>
            <article>
                <a href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo get_the_post_thumbnail($id,'xv-cover'); ?></a>
                <div>
                    <a href="<?php echo esc_url(get_permalink($id)); ?>"><strong><?php echo esc_html(get_the_title($id)); ?></strong></a>
                    <?php if ($chapters): ?>
                    <a class="xis-position" href="<?php echo esc_url(get_permalink($chapters[max(0,$at-1)])); ?>"><?php echo esc_html($at ? xis_text('Глава','Chapter','Capítulo').' '.$at.' / '.count($chapters) : xis_text('Начать читать','Start reading','Começar a ler')); ?> →</a>
                    <progress value="<?php echo (int)$at; ?>" max="<?php echo count($chapters); ?>"></progress>
                    <?php endif; ?>
                    <?php xis_control($id); ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
        <?php if ($pages > 1): ?>
        <nav class="xis-tabs">
            <?php echo wp_kses_post(paginate_links(array(
                'base'=>str_replace('999999','%#%',add_query_arg(array('shelf_page'=>999999,'shelf'=>$filter),$base)).'#shelves',
                'current'=>$page, 'total'=>$pages, 'format'=>'',
            ))); ?>
        </nav>
        <?php endif; ?>
    </section>
    <?php
});
