<?php

FrameworkManager::loadStruct('loginmembership');

class LoginMembershipDAO extends MembershipDAO {
	public $modelName = LoginMembershipStruct::class;

	/**
	 * LoginMembershipDAO constructor.
	 */
	public function __construct()
	{
		parent::__construct();
		$this->updateFields = array_merge($this->updateFields, array('login_code', 'login_code_activated', 'login_code_attempts', 'login_code_expiration'));
	}

	/**
	 * @param string $code
	 * @param string $now_date YYYY-mm-dd HH:ii:ss
	 * @return LoginMembershipStruct|false
	 */
	public function getMembershipByActiveLoginCode($code, $now_date) {
		$sql = "SELECT *
				FROM `" . $this->tableName . "` 
				WHERE login_code = '" . self::safeString($code) . "' AND login_code_expiration >= '" . self::safeString($now_date) . "'";

		return $this->selectQuery($sql, $this->modelName)->getAt(0);
	}

	public function getMemberhipByLoginCodeAndEmail($code, $email) {
		if (empty($code) || empty($email)) return false;

		return $this->getMembershipsByX('email', $email, $code)->getAt(0);
	}

	public function getMembershipsByEmail($email, $limit_code='') {
		return $this->getMembershipsByX('email', $email, $limit_code);
	}

	public function getMembershipsByPhone($phone, $limit_code='') {
		return $this->getMembershipsByX('phone', $phone, $limit_code);
	}

	private function getMembershipsByX($field_name, $value, $limit_code='') {
		if (empty($value)) return new ResultSet();

		$sql = "SELECT approved, approved_by, comment, created, created_by, email, enable, failed_login_attempts, id, last_activity, last_login, last_password_changed, login_code, login_code_attempts, login_code_activated, login_code_expiration, login_key, password, password_answer, password_question, site_id, updated, updated_by, username, verify_key, visitor_id
		FROM `" . $this->tableName . "`
		WHERE username = '" . self::safeString($value) . "' OR $field_name = '" . self::safeString($value) . "'";

		if ($limit_code) $sql .= " AND login_code = '" . self::safeString($limit_code) . "'";

		return $this->selectQuery($sql, $this->modelName);
	}
}