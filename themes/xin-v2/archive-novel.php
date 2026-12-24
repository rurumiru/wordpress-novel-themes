<?php
defined('ABSPATH') || exit;
get_header();
global $wp_query;
$f = xv_catalog_filters();
$term = is_tax() ? get_queried_object() : null;
$base = $term ? get_term_link($term) : get_post_type_archive_link('novel');
$t = static fn(...$args)=>esc_html(xv_creator_label(...$args));
$sorts = [
    'new'=>$t('Сначала новые','Newest first','Mais recentes'),
    'updated'=>$t('Свежие главы','Latest chapters','Últimos capítulos'),
    'popular'=>$t('По просмотрам','Most viewed','Mais lidos'),
    'rating'=>$t('По рейтингу','Top rated','Melhores avaliações'),
    'chapters'=>$t('Больше глав','Most chapters','Mais capítulos'),
    'title'=>$t('По алфавиту','Alphabetical','Ordem alfabética'),
    'oldest'=>$t('Сначала старые','Oldest first','Mais antigos')
];
$active = 0;
foreach(array_diff_key($f,array_flip(['sort','layout','q','match_genres'])) as $v) $active += is_array($v) ? count($v) : (int)($v!=='');
$rows = $f['layout']==='rows';
?>
<div class="xi-find">
<header><h1><?php echo $term ? esc_html($term->name) : $t('Каталог','Catalog','Catálogo'); ?></h1>
<span><?php echo $t('Найдено','Results','Resultados').' · '.(int)$wp_query->found_posts; ?></span></header>
<form method="get" action="<?php echo esc_url($base); ?>">
<div class="xf-bar">
<label><?php xv_the_icon('search'); ?><input type="search" name="q" value="<?php echo esc_attr($f['q']); ?>" placeholder="<?php echo $t('Название или описание','Title or description','Título ou descrição'); ?>"></label>
<select name="sort" aria-label="<?php echo $t('Сортировка','Sort','Ordenar'); ?>">
<?php foreach($sorts as $key=>$label): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($key,$f['sort']); ?>><?php echo $label; ?></option><?php endforeach; ?>
</select>
<select name="layout" aria-label="<?php echo $t('Вид','Layout','Visualização'); ?>"><option value="grid"><?php echo $t('Обложки','Covers','Capas'); ?></option><option value="rows" <?php selected($rows); ?>><?php echo $t('Список','List','Lista'); ?></option></select>
<button class="xf-go"><?php echo $t('Найти','Search','Buscar'); ?></button>
</div>
<details class="xf-panel" open>
<summary><?php echo $t('Фильтры','Filters','Filtros').($active?' · '.$active:''); ?></summary>
<?php foreach([
    'status'=>['novel_status',$t('Статус','Status','Status')],
    'genres'=>['genre',$t('Жанры','Genres','Gêneros')],
    'exclude_genres'=>['genre',$t('Исключить жанры','Exclude genres','Excluir gêneros')],
    'tags_in'=>['novel_tag',$t('Теги','Tags','Tags')]
] as $name=>[$tax,$title]):
if(is_tax($tax)) continue;
$terms=get_terms(['taxonomy'=>$tax,'hide_empty'=>true]);
if(!$terms || is_wp_error($terms)) continue; ?>
<details <?php if($f[$name] || in_array($name,['status','genres'],true)) echo 'open'; ?>>
<summary><?php echo $title; ?></summary>
<?php if($name==='genres'): ?><label><input type="checkbox" name="match_genres" value="all" <?php checked($f['match_genres'],'all'); ?>> <?php echo $t('Все выбранные сразу','Match all selected','Incluir todos os selecionados'); ?></label><?php endif; ?>
<div class="xf-options"><?php foreach($terms as $item): ?>
<label><input type="checkbox" name="<?php echo esc_attr($name); ?>[]" value="<?php echo esc_attr($item->slug); ?>" <?php checked(in_array($item->slug,$f[$name],true)); ?>><span><?php echo esc_html($item->name); ?></span></label>
<?php endforeach; ?></div></details>
<?php endforeach; ?>
<div class="xf-fields">
<?php foreach(['min_rating'=>$t('Оценка от','Min. rating','Nota mínima'),'min_chapters'=>$t('Глав от','Min. chapters','Mín. de capítulos'),'from_year'=>$t('Год от','From year','Ano inicial'),'to_year'=>$t('Год до','To year','Ano final'),'writer'=>$t('Автор или переводчик','Author or translator','Autor ou tradutor'),'country'=>$t('Страна','Country','País')] as $name=>$title): ?>
<label><?php echo $title; ?><input name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($f[$name]); ?>" <?php echo in_array($name,['writer','country'],true)?'type="text"':'type="number" min="0"'; if($name==='min_rating') echo ' max="5" step="0.1"'; ?>></label>
<?php endforeach; ?></div>
<footer><button class="xf-go"><?php echo $t('Применить','Apply','Aplicar'); ?></button><a href="<?php echo esc_url($base); ?>"><?php echo $t('Сбросить','Reset','Limpar'); ?></a></footer>
</details>
<div class="xf-results">
<div class="<?php echo $rows?'xf-rows':'xf-grid'; ?>">
<?php while(have_posts()): the_post(); if(!$rows): xv_novel_card(get_the_ID()); else: ?>
<article><a href="<?php the_permalink(); ?>"><?php if(xv_cover_url(get_the_ID())): ?><img alt="" src="<?php echo esc_url(xv_cover_url(get_the_ID())); ?>"><?php endif; ?></a>
<div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<strong>★ <?php echo esc_html(get_post_meta(get_the_ID(),'_xin_rating',true) ?: '—'); ?> · <?php $n=(int)get_post_meta(get_the_ID(),'_xin_chapter_count',true); echo esc_html($n.' '.xv_label_chapters($n)); ?></strong>
<p><?php echo esc_html(wp_trim_words(get_the_excerpt(),36)); ?></p><?php echo get_the_term_list(get_the_ID(),'genre','', ' · '); ?></div></article>
<?php endif; endwhile; ?></div>
<?php if(!$wp_query->post_count): ?><h2><?php echo $t('Ничего не найдено','No matches','Nenhum resultado'); ?></h2><a href="<?php echo esc_url($base); ?>"><?php echo $t('Сбросить фильтры','Clear filters','Limpar filtros'); ?></a><?php endif; ?>
<?php xv_pagination(); ?></div>
</form></div>
<?php get_footer(); ?>
