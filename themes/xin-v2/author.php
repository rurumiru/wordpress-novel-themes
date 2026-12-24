<?php
/** Public member profile. @package XIN_V2 */
if (!defined('ABSPATH')) exit;
get_header();
$member=get_queried_object(); $id=$member instanceof WP_User ? (int)$member->ID : 0;
if(!$id) { get_footer(); return; }
$own=is_user_logged_in() && get_current_user_id()===$id;
$ids=xv_portfolio_ids($id);
$pin=(int)get_user_meta($id,'xv_pin',true);
$pin=in_array($pin,$ids,true) ? $pin : 0;
$portfolio=isset($_GET['portfolio']) && is_string($_GET['portfolio']) ? sanitize_key($_GET['portfolio']) : '';
$works=new WP_Query(['post_type'=>'novel','post_status'=>'publish','post__in'=>$ids ?: [0],'posts_per_page'=>12,'paged'=>max(1,(int)get_query_var('paged')),'orderby'=>$portfolio==='title'?'title':($portfolio==='new'?'date':'modified'),'order'=>$portfolio==='title'?'ASC':'DESC']);
$chapters=0; $views=0;
foreach($ids as $book){$chapters+=(int)get_post_meta($book,'_xin_chapter_count',true);$views+=xv_get_views($book);}
$role=user_can($id,'edit_others_posts')?__('Редактор','xin-v2'):(user_can($id,'edit_posts')?__('Автор','xin-v2'):__('Читатель','xin-v2'));
$bio=get_the_author_meta('description',$id); $tagline=get_user_meta($id,'xv_tagline',true);
$links=array_filter(['site'=>get_user_meta($id,'xv_site',true),'telegram'=>get_user_meta($id,'xv_telegram',true),'donate'=>get_user_meta($id,'xv_donate',true)]);
?>
<div class="xv-member-page">
<header class="xv-member-hero"><div class="xv-member-banner" data-scene="<?php echo esc_attr(xv_creator_style($id)); ?>" aria-hidden="true"><div class="xf-fan"><?php foreach(array_slice($works->posts,0,3) as $cover): if(xv_cover_url($cover->ID)): ?><img src="<?php echo esc_url(xv_cover_url($cover->ID)); ?>" alt=""><?php endif; endforeach; ?></div></div><div class="xv-member-identity"><div class="xv-member-avatar"><?php echo xv_avatar($id,104); ?></div><div class="xv-member-name"><span class="xv-member-role"><?php echo esc_html($role); ?></span><h1><?php echo esc_html(xv_author_name($id)); ?></h1><?php if($tagline): ?><p><?php echo esc_html($tagline); ?></p><?php endif; ?><span class="xv-member-since"><?php printf(esc_html__('С нами с %s года','xin-v2'),esc_html(wp_date('Y',strtotime($member->user_registered)))); ?></span></div><?php if($own): ?><a class="xv-btn xv-member-edit" href="<?php echo esc_url(xv_author_url(['view'=>'profile'])); ?>"><?php xv_the_icon('settings'); ?><?php esc_html_e('Настроить профиль','xin-v2'); ?></a><?php endif; ?></div><div class="xv-member-stats"><?php foreach([[count($ids),__('Произведения','xin-v2')],[$chapters,__('Главы','xin-v2')],[$views,__('Просмотры','xin-v2')]] as $stat): ?><div><strong><?php echo esc_html(number_format_i18n($stat[0])); ?></strong><span><?php echo esc_html($stat[1]); ?></span></div><?php endforeach; ?></div></header>
<div class="xv-member-layout"><aside class="xv-member-sidebar"><section class="xv-member-about" id="member-about"><h2><?php esc_html_e('О себе','xin-v2'); ?></h2><?php if($bio): ?><div class="xv-member-bio"><?php echo wp_kses_post(wpautop($bio)); ?></div><?php else: ?><p class="xv-member-muted"><?php esc_html_e('Описание профиля пока не добавлено.','xin-v2'); ?></p><?php endif; ?><?php if($links): ?><div class="xv-member-links"><?php foreach($links as $kind=>$url): $label=$kind==='site'?__('Сайт','xin-v2'):($kind==='donate'?__('Поддержать','xin-v2'):'Telegram'); if($kind==='telegram') $url='https://t.me/'.rawurlencode(ltrim($url,'@')); ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="nofollow noopener noreferrer"><?php xv_the_icon($kind==='donate'?'heart':'link'); ?><?php echo esc_html($label); ?><?php xv_the_icon('arrow-right'); ?></a><?php endforeach; ?></div><?php endif; ?></section><?php if($own): ?><section class="xv-member-private"><span><?php xv_the_icon('lock'); ?><?php esc_html_e('Только для вас','xin-v2'); ?></span><h2><?php esc_html_e('Ваше пространство','xin-v2'); ?></h2><a href="<?php echo esc_url(xv_page_url('template-library.php')); ?>"><?php xv_the_icon('bookmark'); ?><?php esc_html_e('Моя библиотека','xin-v2'); ?></a><?php if(xv_can_author()): ?><a href="<?php echo esc_url(xv_author_url()); ?>"><?php xv_the_icon('pen'); ?><?php esc_html_e('Творческая студия','xin-v2'); ?></a><?php endif; ?></section><?php endif; ?></aside>
<section class="xv-member-works" id="member-works">
<?php if($pin && get_query_var('paged')<2): ?>
<a class="creator-feature" href="<?php echo esc_url(get_permalink($pin)); ?>">
    <?php echo get_the_post_thumbnail($pin,'xv-cover'); ?>
    <div><small><?php echo esc_html(xv_creator_label('Закреплено','Featured','Destaque')); ?></small>
    <h2><?php echo esc_html(get_the_title($pin)); ?></h2>
    <p><?php echo esc_html(wp_trim_words(get_the_excerpt($pin),32)); ?></p></div>
    <?php xv_the_icon('arrow-right'); ?>
