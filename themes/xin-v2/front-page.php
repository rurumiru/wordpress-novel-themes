<?php
/** Library front page: editorial layout, using local WordPress content. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$xv_featured = xv_get_novels( 'featured', 3 );
if (!$xv_featured) $xv_featured = xv_get_novels('latest',3);
$xv_popular = xv_get_novels( 'popular', 5 );
$xv_newest = xv_get_novels( 'latest', 9 );
$xv_featured_ids = wp_list_pluck( $xv_featured, 'ID' );
$xv_fresh = array_slice( array_filter( $xv_newest, static function ( $book ) use ( $xv_featured_ids ) {
    return ! in_array( $book->ID, $xv_featured_ids, true );
} ), 0, 6 );
$xv_rated = xv_get_novels( 'rating', 5 );
$xv_updates = xv_get_latest_chapters( 12 );
$xv_posts = get_posts( array( 'posts_per_page'=>4, 'ignore_sticky_posts'=>true ) );
$xv_genres = get_terms( array( 'taxonomy'=>'genre', 'hide_empty'=>true, 'number'=>8, 'orderby'=>'count', 'order'=>'DESC' ) );
$xv_archive = get_post_type_archive_link( 'novel' );
$xv_history = is_user_logged_in() ? array_slice(xv_history(),0,5) : array();
?>
<div class="xv-home xv-world-home xv-edition">
<div class="platform-lead">
<section class="xv-home-spotlight" aria-label="<?php esc_attr_e('Выбор редакции','xin-v2'); ?>">
<?php foreach ($xv_featured as $i=>$book) :
    $id=$book->ID;
    $cover=xv_cover_url($id,'full');
    $chapters=xv_novel_chapters($id);
    $resume=$chapters ? xv_resume_chapter($id,$chapters) : null;
    $rating=xv_rating($id);
?>
<article class="edition-slide" data-xv-spotlight="<?php echo (int)$i; ?>" <?php if($i) echo 'hidden'; ?>>
    <?php if($cover) : ?><img class="edition-art" src="<?php echo esc_url($cover); ?>" alt="" <?php echo $i?'loading="lazy"':'fetchpriority="high"'; ?>><?php endif; ?>
    <div class="edition-label"><?php xv_the_icon('sparkles'); esc_html_e('Выбор редакции','xin-v2'); ?></div>
    <div class="edition-copy">
        <h1><a href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo esc_html(get_the_title($id)); ?></a></h1>
        <div class="edition-meta"><?php if($rating['value']>0): ?><b>★ <?php echo esc_html(number_format_i18n($rating['value'],1)); ?></b><?php endif; ?> <?php echo esc_html(xv_genre_line($id,2)); ?></div>
        <p><?php echo esc_html(wp_trim_words(get_the_excerpt($book),30)); ?></p>
        <a class="edition-open" href="<?php echo esc_url(get_permalink($resume ? $resume['chapter'] : $id)); ?>"><?php echo esc_html($resume ? $resume['label'] : __('Открыть произведение','xin-v2')); xv_the_icon('arrow-right'); ?></a>
    </div>
</article>
<?php endforeach; ?>
<?php if(!$xv_featured): ?><a class="xv-btn primary" href="<?php echo esc_url($xv_archive); ?>"><?php esc_html_e('Открыть каталог','xin-v2'); ?></a><?php endif; ?>
<?php if(count($xv_featured)>1): ?>
<div class="edition-controls">
    <button type="button" data-xv-carousel-prev aria-label="<?php esc_attr_e('Предыдущая подборка','xin-v2'); ?>"><?php xv_the_icon('chevron-left'); ?></button>
    <?php foreach($xv_featured as $i=>$book): ?>
    <button type="button" data-xv-spotlight-pick="<?php echo (int)$i; ?>" aria-label="<?php echo esc_attr(get_the_title($book)); ?>" aria-pressed="<?php echo $i?'false':'true'; ?>"></button>
    <?php endforeach; ?>
    <button type="button" data-xv-carousel-next aria-label="<?php esc_attr_e('Следующая подборка','xin-v2'); ?>"><?php xv_the_icon('chevron-right'); ?></button>
</div>
<?php endif; ?>
</section>
<?php if (count($xv_featured)>1): ?>
<nav class="platform-picks" aria-label="<?php esc_attr_e('Подборки каталога','xin-v2'); ?>">
    <?php foreach ($xv_featured as $i=>$book): ?>
    <a href="<?php echo esc_url(get_permalink($book)); ?>" data-preview="<?php echo (int)$i; ?>" <?php if (!$i) echo 'hidden'; ?>>
        <?php if (xv_cover_url($book->ID)): ?><img src="<?php echo esc_url(xv_cover_url($book->ID,'xv-cover-lg')); ?>" alt=""><?php endif; ?>
        <span><small><?php echo esc_html(xv_genre_line($book->ID,2)); ?></small><strong><?php echo esc_html(get_the_title($book)); ?></strong></span>
        <?php xv_the_icon('arrow-right'); ?>
    </a>
    <?php endforeach; ?>
</nav>
<?php endif; ?>
</div>
<?php if ($xv_genres && !is_wp_error($xv_genres)): ?>
<nav class="platform-genres" aria-label="<?php esc_attr_e('Популярные жанры','xin-v2'); ?>">
    <a href="<?php echo esc_url($xv_archive); ?>"><?php xv_the_icon('layers'); esc_html_e('Каталог','xin-v2'); ?></a>
    <?php foreach($xv_genres as $genre): ?><a href="<?php echo esc_url(get_term_link($genre)); ?>"><?php echo esc_html($genre->name); ?></a><?php endforeach; ?>
</nav>
<?php endif; ?>
<?php if ($xv_history) : ?><section class="xv-section xv-section-wide"><div class="xv-section-head"><h2><?php esc_html_e('Продолжить чтение','xin-v2'); ?></h2><a class="xv-text-link" href="<?php echo esc_url(xv_page_url('template-library.php')); ?>"><?php esc_html_e('Закладки','xin-v2'); ?> →</a></div><div class="xv-return-grid"><?php foreach($xv_history as $xv_read) : $xv_novel=get_post((int)$xv_read['novel']); $xv_chapter=get_post((int)$xv_read['chapter']); if(!$xv_novel||!$xv_chapter||'publish'!==$xv_chapter->post_status)continue; ?><a class="xv-return-card" href="<?php echo esc_url(get_permalink($xv_chapter)); ?>"><img class="xv-return-cover" src="<?php echo esc_url(xv_cover_url($xv_novel->ID)); ?>" alt=""><span class="xv-return-copy"><strong><?php echo esc_html(get_the_title($xv_novel)); ?></strong><span><?php echo esc_html(get_the_title($xv_chapter)); ?></span></span></a><?php endforeach; ?></div></section><?php endif; ?>
<?php if ($xv_fresh) : ?>
<section class="xv-section xv-section-wide"><div class="xv-section-head"><h2><?php esc_html_e('Новые произведения','xin-v2'); ?></h2><a href="<?php echo esc_url(add_query_arg('sort','new',$xv_archive)); ?>"><?php esc_html_e('Смотреть все','xin-v2'); ?></a></div><div class="xv-card-row xv-home-cards"><?php foreach($xv_fresh as $xv_novel) xv_novel_card($xv_novel->ID); ?></div></section>
<?php endif; ?>
<?php $xv_promos = xv_banners( 'home', 2 ); ?>
<?php if ( $xv_promos ) : ?>
<div class="xi-features">
    <?php foreach ( $xv_promos as $xv_i => $xv_promo ) :
        if ( empty( $xv_promo['image'] ) && isset( $xv_newest[ $xv_i ] ) ) {
            $xv_promo['image'] = xv_cover_url( $xv_newest[ $xv_i ]->ID, 'xv-cover-lg' );
        }
        xv_the_banner( $xv_promo );
    endforeach; ?>
</div><?php else : ?>
<div class="xv-world-promos"><a class="xv-world-promo xv-world-promo-read" href="<?php echo esc_url(add_query_arg('sort','rating',$xv_archive)); ?>"><div><small><?php esc_html_e('ВЫБОР ЧИТАТЕЛЕЙ','xin-v2'); ?></small><h2><?php esc_html_e('Истории, которые остаются с вами','xin-v2'); ?></h2><span><?php esc_html_e('Открыть рейтинг','xin-v2'); ?> →</span></div><?php foreach(array_slice($xv_rated,0,3) as $xv_novel) : ?><img src="<?php echo esc_url(xv_cover_url($xv_novel->ID)); ?>" alt="" loading="lazy"><?php endforeach; ?></a><a class="xv-world-promo xv-world-promo-studio" href="<?php echo esc_url(xv_author_url()?:xv_login_url()); ?>"><div><small><?php esc_html_e('АВТОРАМ И ПЕРЕВОДЧИКАМ','xin-v2'); ?></small><h2><?php esc_html_e('Здесь начинается ваша история','xin-v2'); ?></h2><span><?php esc_html_e('Открыть студию','xin-v2'); ?> →</span></div><?php xv_the_icon('pen'); ?></a></div>
<?php endif; ?>
<div class="xi-digest">
<?php if($xv_updates) : ?><section class="xi-latest"><div class="xv-section-head"><h2><?php esc_html_e('Последние обновления','xin-v2'); ?></h2><a href="<?php echo esc_url(get_post_type_archive_link('chapter')); ?>"><?php esc_html_e('Смотреть все','xin-v2'); ?></a></div><div class="xi-feed"><?php foreach($xv_updates as $xv_chapter)xv_update_row($xv_chapter); ?></div></section><?php endif; ?>
<div class="xi-aside">
<section class="xi-chart" data-xv-ranking><div class="xv-section-head"><h2><?php esc_html_e('Рейтинг читателей','xin-v2'); ?></h2><a href="<?php echo esc_url(xv_page_url('template-ranking.php') ?: add_query_arg('sort','popular',$xv_archive)); ?>"><?php esc_html_e('Весь рейтинг','xin-v2'); ?> →</a></div>
<div class="xi-rank-tabs" role="tablist" aria-label="<?php esc_attr_e('Порядок рейтинга','xin-v2'); ?>"><button type="button" role="tab" aria-selected="true" aria-controls="xv-rank-popular" id="xv-rank-tab-popular" data-xv-rank-tab="popular"><?php esc_html_e('По просмотрам','xin-v2'); ?></button><button type="button" role="tab" aria-selected="false" aria-controls="xv-rank-rating" id="xv-rank-tab-rating" data-xv-rank-tab="rating"><?php esc_html_e('По оценке','xin-v2'); ?></button></div>
<?php foreach(array('popular'=>$xv_popular,'rating'=>$xv_rated) as $rankKey=>$books) : ?><div class="xi-ranking" role="tabpanel" aria-labelledby="xv-rank-tab-<?php echo esc_attr($rankKey); ?>" id="xv-rank-<?php echo esc_attr($rankKey); ?>" data-xv-rank-panel="<?php echo esc_attr($rankKey); ?>"<?php if('rating'===$rankKey)echo ' hidden'; ?>>
    <?php foreach ( $books as $index => $book ) :
        $xv_score = xv_rating( $book->ID );
        $xv_by_views = 'popular' === $rankKey;
    ?>
        <a href="<?php echo esc_url( get_permalink( $book ) ); ?>" class="xi-place">
            <span class="xi-order"><?php echo (int) $index + 1; ?></span>
            <?php if ( $xv_thumb = xv_cover_url( $book->ID ) ) : ?>
                <img src="<?php echo esc_url( $xv_thumb ); ?>" loading="lazy" decoding="async" alt="">
            <?php else : ?><span></span><?php endif; ?>
            <span class="xi-entry"><strong><?php echo esc_html( get_the_title( $book ) ); ?></strong><small><?php echo esc_html( xv_novel_author( $book->ID ) ); ?></small></span>
            <span class="xi-score"><?php xv_the_icon( $xv_by_views ? 'eye' : 'star' ); ?><?php echo esc_html( $xv_by_views ? xv_num( xv_get_views( $book->ID ) ) : number_format_i18n( $xv_score['value'], 1 ) ); ?></span>
        </a>
    <?php endforeach; ?>
</div><?php endforeach; ?>
</section>
<section class="xi-news"><div class="xv-section-head"><h2><?php esc_html_e('Объявления','xin-v2'); ?></h2><a href="<?php echo esc_url(xv_blog_url()?:home_url('/')); ?>"><?php esc_html_e('Все записи','xin-v2'); ?></a></div><div class="xi-posts">
        <?php foreach ($xv_posts as $xv_post) : ?><a class="xi-post-link" href="<?php echo esc_url(get_permalink($xv_post)); ?>"><strong><?php echo esc_html(get_the_title($xv_post)); ?></strong><span><?php xv_the_icon('comment'); ?><?php echo esc_html(get_comments_number($xv_post)); ?> <time><?php echo esc_html(get_the_date('d.m',$xv_post)); ?></time></span></a><?php endforeach; ?>
        <?php if (!$xv_posts) : ?><p class="xv-world-news-empty"><?php esc_html_e('Объявлений пока нет.','xin-v2'); ?></p><?php endif; ?>
    </div></section>
</div>
</div>
</div>
<?php get_footer(); ?>
