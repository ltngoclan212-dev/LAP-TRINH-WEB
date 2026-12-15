<?php
const STATES=['pending'=>'Chờ xử lý','assigned'=>'Đã phân công','shipping'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'];
const ROLES=['admin'=>'Quản trị','staff'=>'Nhân viên','customer'=>'Khách hàng'];
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function now():string{return date('Y-m-d H:i:s');}
function dt($v):string{return $v?date('H:i • d/m/Y',strtotime($v)):'—';}
function risk(array $o):array{if($o['status']==='cancelled')return ['neutral','Đã hủy'];if($o['status']==='delivered')return strtotime($o['delivered_at'])>strtotime($o['deadline'])?['danger','Giao trễ']:['good','Đúng hạn'];$s=strtotime($o['deadline'])-time();return $s<0?['danger','Quá hạn']:($s<=86400?['warn','Sắp đến hạn']:['good','Trong hạn']);}
function tag($s,$c='neutral'):string{return '<span class="tag '.e($c).'">'.e($s).'</span>';}
function csrf():string{return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function redirect($p='dashboard'):never{header('Location: ?page='.$p);exit;}
function fail($s):never{throw new RuntimeException($s);}
function requireRole($u,...$roles):void{if(!$u||!in_array($u['role'],$roles,true))fail('Bạn không có quyền thực hiện thao tác này.');}
function safeBody(string $s):string { $out=''; foreach(preg_split('/(<[^>]*>)/s',$s,-1,PREG_SPLIT_DELIM_CAPTURE|PREG_SPLIT_NO_EMPTY) as $part){ if(preg_match('/^<(\/?)(p|br|b|strong|i|em|ul|ol|li|div)\s*\/?>$/iD',$part,$m))$out.='<'.$m[1].strtolower($m[2]).'>'; elseif(str_starts_with($part,'<')&&str_ends_with($part,'>'))continue; else $out.=e(html_entity_decode($part,ENT_QUOTES|ENT_HTML5,'UTF-8')); } return $out; }
function visible($o,$u):bool{return $u&&($u['role']==='admin'||($u['role']==='staff'&&(int)$o['staff_id']===(int)$u['id'])||($u['role']==='customer'&&(int)$o['customer_id']===(int)$u['id']));}
function input($name,$label,$value='',$type='text',$req=true){echo '<label>'.e($label).'<input name="'.e($name).'" type="'.e($type).'" value="'.e($value).'" '.($req?'required':'').'></label>';}
function options($name,$label,$values,$selected=''){echo '<label>'.e($label).'<select name="'.e($name).'">';foreach($values as $k=>$v)echo '<option value="'.e($k).'" '.((string)$k===(string)$selected?'selected':'').'>'.e($v).'</option>';echo '</select></label>';}
function icon($name):string{$paths=['home'=>'M3 10l9-7 9 7v10H3z M9 20v-7h6v7','orders'=>'M4 7l8-4 8 4v10l-8 4-8-4z M4 7l8 4 8-4 M12 11v10','map'=>'M3 5l6-2 6 2 6-2v16l-6 2-6-2-6 2z M9 3v16 M15 5v16','users'=>'M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2 M9.5 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M17 4a4 4 0 0 1 0 8 M21 21v-2a4 4 0 0 0-3-4','bell'=>'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4','logout'=>'M10 3H4v18h6 M13 12h8m-4-4 4 4-4 4','arrow'=>'M5 12h14m-6-6 6 6-6 6','truck'=>'M2 5h13v12H2z M15 9h4l3 4v4h-7 M7 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4 M18 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4','chart'=>'M3 3v18h18 M7 16v-5 M12 16V6 M17 16V9'];return '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.($paths[$name]??$paths['home']).'"/></svg>';}
