<?php
// banco dos jogadores: fica fora da pasta pública, e vale para os dois links
date_default_timezone_set('America/Sao_Paulo');
function banco(){$p=getenv('RC_DADOS')?:dirname(__DIR__,3).'/rc-dados';if(!is_dir($p))mkdir($p,0700,true);
 $b=new PDO('sqlite:'.$p.'/jogadores.sqlite');$b->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$b->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);$b->exec('PRAGMA busy_timeout=4000');
 $b->exec('CREATE TABLE IF NOT EXISTS jog(n INTEGER PRIMARY KEY AUTOINCREMENT,id TEXT UNIQUE,ap TEXT,o TEXT,v INT,et INT,st INT,d TEXT,cria INT,ult INT,seg INT DEFAULT 0,vis INT DEFAULT 1,liga INT DEFAULT 1);CREATE TABLE IF NOT EXISTS dias(id TEXT,dia TEXT,seg INT DEFAULT 0,PRIMARY KEY(id,dia))');return $b;}
