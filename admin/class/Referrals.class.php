<?php
require_once realpath(dirname(__FILE__)) . "/Action.class.php";
use Hashids\Hashids;

class Referrals extends Action {

    // Define salt and minimum hash length for Hashids.
    // It's recommended to change 'your-salt-string' to something unique for your application.
    private $hashids;

    public function __construct() {
        parent::__construct('referrals');
        $this->hashids = new Hashids('edugpt-super-rocks-awesome-socks', 6);  // You can adjust the length (5 here) as per your needs
    }

    public function addReferral(int $referrer_id, int $referred_id) {
        return $this->query("INSERT INTO $this->table (referrer_id, referred_id) VALUES ($referrer_id, $referred_id)");
    }

    public function getReferralById(int $id) {
        return $this->query("SELECT * FROM $this->table WHERE id = $id LIMIT 1")->fetch();
    }

    public function getReferralsByReferrer(int $referrer_id) {
        $query = "
        SELECT 
            r.*, 
            c2.name as referred_name 
        FROM 
            referrals as r
        JOIN 
            customers as c2 ON r.referred_id = c2.id 
        WHERE 
            r.referrer_id = $referrer_id
    ";

        return $this->query($query)->fetchAll();
    }

    public function getReferralsByReferred(int $referred_id) {
        return $this->query("SELECT * FROM $this->table WHERE referred_id = $referred_id")->fetchAll();
    }

    public function deleteReferral(int $id) {
        return $this->query("DELETE FROM $this->table WHERE id = $id");
    }

    public function getAllReferrals() {
        return $this->query("SELECT * FROM $this->table ORDER BY referral_date DESC")->fetchAll();
    }

    public function getReferralCountForReferrer(int $referrer_id) {
        return $this->query("SELECT COUNT(*) as referral_count FROM $this->table WHERE referrer_id = $referrer_id")->fetch()['referral_count'];
    }

    /**
     * Check for a valid invite code in the $_GET super global and store it in a session and a cookie.
     */
    public static function storeInviteFromGET() {
        if(isset($_GET['invite']) && !empty($_GET['invite'])) {
            $invite = $_GET['invite'];

            // Storing in session
            $_SESSION['invite_code'] = $invite;

            // Storing in a cookie for 30 days
            setcookie("invite_code", $invite, time() + (86400 * 30), "/"); // 86400 = 1 day
        }
    }

    /**
     * Retrieve the invite code from the session or cookie.
     *
     * @return string|null The invite code or null if not found.
     */
    public function getInviteCode() {
        if(isset($_SESSION['invite_code']) && !empty($_SESSION['invite_code'])) {
            return $_SESSION['invite_code'];
        } elseif(isset($_COOKIE['invite_code']) && !empty($_COOKIE['invite_code'])) {
            return $_COOKIE['invite_code'];
        }
        return null;
    }

    /**
     * Encode a given ID using hashids.
     *
     * @param int $id The ID to encode.
     * @return string The encoded hashid.
     */
    public function encodeHashid(int $id): string {
        return $this->hashids->encode($id);
    }

    /**
     * Decode a given hashid back to its original ID.
     *
     * @param string $hashid The hashid to decode.
     * @return int|null The original ID or null if decoding failed.
     */
    public function decodeHashid(string $hashid): ?int {
        $decoded = $this->hashids->decode($hashid);
        if (!empty($decoded)) {
            return (int)$decoded[0];
        }
        return null;
    }



    /**
     * Award credits to both the referrer and the referred customer.
     *
     * @param string $inviteCode The hashed invite code.
     * @param int $referredId The ID of the referred customer.
     * @return bool True if successful, false otherwise.
     */
    public function awardReferralCredits(string $inviteCode, int $referredId): bool {
        $customers = new Customers();  // Create an instance of the Customers class.
        $referrerId = $this->decodeHashid($inviteCode);  // Decode the invite code to get referrer's ID.

        if (!$referrerId || $referrerId == $referredId) {
            // Return false if referrer is not found or if referrer and referred are the same person.
            return false;
        }

        $this->addReferral($referrerId, $referredId);

        // Increase credits for the referrer.
        $referrerSuccess = $customers->increaseCreditsAndSetDate($referrerId, 20000);

        // Increase credits for the referred customer.
        $referredSuccess = $customers->increaseCreditsAndSetDate($referredId, 20000);

        return $referrerSuccess && $referredSuccess;
    }
}
