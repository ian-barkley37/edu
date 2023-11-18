<?php namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Hashids\Hashids;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class Referral extends Model
{
protected $table = 'referrals';

private $hashids;

public function __construct(array $attributes = [])
{
parent::__construct($attributes);
$this->hashids = new Hashids('edugpt-super-rocks-awesome-socks', 6);
}

public function addReferral(int $referrer_id, int $referred_id)
{
return $this->insert(['referrer_id' => $referrer_id, 'referred_id' => $referred_id]);
}

public function getReferralById(int $id)
{
return $this->find($id);
}

public function getReferralsByReferrer(int $referrer_id)
{
return $this->where('referrer_id', $referrer_id)
->join('customers as c2', 'referrals.referred_id', '=', 'c2.id')
->select('referrals.*', 'c2.name as referred_name')
->get();
}

public function getReferralsByReferred(int $referred_id)
{
return $this->where('referred_id', $referred_id)->get();
}

public function deleteReferral(int $id)
{
return $this->where('id', $id)->delete();
}

public function getAllReferrals()
{
return $this->orderBy('referral_date', 'DESC')->get();
}

public function getReferralCountForReferrer(int $referrer_id)
{
return $this->where('referrer_id', $referrer_id)->count();
}

public static function storeInviteFromGET()
{
$invite = request('invite');

if ($invite) {
Session::put('invite_code', $invite);
Cookie::queue('invite_code', $invite, 43200); // 30 days
}
}

public function getInviteCode()
{
return Session::get('invite_code') ?? Cookie::get('invite_code');
}

public function encodeHashid(int $id): string
{
return $this->hashids->encode($id);
}

public function decodeHashid(string $hashid): ?int
{
$decoded = $this->hashids->decode($hashid);
return !empty($decoded) ? (int)$decoded[0] : null;
}

public function awardReferralCredits(string $inviteCode, int $referredId): bool
{
$customers = new Customers();
$referrerId = $this->decodeHashid($inviteCode);

if (!$referrerId || $referrerId == $referredId) {
return false;
}

$this->addReferral($referrerId, $referredId);

$referrerSuccess = $customers->increaseCreditsAndSetDate($referrerId, 60000);
$referredSuccess = $customers->increaseCreditsAndSetDate($referredId, 60000);

return $referrerSuccess && $referredSuccess;
}
}
