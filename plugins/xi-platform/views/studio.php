<?php
defined('ABSPATH') || exit;
get_header();
$t='xip_text';
$view=sanitize_key($_GET['view']??'');
$work=absint($_GET['work']??0);
$part=absint($_GET['part']??0);
$valid=(!$work || (get_post_type($work)==='novel' && current_user_can('edit_post',$work)));
if($part && ($view!=='chapter'||!$work||get_post_type($part)!=='chapter'||(int)get_post_meta($part,'_xin_novel',true)!==$work||!current_user_can('edit_post',$part)))$valid=false;
if(!$work && in_array($view,['chapter','glossary'],true))$valid=false;
if(!in_array($view,['','profile','novel','chapter','glossary'],true))$valid=false;
?>
<div class="xip xp-studio xi-desk" data-mode="<?php echo esc_attr($view); ?>">
<?php xip_account_nav($view==='profile'?'profile':'studio');xv_author_notice(); ?>
<?php if($view==='profile'): ?>
 <?php require XIP_ROOT.'views/settings.php'; ?>
<?php elseif(!xv_can_author()): ?>
 <header class="xp-banner"><small>XI NOVELS</small><h1><?php esc_html_e('Творческая студия','xin-v2'); ?></h1>
 <div class="xp-actions"><?php xip_link(xv_page_url('template-become-author.php'),'pen',__('Стать автором','xin-v2'),'paper');xip_link(home_url('/help/#publish'),'book-open',$t('Как начать','Getting started','Como começar'),'glass'); ?></div></header>
<?php elseif(!$valid): ?>
 <section class="xp-box"><?php esc_html_e('Недостаточно прав.','xin-v2'); xip_link(xv_author_url(),'arrow-right',__('Все работы','xin-v2')); ?></section>
<?php elseif(!$view && !$work): ?>
 <?php require XIP_ROOT.'views/projects.php'; ?>
<?php else: ?>
 <header class="xp-title">
  <div><a href="<?php echo esc_url(xv_author_url()); ?>">← <?php esc_html_e('Все работы','xin-v2'); ?></a>
  <h1><?php echo esc_html($work ? get_the_title($work) : __('Новое произведение','xin-v2')); ?></h1></div>
  <?php if($work && $view!=='chapter') xip_link(xv_author_url(['work'=>$work,'view'=>'chapter']),'plus',__('Новая глава','xin-v2'),'hot'); ?>
 </header>
 <?php if($work): ?>
 <nav class="xp-tabs xp-sub">
 <?php foreach([''=>__('Главы','xin-v2'),'novel'=>__('Настройки тайтла','xin-v2'),'glossary'=>__('Словарь','xin-v2')] as $key=>$name): ?>
 <a <?php if($key===($view==='chapter'?'':$view))echo 'aria-current="page"'; ?> href="<?php echo esc_url(xv_author_url(['work'=>$work,'view'=>$key])); ?>"><?php echo esc_html($name); ?></a>
 <?php endforeach; ?>
 </nav>
 <?php endif; ?>
 <div class="xp-edit">
 <?php
 if(in_array($view,['novel','chapter'],true)) xip_tools($part,$work,$view);
 $template=match($view){'novel'=>'novel-form','chapter'=>'chapter-form','glossary'=>'glossary',default=>'chapters'};
 get_template_part('template-parts/author',$template,['novel'=>$work,'chapter'=>$part]);
 ?>
 </div>
<?php endif; ?>
</div>
<?php get_footer(); ?>
