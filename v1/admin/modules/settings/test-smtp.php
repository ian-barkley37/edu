<?php 
require_once(__DIR__."/../../inc/restrict.php");
require_once(__DIR__."/../../../vendor/autoload.php");
require_once(__DIR__."/../../inc/includes.php");

$config = $settings->get(1);

$fields = array(
    'subject' => $_POST['subject'],
    'name' => $_SESSION['admin_name'],
    'email' => $_POST['email'],
    'content' => $_POST['content'],
    'recipient_name' => $_POST['recipient_name']
);

$emailSent = sendAdminEmail($fields);