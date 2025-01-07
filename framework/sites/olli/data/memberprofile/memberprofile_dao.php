<?php

/**
 * DataAccessObject for MemberProfiles
 *
 * @author Robert Jones II
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (07/14/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('memberprofile');

class MemberProfileDAO extends DataAccessObject {
	var $modelName = 'MemberProfileStruct';
	var $updateFields = array('active', 'addr1', 'addr2', 'admin_notes', 'age', 'birth_month', 'children', 'children_ages', 'children_concerns', 'children_visit', 'city', 'computer', 'computer_platform', 'created', 'eatout', 'education', 'email', 'enable', 'fname', 'gender', 'grandchildren', 'grandchildren_ages', 'grandchildren_concerns', 'grandchildren_visit', 'hobbies', 'interests', 'internet', 'last_activity', 'last_login', 'lname', 'marital_status', 'membership_id', 'mname', 'phone1', 'retired', 'state', 'stores', 'television', 'updated', 'updated_by', 'zip');

	function __construct() {
		$this->tableName = DatabaseManager::getTable('member_profiles');

		// These fields are being added for temporary support of the old system
		$temp_update_fields = array('createdate', 'olli_member', 'olli_member_active', 'olli_member_enddate', 'olli_member_gift', 'olli_member_since', 'olli_member_startdate', 'olli_member_type', 'password', 'username');
		$this->updateFields = array_merge($this->updateFields, $temp_update_fields);
	}

	/**
	 * @param int|null $num_of_most_recent
	 * @param DateTime|null $exclude_older_than If defined, members older than this date will be excluded
	 * @return ResultSet|void
	 */
	public function getMemberProfiles(int $num_of_most_recent = null, DateTime $exclude_older_than = null) {
		$sql_select = "
			SELECT 
				member_profiles.active, member_profiles.addr1, member_profiles.addr2, member_profiles.admin_notes, member_profiles.age, member_profiles.birth_month, member_profiles.children, member_profiles.children_ages, 
				member_profiles.children_concerns, member_profiles.children_visit, member_profiles.city, member_profiles.computer, member_profiles.computer_platform, member_profiles.created, member_profiles.created_by, 
				member_profiles.eatout, member_profiles.education, member_profiles.enable, member_profiles.fname, member_profiles.gender, member_profiles.grandchildren, member_profiles.grandchildren_ages, 
				member_profiles.grandchildren_concerns, member_profiles.grandchildren_visit, member_profiles.hobbies, member_profiles.id, member_profiles.interests, member_profiles.internet, member_profiles.last_activity, 
				member_profiles.last_login, member_profiles.lname, member_profiles.marital_status, member_profiles.mname, member_profiles.phone1, member_profiles.retired, member_profiles.state,
				member_profiles.stores, member_profiles.television, member_profiles.zip,
				memberships.id AS membership_id, memberships.username, memberships.email
			FROM `" . $this->tableName . "` member_profiles
				RIGHT JOIN `" . DatabaseManager::getTable('memberships') . "` memberships ON memberships.id = member_profiles.membership_id
			WHERE memberships.enable = 1
			 ";

		if ($exclude_older_than != null) {
			$sql_select .= " AND member_profiles.last_login >= '" . $exclude_older_than->format('Y-m-d H:i:s') . "' ";
		}

		$sql_select .= "ORDER BY memberships.created ";

		if (!empty($num_of_most_recent)) $sql_select .= ' DESC LIMIT 0, ' . $num_of_most_recent;
		return $this->selectQuery($sql_select, $this->modelName);
	}

	public function getMemberProfilesByFirstNameAndLastName($first_name, $last_name) {
		$sql_select = "
			SELECT 
				member_profiles.active, member_profiles.addr1, member_profiles.addr2, member_profiles.admin_notes, member_profiles.age, member_profiles.birth_month, member_profiles.children, member_profiles.children_ages, 
				member_profiles.children_concerns, member_profiles.children_visit, member_profiles.city, member_profiles.computer, member_profiles.computer_platform, member_profiles.created, member_profiles.created_by, 
				member_profiles.eatout, member_profiles.education, member_profiles.enable, member_profiles.fname, member_profiles.gender, member_profiles.grandchildren, member_profiles.grandchildren_ages, 
				member_profiles.grandchildren_concerns, member_profiles.grandchildren_visit, member_profiles.hobbies, member_profiles.id, member_profiles.interests, member_profiles.internet, member_profiles.last_activity, 
				member_profiles.last_login, member_profiles.lname, member_profiles.marital_status, member_profiles.mname, member_profiles.phone1, member_profiles.retired, member_profiles.state,
				member_profiles.stores, member_profiles.television, member_profiles.zip,
				memberships.id AS membership_id, memberships.username, memberships.email
			FROM `" . $this->tableName . "` member_profiles
				INNER JOIN `" . DatabaseManager::getTable('memberships') . "` memberships ON memberships.id = member_profiles.membership_id";
		if (!empty($first_name) || !empty($last_name)) {
			$sql_select .= "
				WHERE memberships.enable = 1 ";
			if (!empty($first_name)) $sql_select .= "
				AND member_profiles.fname LIKE '%" . $this->safeString($first_name) . "%'";
			if (!empty($last_name)) $sql_select .= "
				AND member_profiles.lname LIKE '%" . $this->safeString($last_name) . "%'";
		}
		$sql_select .= "
			ORDER BY member_profiles.created ";

		return $this->selectQuery($sql_select, $this->modelName);
	}

	public function getMemberProfileByMembershipId($membership_id) {
		$sql_select = "
			SELECT * 
			FROM `" . $this->tableName . "`
			WHERE membership_id = '" . $this->safeString($membership_id) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}

	public function getMemberProfilesByActiveCode($code)
	{
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE code = '" . self::safeString($code) . "' AND login_code_expiration >= '" . date('Y-m-d H:i:s') . "'";

		return $this->selectQuery($sql_select, $this->modelName);
	}
}