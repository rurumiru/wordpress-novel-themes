<?php
defined('ABSPATH') || exit;
$book = $args['book'] ?? null;
$cover = $book ? xv_cover_url($book->ID) : '';
?>
<div class="creator-book">
    <div class="creator-cover">
        <?php xv_the_icon('book-open'); ?>
        <img alt="" <?php if ($cover): ?>src="<?php echo esc_url($cover); ?>"<?php else: ?>hidden<?php endif; ?>>
    </div>
    <div>
        <small><?php echo esc_html(xv_creator_label('Предпросмотр карточки','Book preview','Prévia do livro')); ?></small>
        <strong data-title data-default="<?php esc_attr_e('Новый тайтл','xin-v2'); ?>"><?php echo esc_html($book ? $book->post_title : __('Новый тайтл','xin-v2')); ?></strong>
        <span data-credit></span><p data-summary></p>
    </div>
</div>
