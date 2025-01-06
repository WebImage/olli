<?php

/**
 * DataAccessObject for MemberTerms
 *
 * @author Robert Jones II
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/12/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('memberterm');

class MemberTermDAO extends DataAccessObject {
	var $modelName = 'MemberTermStruct';
	var $updateFields = array('created', 'created_by', 'note', 'order_sku_id', 'updated', 'updated_by');
	var $primaryKey = array('membership_id', 'term_id');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('members_terms');
	}

	function getMemberInTerm($membership_id, $term_id) {
		$sql_select = "
			SELECT 
				members_terms.*,
				order_skus.sku_id AS sku_id
			FROM `" . $this->tableName . "` members_terms
				LEFT JOIN `" . DatabaseManager::getTable('order_skus') . "` order_skus ON order_skus.id = members_terms.order_sku_id
			WHERE 
				membership_id = '" . $this->safeString($membership_id) . "' AND
				term_id = '" . $this->safeString($term_id) . "'";

		return $this->selectQuery($sql_select, $this->modelName);
	}

	function getMemberTermsByOrderSkuId($order_sku_id) {
		$sql_select = "
			SELECT 
				members_terms.*,
				order_skus.sku_id AS sku_id
			FROM `" . $this->tableName . "` members_terms
				LEFT JOIN `" . DatabaseManager::getTable('order_skus') . "` order_skus ON order_skus.id = members_terms.order_sku_id
				LEFT JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = members_terms.term_id
			WHERE 
				members_terms.order_sku_id = '" . $this->safeString($order_sku_id) . "'
			ORDER BY terms.term_start";

		return $this->selectQuery($sql_select, $this->modelName);
	}

	function getMemberTermsByMembershipId($membership_id) {
		$sql_select = "
			SELECT 
				members_terms.*,
				terms.name AS term_name, terms.academic_year,
				products.name AS product_name,
				skus.name AS sku_name
			FROM `" . DatabaseManager::getTable('members_terms') . "` members_terms
				LEFT JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = members_terms.term_id
				LEFT JOIN `" . DatabaseManager::getTable('order_skus') . "` order_skus ON order_skus.id = members_terms.order_sku_id
				LEFT JOIN `" . DatabaseManager::getTable('skus') . "` skus ON skus.id = order_skus.sku_id
				LEFT JOIN `" . DatabaseManager::getTable('products') . "` products ON products.id = skus.product_id
				LEFT JOIN `" . DatabaseManager::getTable('orders') . "` orders ON orders.id = order_skus.order_id
			WHERE members_terms.membership_id = '" . $this->safeString($membership_id) . "'
			ORDER BY terms.academic_year DESC, terms.name, products.name";
		return $this->selectQuery($sql_select, $this->modelName);

	}
}
