<?php
require_once __DIR__.'/seed.php';
class Store {
 private ?PDO $db=null; private array $data=[]; private $file=null; private bool $dirty=false;
 private const TABLES=['users','orders','events','photos','notices'];
 public function __construct(array $c){
  if($c['driver']==='demo'){ $path=__DIR__.'/../storage/demo.json'; $this->file=fopen($path,'c+'); if(!$this->file||!flock($this->file,LOCK_EX)) throw new RuntimeException('Không mở được dữ liệu demo'); $this->data=json_decode(stream_get_contents($this->file),true)?:seedData(); $this->dirty=true; }
  else {$this->db=new PDO("mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4",$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
 }
 private function table(string $t):void{if(!in_array($t,self::TABLES,true))throw new RuntimeException('Invalid table');}
 public function all(string $t):array{$this->table($t);return $this->db?$this->db->query("SELECT * FROM `$t` ORDER BY id DESC")->fetchAll():array_reverse(array_values($this->data[$t]));}
 public function get(string $t,int $id):?array{foreach($this->all($t) as $r)if((int)$r['id']===$id)return $r;return null;}
 public function save(string $t,array $r,int $id=0):int{$this->table($t);unset($r['id']); foreach(array_keys($r) as $k)if(!preg_match('/^[a-z_]+$/D',$k))throw new RuntimeException('Invalid column');
 if($this->db){$keys=array_keys($r);if($id){$sql="UPDATE `$t` SET ".implode(',',array_map(fn($k)=>"`$k`=?",$keys))." WHERE id=?";$this->db->prepare($sql)->execute([...array_values($r),$id]);return $id;} $sql="INSERT INTO `$t` (`".implode('`,`',$keys)."`) VALUES (".implode(',',array_fill(0,count($keys),'?')).")";$this->db->prepare($sql)->execute(array_values($r));return (int)$this->db->lastInsertId();}
 if($id){foreach($this->data[$t] as &$old)if((int)$old['id']===$id){$old=array_merge($old,$r);break;}unset($old);}else{$id=max([0,...array_column($this->data[$t],'id')])+1;$this->data[$t][]=array_merge(['id'=>$id],$r);} $this->dirty=true;return $id;}
 public function delete(string $t,int $id):void{$this->table($t);if($this->db){$this->db->prepare("DELETE FROM `$t` WHERE id=?")->execute([$id]);}else{$this->data[$t]=array_values(array_filter($this->data[$t],fn($r)=>(int)$r['id']!==$id));$this->dirty=true;}}
 public function __destruct(){if(is_resource($this->file)){if($this->dirty){rewind($this->file);ftruncate($this->file,0);fwrite($this->file,json_encode($this->data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));fflush($this->file);}flock($this->file,LOCK_UN);fclose($this->file);}}
}
