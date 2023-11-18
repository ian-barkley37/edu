<!DOCTYPE html>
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
            background-color: #081C39;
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
        <img height="80" src="<?php echo $_ENV['BASE_URL']; ?>/public_uploads/email-logo.png">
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
