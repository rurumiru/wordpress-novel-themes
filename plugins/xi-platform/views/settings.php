<?php
defined('ABSPATH') || exit;
$user=wp_get_current_user();
$t='xip_text';
$status=sanitize_key($_GET['account']??'');
$messages=[
 'saved'=>$t('Аккаунт обновлён','Account updated','Conta atualizada'),
 'current'=>$t('Проверьте текущий пароль','Check your current password','Confira a senha atual'),
 'password'=>$t('Пароли должны совпадать и содержать не менее 12 символов.','Use matching passwords of at least 12 characters.','Use senhas iguais com pelo menos 12 caracteres.'),
 'email'=>$t('Проверьте адрес почты','Check your email address','Confira o e-mail'),
 'avatar'=>$t('Выберите изображение JPG, PNG, GIF или WebP.','Choose a JPG, PNG, GIF or WebP image.','Escolha uma imagem JPG, PNG, GIF ou WebP.'),
 'error'=>$t('Не удалось обновить аккаунт','Update failed','Erro ao atualizar')];
?>
<header class="xp-title"><h1><?php esc_html_e('Мой профиль','xin-v2'); ?></h1>
<?php xip_link(get_author_posts_url($user->ID),'eye',__('Смотреть профиль','xin-v2')); ?></header>
<?php if($status==='avatar'): ?><p class="xp-message"><?php echo esc_html($messages[$status]); ?></p><?php endif; ?>
<form class="creator-form xv-form xp-prefs" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
 <input type="hidden" name="action" value="xv_save_profile"><?php wp_nonce_field('xv_save_profile'); ?>
 <div>
  <section class="xp-box">
  <?php get_template_part('template-parts/creator-settings'); ?>
  <div class="xp-avatar"><label><?php esc_html_e('Аватар','xin-v2'); ?>
  <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif"></label>
  <?php if(get_user_meta($user->ID,'xv_avatar_id',true)): ?><label><input type="checkbox" name="drop_avatar" value="1"><?php esc_html_e('Убрать аватар','xin-v2'); ?></label><?php endif; ?></div>
  </section>
  <section class="xp-box xp-fields">
   <h2><?php echo esc_html($t('Публичные данные','Public profile','Perfil público')); ?></h2>
   <?php foreach(xv_profile_fields() as $key=>$field):
    if($key==='xv_site'): ?></section><section class="xp-box xp-fields"><h2><?php echo esc_html($t('Ссылки и поддержка','Links and support','Links e apoio')); ?></h2><?php endif; ?>
    <label><?php echo esc_html($field['label']); ?>
     <?php if($field['type']==='textarea'): ?><textarea rows="4" name="<?php echo esc_attr($key); ?>"><?php echo esc_textarea(xv_profile_value($user->ID,$key)); ?></textarea>
     <?php else: ?><input type="<?php echo $field['type']==='url'?'url':'text'; ?>" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr(xv_profile_value($user->ID,$key)); ?>">
     <?php endif; ?>
    </label>
   <?php endforeach; ?>
  </section>
 </div>
 <aside class="xp-box">
  <span class="xp-icon"><?php xv_the_icon('profile'); ?></span><h2><?php esc_html_e('Аккаунт','xin-v2'); ?></h2>
  <small><?php esc_html_e('Логин','xin-v2'); ?></small><p><?php echo esc_html($user->user_login); ?></p>
  <small><?php esc_html_e('Почта','xin-v2'); ?></small><p><?php echo esc_html($user->user_email); ?></p>
  <button type="submit" class="xp-btn hot"><?php xv_the_icon('check');esc_html_e('Сохранить','xin-v2'); ?></button>
  <a class="xp-btn" href="#security"><?php xv_the_icon('lock');echo esc_html($t('Почта и пароль','Email and password','E-mail e senha')); ?></a>
 </aside>
</form>
<details class="xp-box" id="security" <?php if(isset($messages[$status])&&$status!=='avatar')echo 'open'; ?>>
 <summary><?php xv_the_icon('lock');echo esc_html($t('Почта и пароль','Email and password','E-mail e senha')); ?></summary>
 <?php if(isset($messages[$status])&&$status!=='avatar'): ?><p role="status"><?php echo esc_html($messages[$status]); ?></p><?php endif; ?>
 <form class="xp-fields" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
  <input type="hidden" name="action" value="xip_account"><?php wp_nonce_field('xip_account','_xip_account'); ?>
  <label><?php esc_html_e('Почта','xin-v2'); ?><input type="email" name="email" autocomplete="email" value="<?php echo esc_attr($user->user_email); ?>" required></label>
  <label><?php echo esc_html($t('Текущий пароль','Current password','Senha atual')); ?><input type="password" name="current" required autocomplete="current-password"></label>
  <label><?php echo esc_html($t('Новый пароль · от 12 символов','New password · 12+ characters','Nova senha · 12 ou mais caracteres')); ?><input type="password" minlength="12" name="new_password" autocomplete="new-password"></label>
  <label><?php echo esc_html($t('Повторите пароль','Confirm password','Confirme a senha')); ?><input type="password" minlength="12" name="confirm_password" autocomplete="new-password"></label>
  <button class="xp-btn hot"><?php esc_html_e('Сохранить','xin-v2'); ?></button>
 </form>
</details>