</a>
<?php endif; ?><div class="xv-member-section-head"><h2><?php esc_html_e('Произведения','xin-v2'); ?> <span><?php echo count($ids); ?></span></h2><?php if(count($ids)>1): ?><form action="<?php echo esc_url(get_author_posts_url($id)); ?>" class="xf-portfolio"><select name="portfolio" aria-label="<?php echo esc_attr(xv_creator_label('Сортировка','Sort','Ordenar')); ?>">
<?php foreach(['modified'=>xv_creator_label('Обновлённые','Recently updated','Atualizações'),'new'=>xv_creator_label('Новые','Newest','Mais recentes'),'title'=>xv_creator_label('По алфавиту','Alphabetical','Ordem alfabética')] as $value=>$label): ?><option value="<?php echo esc_attr($value); ?>" <?php selected($portfolio,$value); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select><noscript><button>OK</button></noscript></form><?php endif; ?></div><?php if($works->have_posts()): ?><div class="xv-member-books"><?php foreach($works->posts as $book): ?>
    <div class="creator-entry"><?php xv_novel_card($book->ID); ?>
    <?php if ($own && current_user_can('edit_post',$book->ID)): ?>
        <a class="creator-edit" href="<?php echo esc_url(xv_author_url(['work'=>$book->ID,'view'=>'novel'])); ?>"><?php xv_the_icon('pen'); esc_html_e('Редактировать','xin-v2'); ?></a>
    <?php endif; ?></div>
<?php endforeach; ?></div><?php xv_pagination($works); ?><?php else: ?><div class="xv-member-empty"><?php xv_the_icon('book-open'); ?><h3><?php esc_html_e('История ещё впереди','xin-v2'); ?></h3><p><?php esc_html_e('Здесь появятся опубликованные произведения и переводы пользователя.','xin-v2'); ?></p><?php if($own && xv_can_author()): ?><a class="xv-btn primary" href="<?php echo esc_url(xv_author_url(['view'=>'novel'])); ?>"><?php esc_html_e('Новое произведение','xin-v2'); ?></a><?php else: ?><a class="xv-btn" href="<?php echo esc_url(get_post_type_archive_link('novel')); ?>"><?php esc_html_e('Открыть каталог','xin-v2'); ?></a><?php endif; ?></div><?php endif; ?></section></div>
</div>
<?php get_footer(); ?>
