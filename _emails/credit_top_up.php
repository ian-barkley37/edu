<p>Dear <?= $user_name ? $user_name : "User" ?>,</p>

<p>We hope this message finds you well and that you're enjoying your experience with eduGPT. We wanted to take a moment to express our gratitude for your continued usage of our platform and to show our appreciation for being a part of our beta community.</p>

<p><strong>Good News! We've Topped Up Your Credits!</strong><br>
    To ensure you have the resources you need, we've just added another 20,000 credits to your eduGPT account. This means you can continue exploring and leveraging the power of AI in education without any interruptions.</p>

<p><strong>Unlock the Full Potential of eduGPT:</strong><br>
    Did you know that eduGPT is currently piloting fully custom portals at various schools? Our customizable, configurable bots, and safeguards are designed to ensure safe and ethical AI use for teachers, students, and parents. If your school or district is interested in deploying a fully customized eduGPT environment, please don't hesitate to <a href="mailto:support@edugpt.com">reach out to us</a>. We'd be delighted to explore how we can tailor eduGPT to your unique educational needs.</p>

<p>Thank you for being an integral part of the eduGPT community. Together, we're making education more personalized, engaging, and ethical.</p>
<?php if(!empty($_ENV['SUPPORT_LINK'])) : ?>
<p>If you have any questions or need assistance, please feel free to <a href="?php echo $_ENV['SUPPORT_LINK']; ?>">reach out to our support team</a>.</p>
<?php endif; ?>
<p>Warm regards,<br>
    Ian Barkley<br>
    Founder<br>
    eduGPT Team</p>

<p>P.S. Keep an eye on your eduGPT dashboard for updates on your credit balance!</p>
