<?php
/**
 * Disha Computer Classes Content Radar fetcher.
 * Run: php scripts/content-radar.php
 * Safe default: discovery only; never publishes.
 */
$root = dirname(__DIR__); $dir = $root . '/data/content-radar';
function rj($f,$d=[]){$v=is_file($f)?json_decode((string)file_get_contents($f),true):null;return is_array($v)?$v:$d;}
function wj($f,$v){$t=$f.'.tmp';file_put_contents($t,json_encode($v,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),LOCK_EX);rename($t,$f);}
function loge($dir,$type,$msg){file_put_contents($dir.'/events.log',date('c')."\t$type\t$msg\n",FILE_APPEND|LOCK_EX);}
function fetch_url($url){$ctx=stream_context_create(['http'=>['timeout'=>15,'user_agent'=>'dishacomputerclasses-ContentRadar/1.0 (+https://dishacomputerclasses.com/)']]);return @file_get_contents($url,false,$ctx);}
function norm($s){$s=strtolower(strip_tags(html_entity_decode($s,ENT_QUOTES|ENT_HTML5,'UTF-8')));$s=preg_replace('/[^a-z0-9]+/',' ',$s);return trim(preg_replace('/\s+/',' ',$s));}
function sim($a,$b){$a=array_unique(explode(' ',norm($a)));$b=array_unique(explode(' ',norm($b)));if(!$a||!$b)return 0;$i=count(array_intersect($a,$b));$u=count(array_unique(array_merge($a,$b)));return $u?$i/$u:0;}
function score_title($title,$s){$n=norm($title);$inc=0;foreach(($s['include_keywords']??[]) as $k)if(str_contains($n,norm($k)))$inc++;foreach(($s['exclude_keywords']??[]) as $k)if(str_contains($n,norm($k)))return 0;return min(100,45+$inc*15);}

$sources=rj($dir.'/sources.json');$queue=rj($dir.'/queue.json');
$existing=[];foreach($queue as $q)$existing[]=($q['topic']??'').' '.($q['suggested_keyword']??'');
$new=0;$dupes=0;
foreach($sources as &$s){
 if(empty($s['auto_fetch'])||($s['status']??'')!=='active')continue;
 $s['last_checked']=date('c'); $html=fetch_url($s['url']);
 if($html===false){loge($dir,'fetch_failure',$s['name'].' '.$s['url']);continue;}
 $s['last_successful_fetch']=date('c');loge($dir,'fetch_success',$s['name']);
 preg_match_all('/<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/is',$html,$m,PREG_SET_ORDER);
 foreach($m as $a){$title=trim(strip_tags($a[2]));if(strlen($title)<18||strlen($title)>180)continue;$rel=score_title($title,$s);if($rel<(int)($s['minimum_relevance_score']??70))continue;
   $dup=false;foreach($existing as $e){if(norm($title)===norm($e)||sim($title,$e)>=.72){$dup=true;break;}}
   if($dup){$dupes++;loge($dir,'duplicate_prevented',$title);continue;}
   $href=$a[1];if(str_starts_with($href,'/')){$p=parse_url($s['url']);$href=($p['scheme']??'https').'://'.($p['host']??'').$href;}if(!str_starts_with($href,'http'))continue;
   $id='auto-'.substr(sha1($href.'|'.$title),0,12);$queue[]=['id'=>$id,'topic'=>$title,'source'=>$s['name'],'source_urls'=>[$href],'content_type'=>'Existing Page Update Suggestions','suggested_keyword'=>norm($title),'target_url'=>null,'existing_similar_page'=>null,'classification'=>'REVIEW','priority'=>'P2','relevance_score'=>$rel,'freshness_score'=>60,'authority_match_score'=>100,'content_opportunity_score'=>round(($rel+60+100)/3),'detected_date'=>date('Y-m-d'),'status'=>'Discovered','duplicate_prevented'=>false];$existing[]=$title;$new++;loge($dir,'topic_discovered',$title);
   if($new>=40)break 2;
 }
}
unset($s);wj($dir.'/sources.json',$sources);wj($dir.'/queue.json',$queue);loge($dir,'run_complete',"new=$new duplicates=$dupes");echo "Content Radar complete: $new new topics; $dupes duplicates prevented.\n";
