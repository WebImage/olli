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

		return $this->getMembershipsByX('memberships.email', $email, $code)->getAt(0);
	}

	public function getMembershipsByEmail($email, $limit_code='') {
		return $this->getMembershipsByX('memberships.email', $email, $limit_code);
	}

	public function getMembershipsByPhone($phone, $limit_code='') {
		return $this->getMembershipsByX('profiles.phone1', $phone, $limit_code);
	}

	private function getMembershipsByX($field_name, $value, $limit_code='') {
		if (empty($value)) return new ResultSet();

		$sql = "SELECT memberships.approved, memberships.approved_by, memberships.comment, memberships.created, memberships.created_by, memberships.email, memberships.enable, memberships.failed_login_attempts, memberships.id, memberships.last_activity, memberships.last_login, memberships.last_password_changed, memberships.login_code, memberships.login_code_attempts, memberships.login_code_activated, memberships.login_code_expiration, memberships.login_key, memberships.password, memberships.password_answer, memberships.password_question, memberships.site_id, memberships.updated, memberships.updated_by, memberships.username, memberships.verify_key, memberships.visitor_id
		FROM `" . $this->tableName . "` memberships
		LEFT JOIN `" . DatabaseManager::getTable('member_profiles') . "` profiles ON profiles.membership_id = memberships.id
		WHERE memberships.username = '" . self::safeString($value) . "' OR $field_name = '" . self::safeString($value) . "' ";

		if ($limit_code) $sql .= " AND login_code = '" . self::safeString($limit_code) . "' ";

		$sql .= "GROUP BY memberships.approved, memberships.approved_by, memberships.comment, memberships.created, memberships.created_by, memberships.email, memberships.enable, memberships.failed_login_attempts, memberships.id, memberships.last_activity, memberships.last_login, memberships.last_password_changed, memberships.login_code, memberships.login_code_attempts, memberships.login_code_activated, memberships.login_code_expiration, memberships.login_key, memberships.password, memberships.password_answer, memberships.password_question, memberships.site_id, memberships.updated, memberships.updated_by, memberships.username, memberships.verify_key, memberships.visitor_id";

		return $this->selectQuery($sql, $this->modelName);
	}
}