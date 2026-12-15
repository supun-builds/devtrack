<?php
if(!defined('DEVTRACK_APP')){http_response_code(403);exit('Forbidden');}
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function app_url(string $path=''):string{$base=$GLOBALS['APP_BASE_PATH']??''; return $base.'/'.ltrim($path,'/');}
function redirect(string $to):never{header('Location: '.app_url($to));exit;}
function safe_local_next(?string $n):string{if(!$n||str_contains($n,"\r")||str_contains($n,"\n")||str_starts_with($n,'//')||preg_match('~^[a-z][a-z0-9+.-]*:~i',$n))return 'dashboard.php';return ltrim($n,'/');}
function today_date():string{return date('Y-m-d');}
function now_datetime():string{return date('Y-m-d H:i:s');}
function flash(string $type,string $msg):void{$_SESSION['flash']=['type'=>$type,'message'=>$msg];}
function show_flash():void{if(!empty($_SESSION['flash'])){$f=$_SESSION['flash'];unset($_SESSION['flash']);echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';}}
function escape_like(string $v):string{return str_replace(['\\','%','_'],['\\\\','\\%','\\_'],$v);}
function is_safe_url(?string $url):bool{if(!$url)return true;$p=parse_url($url);return $p && isset($p['scheme'],$p['host']) && in_array(strtolower($p['scheme']),['http','https'],true);}
function csv_safe_cell($v):string{$s=(string)$v;return preg_match('/^[\t\r ]*[=+\-@]|^[\t\r]/',$s)?"'".$s:$s;}
function post_only():void{if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed');}}
