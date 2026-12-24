<?php
defined('ABSPATH') || exit;
$id = $args['id'];
$ids = xv_chapter_index($id,false);
$t = static fn(...$args)=>esc_html(xv_creator_label(...$args));
$recent = xv_posts_in_order(array_reverse(array_slice($ids,-3)));
$pos = array_search((int)xv_progress($id),$ids,false);
?>
<aside class="xf-facts">
<h2><?php echo $t('О книге','Book details','Sobre a obra'); ?></h2>
<dl>
<?php foreach([
    $t('Автор','Author','Autor')=>xv_novel_author($id),
    $t('Перевод','Translation','Tradução')=>get_post_meta($id,'_xin_translator',true),
    $t('Страна','Country','País')=>get_post_meta($id,'_xin_country',true),
    $t('Год','Year','Ano')=>get_post_meta($id,'_xin_year',true),
    $t('На сайте с','Added','Adicionada em')=>get_the_date('d.m.Y',$id),
    $t('Глав опубликовано','Published chapters','Capítulos publicados')=>count($ids),
    $t('Просмотры','Views','Visualizações')=>number_format_i18n(xv_get_views($id))
] as $label=>$value): if((string)$value==='') continue; ?>
<div><dt><?php echo $label; ?></dt><dd><?php echo esc_html($value); ?></dd></div>
<?php endforeach; ?></dl>
<?php if($pos!==false): ?><label><?php echo $t('Прогресс','Progress','Progresso').' · '.($pos+1).' / '.count($ids); ?><progress value="<?php echo $pos+1; ?>" max="<?php echo count($ids); ?>"></progress></label><?php endif; ?>
<?php echo get_the_term_list($id,'novel_tag','<p>#',' · #','</p>'); ?>
</aside>
<?php if($recent): ?>
<section class="xf-chapters">
<h2><?php echo $t('Последние главы','Latest chapters','Últimos capítulos'); ?></h2>
<?php foreach($recent as $i=>$chapter) xv_toc_row($chapter,count($ids)-$i); ?>
<a href="#xv-book-chapters" class="xf-more"><?php echo $t('Все главы','All chapters','Todos os capítulos'); ?> →</a>
</section>
<?php endif; ?>
