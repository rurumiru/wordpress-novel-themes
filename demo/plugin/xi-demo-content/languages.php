<?php
/** Display-only editions. The import and all editing operations use the original records. */
defined('ABSPATH') || exit;

function xin_demo_language() {
    if ((is_admin() && !wp_doing_ajax()) || wp_doing_cron() || !function_exists('xv_current_lang')) return '';
    $lang = xv_current_lang();
    return in_array($lang,['en','pt'],true) ? $lang : '';
}

function xin_demo_editions() {
    static $cache = [];
    $lang = xin_demo_language();
    if (!$lang) return [];
    if (isset($cache[$lang])) return $cache[$lang];
    $pt = $lang==='pt';
    $col = (int)$pt;
    $original = require __DIR__.'/content.php';
    $books = array_merge(require __DIR__.'/illustrated-content.php',$original['novels']);
    $journal = (require __DIR__.'/journal.php')[$lang];
    $rows = [];
    $book = -1;
    foreach (file(__DIR__.'/stories.txt',FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $parts = explode('|',$line);
        if ($line[0]==='@') {
            ++$book;
            $chapter = 0;
            $source = $books[$book];
            $translator = $source['transl'];
            if ($translator==='команда «Восточный ветер»') $translator = $pt?'Equipe Vento Leste':'East Wind Team';
            if ($translator==='сольный перевод') $translator = $pt?'Tradução individual':'Solo translation';
            $rows['novel'][$source['title']] = [
                'title'=>ltrim($parts[$col],'@'),'_xin_author_name'=>$parts[2],'_xin_translator'=>$translator,
                'source'=>$source
            ];
        } elseif (count($parts)===2) {
            $entry = &$rows['novel'][$source['title']];
            if (!isset($entry['excerpt'])) $entry['excerpt']=$parts[$col];
            else $entry['content']='<p>'.$entry['excerpt'].'</p><p>'.$parts[$col].'</p>';
            unset($entry);
        } else {
            ++$chapter;
            $rows['chapter'][$source['title']][$chapter]=[
                'title'=>$parts[$col],
                'content'=>'<p>'.str_replace('~','</p><p>',$parts[2+$col]).'</p>',
                'source'=>$source['chapters'][$chapter-1]
            ];
        }
    }
    foreach ($original['posts'] as $i=>$post) {
        $v=$journal[$i];
        $rows['post'][$post['title']]=['title'=>$v[0],'excerpt'=>$v[1],'content'=>'<p>'.$v[2].'</p><p>'.$v[3].'</p>','source'=>$post];
    }
    foreach ($original['banners'] as $i=>$banner) {
        $rows['banner'][$banner['title']]=array_combine(['title','subtitle','text','cta','badge'],$journal[5+$i]);
    }
    return $cache[$lang]=apply_filters('xin_demo_editions',$rows,$lang);
}

function xin_demo_entry($id) {
    if (!$id || !xin_demo_language() || (isset($_GET['view']) && in_array($_GET['view'],['novel','chapter'],true) && is_page_template('template-author.php'))) return [];
    $p=get_post($id);
    if (!$p || !in_array($p->post_type,['novel','chapter','post','xin_banner','xv_banner'],true)) return [];
    if (!get_post_meta($id,'_xin_demo',true) && !apply_filters('xin_demo_legacy_sample',false,$p)) return [];
    $rows=xin_demo_editions();
    if ($p->post_type==='chapter') {
        $parent=get_post((int)get_post_meta($id,'_xin_novel',true));
        $number=(string)get_post_meta($id,'_xin_number',true);
        if (!$parent || !is_numeric($number)) return [];
        $entry=$rows['chapter'][$parent->post_title][(string)(float)$number] ?? [];
        return isset($entry['source']) && $entry['source'][0]===$p->post_title ? $entry : [];
    }
    $type=in_array($p->post_type,['xin_banner','xv_banner'],true)?'banner':$p->post_type;
    return $rows[$type][$p->post_title] ?? [];
}
add_filter('the_title',static function($title,$id){
    return xin_demo_entry($id)['title'] ?? $title;
},9,2);
add_filter('get_the_excerpt',static function($excerpt,$p){
    if (!$p || post_password_required($p)) return $excerpt;
    $v=xin_demo_entry($p->ID);
    if ($p->post_type==='chapter' && $excerpt==='' && isset($v['content'])) return wp_trim_words(wp_strip_all_tags(str_replace('</p>', ' ', xin_demo_body($p->post_content,$p->ID))),55);
    if (!isset($v['excerpt']) || $excerpt!==($v['source']['synopsis'] ?? $v['source']['excerpt'])) return $excerpt;
    return $v['excerpt'];
},8,2);
function xin_demo_body($html,$id) {
    $v=xin_demo_entry($id);
    if (empty($v['content']) || $html===$v['content']) return $html;
    $s=$v['source'];
    $expected=$s['about'] ?? $s['body'] ?? '<p>'.implode("</p>\n<p>",$s[1]).'</p>';
    $clean=static function($text){return preg_replace('/\s+/u','',wp_strip_all_tags($text));};
    if ($clean($html)!==$clean($expected) && !apply_filters('xin_demo_legacy_body',false,$id,$html)) return $html;
    return $v['content'];
}
add_filter('the_content',static function($content){return xin_demo_body($content,get_the_ID());},1);
add_filter('xin_demo_export_body','xin_demo_body',10,2);
add_filter('get_post_metadata',static function($result,$id,$key,$single){
    $fields=['_xin_author_name'=>'author','_xin_translator'=>'transl'];
    if ($result!==null || !isset($fields[$key]) || !xin_demo_language()) return $result;
    $entry=xin_demo_entry($id);
    if (!isset($entry[$key])) return $result;
    $meta=wp_cache_get($id,'post_meta');
    if (($meta[$key][0] ?? null)!==$entry['source'][$fields[$key]]) return $result;
    return $single?$entry[$key]:[$entry[$key]];
},10,4);
add_filter('xv_banner_display',static function($banner){
    $entry=xin_demo_entry($banner['id']);
    return $entry ? array_replace($banner,$entry) : $banner;
});
add_filter('option_blogname',static function($name){
    if ($name!=='XI Novels — демо' || !did_action('init') || !xin_demo_language()) return $name;
    return xin_demo_language()==='pt'?'XI Novels — Demonstração':'XI Novels — Demo';
});
add_filter('posts_search',static function($sql,$query){
    global $wpdb;
    if (!$sql || !xin_demo_language() || !is_string($query->get('s')) || !$query->get('s')) return $sql;
    $matches=[];
    foreach (xin_demo_editions()['novel'] as $ru=>$v) {
        if (mb_stripos($v['title'].' '.$v['excerpt'].' '.$v['content'],$query->get('s'))!==false) $matches[]=$ru;
    }
    if (!$matches) return $sql;
    $in=implode(',',array_fill(0,count($matches),'%s'));
    $extra=$wpdb->prepare("{$wpdb->posts}.post_type='novel' AND {$wpdb->posts}.post_title IN ($in) AND EXISTS (SELECT 1 FROM {$wpdb->postmeta} xd WHERE xd.post_id={$wpdb->posts}.ID AND xd.meta_key='_xin_demo' AND xd.meta_value='1')",$matches);
    return ' AND (('.preg_replace('/^\s*AND\s+/i','',$sql).') OR ('.$extra." AND {$wpdb->posts}.post_password='')) ";
},20,2);

add_filter('xv_catalog_credits',static function($clauses,$writer){
    if (!xin_demo_language()) return $clauses;
    foreach (['_xin_author_name'=>'author','_xin_translator'=>'transl'] as $key=>$field) {
        $names=[];
        foreach (xin_demo_editions()['novel'] as $v) {
            if (mb_stripos($v[$key],$writer)!==false) $names[]=$v['source'][$field];
        }
        if ($names) $clauses[]=['relation'=>'AND',['key'=>'_xin_demo','value'=>'1'],['key'=>$key,'value'=>array_unique($names),'compare'=>'IN']];
    }
    return $clauses;
},10,2);

add_filter('the_content',static function($html){
    if (!xin_demo_language() || !is_page('rules')) return $html;
    $original="<h2>Что здесь можно</h2>\n<p>Опишите, что вы публикуете и на каких условиях. Этот текст читают перед тем, как зарегистрироваться.</p>\n<h2>Чего здесь нельзя</h2>\n<p>Короткий и понятный список. Длинные правила не читают.</p>";
    if (trim($html)!==$original) return $html;
    return xin_demo_language()==='pt'
        ? '<h2>O que é permitido</h2><p>Explique o que pode ser publicado e em quais condições. Os leitores verão este texto antes de se cadastrar.</p><h2>O que é proibido</h2><p>Use uma lista curta e clara.</p>'
        : '<h2>What is allowed</h2><p>Describe what can be published and under what conditions. Readers see this before signing up.</p><h2>What is prohibited</h2><p>Keep the list short and clear.</p>';
},2);

add_filter('document_title_parts',static function($parts){
    if (is_singular(['novel','chapter','post'])) {
        $v=xin_demo_entry(get_queried_object_id());
        if (isset($v['title'])) $parts['title']=$v['title'];
    }
    return $parts;
},30);
add_filter('single_post_title',static function($title,$post){
    return $post ? (xin_demo_entry($post->ID)['title'] ?? $title) : $title;
},10,2);
add_filter('posts_orderby',static function($order,$query){
    global $wpdb;
    if (!xin_demo_language() || !$query->is_main_query() || !$query->is_post_type_archive('novel') || ($_GET['sort'] ?? '')!=='title') return $order;
    $column=$wpdb->posts.'.post_title';
    if (strpos($order,$column)===false) return $order;
    $cases='';
    foreach (xin_demo_editions()['novel'] as $name=>$v) $cases.=$wpdb->prepare(' WHEN %s THEN %s',$name,$v['title']);
    $expr="CASE WHEN EXISTS (SELECT 1 FROM {$wpdb->postmeta} xd WHERE xd.post_id={$wpdb->posts}.ID AND xd.meta_key='_xin_demo' AND xd.meta_value='1') THEN CASE $column $cases ELSE $column END ELSE $column END";
    return str_replace($column,$expr,$order);
},20,2);
