<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once(__DIR__ . '/../../../vendor/autoload.php');

require_once(__DIR__ . '/../../../admin/inc/includes.php');



use Edugpt\PlagiarismDetector\PlagiarismFinder;
$model =  (new PlagiarismHashes);

$hash = $model->getByHashes(['0ef6861ba08d805bce5f7243edfde5a6ef25f5da5571d6a51244747c2da656ba']);
var_dump($hash); die;

$id = $model->largestMessageIdIndexed();
if($id) {
    $messages = (new Messages())->getAssistantMessagesFromId(1);
    foreach ($messages as $message) {
        $plagiarismHashes = new PlagiarismHashes;
        $plagiarismHashes->fillFromMessage($message);
    }
    echo 'OK';
} else {
    echo 'No ID';
}


