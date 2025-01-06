<?php

FrameworkManager::loadDAO('order');

class OrderLogic {

	public static function getOrderById($order_id) {
		$order_dao = new OrderDAO();
		return $order_dao->getOrderById($order_id);
	}

    public static function getAllOrders() {
		$order_dao = new OrderDAO();
		return $order_dao->loadAll();
	}

    public static function getOrdersByCustomerId($customer_id) {
		$order_dao = new OrderDAO();
		return $order_dao->getOrdersByCustomerId($customer_id);
	}

	public static function getOrdersByCustomerIdAndStatusKeys($customer_id, array $status_keys, string $since_date=null): ResultSet {
		$lookup = self::getOrderStatusIdsByKeys($status_keys);
		$status_ids = array_map(function($key) use ($lookup) {
			return $lookup->get($key);
		}, $status_keys);

		$dao = new OrderDAO();
		return $dao->getOrdersByCustomerId($customer_id, $status_ids, $since_date);
	}

	private static function getOrderStatusIdsByKeys(array $status_keys): Dictionary {
		$lookup = new Dictionary();

		$order_dao = new OrderStatusDAO();
		$order_statuses = $order_dao->getOrderStatusesByKeys($status_keys);
		foreach ($order_statuses as $order_status) {
			$lookup->set($order_status->key, $order_status->id);
		}

		return $lookup;
	}

    public static function save($order_struct) {
		$order_dao = new OrderDAO();
		return $order_dao->save($order_struct);
	}

    public static function searchOrders($order_id=null, $order_total_low=null, $order_total_high=null, $created_start=null, $created_end=null, $status_id=null, $keywords=null, $current_page=null, $results_per_page=null) {
		if (!empty($current_page) && empty($results_per_page)) $results_per_page = 10;

		$order_dao = new OrderDAO();
		return $order_dao->searchOrders($order_id, $order_total_low, $order_total_high, $created_start, $created_end, $status_id, $keywords, $current_page, $results_per_page);
	}

	// Order Status
    public static function getOrderStatusById($id) {
		FrameworkManager::loadDAO('orderstatus');
		$order_status_dao = new OrderStatusDAO();
		return $order_status_dao->load($id);
	}

	public static function getOrderStatusByKey($key) {
		FrameworkManager::loadDAO('orderstatus');
		$order_status_dao = new OrderStatusDAO();
		return $order_status_dao->getOrderStatusByKey($key);
	}

	public static function getOrderStatusKeyById($id) {
		if ($order_status_struct = OrderLogic::getOrderStatusById($id)) {
			return $order_status_struct->key;
		} else return false;
	}

	public static function getOrderStatusIdByKey($key) {
		if ($order_status_struct = OrderLogic::getOrderStatusByKey($key)) {
			return $order_status_struct->id;
		} else return false;
	}

	public static function getOrderStatus() {
		FrameworkManager::loadDAO('orderstatus');
		$order_status_dao = new OrderStatusDAO();
		return $order_status_dao->getOrderStatus();
	}

	// Order Sku
	public static function saveSku($order_sku_struct) {
		FrameworkManager::loadDAO('ordersku');
		$order_sku_dao = new OrderSkuDAO();
		return $order_sku_dao->save($order_sku_struct);
	}

	public static function getOrderSkusByOrderId($order_id) {
		FrameworkManager::loadDAO('ordersku');
		$order_sku_dao = new OrderSkuDAO();
		return $order_sku_dao->getOrderSkusByOrderId($order_id);
	}

	// Order Sku Parameter

	public static function getOrderSkuParameterById($id) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->load($id);
	}

	public static function getAllOrderSkuParameters() {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->loadAll();
	}

	public static function getOrderSkuParametersByOrderSkuId($order_sku_id) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->getOrderSkuParametersByOrderSkuId($order_sku_id);
	}

	public static function getOrderSkuParameterByOrderSkuIdAndParam($order_sku_id, $param) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->getByOrderSkuIdAndParam($order_sku_id, $param);
	}

	public static function saveOrderSkuParameter($parameter_struct) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}

	public static function deleteOrderSkuParameter($param_id) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->delete($param_id);
	}

	// Order Shipment

	public static function getOrderShipmentsByOrderId($order_id) {
		FrameworkManager::loadDAO('ordershipment');
		$order_shipment_dao = new OrderShipmentDAO();
		return $order_shipment_dao->getOrderShipmentsByOrderId($order_id);
	}

	public static function saveShipment($order_shipment_struct) {
		FrameworkManager::loadDAO('ordershipment');
		$order_shipment_dao = new OrderShipmentDAO();
		return $order_shipment_dao->save($order_shipment_struct);
	}

	// Order Sku Packages

	public static function getOrderSkuShipmentsByOrderShipmentId($order_shipment_id) {
		FrameworkManager::loadDAO('orderskushipment');
		$order_sku_shipment_dao = new OrderSkuShipmentDAO();
		return $order_sku_shipment_dao->getOrderSkuShipmentsByOrderShipmentId($order_shipment_id);
	}

	public static function saveSkuShipment($order_sku_shipment_struct) {
		FrameworkManager::loadDAO('orderskushipment');
		$order_sku_shipment_dao = new OrderSkuShipmentDAO();
		return $order_sku_shipment_dao->save($order_sku_shipment_struct);
	}

	// Order Payment

	public static function getOrderPaymentsByOrderId($order_id) {
		FrameworkManager::loadDAO('orderpayment');
		$order_payment_dao = new OrderPaymentDAO();
		return $order_payment_dao->getOrderPaymentsByOrderId($order_id);
	}

	public static function savePayment($order_payment_struct) {
		FrameworkManager::loadDAO('orderpayment');
		$order_payment_dao = new OrderPaymentDAO();
		$order_payment_struct = $order_payment_dao->save($order_payment_struct);

		/**
		 * If this save request is coming from a cart related option, the order_payment_struct
		 * will have the meta field "customer_cart_payment_id," which defines which customer_cart_payment
		 * this operation was associated with.
		 *
		 * If this meta field is not empty, then we'll go back to the customer_cart_payment item
		 * and associate it directly with the OrderPayment created above
		 */
		if (isset($order_payment_struct->customer_cart_payment_id) && !empty($order_payment_struct->customer_cart_payment_id)) {
			FrameworkManager::loadLogic('customercartpayment');
			$customer_cart_payment_struct = CustomerCartPaymentLogic::getCartPaymentById($order_payment_struct->customer_cart_payment_id);
			$customer_cart_payment_struct->order_payment_id = $order_payment_struct->id;
			$customer_cart_payment_struct->processed = 1;
			CustomerCartPaymentLogic::save($customer_cart_payment_struct);
		}

		return $order_payment_struct;
	}
}