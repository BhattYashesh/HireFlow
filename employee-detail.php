<?php
require_once 'config.php'; require_login();
$id=(int)($_GET['id']??0); $st=db()->prepare('SELECT * FROM employee_profiles WHERE id=? LIMIT 1'); $st->execute([$id]); $emp=$st->fetch();
header('Content-Type: application/json; charset=utf-8');
if(!$emp){http_response_code(404);echo json_encode(['error'=>'Profile not found']);exit;}
echo json_encode(['id'=>(int)$emp['id'],'name'=>$emp['full_name'],'title'=>$emp['job_title'],'email'=>$emp['email'],'phone'=>$emp['phone'],'location'=>$emp['location'],'nationality'=>$emp['nationality'],'industry'=>$emp['industry'],'experience'=>$emp['experience_years'],'salary'=>$emp['expected_salary_lpa'],'skills'=>$emp['skills'],'education'=>$emp['education'],'bio'=>$emp['bio'],'image'=>$emp['profile_image']],JSON_UNESCAPED_SLASHES);
