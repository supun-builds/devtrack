<?php
require dirname(__DIR__).'/config/bootstrap.php';
$tests=['escape HTML'=>e('<script>')==='&lt;script&gt;','safe URL'=>is_safe_url('https://example.com')&&!is_safe_url('javascript:alert(1)'),'CSV formula'=>str_starts_with(csv_safe_cell('=1+1'),"'"),'date'=>valid_date('2026-12-15')&&!valid_date('2026-99-99'),'safe redirect'=>safe_local_next('//evil.test')==='dashboard.php'];
foreach($tests as $name=>$ok)echo ($ok?'PASS':'FAIL')." - $name\n";if(in_array(false,$tests,true))exit(1);
