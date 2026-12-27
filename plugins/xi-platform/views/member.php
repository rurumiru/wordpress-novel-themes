<?php
defined('ABSPATH') || exit;
get_header();
$t='xip_text';
$member=get_queried_object();
$uid=(int)$member->ID;
$own=get_current_user_id()===$uid;
$ids=xv_portfolio_ids($uid);
$writer=user_can($uid,'edit_posts');
$role=user_can($uid,'edit_others_posts')?__('Редактор','xin-v2'):($writer?__('Автор','xin-v2'):__('Читатель','xin-v2'));
$bio=get_the_author_meta('description',$uid);
?>
<div class="xip xp-member">
 <?php if($own)xip_account_nav('member'); ?>
 <header class="xp-identity">
  <div class="xp-landscape" data-scene="<?php echo esc_attr(xv_creator_style($uid)); ?>"></div>
  <div class="xp-idbar">
   <div class="xp-face"><?php echo xv_avatar($uid,120); ?></div>
   <div class="xp-name"><span class="xp-pill"><?php echo esc_html($role); ?></span>
   <h1><?php echo esc_html(xv_author_name($uid)); ?></h1>
   <?php if($line=get_user_meta($uid,'xv_tagline',true)): ?><p><?php echo esc_html($line); ?></p><?php endif; ?>
   <small><?php printf(esc_html__('С нами с %s года','xin-v2'),esc_html(wp_date('Y',strtotime($member->user_registered)))); ?></small></div>
   <?php if($own)xip_link(xv_author_url(['view'=>'profile']),'settings',__('Настроить профиль','xin-v2'),'hot'); ?>
  </div>
 </header>
 <?php if($own){
 $shelf=xv_favourites($uid);
 $history=xv_history($uid);
 $lists=function_exists('xis_lists')?xis_lists():[];
 xip_metrics([
 ['book-open',$t('Прочитано глав','Chapters read','Capítulos lidos'),xv_read_count($uid)],
 ['heart',$t('В избранном','Favorites','Favoritos'),count($shelf)],
 ['flame',$t('Дней подряд','Day streak','Dias seguidos'),xv_streak($uid)],
 ['trophy',$t('Лучшая серия','Best streak','Melhor sequência'),xv_streak_best($uid)]]);
 } ?>
 <div class="xp-columns">
 <aside>
  <section class="xp-box"><h2><?php esc_html_e('О себе','xin-v2'); ?></h2>
   <?php if($bio):echo wp_kses_post(wpautop($bio));else: ?><p><?php esc_html_e('Описание профиля пока не добавлено.','xin-v2'); ?></p><?php endif; ?>
   <?php foreach(['xv_site'=>__('Сайт','xin-v2'),'xv_telegram'=>'Telegram','xv_donate'=>__('Поддержать','xin-v2')] as $key=>$label){
    $link=get_user_meta($uid,$key,true);
    if(!$link)continue;
    if($key==='xv_telegram')$link='https://t.me/'.rawurlencode(ltrim($link,'@'));
    if(esc_url($link,['http','https']))echo '<a class="xp-line" href="'.esc_url($link,['http','https']).'" rel="nofollow noopener noreferrer">'.esc_html($label).' ↗</a>';
   } ?>
  </section>
  <?php if($own): ?>
   <section class="xp-box"><h2><?php esc_html_e('Только для вас','xin-v2'); ?></h2>
   <?php if(function_exists('xis_labels')):foreach(xis_labels() as $key=>$label): ?>
    <a class="xp-line" href="<?php echo esc_url(add_query_arg('shelf',$key,xv_page_url('template-library.php')).'#shelves'); ?>"><span><?php echo esc_html($label); ?></span><b><?php echo (int)(array_count_values($lists)[$key]??0); ?></b></a>
   <?php endforeach;endif; ?>
   <?php xip_link($writer?xv_author_url():xv_page_url('template-become-author.php'),'pen',$writer?__('Творческая студия','xin-v2'):__('Стать автором','xin-v2')); ?>
   </section>
  <?php endif; ?>
 </aside>
 <div>
 <?php if($own): ?>
  <section class="xp-box xp-resume"><div class="xp-title"><h2><?php echo esc_html($t('Продолжить чтение','Continue reading','Continuar lendo')); ?></h2><a href="<?php echo esc_url(xv_page_url('template-library.php')); ?>"><?php esc_html_e('Моя библиотека','xin-v2'); ?> →</a></div>
  <?php $found=0;foreach($history as $row):
    $book=(int)$row['novel'];$ch=(int)$row['chapter'];
    if(get_post_status($book)!=='publish'||get_post_status($ch)!=='publish'||(int)get_post_meta($ch,'_xin_novel',true)!==$book)continue;
    $index=xv_chapter_index($book,false);$pos=array_search($ch,array_map('intval',$index),true);
    $pct=$pos===false?0:round(($pos+1)*100/count($index));
    ?>
   <a class="xp-reading" href="<?php echo esc_url(get_permalink($ch)); ?>">
    <span class="xp-cover"><?php if($cover=xv_cover_url($book)): ?><img src="<?php echo esc_url($cover); ?>" alt=""><?php else:xv_the_icon('book');endif; ?></span>
    <div><b><?php echo esc_html(get_the_title($book)); ?></b><small><?php echo esc_html(xv_chapter_number($ch).' · '.get_the_title($ch)); ?></small>
    <progress value="<?php echo (int)$pct; ?>" max="100"></progress></div><?php xv_the_icon('arrow-right'); ?>
   </a>
  <?php if(++$found>=3)break;endforeach;
  if(!$found): ?><p><?php echo esc_html($t('Откройте главу, и здесь появится ссылка на неё. Историю видите только вы.','Open a chapter to save it here. Only you can see your history.','Abra um capítulo para voltar a ele aqui. Só você vê o histórico.')); ?></p>
  <?php xip_link(get_post_type_archive_link('novel'),'compass',__('Каталог','xin-v2'),'hot');endif; ?>
  </section>
 <?php endif; ?>
 <?php if($ids):
 $pin=(int)get_user_meta($uid,'xv_pin',true);
 $sort=sanitize_key($_GET['portfolio']??'');
 $page=max(1,(int)get_query_var('paged'));
 $query=new WP_Query(['post_type'=>'novel','post_status'=>'publish','post__in'=>$ids,'posts_per_page'=>12,'paged'=>$page,'orderby'=>match($sort){'title'=>'title','new'=>'date',default=>'modified'},'order'=>$sort==='title'?'ASC':'DESC']);
 ?>
 <section class="xp-box">
 <div class="xp-title"><h2><?php esc_html_e('Произведения','xin-v2'); ?> · <?php echo count($ids); ?></h2>
 <form method="get" action="<?php echo esc_url(get_author_posts_url($uid)); ?>"><select name="portfolio" aria-label="<?php echo esc_attr($t('Сортировка','Sort','Ordenar')); ?>">
 <?php foreach([''=>$t('Обновления','Updated','Atualizações'),'new'=>$t('Сначала новые','Newest','Mais recentes'),'title'=>$t('По алфавиту','Alphabetical','Ordem alfabética')] as $v=>$label): ?>
 <option value="<?php echo esc_attr($v); ?>" <?php selected($sort,$v); ?>><?php echo esc_html($label); ?></option>
 <?php endforeach; ?></select><button class="xp-btn"><?php xv_the_icon('filter');echo esc_html($t('Применить','Apply','Aplicar')); ?></button></form></div>
 <?php if($page===1 && in_array($pin,$ids,true)): ?>
 <a class="xp-line" href="<?php echo esc_url(get_permalink($pin)); ?>"><?php xv_the_icon('star');echo esc_html(get_the_title($pin)); ?> ↗</a>
 <?php endif; ?>
 <div class="xp-portfolio"><?php foreach($query->posts as $book)xv_novel_card($book->ID); ?></div>
 <?php xv_pagination($query); ?></section>
 <?php elseif(!$own || !$history): ?>
  <section class="xp-box"><h2><?php echo esc_html($t('Выбор читателей','Readers’ picks','Escolha dos leitores')); ?></h2>
  <div class="xp-portfolio"><?php foreach(xv_get_novels('popular',3) as $book)xv_novel_card($book->ID); ?></div>
  </section>
 <?php endif; ?>
 </div></div>
</div>
<?php get_footer(); ?>
