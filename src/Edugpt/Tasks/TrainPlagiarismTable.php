<?php
use Edugpt\PlagiarismDetector\PlagiarismFinder;
// Include necessary files
require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../inc/includes.php');



$messages = (new Messages())->getAssistantMessageId(1);

var_dump($messages);

echo 'OK';
