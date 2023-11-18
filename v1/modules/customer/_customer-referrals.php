<?php
$header_min = true;
$no_footer = true;
$use_bootstrap_icons = true;
require_once("customer-restrict.php");
require_once("../../inc/includes.php");

$referrals = new Referrals();

define('META_TITLE', 'My Invites');
define('META_DESCRIPTION', 'My Accepted Invites');
require_once("../../inc/header.php");
$getCustomer = $customers->getCustomer($_SESSION['id_customer']);
if($getCustomer->id){
    $getReferrals = $referrals->getReferralsByReferrer($getCustomer->id);

}

$inviteCode = $referrals->encodeHashid($_SESSION['id_customer']);
?>




<section id="panel-area">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                <?php require_once("_customer-sidebar.php");?>
            </div>
            <div class="col">
                <div class="white-card content-panel">
                    <div class="row">
                        <div class="col-md-4">
                            <h3>Sharing is Caring</h3>
                        </div>
                        <div class="col-md-8">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="referralLink" value="https://edugpt.com/sign-up?invite=<?php echo $inviteCode; ?>" readonly>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="copyButton">Copy</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p>At EduGPT, we value the educators who help us grow and thrive. While we're in the process of developing a more extensive Ambassador Program with exciting rewards, we believe in recognizing and celebrating those who spread the love.</p>
                     <p>When you share our referral links, you and your peer/colleague will be rewarded with 60,000 additional credits and you will earn a special badge. Stay tuned over the next few months as we unveil our larger Ambassador Program with even more fantastic benefits. Thank you for being a part of our journey!</p>


                    <!-- Badges Section -->
                    <div class="row">

                        <h3>My Badges</h3>
                        <!-- Badge Beta -->
                        <div class="col-1 col-md-1 text-center">
                            <img src="/public_uploads/badge_beta.png" width="45" height="50" alt="Beta Badge" >
                        </div>

                        <!-- Badge Gift (displayed only if $getReferrals is greater than 1) -->
                        <?php if (count($getReferrals) > 1): ?>
                            <div class="col-1 col-md-1 text-center">
                                <img src="/public_uploads/badge_gift.png" width="45" height="50" alt="Gift Badge" >
                            </div>
                        <?php endif; ?>
                    </div>

                <script>
                    document.getElementById('copyButton').addEventListener('click', function() {
                        const referralLink = document.getElementById('referralLink');
                        referralLink.select();
                        document.execCommand('copy');
                    });
                </script>

<br>



                    <h4 class="mb-3">My Accepted Invites</h4>

                    <?php
                    if (isset($_SESSION['action']) && !empty($_SESSION['action']) && !empty($_SESSION['action_message'])) {
                        echo '<div class="alert alert-danger"><i class="bi bi-exclamation-octagon"></i> ' . $_SESSION['action_message'] . '</div>';
                    }
                    ?>
                    <div class="overflow-auto" style="max-height:650px">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            foreach ($getReferrals as $referral) {
                                ?>
                                <tr class="align-middle">
                                    <td><?php echo $referral->referred_name; ?></td>
                                    <td><?php echo $referral->referral_date; ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once("../../inc/footer.php");
?>
