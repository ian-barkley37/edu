<?php

use Edugpt\PlagiarismDetector\PlagiarismFinder;

$module_name = "plagiarism";
require_once(__DIR__."/../../inc/restrict.php");
require_once(__DIR__."/../../inc/includes.php");




function handleAction($module_name, $action, $id = null) {
    global $config;
    global $$module_name;
    $module_object = $$module_name;
    $result = false;
    $message = '';

    if($config->demo_mode){
        redirect("/admin/{$module_name}", "This option is not available in demo mode.", "error");
        exit();
    }
    if(!empty($_POST['original'])) {
        $plarg = new PlagiarismFinder($_POST['original']);
        $plarg->processOriginal();
        $text = $plarg->highlightPlagiarism();
    }
    global $text;
}

$action = $_POST['action'] ?? $_GET['action'] ?? null;
$id = $_POST['id'] ?? $_GET['id'] ?? null;

if ($action) {
    handleAction($module_name, $action, $id);
}
?>