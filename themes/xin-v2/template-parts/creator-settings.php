<?php
defined('ABSPATH') || exit;
$uid = get_current_user_id();
$portfolio = xv_portfolio_ids($uid);
$pin = (int)get_user_meta($uid,'xv_pin',true);
?>
<div class="creator-preview" data-scene="<?php echo esc_attr(xv_creator_style($uid)); ?>">
    <div class="creator-portrait"><?php echo xv_avatar($uid,80); ?></div>
    <div><strong data-name data-default="<?php echo esc_attr(wp_get_current_user()->display_name); ?>"><?php echo esc_html(xv_author_name($uid)); ?></strong>
    <p data-tagline><?php echo esc_html(get_user_meta($uid,'xv_tagline',true)); ?></p></div>
</div>
<fieldset class="creator-scenes">
    <legend><?php echo esc_html(xv_creator_label('Фон профиля','Profile background','Fundo do perfil')); ?></legend>
    <?php foreach (xv_creator_themes() as $key=>$name): ?>
        <label><input type="radio" name="creator_theme" value="<?php echo esc_attr($key); ?>" <?php checked($key,xv_creator_style($uid)); ?>><span data-scene="<?php echo esc_attr($key); ?>"><?php echo esc_html($name); ?></span></label>
    <?php endforeach; ?>
</fieldset>
<?php if ($portfolio): ?>
<div class="xv-field">
    <label class="xv-label" for="creator-pin"><?php echo esc_html(xv_creator_label('Закрепить книгу в профиле','Feature a book','Destacar um livro')); ?></label>
    <select class="xv-select" id="creator-pin" name="creator_pin">
        <option value="0"><?php echo esc_html(xv_creator_label('Без закрепления','No featured book','Nenhum destaque')); ?></option>
        <?php foreach ($portfolio as $book): ?>
        <option value="<?php echo (int)$book; ?>" <?php selected($pin,$book); ?>><?php echo esc_html(get_the_title($book)); ?></option>
        <?php endforeach; ?>
    </select>
</div>
<?php endif; ?>
