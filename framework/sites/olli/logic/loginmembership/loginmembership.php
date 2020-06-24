<?php

FrameworkManager::loadDAO('loginmembership');
FrameworkManager::loadStruct('logincodehistory');

class LoginMembershipLogic {
	const CODE_EXPIRATION_MINUTES = 15;

	public static function createLoginCodeForEmail($email) {
		$memberships = self::getMembershipsByEmail($email);
		if ($memberships->getCount() == 0) return null;

		return self::createLoginCode('email', $email, $memberships);
	}

	public static function createLoginCodeForPhone($phone) {
		$memberships = self::getMembershipsByPhone($phone);
		if ($memberships->getCount() == 0) return null;

		return self::createLoginCode('phone', $phone, $memberships);
	}

	/**
	 * @param string $lookup_type ("email" or "phone")
	 * @param string $lookup_value The email or phone
	 * @param $memberships
	 * @return string|null
	 */
	private static function createLoginCode($lookup_type, $lookup_value, ResultSet $memberships) {
		$code_len = 6;
		$possible_chars = 'ABCDEFGHJKLMNOPQRSTUVWXYZ';
		$len = strlen($possible_chars);
		do {
			$code = '';
			for ($i = 0; $i < $code_len; $i++) {
				$code .= $possible_chars[ rand(0, $len-1) ];
			}
		} while (self::getMemberhipByActiveLoginCode($code));

		/** @var LoginMembershipStruct $membership */
		while ($membership = $memberships->getNext()) {
			$membership->login_code = $code;
			$membership->login_code_activated = 0;
			$membership->login_code_expiration = date('Y-m-d H:i:s', strtotime('+' . self::CODE_EXPIRATION_MINUTES . ' minutes'));
			$membership->login_code_attempts = 0;
			self::save($membership);

			// Create history item
			$history                = new LoginCodeHistoryStruct();
			$history->code          = $code;
			$history->lookup_type   = $lookup_type;
			$history->lookup_value  = $lookup_value;
			$history->membership_id = $membership->id;

			LoginCodeHistoryLogic::save($history);
		}

		return $code;
	}

	/**
	 * @param $code
	 *
	 * @return false|LoginMembershipStruct
	 */
	public static function getMemberhipByActiveLoginCode($code) {
		$dao = new LoginMembershipDAO();

		return $dao->getMembershipByActiveLoginCode($code, date('Y-m-d H:i:s'));
	}

	/**
	 * @param string $code
	 * @param string $email
	 *
	 * @return false|LoginMembershipStruct
	 */
	public static function getMemberhipByLoginCodeAndEmail($code, $email) {
		$dao = new LoginMembershipDAO();

		return $dao->getMemberhipByLoginCodeAndEmail($code, $email);
	}

	/**
	 * @param string $code
	 * @param string $phone
	 *
	 * @return false|LoginMembershipStruct
	 */
	public static function getMemberhipByLoginCodeAndPhone($code, $phone) {
		return self::getMembershipsByPhone($phone, $code)->getAt(0);
	}

	public static function getMembershipsByEmail($email) {
		$dao = new LoginMembershipDAO();

		return $dao->getMembershipsByEmail($email);
	}

	public static function getMembershipsByPhone($phone, $limit_code='') {
		$dao = new LoginMembershipDAO();

		return $dao->getMembershipsByPhone($phone, $limit_code);
	}

	public static function save(LoginMembershipStruct $membership) {
		$dao = new LoginMembershipDAO();

		return $dao->save($membership);
	}
}