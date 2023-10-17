<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../admin/inc/includes.php');
require_once(__DIR__ . '/../../../inc/emails.php');

$customersModel = new Customers;
$customerCampaignsModel = new CustomerCampaigns; // Instantiate the CustomerCampaigns class
$referralModal = new Referrals;


$limit = 10; // Adjust the limit as needed

try {
    // Get a list of customers who have not been sent the "InviteCampaign" email yet
    $customersNotSentInvite = $customerCampaignsModel->getCustomersNotSentCampaign('customer_invite_campaign', $limit);

    foreach ($customersNotSentInvite as $customerToUpdate) {
        // Send the "InviteCampaign" email
        $smtp_fields = array(
            'subject' => "🚀 EduGPT: Get rewarded for sharing with your fellow educators! 🌟",
            'email' => $customerToUpdate['email'],
            'type' => 'customer_invite_campaign', // Assuming you have an email template named 'InviteCampaign'
            'recipient_name' => $customerToUpdate['name'],
            'invite_token' => $referralModal->encodeHashid($customerToUpdate['id']),
        );

        $welcome_email_body = getEmailBody('customer_invite_campaign');
        $smtp_fields['content'] = $welcome_email_body;
        $emailSent = sendEmail($smtp_fields);

        // Insert the customer's ID into the campaign table
        if ($emailSent) {
            $customerCampaignsModel->insertCampaign($customerToUpdate['id'], 'customer_invite_campaign');
        }
    }
} catch (Throwable $e) {
    echo  $e->getMessage();
    die( $e->getTraceAsString());
    // Handle any errors or exceptions here
}

exit; // Exit the script
?>
