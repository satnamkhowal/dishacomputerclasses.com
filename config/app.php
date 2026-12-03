<?php
$shared = (string)(getenv('NETWORK_SHARED_PASSWORD') ?: 'HareRam@987#45');
$runtime = is_file(__DIR__.'/runtime.php') ? (array)require __DIR__.'/runtime.php' : [];
$base = [
  'brand'=>'Disha Computer Classes','domain'=>'dishacomputerclasses.com','explore_url'=>'https://dishacomputerclasses.com/courses',
  'db'=>['host'=>(string)(getenv('NETWORK_DB_HOST')?:'localhost'),'port'=>(int)(getenv('NETWORK_DB_PORT')?:3306),'name'=>(string)(getenv('NETWORK_DB_NAME')?:'u950309299_xgroot'),'user'=>(string)(getenv('NETWORK_DB_USER')?:'u950309299_xgroot'),'pass'=>(string)(getenv('NETWORK_DB_PASSWORD') ?: $shared),'charset'=>'utf8mb4'],
  'smtp'=>['host'=>(string)(getenv('NETWORK_SMTP_HOST')?:'smtp.hostinger.com'),'port'=>(int)(getenv('NETWORK_SMTP_PORT')?:465),'username'=>'info@dishacomputerclasses.com','password'=>(string)(getenv('NETWORK_SMTP_PASSWORD') ?: $shared),'from_email'=>'info@dishacomputerclasses.com','from_name'=>'Disha Computer Classes','notify_to'=>['info@dishacomputerclasses.com','mygrootacademy@gmail.com']],
  'admin'=>['username'=>'mygrootacademy@gmail.com','password'=>$shared],'followup_days'=>[2,7,21],
  'health_key'=>(string)(getenv('NETWORK_HEALTH_KEY')?:hash('sha256','dishacomputerclasses.com|network-health'))
];
foreach($runtime as $section=>$values){if(is_array($values)&&isset($base[$section])&&is_array($base[$section]))$base[$section]=array_replace($base[$section],$values);else$base[$section]=$values;}
// Keep the brand inbox and central notification address even when runtime settings override defaults.
$requiredRecipients = ['info@dishacomputerclasses.com', 'mygrootacademy@gmail.com'];
$configuredRecipients = (array)($base['smtp']['notify_to'] ?? []);
$recipients = [];
foreach (array_merge($requiredRecipients, $configuredRecipients) as $recipient) {
    if (!is_string($recipient)) continue;
    $recipient = trim($recipient);
    if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) $recipients[strtolower($recipient)] = $recipient;
}
$base['smtp']['notify_to'] = array_values($recipients);
return $base;
