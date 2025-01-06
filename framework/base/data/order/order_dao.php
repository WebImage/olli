<?php
/**
 * DataAccessObject for Orders
 *
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class OrderDAO extends DataAccessObject {
	var $modelName = 'OrderStruct';
	//var $updateFields = array('affiliate_id', 'affiliate_percent', 'authorization_code', 'bank_account_name', 'bank_account_number', 'bank_account_type', 'bank_name', 'bank_routing_number', 'billing_address_id', 'check_number', 'completed', 'confirmation_code', 'created', 'created_by', 'credit_card_csc', 'credit_card_expiration', 'credit_card_name', 'credit_card_number', 'credit_card_type', 'currency_id', 'customer_discount', 'customer_id', 'email', 'license_number', 'license_state', 'license_dob', 'order_authorization_code', 'order_status_id', 'payment_type', 'shipping_cost', 'site_id', 'tax', 'total', 'updated', 'updated_by');
	var $updateFields = array('affiliate_id', 'affiliate_percent', 'completed', 'created', 'created_by', 'customer_discount', 'customer_id', 'email', 'order_authorization_code', 'order_status_id', 'shipping_cost', 'shipping_method_id', 'shipping_type', 'site_id', 'tax', 'total', 'updated', 'updated_by');

	function __construct() {
		$this->tableName = DatabaseManager::getTable('orders');
	}

	function getOrderById($id) {
		$sql_select = "
			SELECT o.*, s.friendly_name AS order_status
			FROM " . $this->tableName . " o
				LEFT JOIN " . DatabaseManager::getTable('order_status') . " s ON s.id = o.order_status_id
			WHERE o.id = '" . $this->safeString($id) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}

	function getOrdersByCustomerId($customer_id, array $status_ids=[], string $since_date=null) {
		$sql_select = "
			SELECT o.*, s.friendly_name AS order_status
			FROM " . $this->tableName . " o
				LEFT JOIN " . DatabaseManager::getTable('order_status') . " s ON s.id = o.order_status_id
			WHERE o.customer_id = '" . $customer_id . "'";
		if (count($status_ids) > 0) {
			$sql_select .= " AND o.order_status_id IN ('" . implode("', '", $status_ids) . "')";
		}
		if ($since_date !== null) {
			$sql_select .= " AND o.created >= '" . $since_date . "'";
		}

		$sql_select .= "
			ORDER BY o.created DESC";
		return $this->selectQuery($sql_select, $this->modelName);
	}

	function searchOrders($order_id=null, $order_total_low=null, $order_total_high=null, $created_start=null, $created_end=null, $status_id=null, $keywords=null, $current_page=null, $results_per_page=null) {
		$sql_select = "
			SELECT 
				orders.affiliate_id, orders.affiliate_percent, orders.completed, orders.created, orders.created_by, orders.customer_discount, orders.customer_id, orders.email, orders.id, orders.order_authorization_code, orders.order_status_id, orders.shipping_cost, orders.shipping_method_id, orders.shipping_type, orders.site_id, orders.tax, orders.total, orders.updated, orders.updated_by,
				order_status.friendly_name AS order_status
			FROM " . DatabaseManager::getTable('orders') ." AS orders
				LEFT JOIN " . DatabaseManager::getTable('order_status') . " order_status ON order_status.id = orders.order_status_id
			WHERE 1=1 ";

		if (!empty($order_id)) {
			if (is_array($order_id)) {
				$sql_select .= " AND orders.id IN ('" . implode("', '", $order_id) . "') ";
			} else {
				$sql_select .= " AND orders.id = '" . $order_id . "' ";
			}
		}

		if (!empty($order_total_low) && !empty($order_total_high)) {
			$sql_select .= " AND (orders.total >=  " . $order_total_low . " AND orders.total <= " . $order_total_high . ") ";
		} else if (!empty($order_total_low)) {
			$sql_select .= " AND orders.total >= '" . $order_total_low . "' ";
		} else if (!empty($order_total_high)) {
			$sql_select .= " AND orders.total <= '" . $order_total_high . "' ";
		}

		if (!empty($created_start) && !empty($created_end)) {
			$sql_select .= " AND orders.created BETWEEN ( " . $created_start . " AND " . $created_end . " ) ";
		} else if (!empty($created_start)) {
			$sql_select .= " AND orders.created >= '" . $created_start . "' ";
		} else if (!empty($created_end)) {
			$sql_select .= " AND orders.created <= '" . $created_end . "' ";
		}

		if (!empty($status_id)) {
			$sql_select .= " AND orders.order_status_id = '" . $status_id . "'";
		}

		if (!empty($keywords)) {
			$sql_select .= " 
			AND (
				orders.email			LIKE '%" . $keywords . "%'
			) ";
		}
		$sql_select .= " ORDER BY orders.created DESC ";
		if (!empty($current_page) && !empty($results_per_page)) {
			$this->paginate($current_page, $results_per_page);
		}

		return $this->selectQuery($sql_select, $this->modelName);
	}

}

?>