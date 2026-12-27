<?php
/** Localized help for XIN Setup's information pages. */
defined( 'ABSPATH' ) || exit;

$section = $args['section'];
$t = 'xv_creator_label';
$catalog = get_post_type_archive_link( 'novel' );
$library = xv_page_url( 'template-library.php' );
$apply = xv_page_url( 'template-become-author.php' );
$help = get_page_by_path( 'help' );
$guide = $help && is_post_publicly_viewable( $help ) ? get_permalink( $help ) : '';
if ( 'help' === $section ) {
	wp_enqueue_script( 'xi-guide', get_theme_file_uri( 'assets/js/guide.js' ), array(), xv_asset_ver( 'assets/js/guide.js' ), true );
	$title = $t( 'Чем вам помочь?', 'How can we help?', 'Como podemos ajudar?' );
	$topics = array(
		'read' => array( 'book-open', $t( 'Чтение', 'Reading', 'Leitura' ), $catalog, __( 'Каталог', 'xin-v2' ), array(
			array( $t( 'Как найти книгу по жанру?', 'How do I browse by genre?', 'Como buscar por gênero?' ),
				$t( 'Откройте фильтры в каталоге и отметьте жанры. Можно выбрать совпадение по одному или всем жанрам и отдельно исключить ненужные. Укажите статус и нажмите «Применить».', 'Open the catalog filters and select genres. Match any or all of them and exclude genres separately. Choose a status and apply your filters.', 'Abra os filtros do catálogo. Selecione um ou mais gêneros e escolha se a obra deve ter todos ou apenas um deles. Exclua os demais, defina o status e aplique os filtros.' ) ),
			array( $t( 'Где изменить шрифт и цвет страницы?', 'How do I change the text and page color?', 'Como mudo a letra e a cor da página?' ),
				$t( 'Откройте главу и нажмите на шестерёнку вверху. Кнопки «−» и «+» меняют размер букв. Здесь же можно сменить фон и ширину текста.', 'Open a chapter and use the gear at the top. The minus and plus buttons adjust text size. You can also change the background and line width.', 'Abra um capítulo e toque na engrenagem no topo. Use menos e mais para ajustar o tamanho das letras. Também é possível alterar o fundo e a largura do texto.' ) ),
			array( $t( 'Что означает замок рядом с главой?', 'Why is a chapter locked?', 'Por que há um cadeado no capítulo?' ),
				$t( 'Так отмечен ранний доступ. Откройте главу, чтобы проверить дату выхода для всех читателей. Если доступ уже есть, убедитесь, что вошли в нужный аккаунт.', 'The lock marks early access. Open the chapter to check the public release date. If you already have access, check which account you are using.', 'O cadeado indica acesso antecipado. Abra o capítulo para ver a data de liberação. Se já tem acesso, confira se entrou na conta certa.' ) ),
		) ),
		'account' => array( 'bookmark', $t( 'Аккаунт и полки', 'Account and shelves', 'Conta e estantes' ), $library, __( 'Моя библиотека', 'xin-v2' ), array(
			array( $t( 'Как продолжить чтение на другом устройстве?', 'How do I continue on another device?', 'Como continuar em outro aparelho?' ),
				$t( 'Войдите на обоих устройствах в один аккаунт. Добавьте книгу в избранное на её странице, откройте главу и вернитесь к книге через библиотеку. Настройки оформления читалки могут отличаться в разных браузерах.', 'Use the same account on both devices. Add the book to favorites, open a chapter and return to it from your library. Reader preferences can differ between browsers.', 'Entre com a mesma conta nos dois aparelhos. Adicione a obra aos favoritos, abra um capítulo e retome a leitura pela biblioteca. As preferências de leitura podem variar entre navegadores.' ) ),
			array( $t( 'Как восстановить пароль?', 'How do I reset my password?', 'Como recuperar a senha?' ),
				$t( 'На странице входа выберите «Забыли пароль?». Укажите логин или почту, затем проверьте письмо со ссылкой, в том числе в папке «Спам».', 'Select “Forgot password?” at sign-in. Enter your username or email and check your inbox and spam folder for the reset link.', 'Na página de login, escolha a opção de recuperar a senha. Informe o usuário ou e-mail e procure o link na caixa de entrada e na pasta de spam.' ) ),
			array( $t( 'Почему нет кнопки регистрации?', 'Why is there no sign-up button?', 'Por que não vejo a opção de cadastro?' ),
				$t( 'Регистрацию открывает владелец сайта. Если кнопки нет, новые аккаунты сейчас не создаются через форму. Открытые главы доступны гостям.', 'Site owners control registration. When it is closed, you can still read public chapters as a guest.', 'O cadastro depende da configuração do site. Mesmo com o cadastro fechado, você pode ler capítulos públicos sem entrar.' ) ),
		) ),
		'publish' => array( 'pen', $t( 'Авторам и переводчикам', 'Authors and translators', 'Autores e tradutores' ), $apply ?: xv_author_url(), $apply ? __( 'Стать автором', 'xin-v2' ) : __( 'Открыть студию', 'xin-v2' ), array(
			array( $t( 'Как получить доступ к студии?', 'How do I get studio access?', 'Como ter acesso ao estúdio?' ),
				$t( 'Войдите и откройте «Стать автором». Кратко расскажите о книге или переводе и отправьте заявку. После одобрения в студии появятся инструменты публикации.', 'Sign in, open the author application and describe your book or translation. Once approved, you can publish from the studio.', 'Entre, abra o formulário para autores e descreva seu livro ou tradução. Depois da aprovação, você poderá publicar pelo estúdio.' ) ),
			array( $t( 'Как оформить первую новеллу?', 'How do I set up a book?', 'Como criar minha primeira obra?' ),
				$t( 'В студии создайте тайтл. Заполните название, авторство и аннотацию, отметьте жанры и добавьте вертикальную обложку в пропорции 2 к 3. Сохраните книгу перед добавлением глав.', 'Create a title in the studio. Add the name, credits, synopsis, genres and a portrait cover with a 2 to 3 aspect ratio. Save before adding chapters.', 'Crie a obra no estúdio. Preencha título, créditos, sinopse e gêneros. Use uma capa vertical na proporção de 2 por 3 e salve antes de criar capítulos.' ) ),
			array( $t( 'Как отложить публикацию главы?', 'How do I schedule a chapter?', 'Como agendar um capítulo?' ),
				$t( 'Откройте книгу в студии и добавьте главу. Укажите номер и название, вставьте текст и проверьте абзацы. Сохраните черновик для вычитки или выберите дату и время выхода.', 'Open the book in the studio and add a chapter. Enter the number, title and text. Check the paragraphs, then save a draft for review or choose a release date and time.', 'Abra a obra no estúdio e adicione um capítulo. Informe número, título e texto. Confira os parágrafos, salve um rascunho para revisão ou escolha a data e hora da publicação.' ) ),
		) ),
	);
} elseif ( 'rules' === $section ) {
	$title = $t( 'Правила сообщества', 'Community guidelines', 'Regras da comunidade' );
	$cards = array(
		array( 'comment', $t( 'Обсуждайте книгу', 'Discuss the book', 'Converse sobre a obra' ),
			$t( 'Критикуйте текст и решения героев. Уважайте собеседников и не публикуйте чужие личные данные.', 'Talk about the writing and characters. Respect other people and keep their personal information private.', 'Comente o texto e as escolhas dos personagens. Respeite as pessoas e preserve seus dados pessoais.' ) ),
		array( 'eye', $t( 'Берегите интригу', 'Mind the spoilers', 'Cuidado com spoilers' ),
			$t( 'Обсуждайте события под той главой, где они произошли. Предупреждайте о спойлерах до раскрытия сюжета.', 'Discuss events under the relevant chapter and warn readers before sharing plot twists.', 'Converse sobre os acontecimentos no capítulo correspondente e avise antes de revelar detalhes da trama.' ) ),
		array( 'pen', $t( 'Указывайте авторство', 'Credit the creators', 'Dê os créditos' ),
			$t( 'Публикуйте свои работы и материалы, на размещение которых у вас есть разрешение. Укажите автора, переводчиков и художника обложки.', 'Publish your own work or material you have permission to share. Credit the author, translators and cover artist.', 'Publique trabalhos próprios ou materiais que tenha autorização para compartilhar. Dê crédito a autores, tradutores e ilustradores.' ) ),
	);
} else {
	$title = $t( 'Обратная связь', 'Get in touch', 'Fale conosco' );
	$cards = array(
		array( 'comment', $t( 'Опечатка в главе', 'Typo in a chapter', 'Erro no capítulo' ),
			$t( 'Оставьте комментарий под главой с короткой цитатой и предложенным исправлением. Так переводчик сразу увидит контекст.', 'Leave a comment on the chapter with a short quote and your suggested correction so the translator has the context.', 'Deixe um comentário no capítulo com uma breve citação e a correção sugerida para ajudar o tradutor.' ),
			get_post_type_archive_link( 'chapter' ), __( 'Обновления', 'xin-v2' ) ),
		array( 'pen', $t( 'Предложить перевод', 'Propose a translation', 'Proponha uma tradução' ),
			$t( 'В заявке укажите название, язык оригинала и кто будет работать над переводом.', 'Include the title, source language and team in your application.', 'Informe o título, a língua original e a equipe no pedido.' ),
			xv_page_url( 'template-become-author.php' ), __( 'Стать автором', 'xin-v2' ) ),
		array( 'code', $t( 'Ошибка в теме', 'Theme issue', 'Problema no tema' ),
			$t( 'Укажите страницу, браузер и шаги, после которых возникла ошибка. Обсуждение на GitHub публичное. Уберите из снимков и текста личные данные.', 'Include the page, browser and steps to reproduce the issue. GitHub issues are public. Remove personal data from text and screenshots.', 'Informe a página, o navegador e os passos para reproduzir o problema. O relato no GitHub é público. Retire dados pessoais do texto e das imagens.' ),
			'https://github.com/rurumiru/wordpress-novel-themes/issues', 'GitHub Issues' ),
	);
}
?>
<div class="xv-section xv-section-wide xi-guide">
	<header>
		<span><?php xv_the_icon( 'sparkles' ); ?><?php echo esc_html( xv_ui_label( get_the_title() ) ); ?></span>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( isset( $topics ) ) : ?>
			<label hidden class="xi-guide-search"><?php xv_the_icon( 'search' ); ?>
				<input type="search" aria-label="<?php esc_attr_e( 'Поиск', 'xin-v2' ); ?>" placeholder="<?php echo esc_attr( $t( 'Поиск по вопросам и ответам', 'Search questions and answers', 'Buscar perguntas e respostas' ) ); ?>">
			</label>
		<?php elseif ( $guide ) : ?>
			<a href="<?php echo esc_url( $guide ); ?>"><?php esc_html_e( 'Помощь', 'xin-v2' ); ?> →</a>
		<?php endif; ?>
	</header>
	<?php if ( isset( $topics ) ) : ?>
		<div class="xi-guide-layout">
			<nav aria-label="<?php esc_attr_e( 'На этой странице', 'xin-v2' ); ?>">
				<?php foreach ( $topics as $key => $topic ) : ?>
					<a href="#<?php echo esc_attr( $key ); ?>"><?php xv_the_icon( $topic[0] ); ?><?php echo esc_html( $topic[1] ); ?></a>
				<?php endforeach; ?>
			</nav>
			<div>
				<p role="status" hidden><?php echo esc_html( $t( 'Совпадений нет. Попробуйте другое слово.', 'No results. Try a different word.', 'Nenhum resultado. Tente outra palavra.' ) ); ?></p>
				<?php foreach ( $topics as $key => [ $icon, $label, $url, $action, $items ] ) : ?>
					<section id="<?php echo esc_attr( $key ); ?>">
						<h2><?php echo esc_html( $label ); ?></h2>
						<?php foreach ( $items as [ $question, $answer ] ) : ?>
							<details><summary><?php echo esc_html( $question ); ?><?php xv_the_icon( 'plus' ); ?></summary>
								<p><?php echo esc_html( $answer ); ?></p></details>
						<?php endforeach; ?>
						<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $action ); ?> →</a><?php endif; ?>
					</section>
				<?php endforeach; ?>
			</div>
		</div>
	<?php else : ?>
		<div class="xi-guide-cards">
			<?php foreach ( $cards as $card ) : ?>
				<section><?php xv_the_icon( $card[0] ); ?><h2><?php echo esc_html( $card[1] ); ?></h2>
					<p><?php echo esc_html( $card[2] ); ?></p>
					<?php if ( ! empty( $card[3] ) ) : ?><a href="<?php echo esc_url( $card[3] ); ?>"><?php echo esc_html( $card[4] ); ?> →</a><?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
