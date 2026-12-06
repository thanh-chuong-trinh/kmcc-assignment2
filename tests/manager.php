<?php
// Run only inside the disposable database created by eoi.php.
if (PHP_SAPI !== 'cli' || !isset($testDb, $valid)) { exit(1); }
[$s,$html] = requestPage('about.php');
verify($s === 200 && str_contains($html,'process_eoi.php') && str_contains($html,'login.php'), 'About shows Part 2 work and manager link');
verify(requestPage('manage.php')[0] === 302, 'Anonymous manager access redirects');
verify(requestPage('login.php',['username'=>'admin','password'=>'wrong'])[0] === 200, 'Wrong password does not redirect to manager');
[$s,,$headers] = requestPage('login.php',['username'=>'admin','password'=>'admin']);
preg_match_all('/Set-Cookie: (PHPSESSID=[^;]+)/i',$headers,$cookies);
$cookie = end($cookies[1]);
verify($s === 302 && $cookie, 'Manager signs in');
foreach (['Alpha','Beta'] as $name) {
    $form = array_replace($valid,['job_reference'=>'SV205','first_name'=>$name,'last_name'=>'Integration']);
    verify(requestPage('process_eoi.php',$form)[0] === 200, "Apply accepts $name");
}
foreach (['', '?job_ref=SV205', '?first_name=Alpha', '?last_name=Integration'] as $query) {
    [$s,$html] = requestPage('manage.php'.$query,null,$cookie);
    verify($s === 200 && str_contains($html,'>Alpha<')
        && str_contains($html,'>Beta<') === ($query !== '?first_name=Alpha')
        && str_contains($html,'>SV101<') === ($query === ''), 'Manager listing '.$query);
}
$id = mysqli_fetch_row(mysqli_query($db,"SELECT EOInumber FROM eoi WHERE first_name='Alpha'"))[0];
$statusOf = fn() => mysqli_fetch_row(mysqli_query($db,"SELECT status FROM eoi WHERE EOInumber=$id"))[0];
[$s,$html] = requestPage('manage.php?job_ref=SV205&last_name=Integration&sort=first_name&dir=desc',null,$cookie);
verify($s === 200 && strpos($html,'Alpha') !== false && strpos($html,'Beta') !== false && strpos($html,'Beta') < strpos($html,'Alpha'), 'Manager lists submissions in descending order');
preg_match('/name="csrf" value="([^"]+)"/',$html,$token);
$csrf = ['csrf'=>$token[1] ?? ''];
[, $html] = requestPage('manage.php?first_name=Alpha&last_name=Integration&job_ref=SV205',null,$cookie);
verify(str_contains($html,'>Alpha<') && !str_contains($html,'>Beta<'), 'Combined filters isolate Alpha');
$change = ['action'=>'update_status','eoi_id'=>$id,'new_status'=>'Current'];
requestPage('manage.php',$change,$cookie);
verify($statusOf() === 'New', 'Missing CSRF cannot change status');
foreach (['Current','Final'] as $next) {
    $change['new_status']=$next;
    requestPage('manage.php',$csrf+$change,$cookie);
    verify($statusOf() === $next, "Manager saves $next");
}
$before = rowCount($db);
$delete = ['delete_job_ref'=>'SV205'];
[, $html] = requestPage('manage.php',$csrf+$delete+['action'=>'delete_confirm'],$cookie);
verify(str_contains($html,'delete_do') && rowCount($db)===$before,'Confirmation preserves applications');
requestPage('manage.php',$csrf+$delete+['action'=>'delete_do'],$cookie);
verify(rowCount($db)>0 && mysqli_num_rows(mysqli_query($db,"SELECT 1 FROM eoi WHERE job_reference='SV205'"))===0,'Delete removes selected job and preserves other jobs');
requestPage('logout.php',null,$cookie);
verify(requestPage('manage.php',null,$cookie)[0]===302,'Logout invalidates session');
