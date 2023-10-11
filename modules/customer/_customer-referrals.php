<?php
$header_min = true;
$no_footer = true;
$use_bootstrap_icons = true;
require_once("customer-restrict.php");
require_once("../../inc/includes.php");

$referrals = new Referrals();

define('META_TITLE', 'My Invitese');
define('META_DESCRIPTION', $lang['my_referrals_title']);
require_once("../../inc/header.php");
$getCustomer = $customers->getCustomer($_SESSION['id_customer']);
if($getCustomer->id){
    $getReferrals = $referrals->getReferralsByReferrer($getCustomer->id);

}

$inviteCode = $referrals->encodeHashid($_SESSION['id_customer']);
?>

<section id="inner-page">
    <div class="container">
        <div class="row">
            <div class="col">
                <h3><?php echo $lang['my_referrals_title']; ?></h3>
                <p>Share this link with your friends: You will get will both get 20,000 credits when they sign up!</p>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="referralLink" value="https://edugpt.com/?invite=<?php echo $inviteCode; ?>" readonly>
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="button" id="copyButton">Copy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.getElementById('copyButton').addEventListener('click', function() {
        const referralLink = document.getElementById('referralLink');
        referralLink.select();
        document.execCommand('copy');
    });
</script>


<section id="panel-area">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                <?php require_once("_customer-sidebar.php");?>
            </div>
            <div class="col">
                <div class="white-card content-panel">
                    <h4 class="mb-3">My Referrals</h4>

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
