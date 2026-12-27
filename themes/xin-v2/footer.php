<?php
/**
 * Подвал сайта.
 *
 * @package XIN_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$xv_brand = xv_brand();
$xv_stats = xv_site_stats();
$xv_note  = trim( (string) ( xv_opt( 'footer_note' ) ?: get_bloginfo( 'description' ) ) );
$xv_library = xv_page_url( 'template-library.php' );
$xv_hub     = xv_page_url( 'template-hub.php' );
$xv_studio  = xv_author_url();
$xv_help = get_page_by_path( 'help' );
$xv_help_url = $xv_help && is_post_publicly_viewable( $xv_help ) ? get_permalink( $xv_help ) : '';
$xv_contacts = get_page_by_path( 'contacts' );
$xv_info    = array_filter( array_map( 'get_page_by_path', array( 'rules', 'support', 'become-author' ) ),
	static fn( $page ) => $page && is_post_publicly_viewable( $page )
);
?>
</main>

<footer class="xv-footer xi-horizon">
	<?php if ( ! is_singular( array( 'chapter', 'comic_chapter' ) ) && $xv_studio && ! is_page_template( 'template-author.php' ) ) : ?>
	<section class="xi-night" aria-labelledby="xi-night-title">
		<img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/moonrise.webp' ) ); ?>" width="2172" height="724" alt="">
		<div class="xi-bound">
			<span class="xi-night-label"><?php xv_the_icon( 'pen' ); ?><?php esc_html_e( 'АВТОРАМ И ПЕРЕВОДЧИКАМ', 'xin-v2' ); ?></span>
			<h2 id="xi-night-title"><?php esc_html_e( 'Здесь начинается ваша история', 'xin-v2' ); ?></h2>
			<div class="xi-night-actions">
				<a href="<?php echo esc_url( $xv_studio ); ?>"><?php esc_html_e( 'Открыть студию', 'xin-v2' ); ?><?php xv_the_icon( 'arrow-right' ); ?></a>
				<?php if ( $xv_help_url ) : ?>
					<a class="xi-how" href="<?php echo esc_url( $xv_help_url . '#publish' ); ?>"><?php xv_the_icon( 'book-open' ); ?><?php echo esc_html( xv_creator_label( 'Как начать', 'Getting started', 'Como começar' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<div class="xi-bound">
		<div class="xi-directory">
			<div class="xi-signature">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="xv-brand"><?php xv_site_logo(); ?></a>
				<?php if ( $xv_note ) : ?><p><?php echo esc_html( $xv_note ); ?></p><?php endif; ?>
				<div class="xi-volume">
					<span><b><?php echo esc_html( number_format_i18n( $xv_stats['novels'] ) ); ?></b><?php echo esc_html( xv_label_titles( $xv_stats['novels'] ) ); ?></span>
					<span><b><?php echo esc_html( number_format_i18n( $xv_stats['chapters'] ) ); ?></b><?php echo esc_html( xv_label_chapters( $xv_stats['chapters'] ) ); ?></span>
				</div>
			</div>
			<nav aria-label="<?php esc_attr_e( 'Разделы', 'xin-v2' ); ?>">
				<h3><?php xv_the_icon( 'compass' ); ?><?php esc_html_e( 'Разделы', 'xin-v2' ); ?></h3>
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) ); ?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'novel' ) ); ?>"><?php esc_html_e( 'Каталог', 'xin-v2' ); ?></a></li>
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'chapter' ) ); ?>"><?php esc_html_e( 'Обновления', 'xin-v2' ); ?></a></li>
						<?php if ( $xv_rank = xv_page_url( 'template-ranking.php' ) ) : ?>
							<li><a href="<?php echo esc_url( $xv_rank ); ?>"><?php esc_html_e( 'Рейтинг', 'xin-v2' ); ?></a></li>
						<?php endif; ?>
						<?php if ( $xv_blog = xv_blog_url() ) : ?>
							<li><a href="<?php echo esc_url( $xv_blog ); ?>"><?php esc_html_e( 'Блог', 'xin-v2' ); ?></a></li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</nav>
			<nav aria-label="<?php esc_attr_e( 'Сообщество', 'xin-v2' ); ?>">
				<h3><?php xv_the_icon( 'users' ); ?><?php esc_html_e( 'Сообщество', 'xin-v2' ); ?></h3>
				<ul>
					<?php if ( $xv_library ) : ?><li><a href="<?php echo esc_url( $xv_library ); ?>"><?php esc_html_e( 'Моя библиотека', 'xin-v2' ); ?></a></li><?php endif; ?>
					<?php if ( $xv_hub ) : ?><li><a href="<?php echo esc_url( $xv_hub ); ?>"><?php echo esc_html( xv_ui_label( 'Уголок читателя' ) ); ?></a></li><?php endif; ?>
					<?php if ( $xv_studio ) : ?><li><a href="<?php echo esc_url( $xv_studio ); ?>"><?php esc_html_e( 'Творческая студия', 'xin-v2' ); ?></a></li><?php endif; ?>
					<?php if ( $xv_contacts && is_post_publicly_viewable( $xv_contacts ) ) : ?><li><a href="<?php echo esc_url( get_permalink( $xv_contacts ) ); ?>"><?php esc_html_e( 'Контакты', 'xin-v2' ); ?></a></li><?php endif; ?>
				</ul>
			</nav>
			<?php if ( $xv_info || $xv_help_url || has_nav_menu( 'footer_info' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Информация', 'xin-v2' ); ?>">
					<h3><?php xv_the_icon( 'layers' ); ?><?php esc_html_e( 'Информация', 'xin-v2' ); ?></h3>
					<?php if ( $xv_help_url ) : ?><a class="xi-to-help" href="<?php echo esc_url( $xv_help_url ); ?>"><?php esc_html_e( 'Помощь', 'xin-v2' ); ?><?php xv_the_icon( 'arrow-right' ); ?></a><?php endif; ?>
					<?php if ( has_nav_menu( 'footer_info' ) ) : ?>
						<?php wp_nav_menu( array( 'theme_location' => 'footer_info', 'container' => false, 'depth' => 1 ) ); ?>
					<?php else : ?>
						<ul>
							<?php foreach ( $xv_info as $xv_page ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $xv_page ) ); ?>"><?php echo esc_html( xv_ui_label( $xv_page->post_title ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
		</div>
		<div class="xi-colophon">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . $xv_brand['name'] ); ?></span>
			<button class="xi-light" type="button" data-xv-theme-toggle aria-label="<?php esc_attr_e( 'Сменить тему', 'xin-v2' ); ?>" title="<?php esc_attr_e( 'Сменить тему', 'xin-v2' ); ?>"><?php xv_the_icon( 'moon' ); ?><?php xv_the_icon( 'sun' ); ?></button>
			<?php xv_lang_switcher(); ?>
			<a class="xi-top" href="#xi-top"><?php esc_html_e( 'Наверх', 'xin-v2' ); ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12l7-7 7 7M12 5v15"/></svg></a>
		</div>
	</div>
</footer>


<?php if ( ! is_singular( 'chapter' ) ) : ?>
	<?php
	// Нижняя панель — только на телефоне. В читалке её нет: там своя
	// панель управления, две сразу перекрывают текст.
	$xv_tabs = array(
		array( 'url' => home_url( '/' ), 'icon' => 'home', 'label' => __( 'Главная', 'xin-v2' ), 'on' => is_front_page() ),
		array( 'url' => get_post_type_archive_link( 'novel' ), 'icon' => 'compass', 'label' => __( 'Каталог', 'xin-v2' ), 'on' => is_post_type_archive( 'novel' ) || is_tax() ),
		array( 'url' => get_post_type_archive_link( 'chapter' ), 'icon' => 'clock', 'label' => __( 'Новое', 'xin-v2' ), 'on' => is_post_type_archive( 'chapter' ) ),
	);

	if ( is_user_logged_in() ) {
		$xv_cabinet = xv_author_url();

		if ( $xv_cabinet && xv_can_author() ) {
			$xv_tabs[] = array( 'url' => $xv_cabinet, 'icon' => 'pen', 'label' => __( 'Работы', 'xin-v2' ), 'on' => is_page_template( 'template-author.php' ) );
		}

		$xv_tabs[] = array( 'url' => get_author_posts_url( get_current_user_id() ), 'icon' => 'user', 'label' => __( 'Профиль', 'xin-v2' ), 'on' => is_author() );
	} else {
		$xv_tabs[] = array( 'url' => wp_login_url(), 'icon' => 'user', 'label' => __( 'Войти', 'xin-v2' ), 'on' => false );
	}
	?>
	<nav class="xv-tabbar" aria-label="<?php esc_attr_e( 'Разделы', 'xin-v2' ); ?>">
		<?php foreach ( $xv_tabs as $xv_tab ) : ?>
			<a class="xv-tabbar-item<?php echo $xv_tab['on'] ? ' is-on' : ''; ?>" href="<?php echo esc_url( $xv_tab['url'] ); ?>"<?php echo $xv_tab['on'] ? ' aria-current="page"' : ''; ?>>
				<?php xv_the_icon( $xv_tab['icon'] ); ?>
				<span><?php echo esc_html( $xv_tab['label'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
