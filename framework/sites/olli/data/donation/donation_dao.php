<?php

FrameworkManager::loadStruct('donation');

class DonationDAO extends DataAccessObject {
	var $updateFields = array('amount', 'comments', 'created', 'created_by', 'is_anonymous', 'is_corporation', 'tribute_name', 'tribute_type', 'tribute_description', 'updated', 'updated_by');
	var $primaryKey = 'order_sku_id';
	var $modelName = 'DonationStruct';
	function __construct() {
		$this->tableName = DatabaseManager::getTable('donations');
	}
	
	public function getDonationByOrderSkuId($order_sku_id) {
		$sql_select = "
			SELECT 
				,
				member_profiles.addr1 AS address1, member_profiles.addr2 AS address2, member_profiles.city, member_profiles.fname AS first_name, member_profiles.lname AS last_name, member_profiles.state, member_profiles.zip, member_profiles.phone1
			FROM `" . $this->tableName . "` donations
				LEFT JOIN `" . DatabaseManager::getTable('order_skus') . "` order_skus ON order_skus.id = donations.order_sku_id
				LEFT JOIN `" . DatabaseManager::getTable('orders') . "` orders ON orders.id = order_skus.order_id
				LEFT JOIN `" . DatabaseManager::getTable('member_profiles') . "` member_profiles ON member_profiles.membership_id = orders.customer_id
			WHERE donations.order_sku_id = '" . $this->safeString($order_sku_id) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
	public function getDonations($start_date, $end_date) {
		$sql_select = "
			SELECT 
				donations.*,
				member_profiles.addr1 AS address1, member_profiles.addr2 AS address2, member_profiles.city, member_profiles.fname AS first_name, member_profiles.lname AS last_name, member_profiles.state, member_profiles.zip, member_profiles.phone1
			FROM `" . $this->tableName . "` donations
				LEFT JOIN `" . DatabaseManager::getTable('order_skus') . "` order_skus ON order_skus.id = donations.order_sku_id
				LEFT JOIN `" . DatabaseManager::getTable('orders') . "` orders ON orders.id = order_skus.order_id
				LEFT JOIN `" . DatabaseManager::getTable('member_profiles') . "` member_profiles ON member_profiles.membership_id = orders.customer_id
			WHERE 1=1";
		if (!empty($start_date)) $sql_select .= " AND donations.created >= '" . $this->safeString($start_date) . "'";
		if (!empty($end_date)) $sql_select .= " AND donations.created <= '" . $this->safeString($end_date) . "'";
		$sql_select .= "
			ORDER BY donations.created";
			
		return $this->selectQuery($sql_select, $this->modelName);

	}
}

?>