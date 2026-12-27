<?php
/** From repository root: php tools/build-platform.php */
if ( PHP_SAPI !== 'cli' ) exit;
chdir( dirname(__DIR__) );
$zip = new ZipArchive();
if (!is_dir('dist')) mkdir('dist');
if ($zip->open('dist/xi-platform.zip', ZipArchive::CREATE|ZipArchive::OVERWRITE) !== true) throw new Exception('Cannot create archive');
foreach ([
 'plugins/xi-platform' => '',
 'plugins/xi-editorial'=>'modules/xi-editorial/',
 'plugins/xi-shelves'=>'modules/xi-shelves/',
 'plugins/xin-setup'=>'modules/xin-setup/',
 'demo/plugin/xi-demo-content'=>'modules/xi-demo-content/',
 'themes/xin-v2'=>'bundle/xin-v2/'
] as $source=>$dest) {
 $tree = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source,FilesystemIterator::SKIP_DOTS));
 foreach ($tree as $file) {
  $path=str_replace('\\','/',$file->getPathname());
  $name=substr($path,strlen($source)+1);
  if ($file->isLink() || preg_match('~(^|/)(\.|node_modules|vendor)|\.log$|dev-login~',$name)) continue;
  $entry='xi-platform/'.$dest.$name;
  if(str_ends_with($name,'.php')){
   exec(escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($path),$lines,$status);
   if ($status) throw new Exception($path);
  }
  if (!$zip->addFile($path,$entry)) throw new Exception($path);
 }
}
$zip->addFile('LICENSE','xi-platform/LICENSE');
$zip->addFile('docs/xi-platform.ru.md','xi-platform/README.ru.md');
$zip->close();
if ($zip->open('dist/xi-platform.zip',ZipArchive::CHECKCONS)!==true) throw new Exception('Archive check failed');
foreach (['xi-platform.php','README.ru.md','bundle/xin-v2/style.css','modules/xi-demo-content/languages.php','modules/xi-shelves/xi-shelves.php','modules/xin-setup/xin-setup.php','modules/xi-editorial/xi-editorial.php','assets/platform.css'] as $name) {
 if(false===$zip->locateName('xi-platform/'.$name)) throw new Exception($name);
}
echo 'dist/xi-platform.zip · '.$zip->numFiles." entries\n";
$zip->close();
