<?php
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);$file=__DIR__.$path;if($path!=='/'&&is_file($file)&&!preg_match('~\.(sql|md|log)$~i',$path)&&!str_contains($path,'/config/')&&!str_contains($path,'/includes/')&&!str_contains($path,'/database/')&&!str_contains($path,'/tests/')&&!str_contains($path,'/docs/'))return false;require __DIR__.'/index.php';
