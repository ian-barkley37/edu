<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/Autoloader.php');
require_once(__DIR__ . '/../../vendor/autoload.php');

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__.'/../../');
$dotenv->safeLoad();

$prompts = new Prompts();
$models = new Models();
$categories = new Categories();
$customers = new Customers();
$messages = new Messages();
$tags = new Tags();
$languages = new Languages();
$menus = new Menus();
$posts = new Posts();
$users = new Users();
$analytics = new Analytics();
$settings = new Settings();
$prompts_output = new PromptsOutput();
$prompts_tone = new PromptsTone();
$prompts_writing = new PromptsWriting();
$prompts_categories = new PromptsCategories();
$prompts_vip = new PromptsCategories();
$prompts_credits_packs = new PromptsCreditsPacks();
$posts_tags = new PostsTags();
$credits_packs = new CreditsPacks();
$pages = new Pages();
$theme = new Theme();
$seo = new Seo();
$update = new Update();
$badwords = new Badwords();
$customer_credits_packs = new CustomerCreditsPacks();

// Get configuration settings
$config = $settings->get(1);
if (isset($config) && is_object($config)) {
    ini_set('display_errors', $config->php_errors);
    ini_set('display_startup_errors', $config->php_errors);
    error_reporting($config->php_errors ? E_ALL : 0);
}

if(isset($_SESSION['admin_id'])){   
    $getUser = $users->get($_SESSION['admin_id']);
    if(!$getUser->status){
        unset($_SESSION['admin_id']);
        redirect('/admin/login?error=user_disabled', 'User has been deactivated', 'error');
    }
}

$saltnumber = 2545215614;
function url(){
    if(isset($_SERVER['HTTPS'])){
        $protocol = ($_SERVER['HTTPS'] && $_SERVER['HTTPS'] != "off") ? "https" : "http";
    }
    else{
        $protocol = 'http';
    }
    return $protocol . "://" . $_SERVER['HTTP_HOST'];
}

$base_url = url();
$base_url = $base_url;

function redirect($url, $message = '', $status = 'success', $isAjax = false) {
  if ($isAjax) {
    $response = array(
      'status' => $status,
      'message' => $message
    );
    echo json_encode($response);
    exit();
  } else {
    $_SESSION['action'] = $status;
    $_SESSION['action_message'] = $message;
    header("location: $url");
    die();
    exit();
  }
}

// Escape single quotes and other special characters before saving to the database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (is_string($value)) {
            $_POST[$key] = addslashes($value);
        }
    }


    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploadDirectory = $_SERVER['DOCUMENT_ROOT'] . "/public_uploads/";
        $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $uniqueID = uniqid();
        $imageName = $uniqueID . "." . $fileExtension;
        $destinationPath = $uploadDirectory . $imageName;

        // Try to move the uploaded file to the destination folder
        if (move_uploaded_file($_FILES['image']['tmp_name'], $destinationPath)) {
            $_POST['image'] = $imageName;
        } else {
            redirect('/admin/', 'Error moving file to destination folder, check folder permission.', 'error');
        }
    }
}

function truncateText($text, $maxLength) {
  if (strlen($text) > $maxLength) {
    // Trunca o texto na última palavra antes do limite de caracteres
    $text = substr($text, 0, strrpos(substr($text, 0, $maxLength), ' '));
    // Adiciona '...' ao final do texto
    $text .= '...';
  }
  // Converte quebras de linha em tags HTML <br>
  $text = nl2br($text);
  return $text;
}


if(isset($use_stripe) && $use_stripe){
    // Define a chave secreta da API do Stripe
    if($config->stripe_test_mode){
        \Stripe\Stripe::setApiKey($config->stripe_api_key_test);
    }else{
        \Stripe\Stripe::setApiKey($config->stripe_api_key_production);
    }
}

