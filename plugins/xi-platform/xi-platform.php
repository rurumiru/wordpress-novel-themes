<?php
/**
 * Plugin Name: XI Platform
 * Description: Студия новелл, редактор глав, личные кабинеты, библиотека и инструменты редакции в едином интерфейсе.
 * Version: 1.0.0
 * Author: XI Community
 * Plugin URI: https://github.com/rurumiru/wordpress-novel-themes
 * Requires PHP: 8.0
 * Requires at least: 6.4
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

define('XIP_ROOT', __DIR__.'/');
define('XIP_URL', plugin_dir_url(__FILE__));
define('XIP_VERSION','1.0.0');
function xip_text($ru,$en,$pt) {
 $lang = function_exists('xv_current_lang') && !is_admin() ? xv_current_lang() : substr(get_user_locale(),0,2);
 return ['ru'=>$ru,'pt'=>$pt][$lang] ?? $en;
}
function xip_modules(){
 return ['xi-shelves'=>'xis_labels','xi-editorial'=>'xie_issues','xi-demo-content'=>'xin_demo_ready','xin-setup'=>'xs_theme'];
}
function xip_on($module) {
 return !in_array($module,(array)get_option('xip_disabled',[]),true);
}
function xip_module_path($module){
 $name=$module.'/'.$module.'.php';
 $path=XIP_ROOT.'modules/'.$name;
 if(is_file($path))return $path;
 return ($module==='xi-demo-content' ? dirname(__DIR__,2).'/demo/plugin/' : dirname(__DIR__).'/').$name;
}
// Allow gradual migration from individual plugins without double-registering hooks.
add_action('plugins_loaded',static function(){
 foreach (xip_modules() as $name=>$test){
  if(!xip_on($name)||function_exists($test))continue;
  $path=xip_module_path($name);
  if(is_file($path))require_once $path;
 }
},20);
function xip_supported() {
 return defined('XV_VERSION') && function_exists('xv_author_novels') && function_exists('xv_creator_label');
}
function xip_assets(){
 wp_enqueue_style('xi-platform', XIP_URL.'assets/platform.css',[],filemtime(XIP_ROOT.'assets/platform.css'));
 wp_enqueue_script('xi-platform',XIP_URL.'assets/platform.js',[],filemtime(XIP_ROOT.'assets/platform.js'),true);
}
require_once XIP_ROOT.'includes/panel.php';
require_once XIP_ROOT.'includes/desk.php';
add_action('wp_enqueue_scripts',static function(){
 if(!xip_supported())return;
 if(is_author() || is_page_template(['template-author.php','template-manage.php','template-library.php']))xip_assets();
},99);
add_filter('template_include',static function($file){
 if(!xip_supported())return $file;
 if(is_author() && get_queried_object() instanceof WP_User)return XIP_ROOT.'views/member.php';
 if(!is_user_logged_in())return $file;
 if(is_page_template('template-author.php'))return XIP_ROOT.'views/studio.php';
 if(is_page_template('template-manage.php') && current_user_can('manage_options') && !isset($_GET['moderate']) && !isset($_GET['xv_done']) && !isset($_GET['xv_error']))return XIP_ROOT.'views/control.php';
 return $file;
},99);
add_filter('body_class',static function($classes){
 if(xip_supported() && is_user_logged_in() && is_page_template(['template-library.php','template-manage.php','template-author.php']))$classes[]='xi-workspace';
 return $classes;
});
