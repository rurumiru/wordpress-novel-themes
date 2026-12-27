<?php
defined('ABSPATH') || exit;
// The unified dashboard requires an explicit setup command. Browsing it never rebuilds menus.
add_filter('pre_option_xs_setup_pending',static fn($value)=>xip_on('xin-setup') ? 0 : $value);
add_action('admin_menu',static function(){
 if(!current_user_can('manage_options')||!xip_supported())return;
 remove_menu_page('xin-v2');
 remove_submenu_page('tools.php','xi-editorial');
 remove_action('admin_notices','xs_first_run_notice');
 foreach(['modules'=>xip_text('Модули','Modules','Módulos'),'health'=>xip_text('Диагностика','Site checks','Diagnóstico'),'review'=>xip_text('Редактура','Editorial','Revisão'),'settings'=>xip_text('Настройки','Settings','Configurações')] as $tab=>$label){
  add_submenu_page('xi-platform',$label,$label,'manage_options',$tab==='modules'?'xi-platform':'admin.php?page=xi-platform&xi='.$tab);
 }
},100);
add_action('admin_menu',static function(){
 $hook=add_menu_page('XI Platform','XI Platform','manage_options','xi-platform','xip_panel','dashicons-book-alt',3);
 add_action('load-'.$hook,static function(){add_action('admin_enqueue_scripts','xip_assets',50);});
});
add_filter('plugin_action_links_xi-platform/xi-platform.php',static function($links){
 if(current_user_can('manage_options')) array_unshift($links,'<a href="'.esc_url(admin_url('admin.php?page=xi-platform')).'">XI Platform</a>');
 return $links;
});
function xip_panel_url($admin=false){
 return $admin || !xip_supported() || !xv_manage_url() ? admin_url('admin.php?page=xi-platform') : xv_manage_url();
}
function xip_standalone(){
 $names=array_map(static fn($key)=>$key.'/'.$key.'.php',array_keys(xip_modules()));
 return array_values(array_intersect($names,(array)get_option('active_plugins',[])));
}
function xip_panel_form($operation,$confirmation=''){
 echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" data-ask="'.esc_attr($confirmation).'">';
 echo '<input type="hidden" name="action" value="xip_panel"><input type="hidden" name="op" value="'.esc_attr($operation).'"><input type="hidden" name="admin" value="'.(int)is_admin().'">';
 wp_nonce_field('xip_panel_'.$operation,'token',false);
}
add_action('admin_post_xip_panel',static function(){
 if(!current_user_can('manage_options'))wp_die('Forbidden','',['response'=>403]);
 $op=sanitize_key($_POST['op'] ?? '');
 check_admin_referer('xip_panel_'.$op,'token');
 $back=xip_panel_url(!empty($_POST['admin']));
 $tab='modules';
 $message='saved';
 if($op==='integrate' && current_user_can('activate_plugins') && !is_multisite()){
  require_once ABSPATH.'wp-admin/includes/plugin.php';
  $old=xip_standalone();
  foreach($old as $file){
   if(!is_file(XIP_ROOT.'modules/'.$file)||!current_user_can('deactivate_plugin',$file))wp_die('Unavailable','',['response'=>403]);
  }
  $off=(array)get_option('xip_disabled',[]);
  update_option('xip_disabled',array_values(array_diff($off,array_map('dirname',$old))),false);
  deactivate_plugins($old,true,false);
 }elseif($op==='modules'){
  $disabled=[];
  foreach(xip_modules() as $key=>$fn){
   if(!isset($_POST['enable'][$key]))$disabled[]=$key;
  }
  update_option('xip_disabled',$disabled,false);
 }elseif($op==='settings' && xip_supported()){
  $tab='settings';
  foreach(['footer_note','coin_label'] as $name){
   if(isset($_POST[$name]))xv_set_opt($name,sanitize_text_field(wp_unslash($_POST[$name])));
  }
  xv_set_opt('plus_url',esc_url_raw(wp_unslash($_POST['plus_url']??''),['http','https']));
  xv_set_opt('catalog_per_page',max(6,min(96,absint($_POST['catalog_per_page']??24))));
  foreach(['discussions','reader_toolbar','glossary'] as $key)xv_set_opt($key,!empty($_POST[$key]));
 }elseif($op==='recount' && function_exists('xs_refresh_counter_batch') && xip_supported()){
  $tab='health';
  if(!get_option('xs_counters_pending')){
   update_option('xs_counter_cursor',0,false);update_option('xs_counters_pending',1,false);
  }
  xs_refresh_counter_batch();
  delete_transient('xv_site_stats');
  $message=get_option('xs_counters_pending')?'more':'saved';
 }elseif($op==='setup' && function_exists('xs_automatic_setup') && xip_supported()){
  $tab='health';
  $result=xs_automatic_setup();
  if(is_wp_error($result)||!empty($result['errors']))$message='failed';
 }elseif($op==='demo' && function_exists('xin_demo_ready') && xin_demo_ready() && !xin_demo_ids() && current_user_can('publish_posts') && xip_supported()){
  $tab='health';
  $result=xin_demo_install();
  if(is_wp_error($result)||!xin_demo_ids())$message='failed';
 }elseif($op==='theme' && current_user_can('switch_themes') && current_user_can('install_themes') && !is_multisite()){
  $target=get_theme_root().'/xin-v2';
  if(!is_dir($target) && is_dir(XIP_ROOT.'bundle/xin-v2')){
   require_once ABSPATH.'wp-admin/includes/file.php';
   if(!WP_Filesystem() || !wp_mkdir_p($target) || is_wp_error(copy_dir(XIP_ROOT.'bundle/xin-v2',$target)))wp_die('Theme installation failed.');
   wp_clean_themes_cache();
  }
  if(!wp_get_theme('xin-v2')->exists())wp_die('Theme unavailable.');
  switch_theme('xin-v2');
  $tab='health';
 }else{wp_die('Unavailable','',['response'=>400]);}
 wp_safe_redirect(add_query_arg(['xi'=>$tab,'result'=>$message],$back));exit;
});
function xip_panel(){
 if(!current_user_can('manage_options'))return;
 $t='xip_text';
 $ready=xip_supported();
 $url=xip_panel_url(is_admin());
 $tabs=['modules'=>$t('Модули','Modules','Módulos'),'health'=>$t('Диагностика','Site checks','Diagnóstico'),'review'=>$t('Редактура','Editorial','Revisão'),'settings'=>$t('Настройки','Settings','Configurações')];
 $tab=sanitize_key($_GET['xi']??'modules');
 if(!isset($tabs[$tab]))$tab='modules';
 $stats=$ready?xv_manage_stats():[];
 $descriptions=[
 'xi-shelves'=>['bookmark',$t('Полки читателя','Reading shelves','Estantes'),$t('Личные списки, статусы и переход к последней главе.','Private lists, reading status and chapter shortcuts.','Listas pessoais, progresso e atalhos de leitura.')],
 'xi-editorial'=>['pen',$t('Редакторская проверка','Editorial checks','Revisão editorial'),$t('Книги без обложки, аннотации, жанра или опубликованных глав.','Find books missing covers, summaries, genres or chapters.','Encontre obras sem capa, sinopse, gênero ou capítulos.')],
 'xi-demo-content'=>['languages',$t('Демо и языки','Demo library','Acervo de demonstração'),$t('Демонстрационные книги и их версии на русском, английском и португальском.','Demo titles and their Russian, English and Portuguese editions.','Obras de exemplo em russo, inglês e português.')],
 'xin-setup'=>['settings',$t('Настройка сайта','Site setup','Configuração do site'),$t('Служебные страницы, меню, ссылки и пересчёт глав.','Service pages, menus, permalinks and chapter counts.','Páginas, menus, links e contagem de capítulos.')]
 ];
 ?>
 <div class="xip xip-control <?php echo is_admin()?'xip-admin':''; ?>">
  <header class="xp-banner">
   <small>XI COMMUNITY　 /　 <?php echo esc_html(XIP_VERSION); ?></small>
   <h1>XI Platform</h1>
   <?php if($ready): ?><div class="xp-actions">
    <?php if(xv_author_url() && xv_manage_url()): ?>
    <a class="xp-btn paper" href="<?php echo esc_url(xv_author_url()); ?>"><?php xv_the_icon('pen');echo esc_html($t('Студия','Studio','Estúdio')); ?></a>
    <a class="xp-btn glass" href="<?php echo esc_url(xv_manage_url(['moderate'=>1])); ?>"><?php echo esc_html($t('Модерация','Moderation','Moderação').' · '.($stats['asks']+$stats['hold']+$stats['pending'])); ?></a>
    <?php else: ?>
    <a class="xp-btn paper" href="<?php echo esc_url(add_query_arg('xi','health',$url)); ?>"><?php echo esc_html($t('Настроить страницы','Set up pages','Configurar páginas')); ?></a>
    <?php endif; ?>
    <a class="xp-btn glass" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($t('Сайт','Site','Site')); ?> ↗</a>
   </div><?php endif; ?>
  </header>
  <?php if(!empty($_GET['result'])): ?><p class="xp-message" role="status"><?php echo esc_html(match($_GET['result']){
    'saved'=>$t('Изменения сохранены','Changes saved','Alterações salvas'),
    'more'=>$t('Пакет обработан. Продолжите пересчёт.','Batch processed. Continue recounting.','Lote processado. Continue a contagem.'),
    default=>$t('Проверьте результат настройки','Check the setup report','Verifique a configuração')
   }); ?></p><?php endif; ?>
  <?php if(!$ready): ?>
   <section class="xp-box"><h2><?php echo esc_html($t('Тема XI Novels','XI Novels theme','Tema XI Novels')); ?></h2>
   <?php if(current_user_can('install_themes') && current_user_can('switch_themes') && !is_multisite()):
    xip_panel_form('theme',$t('Переключить тему сайта на XI Novels?','Switch the site theme to XI Novels?','Mudar para XI Novels?')); ?>
    <button class="xp-btn hot"><?php echo esc_html($t('Установить и активировать тему','Install and activate theme','Instalar e ativar tema')); ?></button></form>
   <?php else: ?>XIN-V2 3.1 Beta 7+<?php endif; ?></section>
  <?php else: ?>
   <?php xip_metrics([
    ['book',$t('Книги','Books','Livros'),wp_count_posts('novel')->publish],
    ['layers',$t('Главы','Chapters','Capítulos'),wp_count_posts('chapter')->publish],
    ['users',$t('Участники','Members','Membros'),$stats['users']],
    ['comment',$t('Заявки авторов','Applications','Pedidos'),$stats['asks']]
   ]); ?>
   <nav class="xp-tabs"><?php foreach($tabs as $key=>$label): ?><a <?php if($tab===$key) echo 'aria-current="page"'; ?> href="<?php echo esc_url(add_query_arg('xi',$key,$url)); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?></nav>
   <?php if($tab==='modules' && ($old=xip_standalone())): ?>
    <section class="xp-box"><h2><?php echo esc_html($t('Переход на единый плагин','Switch to one plugin','Migrar para um plugin')); ?></h2>
    <p><?php echo esc_html($t('Отдельные плагины пока управляются WordPress. Переключите их на встроенные модули, чтобы управлять ими здесь. Данные и файлы сохранятся.','WordPress still controls the standalone plugins. Switch to bundled modules to manage them here. Files and data will be preserved.','O WordPress ainda controla os plugins separados. Use os módulos integrados para gerenciá-los aqui. Seus arquivos e dados serão mantidos.')); ?></p>
    <p><?php echo esc_html(implode(' · ',array_map('dirname',$old))); ?></p>
    <?php if(current_user_can('activate_plugins') && !is_multisite()):
     xip_panel_form('integrate',$t('Отключить перечисленные плагины и включить встроенные модули?','Deactivate these plugins and enable the bundled modules?','Desativar estes plugins e ativar os módulos integrados?')); ?>
     <button class="xp-btn hot"><?php echo esc_html($t('Перейти на модули','Use bundled modules','Usar módulos integrados')); ?></button></form>
    <?php endif; ?></section>
   <?php elseif($tab==='modules'):
    xip_panel_form('modules'); ?>
    <div class="xp-modules">
    <?php foreach($descriptions as $key=>[$icon,$title,$desc]): ?>
     <label class="xp-module xp-box">
      <span class="xp-icon"><?php xv_the_icon($icon); ?></span>
      <span><b><?php echo esc_html($title); ?></b><small><?php echo esc_html($key); ?></small></span>
      <input type="checkbox" class="xp-switch" role="switch" name="enable[<?php echo esc_attr($key); ?>]" value="1" <?php checked(xip_on($key)); ?>>
      <span class="xp-desc"><?php echo esc_html($desc); ?></span>
     </label>
    <?php endforeach; ?>
    </div>
    <div class="xp-save"><span><?php echo esc_html($t('При отключении данные сохраняются.','Disabling a module keeps its data.','Os dados são mantidos ao desativar.')); ?></span><button class="xp-btn hot"><?php echo esc_html($t('Сохранить модули','Save modules','Salvar módulos')); ?></button></div></form>
   <?php elseif($tab==='health'): ?>
   <div class="xp-modules">
    <section class="xp-box"><h2><?php echo esc_html($t('Состояние сайта','Site status','Estado do site')); ?></h2>
     <?php $checks=['PHP GD'=>function_exists('imagecreatetruecolor'),'ZIP'=>class_exists('ZipArchive'),$t('Постоянные ссылки','Permalinks','Links permanentes')=>(bool)get_option('permalink_structure')];
     $pages=['auth'=>$t('Вход','Sign in','Entrar'),'library'=>$t('Библиотека','Library','Biblioteca'),'ranking'=>$t('Рейтинг','Ranking','Ranking'),'author'=>$t('Студия','Studio','Estúdio'),'manage'=>$t('Управление','Dashboard','Gestão')];
     foreach($pages as $tpl=>$name)$checks[$name]=xv_page_url('template-'.$tpl.'.php');
     foreach($checks as $title=>$ok): ?><div class="xp-line">
      <?php if(is_string($ok) && $ok): ?><a href="<?php echo esc_url($ok); ?>"><?php echo esc_html($title); ?> ↗</a>
      <?php else: ?><span><?php echo esc_html($title); ?></span><?php endif; ?>
      <b><?php echo esc_html($ok?'✓':$t('Проверить','Check','Verificar')); ?></b></div><?php endforeach; ?>
    </section>
    <section class="xp-box"><h2><?php echo esc_html($t('Обслуживание','Maintenance','Manutenção')); ?></h2>
     <?php if(function_exists('xs_refresh_counter_batch')): ?>
     <?php xip_panel_form('recount'); ?><button class="xp-btn"><?php echo esc_html($t('Пересчитать главы','Recount chapters','Recontar capítulos')); ?></button></form>
     <p><?php echo esc_html($t('Настройка обновит меню, главную страницу, ссылки и параметры обсуждений.','Setup updates menus, homepage, permalinks and discussion settings.','A configuração altera menus, página inicial, links e comentários.')); ?></p>
     <?php xip_panel_form('setup',$t('Применить стандартные настройки сайта?','Apply site defaults?','Aplicar configurações padrão?')); ?><button class="xp-btn"><?php echo esc_html($t('Настроить страницы и меню','Set up pages and menus','Configurar páginas e menus')); ?></button></form>
     <?php else: ?><p>XIN Setup · <?php echo esc_html($t('Отключён','Disabled','Desativado')); ?></p><?php endif; ?>
     <?php if(function_exists('xin_demo_ready') && xin_demo_ready() && !xin_demo_ids() && current_user_can('publish_posts')):
      xip_panel_form('demo',$t('Добавить демо-контент?','Import demo content?','Importar demonstração?')); ?><button class="xp-btn"><?php echo esc_html($t('Добавить демо-контент','Import demo library','Importar acervo de exemplo')); ?></button></form>
     <?php endif; ?>
    </section>
   </div>
   <?php elseif($tab==='review'): ?>
    <section class="xp-box"><h2>XI Editorial</h2>
    <?php if(function_exists('xie_issues')):
     $page=max(1,absint($_GET['batch']??1));
     $query=new WP_Query(['post_type'=>'novel','post_status'=>['publish','pending','future','draft'],'posts_per_page'=>24,'paged'=>$page,'perm'=>'editable']);
     $shown=0;
     foreach($query->posts as $book):if(!current_user_can('edit_post',$book->ID))continue;$shown++; ?>
      <a class="xp-line" href="<?php echo esc_url(xv_author_url(['work'=>$book->ID,'view'=>'novel'])); ?>"><b><?php echo esc_html(get_the_title($book)); ?></b><span><?php echo esc_html(implode(' · ',xie_issues($book))?:'✓'); ?></span></a>
     <?php endforeach;if(!$shown) echo '<p>'.esc_html($t('Нет доступных для правки книг.','No editable books.','Nenhum livro editável.')).'</p>';
     for($i=1;$i<=$query->max_num_pages && $query->max_num_pages>1;$i++): ?><a class="xp-btn" href="<?php echo esc_url(add_query_arg(['xi'=>'review','batch'=>$i],$url)); ?>"><?php echo (int)$i; ?></a><?php endfor; ?>
    <?php else: ?><?php echo esc_html($t('Включите редакторскую проверку в модулях.','Enable editorial checks in Modules.','Ative a revisão nos módulos.')); ?><?php endif; ?>
    </section>
   <?php else: xip_panel_form('settings'); ?>
    <div class="xp-box xp-fields">
    <?php foreach(['footer_note'=>$t('Текст в подвале','Footer note','Rodapé'),'coin_label'=>$t('Название валюты','Currency label','Moeda'),'plus_url'=>$t('Ссылка поддержки','Support URL','Link de apoio'),'catalog_per_page'=>$t('Книг на странице каталога','Books per catalog page','Livros por página')] as $key=>$label): ?>
     <label><?php echo esc_html($label); ?><input name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr(xv_opt($key)); ?>" <?php echo $key==='catalog_per_page'?'type="number" min="6" max="96" required':($key==='plus_url'?'type="url"':'type="text"'); ?>></label>
    <?php endforeach; ?>
    <?php foreach(['discussions'=>$t('Обсуждения','Discussions','Discussões'),'reader_toolbar'=>$t('Панель читалки','Reader toolbar','Barra de leitura'),'glossary'=>$t('Подсказки словаря','Glossary hints','Dicas do glossário')] as $key=>$label): ?>
     <label class="xp-line"><?php echo esc_html($label); ?><input class="xp-switch" role="switch" type="checkbox" name="<?php echo esc_attr($key); ?>" value="1" <?php checked((bool)xv_opt($key,true)); ?>></label>
    <?php endforeach; ?></div>
    <div class="xp-save"><button class="xp-btn hot"><?php echo esc_html($t('Сохранить настройки','Save settings','Salvar configurações')); ?></button></div></form>
   <?php endif; ?>
  <?php endif; ?>
 </div>
 <?php
}
