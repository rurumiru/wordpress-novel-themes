<?php
defined('ABSPATH') || exit;
// Older clients stored an empty item (ID 0) as the first favorite.
add_filter('get_user_metadata',static function($value,$uid,$key,$single){
 static $loading=false;
 if($loading || $key!=='_xin_favourites' || !$single || $value!==null)return $value;
 $loading=true;
 try{$items=get_metadata_raw('user',$uid,$key,true);}
 finally{$loading=false;}
 return [array_values(array_unique(array_filter(array_map('absint',(array)$items))))];
},20,4);
// WordPress normally skips the initial insert when recording revisions.
add_action('wp_after_insert_post',static function($id,$post,$updated){
 if($updated || !in_array($post->post_type,['chapter','novel'],true) || $post->post_status==='auto-draft')return;
 if(($_POST['action']??'')!=='xv_save_'.$post->post_type || !current_user_can('edit_post',$id))return;
 if(wp_revisions_enabled($post))wp_save_post_revision($id);
},30,3);
function xip_metrics($items){
 echo '<div class="xp-metrics">';
 foreach($items as [$icon,$label,$value]){
  echo '<div><span class="xp-icon">';xv_the_icon($icon);
  echo '</span><div><b>'.esc_html(number_format_i18n($value)).'</b><small>'.esc_html($label).'</small></div></div>';
 }
 echo '</div>';
}
function xip_link($url,$icon,$label,$class=''){
 if(!$url)return;
 echo '<a class="xp-btn '.esc_attr($class).'" href="'.esc_url($url).'">';
 if($icon)xv_the_icon($icon);
 echo esc_html($label).'</a>';
}
function xip_account_nav($tab){
 $t='xip_text';
 $items=[
 'member'=>['user',$t('Профиль','Profile','Perfil'),get_author_posts_url(get_current_user_id())],
 'library'=>['bookmark',$t('Библиотека','Library','Biblioteca'),xv_page_url('template-library.php')],
 'studio'=>['pen',$t('Студия','Studio','Estúdio'),xv_author_url()],
 'profile'=>['settings',$t('Настройки','Settings','Configurações'),xv_author_url(['view'=>'profile'])]];
 if(current_user_can('manage_options'))$items['panel']=['layers','XI Platform',xv_manage_url()];
 echo '<nav class="xp-tabs xp-personal">';
 foreach($items as $name=>[$icon,$label,$url]){
  if(!$url)continue;
  echo '<a href="'.esc_url($url).'"'.($name===$tab?' aria-current="page"':'').'>';
  xv_the_icon($icon);echo esc_html($label).'</a>';
 }
 echo '</nav>';
}
add_action('wp_footer',static function(){
 if(!is_user_logged_in() || !xip_supported() || !is_page_template('template-library.php'))return;
 echo '<template id="xp-library-nav"><div class="xip xp-library">';
 xip_account_nav('library');
 echo '</div></template>';
},5);
// Validate changes independently from public profile attributes.
add_action('admin_post_xip_account',static function(){
 check_admin_referer('xip_account','_xip_account');
 $user=wp_get_current_user();
 if(!$user->exists() || !xip_supported())wp_die('Forbidden','',['response'=>403]);
 $back=xv_author_url(['view'=>'profile']);
 $return=static function($status)use($back){wp_safe_redirect(add_query_arg('account',$status,$back).'#security');exit;};
 $old=(string)wp_unslash($_POST['current']??'');
 if(!wp_check_password($old,$user->user_pass,$user->ID))$return('current');
 $email=trim(wp_unslash($_POST['email']??''));
 if(!is_email($email)||($email!==$user->user_email && email_exists($email)))$return('email');
 $data=['ID'=>$user->ID,'user_email'=>$email];
 $password=(string)wp_unslash($_POST['new_password']??'');
 if($password!==''){
  if(preg_match_all('/./us',$password)<12 || $password!==wp_unslash($_POST['confirm_password']??''))$return('password');
  $data['user_pass']=$password;
 }
 $result=wp_update_user($data);
 if(is_wp_error($result))$return('error');
 $return('saved');
});
add_action('admin_post_xv_save_profile',static function(){
 if(!xip_supported() || empty($_FILES['avatar']['name']))return;
 check_admin_referer('xv_save_profile');
 $file=$_FILES['avatar'];
 $type=wp_check_filetype_and_ext($file['tmp_name'],$file['name']);
 if($file['error'] || !$type['type'] || !in_array($type['type'],['image/png','image/jpeg','image/webp','image/gif'],true) || !wp_getimagesize($file['tmp_name'])){
  wp_safe_redirect(xv_author_url(['view'=>'profile','account'=>'avatar']));exit;
 }
},2);
add_filter('tiny_mce_before_init',static function($settings,$id){
 if(!is_admin() && in_array($id,['xvcontent','xvdescription'],true)){
  $settings['toolbar1']='formatselect,bold,italic,underline,strikethrough,blockquote,bullist,numlist,alignleft,aligncenter,alignright,link,unlink,removeformat,undo,redo';
  $settings['content_style']='body#tinymce {font:18px/1.82 Georgia,serif;padding:10px 5%;max-width:740px;margin:0 auto;color:#222139;overflow-wrap:anywhere}body#tinymce blockquote{margin:1em 0;border-left:3px solid #8061e8;padding-left:1em}img{max-width:100%;height:auto}';
 }
 return $settings;
},20,2);
function xip_tools($part,$work,$view){
 $t='xip_text';
 $id=$view==='chapter'?$part:$work;
 ?>
 <div class="xp-tools" data-owner="<?php echo get_current_user_id(); ?>" data-item="<?php echo (int)$id; ?>" data-work="<?php echo (int)$work; ?>"
 data-saved="<?php echo esc_attr($t('Копия в браузере','Browser copy','Cópia no navegador')); ?>" data-missing="<?php echo esc_attr($t('Копия недоступна','Copy unavailable','Cópia indisponível')); ?>">
 <button type="button" class="xp-btn" data-focus aria-pressed="false"><?php xv_the_icon('expand'); ?><span><?php echo esc_html($t('Фокус','Focus','Foco')); ?></span><span hidden><?php echo esc_html($t('Выйти из фокуса','Exit focus','Sair do foco')); ?></span></button>
 <button type="button" class="xp-btn hot" data-publish-options hidden><?php echo esc_html($t('К сохранению','Save options','Opções para salvar')); ?></button>
 <button type="button" class="xp-btn" data-file><?php xv_the_icon('upload');echo esc_html($t('Вставить TXT','Insert TXT','Inserir TXT')); ?></button>
 <button type="button" class="xp-btn" data-export><?php xv_the_icon('download');echo esc_html($t('Скачать TXT','Export TXT','Salvar TXT')); ?></button>
 <input hidden type="file" accept=".txt,text/plain" data-file-input>
 <span data-copy-state></span>
 <div data-copy-prompt hidden><span><?php echo esc_html($t('Найдена локальная копия','Local copy found','Cópia local encontrada')); ?></span>
 <button type="button" class="xp-btn" data-restore><?php echo esc_html($t('Восстановить','Recover','Recuperar')); ?></button>
 <button type="button" class="xp-btn" data-discard><?php echo esc_html($t('Удалить копию','Discard copy','Excluir cópia')); ?></button></div>
 </div>
 <?php
 if(!$id || !current_user_can('edit_post',$id))return;
 $revisions=wp_get_post_revisions($id,['posts_per_page'=>8,'orderby'=>'ID','order'=>'DESC']);
 if(!$revisions)return;
 $post=get_post($id);
 $seen=[];
 foreach($revisions as $revision){
  if($post->post_content===$revision->post_content || isset($seen[$revision->post_content])) continue;
  $seen[$revision->post_content]=1;
  if(count($seen)===1)echo '<details class="xp-history"><summary>'.esc_html($t('История текста','Text history','Histórico do texto')).'</summary>';
  echo '<div class="xp-line"><span>'.esc_html(get_the_date('d.m.Y H:i',$revision).' · '.wp_trim_words(wp_strip_all_tags($revision->post_content),10)).'</span><textarea hidden>'.esc_textarea(wp_kses_post($revision->post_content)).'</textarea><button type="button" class="xp-btn" data-revision>'.esc_html($t('В редактор','Load in editor','Usar no editor')).'</button></div>';
 }
 if($seen)echo '</details>';
}