//Find payment intent stripe
function findPaymentIntent($config, $id_order) {

    // Liste os PaymentIntents
    $paymentIntents = \Stripe\PaymentIntent::all();

    // Encontre o PaymentIntent com a id_order correspondente
    $paymentIntentFound = null;
    foreach ($paymentIntents->data as $paymentIntent) {
        if (isset($paymentIntent->metadata['id_order']) && $paymentIntent->metadata['id_order'] === $id_order) {
            $paymentIntentFound = $paymentIntent;
            break;
        }
    }
    
    return $paymentIntentFound;
}


//Check demo mode
if($config->demo_mode && ((isset($_POST['action']) && in_array($_POST['action'], ['add', 'edit', 'delete'])) || in_array(@$_GET['action'], ['delete']))) {
    redirect("/admin/{$module_name}", "This option is not available in demo mode.", "error", (isset($_POST['refer']) && $_POST['refer'] === 'ajax') ? true : false);
    exit();
}


// Function to check for duplicate tiers
function checkDuplicateTiers($data) {
    $tierCounts = array();

    // Count the occurrences of each tier
    foreach ($data as $show) {
        $tier = $show->tier;
        if (!isset($tierCounts[$tier])) {
            $tierCounts[$tier] = 1;
        } else {
            $tierCounts[$tier]++;
        }
    }

    // Check if there are any duplicate tiers
    foreach ($tierCounts as $tier => $count) {
        if ($count > 1) {
            // Display a message for duplicate tiers
            echo "<div class='alert alert-danger'><i class='bi bi-exclamation-circle'></i> <b>Tier $tier has $count occurrences</b>. It is recommended to avoid using duplicate tiers to prevent complications if you use the VIP packages.</div>";
        }
    }
}


function getAdminEmailTemplate($data = []) {

    $html = '<!DOCTYPE html>
<html>
<head>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
    }
    .email-container {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        background-color: #fff;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .header, .footer {
        background-color: #2c3e50;
        color: #ecf0f1;
        padding: 20px;
        text-align: center;
    }
    .body {
        padding: 20px;
        color: #2c3e50;
    }
</style>
</head>
<body>
<div class="email-container">
    <div class="header">
       Admin eduGPT.com
    </div>
    <div class="body">
        {{content}}
    </div>
    <div class="footer">
        &copy; 2023 eduGPT.com, All rights reserved.
    </div>
</div>
</body>
</html>
';

    if(!empty($data['content'])) {
        $html = str_replace('{{content}}', $data['content'], $html);
    }

    return $html;
}

function sendAdminEmail($fields) {
    global $config;
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Configurações do servidor
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->SMTPDebug = 0; //Debug
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => $config->smtp_verify_peer == 1 ? true : false,
                'verify_peer_name' => $config->smtp_verify_peer_name == 1 ? true : false,
                'allow_self_signed' => $config->smtp_allow_self_signed == 1 ? true : false
            )
        );
        if (!empty($config->smtp_secure)) {
            $mail->SMTPSecure = $config->smtp_secure;
        }
        $mail->CharSet = $config->smtp_charset;
        $mail->isSMTP();
        $mail->Host = $config->smtp_host;
        $mail->SMTPAuth = ($config->smtp_auth == 1) ? true : false;
        $mail->Username = $config->smtp_username;
        $mail->Password = $config->smtp_password;
        $mail->Port = $config->smtp_port;

        // Remetente e destinatário
        $mail->setFrom($config->smtp_from, $config->smtp_from_name);
        $mail->addAddress($fields['email'], $fields['recipient_name']);

        // Conteúdo do e-mail
        $mail->isHTML(true);
        $mail->Subject = $fields['subject'];
        if($fields['type'] == 'reset_password_code'){
            $fields['content'] = str_replace('{{code}}', $fields['reset_password_code'], $config->email_template_recovery_code);
        }

        if(!empty($fields['content'])) {
            $mail->Body = getAdminEmailTemplate($fields);
        }
        $mail->send();


        return true;
    } catch (PHPMailer\PHPMailer\Exception $e) {
        return false;
    }
}