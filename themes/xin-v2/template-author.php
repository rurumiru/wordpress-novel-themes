<?php
/**
 * Template Name: Кабинет автора
 *
 * Три состояния на одной странице: список работ, главы выбранного тайтла и
 * форма правки. Что показать, решают параметры адреса.
 *
 * @package XIN_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! is_user_logged_in() ) {
	?>
	<div class="xv-section">
		<div class="xv-empty">
			<h1 class="xv-empty-title"><?php esc_html_e( 'Кабинет автора', 'xin-v2' ); ?></h1>
			<p class="xv-empty-text"><?php esc_html_e( 'Войдите, чтобы вести свои работы.', 'xin-v2' ); ?></p>
			<a class="xv-btn primary lg" href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Войти', 'xin-v2' ); ?></a>
		</div>
	</div>
	<?php
	get_footer();
	return;
}

// Every signed-in member may edit their own profile without author privileges.
if ( ! xv_can_author() && isset($_GET['view']) && sanitize_key(wp_unslash($_GET['view'])) === 'profile' ) {
	?><div class="xv-member-page xv-member-settings"><?php xv_author_notice(); get_template_part('template-parts/author','profile'); ?></div><?php
	get_footer(); return;
}
if ( ! xv_can_author() ) {
	?>
	<div class="xv-section">
		<div class="xv-empty">
			<h1 class="xv-empty-title"><?php esc_html_e( 'Пока только читатель', 'xin-v2' ); ?></h1>
			<p class="xv-empty-text"><?php esc_html_e( 'Кабинет открывается авторам. Напишите администратору, чтобы получить доступ.', 'xin-v2' ); ?></p>
		</div>
	</div>
	<?php
	get_footer();
	return;
}

$xv_view    = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : '';
$xv_novel   = isset( $_GET['work'] ) ? (int) $_GET['work'] : 0;
$xv_chapter = isset( $_GET['part'] ) ? (int) $_GET['part'] : 0;

if ( $xv_novel && ('novel' !== get_post_type($xv_novel) || !current_user_can('edit_post',$xv_novel)) ) {
	$xv_novel = 0;
}

$xv_stats = !$xv_view && !$xv_novel ? xv_author_stats() : [];
?>

<div class="xv-studio-shell xi-desk">
<div class="xv-section xv-section-wide xv-author-area">
    <header class="xi-desk-head">
        <div>
            <?php if ($xv_view || $xv_novel): ?>
            <a class="xi-back" href="<?php echo esc_url(xv_author_url()); ?>">← <?php esc_html_e('Все работы','xin-v2'); ?></a>
            <?php endif; ?>
            <h1><?php echo esc_html($xv_novel ? get_the_title($xv_novel) : ($xv_view==='profile' ? __('Мой профиль','xin-v2') : ($xv_view==='novel' ? __('Новое произведение','xin-v2') : __('Творческая студия','xin-v2')))); ?></h1>
        </div>
        <div class="xi-desk-buttons">
            <?php if (!$xv_novel && !$xv_view): ?>
                <a class="xv-btn" href="<?php echo esc_url(xv_author_url(['view'=>'profile'])); ?>"><?php xv_the_icon('user'); esc_html_e('Мой профиль','xin-v2'); ?></a>
                <a class="xv-btn primary" href="<?php echo esc_url(xv_author_url(['view'=>'novel'])); ?>">+ <?php esc_html_e('Новое произведение','xin-v2'); ?></a>
            <?php elseif ($xv_novel && $xv_view!=='chapter'): ?>
                <a class="xv-btn primary" href="<?php echo esc_url(xv_author_url(['work'=>$xv_novel,'view'=>'chapter'])); ?>">+ <?php esc_html_e('Новая глава','xin-v2'); ?></a>
            <?php elseif ($xv_view==='profile'): ?>
                <a class="xv-btn" href="<?php echo esc_url(get_author_posts_url(get_current_user_id())); ?>"><?php esc_html_e('Смотреть профиль','xin-v2'); ?> ↗</a>
            <?php endif; ?>
        </div>
    </header>
    <?php if ($xv_novel): ?>
    <nav class="xi-book-nav">
        <?php foreach ([''=>__('Главы','xin-v2'),'novel'=>__('Настройки тайтла','xin-v2'),'glossary'=>__('Словарь','xin-v2')] as $key=>$name): ?>
        <a <?php if ($key===($xv_view==='chapter'?'':$xv_view)) echo 'aria-current="page"'; ?> href="<?php echo esc_url(xv_author_url(['work'=>$xv_novel,'view'=>$key])); ?>"><?php echo esc_html($name); ?></a>
        <?php endforeach; ?>
    </nav>
    <?php endif; ?>
    <?php xv_author_notice(); ?>

	<?php if ( ! $xv_novel && ! $xv_view ) : ?>

		<?php $xv_list = xv_author_novels(); ?>
        <div class="xf-dashboard">
        <?php if($xv_list): $recent=$xv_list[0]; ?>
        <section class="xf-recent">
        <?php if(xv_cover_url($recent->ID)): ?><img src="<?php echo esc_url(xv_cover_url($recent->ID)); ?>" alt=""><?php endif; ?>
        <div><small><?php echo esc_html(xv_creator_label('Последние правки','Recently edited','Última edição').' · '.get_the_modified_date('d.m.Y',$recent)); ?></small>
        <h2><?php echo esc_html(get_the_title($recent)); ?></h2>
        <a href="<?php echo esc_url(xv_author_url(['work'=>$recent->ID])); ?>"><?php echo esc_html(xv_creator_label('К главам','Chapters','Capítulos')); ?> →</a>
        <a href="<?php echo esc_url(xv_author_url(['work'=>$recent->ID,'view'=>'novel'])); ?>"><?php echo esc_html(xv_creator_label('Редактировать','Edit','Editar')); ?></a></div>
        </section><?php endif; ?>
        <div class="xv-stat-strip">
			<div class="xv-stat-cell">
				<span class="xv-stat-value"><?php echo esc_html( number_format_i18n( $xv_stats['novels'] ) ); ?></span>
				<span class="xv-stat-label"><?php echo esc_html( xv_label_titles( $xv_stats['novels'] ) ); ?></span>
			</div>
			<div class="xv-stat-cell">
				<span class="xv-stat-value"><?php echo esc_html( number_format_i18n( $xv_stats['chapters'] ) ); ?></span>
				<span class="xv-stat-label"><?php echo esc_html( xv_label_chapters( $xv_stats['chapters'] ) ); ?></span>
			</div>
			<div class="xv-stat-cell">
				<span class="xv-stat-value"><?php echo esc_html( number_format_i18n( $xv_stats['views'] ) ); ?></span>
				<span class="xv-stat-label"><?php echo esc_html( xv_label_views( $xv_stats['views'] ) ); ?></span>
			</div>
		</div>

		</div>

		<?php if ( $xv_list ) : ?>
			<div class="xv-studio-work-head"><h2><?php esc_html_e( 'Ваши произведения', 'xin-v2' ); ?></h2><input class="xv-input" type="search" data-xv-work-search placeholder="<?php esc_attr_e( 'Найти произведение…', 'xin-v2' ); ?>" aria-label="<?php esc_attr_e( 'Поиск по своим произведениям', 'xin-v2' ); ?>"></div>
			<div class="creator-filters"><select class="xf-sort" aria-label="<?php echo esc_attr(xv_creator_label('Сортировка','Sort','Ordenar')); ?>"><option value="recent"><?php echo esc_html(xv_creator_label('Последние правки','Recently edited','Últimas edições')); ?></option><option value="title"><?php echo esc_html(xv_creator_label('По алфавиту','Alphabetical','Ordem alfabética')); ?></option><option value="views"><?php echo esc_html(xv_creator_label('По просмотрам','Most viewed','Mais lidos')); ?></option></select>
                <?php foreach ([''=>__('Все','xin-v2'),'publish'=>__('Опубликован','xin-v2'),'draft'=>__('Черновик','xin-v2'),'future'=>__('По расписанию','xin-v2'),'pending'=>xv_creator_label('На проверке','Pending','Em análise')] as $key=>$label):
                    $count = $key ? count(wp_list_filter($xv_list,['post_status'=>$key])) : count($xv_list);
                    if (!$count) continue; ?>
                    <button type="button" data-work-state="<?php echo esc_attr($key); ?>" aria-pressed="<?php echo $key?'false':'true'; ?>"><?php echo esc_html($label).' · '.(int)$count; ?></button>
                <?php endforeach; ?>
            </div>
            <p data-work-empty hidden><?php echo esc_html(xv_creator_label('Ничего не найдено','No matches','Nenhum resultado')); ?></p>
            <div class="xv-works">
				<?php foreach ( $xv_list as $xv_item ) : ?>
					<?php $xv_item_rating = xv_rating( $xv_item->ID ); ?>
					<article class="xv-work" data-views="<?php echo (int)xv_get_views($xv_item->ID); ?>" data-state="<?php echo esc_attr($xv_item->post_status); ?>">
						<a class="xv-work-cover" href="<?php echo esc_url( xv_author_url( array( 'work' => $xv_item->ID ) ) ); ?>">
							<?php if ( xv_cover_url( $xv_item->ID ) ) : ?>
								<img src="<?php echo esc_url( xv_cover_url( $xv_item->ID ) ); ?>" alt="" loading="lazy">
							<?php endif; ?>
						</a>
						<div class="xv-work-body">
							<span class="xv-work-status is-<?php echo esc_attr( $xv_item->post_status ); ?>">
								<?php
								$xv_status_obj = get_post_status_object( $xv_item->post_status );
								echo esc_html( $xv_status_obj ? $xv_status_obj->label : $xv_item->post_status );
								?>
							</span>
							<h2 class="xv-work-title">
								<a href="<?php echo esc_url( xv_author_url( array( 'work' => $xv_item->ID ) ) ); ?>"><?php echo esc_html( get_the_title($xv_item) ); ?></a>
							</h2>
							<?php do_action('xv_work_checks', $xv_item); ?>
							<p class="xv-work-meta">
								<span><?php xv_the_icon( 'layers' ); ?><?php echo esc_html( number_format_i18n( (int) get_post_meta( $xv_item->ID, '_xin_chapter_count', true ) ) ); ?></span>
								<span><?php xv_the_icon( 'eye' ); ?><?php echo esc_html( number_format_i18n( xv_get_views( $xv_item->ID ) ) ); ?></span>
								<?php if ( $xv_item_rating['value'] > 0 ) : ?>
									<span><?php xv_the_icon( 'star', '', true ); ?><?php echo esc_html( number_format_i18n( $xv_item_rating['value'], 1 ) ); ?></span>
								<?php endif; ?>
							</p>
						</div>
						<div class="xv-work-actions">
							<a class="xv-btn sm" href="<?php echo esc_url( xv_author_url( array( 'work' => $xv_item->ID, 'view' => 'novel' ) ) ); ?>"><?php xv_the_icon( 'pen' ); ?><?php esc_html_e( 'Редактировать', 'xin-v2' ); ?></a>
							<a class="xv-btn sm" href="<?php echo esc_url( xv_author_url( array( 'work' => $xv_item->ID ) ) ); ?>"><?php esc_html_e( 'Главы', 'xin-v2' ); ?></a>
							<a class="xv-btn primary sm" href="<?php echo esc_url( xv_author_url( array( 'work' => $xv_item->ID, 'view' => 'chapter' ) ) ); ?>">+ <?php esc_html_e( 'Новая глава', 'xin-v2' ); ?></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="xv-empty">
				<p class="xv-empty-title"><?php esc_html_e( 'Работ пока нет', 'xin-v2' ); ?></p>
				<p class="xv-empty-text"><?php esc_html_e( 'Заведите первый тайтл — главы добавите следом.', 'xin-v2' ); ?></p>
				<a class="xv-btn primary lg" href="<?php echo esc_url( xv_author_url( array( 'view' => 'novel' ) ) ); ?>"><?php esc_html_e( 'Создать тайтл', 'xin-v2' ); ?></a>
			</div>
		<?php endif; ?>

	<?php elseif ( 'novel' === $xv_view ) : ?>

		<?php get_template_part( 'template-parts/author', 'novel-form', array( 'novel' => $xv_novel ) ); ?>

	<?php elseif ( 'glossary' === $xv_view ) : ?>

		<?php get_template_part( 'template-parts/author', 'glossary', array( 'novel' => $xv_novel ) ); ?>

	<?php elseif ( 'profile' === $xv_view ) : ?>

		<?php get_template_part( 'template-parts/author', 'profile' ); ?>

	<?php elseif ( 'chapter' === $xv_view ) : ?>

		<?php get_template_part( 'template-parts/author', 'chapter-form', array( 'novel' => $xv_novel, 'chapter' => $xv_chapter ) ); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/author', 'chapters', array( 'novel' => $xv_novel ) ); ?>

	<?php endif; ?>
</div>
</div>

<?php get_footer(); ?>
