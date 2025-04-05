<?php 
declare(strict_types=1); error_reporting(E_ALL); require __DIR__.'/vendor/autoload.php';

use Mlevent\Fatura\Gib;


$gib = (new Gib)->setTestCredentials()->login();

print_r($gib->getCredentials());
print_r($gib->getToken());

?>