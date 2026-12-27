<?php
defined('ABSPATH') || exit;
$books=xv_author_novels();
$states=array_count_values(wp_list_pluck($books,'post_status'));
$stats=xv_author_stats();
?>
<header class="xp-banner">
 <small><?php xv_the_icon('pen');echo esc_html(xv_author_name(get_current_user_id())); ?></small>
 <h1><?php esc_html_e('Творческая студия','xin-v2'); ?></h1>
 <div class="xp-actions">
 <?php xip_link(xv_author_url(['view'=>'novel']),'plus',__('Новое произведение','xin-v2'),'paper');
 if($books)xip_link(xv_author_url(['work'=>$books[0]->ID,'view'=>'chapter']),'pen',$t('Новая глава','New chapter','Novo capítulo'),'glass');
 else xip_link(home_url('/help/#publish'),'book-open',$t('Как начать','Getting started','Como começar'),'glass'); ?>
 </div>
</header>
<?php xip_metrics([
 ['book',$t('Произведения','Projects','Obras'),count($books)],
 ['layers',$t('Глав в каталоге','Published chapters','Capítulos publicados'),$stats['chapters']],
 ['eye',__('Просмотры','xin-v2'),$stats['views']],
 ['pen',$t('Книг в черновиках','Draft books','Livros em rascunho'),$states['draft']??0]
]); ?>
<div class="xp-title">
 <h2><?php esc_html_e('Ваши произведения','xin-v2'); ?></h2>
 <?php if($books): ?><label class="xp-search"><?php xv_the_icon('search'); ?><input type="search" data-xv-work-search placeholder="<?php esc_attr_e('Найти произведение…','xin-v2'); ?>" aria-label="<?php esc_attr_e('Поиск по своим произведениям','xin-v2'); ?>"></label><?php endif; ?>
</div>
<?php if($books): ?>
<div class="xp-filters">
 <?php foreach([''=>__('Все','xin-v2'),'publish'=>__('Опубликован','xin-v2'),'draft'=>__('Черновик','xin-v2'),'future'=>__('По расписанию','xin-v2'),'pending'=>$t('На проверке','Pending','Em análise')] as $key=>$label):
 $count=$key?($states[$key]??0):count($books);if(!$count)continue; ?>
 <button type="button" class="xp-btn" data-work-state="<?php echo esc_attr($key); ?>" aria-pressed="<?php echo $key?'false':'true'; ?>"><?php echo esc_html($label.' · '.$count); ?></button>
 <?php endforeach; ?>
 <select class="xf-sort" aria-label="<?php echo esc_attr($t('Сортировка','Sort','Ordenar')); ?>">
 <?php foreach(['recent'=>$t('Последние правки','Recently edited','Últimas edições'),'title'=>$t('По алфавиту','Alphabetical','Ordem alfabética'),'views'=>$t('По просмотрам','Most viewed','Mais lidos')] as $key=>$val): ?>
 <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($val); ?></option>
 <?php endforeach; ?></select>
</div>
<p class="xp-box" data-work-empty hidden><?php echo esc_html($t('Ничего не найдено','No matches','Nenhum resultado')); ?></p>
<div class="xv-works xp-projects">
 <?php foreach($books as $index=>$book):
 $id=$book->ID;
 $url=xv_author_url(['work'=>$id]);
 $cover=xv_cover_url($id);
 $num=(int)get_post_meta($id,'_xin_chapter_count',true);
 $views=xv_get_views($id);
 ?>
 <article class="xv-work xp-project" data-index="<?php echo (int)$index; ?>" data-state="<?php echo esc_attr($book->post_status); ?>" data-views="<?php echo (int)$views; ?>">
  <a class="xp-cover" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr(get_the_title($book)); ?>"><?php if($cover): ?><img src="<?php echo esc_url($cover); ?>" alt=""><?php else:xv_the_icon('book-open');endif; ?></a>
  <div><div class="xp-hint"><span class="xp-pill"><?php echo esc_html(get_post_status_object($book->post_status)->label); ?></span><?php echo esc_html(get_the_modified_date('d.m.Y',$book)); ?></div>
  <h3 class="xv-work-title"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html(get_the_title($book)); ?></a></h3>
  <div class="xp-hint"><?php xv_the_icon('layers');echo esc_html(xv_counted($num,xv_label_chapters($num)));xv_the_icon('eye');echo esc_html(number_format_i18n($views)); ?></div>
  <?php do_action('xv_work_checks',$book); ?></div>
  <div class="xp-actions"><?php xip_link($url,'list',__('Главы','xin-v2'));xip_link(add_query_arg('view','novel',$url),'settings',$t('Правка','Edit','Editar'));xip_link(add_query_arg('view','chapter',$url),'plus',__('Новая глава','xin-v2'),'hot'); ?></div>
 </article>
 <?php endforeach; ?>
</div>
<?php else: ?>
 <section class="xp-box xp-start"><span class="xp-icon"><?php xv_the_icon('book-open'); ?></span><h2><?php esc_html_e('Работ пока нет','xin-v2'); ?></h2>
 <p><?php echo esc_html($t('Добавьте название и аннотацию, сохраните черновик и переходите к первой главе.','Save a title and synopsis as a draft, then start your first chapter.','Salve o título e a sinopse e comece o primeiro capítulo.')); ?></p>
 <?php xip_link(xv_author_url(['view'=>'novel']),'plus',__('Создать тайтл','xin-v2'),'hot'); ?></section>
<?php endif; ?>
