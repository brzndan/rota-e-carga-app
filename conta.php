<?php
// recebe o sinal do jogo aberto. Não guarda IP.
header('Access-Control-Allow-Origin: *');header('Cache-Control: no-store');
// abrir no navegador só diz se está funcionando
if($_SERVER['REQUEST_METHOD']!=='POST'){require __DIR__.'/base.php';header('Content-Type: text/plain; charset=utf-8');try{echo banco()->query('SELECT 1 FROM jog WHERE ap<>\'\' AND seg>0 LIMIT 1')->fetch()?'funcionando':'vazio';}catch(Throwable $e){echo 'erro';}exit;}
$d=json_decode((string)file_get_contents('php://input',false,null,0,1500),true);
if(!is_array($d)||!is_string($d['id']??0)||!preg_match('/^[a-z0-9]{16}$/D',$d['id'])||!in_array($d['o']??'',['teste','amigos','apk'],true)){http_response_code(400);exit;}
require __DIR__.'/base.php';
$i=fn($k,$a,$z)=>max($a,min($z,is_numeric($d[$k]??null)?(int)$d[$k]:$a));$t=time();
$ap=is_string($d['ap']??0)?mb_substr(trim(preg_replace('/[\p{C}\s]+/u',' ',$d['ap'])??''),0,20):'';
try{$b=banco();$b->exec('BEGIN IMMEDIATE');$q=$b->prepare('SELECT * FROM jog WHERE id=?');$q->execute([$d['id']]);$j=$q->fetch();
 $seg=$i('s',0,86400);$dv=($d['d']??'')==='cel'?'cel':'pc';$fim=empty($d['f'])?1:0;
 if(!$j){$n=$b->query('SELECT COUNT(*) c,COALESCE(SUM(cria>'.($t-60).'),0) m FROM jog')->fetch();if($n['c']>=20000||$n['m']>=40){$b->exec('ROLLBACK');http_response_code(429);exit;}
  $seg=min($seg,60);$b->prepare('INSERT INTO jog(id,ap,o,v,et,st,d,cria,ult,seg,liga) VALUES(?,?,?,?,?,?,?,?,?,?,?)')->execute([$d['id'],$ap,$d['o'],$i('v',0,99999),$i('et',1,99),$i('st',0,99),$dv,$t,$t,$seg,$fim]);}
 else{$pas=$t-$j['ult'];$seg=min($seg,$pas+5);$b->prepare('UPDATE jog SET ap=?,o=?,v=?,et=?,st=?,d=?,ult=?,seg=seg+?,vis=vis+?,liga=? WHERE id=?')->execute([$ap,$d['o'],$i('v',0,99999),$i('et',1,99),$i('st',0,99),$dv,$t,$seg,$pas>600?1:0,$fim,$d['id']]);}
 $b->prepare('INSERT INTO dias VALUES(?,?,?) ON CONFLICT(id,dia) DO UPDATE SET seg=seg+excluded.seg')->execute([$d['id'],date('Y-m-d'),$seg]);$b->exec('COMMIT');echo 'ok';
}catch(Throwable $e){error_log('rota-e-carga conta: '.$e->getMessage());http_response_code(500);}
