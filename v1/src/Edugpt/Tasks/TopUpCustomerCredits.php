<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../admin/inc/includes.php');
require_once(__DIR__ . '/../../../inc/emails.php');


$customersModel = new Customers;

$customersNeedingTopUp = $customersModel->checkCustomerNeedingTopUp();

$credits = 20000;


foreach($customersNeedingTopUp as $customerToUpdate) {

//NOT USING THE CONFIG TO SET THIS STUFF BECAUSE THAT
    try {
        $customersModel->increaseCreditsAndSetDate($customerToUpdate->id, 20000);

        if(empty($customersModel->credit_increased_at)) {
            $smtp_fields = array(
                'subject' => "We've Topped Up Your Credits!",
                'email' => $customerToUpdate->email,
                'type' => 'credit_top_up',
                'recipient_name' => $customerToUpdate->name,
                'number_credits' => $credits
            );

            $welcome_email_body = getEmailBody('credit_top_up');
        } else {

            $smtp_fields = array(
                'subject' => "We've Topped Up Your Credits Again!",
                'email' => $customerToUpdate->email,
                'type' => 'credit_top_up_second_time',
                'recipient_name' => $customerToUpdate->name,
                'number_credits' => $credits
            );

            $welcome_email_body = getEmailBody('credit_top_up_second_time');
        }

        $smtp_fields['content'] = $welcome_email_body;
        $emailSent = sendEmail($smtp_fields);
    } catch(Throwable $e) {

    }
}