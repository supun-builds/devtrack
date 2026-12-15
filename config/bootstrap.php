<?php
define('DEVTRACK_APP',true);
$scriptDir=rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/')),'/'); if(preg_match('~/(actions|api)$~',$scriptDir)) $scriptDir=dirname($scriptDir); $GLOBALS['APP_BASE_PATH']=($scriptDir==='/'||$scriptDir==='.'?'':$scriptDir);
$cfgFile=__DIR__.'/config.php'; $GLOBALS['app_config']=file_exists($cfgFile)?require $cfgFile:require __DIR__.'/config.example.php';
require_once __DIR__.'/database.php'; require_once dirname(__DIR__).'/includes/helpers.php';
require_once dirname(__DIR__).'/includes/csrf.php'; require_once dirname(__DIR__).'/includes/auth.php';
require_once dirname(__DIR__).'/includes/validation.php'; require_once dirname(__DIR__).'/includes/services.php';
$tz=$GLOBALS['app_config']['app_timezone']??'Asia/Colombo';
try { $u=db()->query('SELECT timezone FROM users LIMIT 1')->fetchColumn(); if($u) $tz=$u; } catch(Throwable $e) {}
if(!in_array($tz,DateTimeZone::listIdentifiers(),true)) $tz='Asia/Colombo'; date_default_timezone_set($tz); try{$offset=(new DateTime('now',new DateTimeZone($tz)))->format('P'); db()->exec('SET time_zone = '.db()->quote($offset));}catch(Throwable $e){}
if(session_status()!==PHP_SESSION_ACTIVE){ ini_set('session.use_strict_mode','1'); ini_set('session.use_only_cookies','1'); session_set_cookie_params(['httponly'=>true,'secure'=>(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'),'samesite'=>'Lax','path'=>'/']); session_start(); }
header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: DENY'); header('Referrer-Policy: same-origin'); header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; frame-ancestors 'none'; form-action 'self'");
if(!in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1','::ffff:127.0.0.1'],true)){http_response_code(403);exit('Localhost access only.');}
