<?php

class CourseCreditDAO extends DataAccessObject {
	public $updateFields = ['created', 'created_by', 'deleted', 'expiration', 'membership_id', 'name', 'order_sku_id', 'updated', 'updated_by', 'used', 'used_date'];
	public $modelName = CourseCreditStruct::class;

	public function __construct() {
		$this->tableName = DatabaseManager::getTable('course_credits');
	}

	/**
	 * Get user credits that have not been used, deleted, or are expired
	 * @param int $membership_id
	 *
	 * @return ResultSet
	 */
	public function getAvailableCredits($membership_id) {
		$sql = "SELECT * ";
		$sql .= "FROM `" . $this->tableName . "` ";
		$sql .= "WHERE ";
		$sql .= "membership_id = '" . self::safeString($membership_id) . "' AND ";
		$sql .= "deleted = 0 AND ";
		$sql .= "used = 0 AND ";
		$sql .= "(expiration IS NULL OR expiration >= '" . date('Y-m-d H:i:s') . "') ";
		$sql .= "ORDER BY created";

		return $this->selectQuery($sql, $this->modelName);
	}

	public function getCreditHistory($membership_id) {
		$sql = "SELECT * ";
		$sql .= "FROM `" . $this->tableName . "` ";
		$sql .= "WHERE ";
		$sql .= "membership_id = '" . self::safeString($membership_id) . "' ";
		$sql .= "ORDER BY created";

		return $this->selectQuery($sql, $this->modelName);
	}
}