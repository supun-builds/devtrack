<?php
if(!defined('DEVTRACK_APP')){http_response_code(403);exit('Forbidden');}
function csrf_token():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function csrf_field():string{return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">';}
function require_csrf(bool $json=false):void{$t=$_SERVER['HTTP_X_CSRF_TOKEN']??$_POST['csrf_token']??'';if(!$t||!hash_equals(csrf_token(),$t)){http_response_code(403);if($json){header('Content-Type: application/json');echo json_encode(['ok'=>false,'error'=>'Invalid CSRF token']);exit;}exit('Forbidden');}}
