<?php
if(!defined('DEVTRACK_APP')){http_response_code(403);exit('Forbidden');}
function current_user():?array{return $_SESSION['user']??null;}
function login_user(array $u):void{session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'full_name'=>$u['full_name'],'username'=>$u['username']];}
function require_auth():void{if(!current_user()){redirect('login.php?next='.rawurlencode($_SERVER['REQUEST_URI']??'dashboard.php'));}}
function require_auth_json():void{if(!current_user()){http_response_code(401);header('Content-Type: application/json');echo json_encode(['ok'=>false,'error'=>'Authentication required']);exit;}}
function logout_user():void{$_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);}session_destroy();}
