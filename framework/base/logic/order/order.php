<?php

FrameworkManager::loadDAO('order');

class OrderLogic {
	
	function getOrderById($order_id) {
		$order_dao = new OrderDAO();
		return $order_dao->getOrderById($order_id);
	}
	
	function getAllOrders() {
		$order_dao = new OrderDAO();
		return $order_dao->loadAll();
	}
	
	function getOrdersByCustomerId($customer_id) {
		$order_dao = new OrderDAO();
		return $order_dao->getOrdersByCustomerId($customer_id);
	}
	
	function save($order_struct) {
		$order_dao = new OrderDAO();
		return $order_dao->save($order_struct);
	}
	
	function searchOrders($order_id=null, $order_total_low=null, $order_total_high=null, $created_start=null, $created_end=null, $status_id=null, $keywords=null, $current_page=null, $results_per_page=null) {
		if (!empty($current_page) && empty($results_per_page)) $results_per_page = 10;
		
		$order_dao = new OrderDAO();
		return $order_dao->searchOrders($order_id, $order_total_low, $order_total_high, $created_start, $created_end, $status_id, $keywords, $current_page, $results_per_page);
	}
	
	// Order Status
	function getOrderStatusById($id) {
		FrameworkManager::loadDAO('orderstatus');
		$order_status_dao = new OrderStatusDAO();
		return $order_status_dao->load($id);
	}
	
	function getOrderStatusByKey($key) {
		FrameworkManager::loadDAO('orderstatus');
		$order_status_dao = new OrderStatusDAO();
		return $order_status_dao->getOrderStatusByKey($key);
	}
	
	function getOrderStatusKeyById($id) {
		if ($order_status_struct = OrderLogic::getOrderStatusById($id)) {
			return $order_status_struct->key;
		} else return false;
	}
	
	function getOrderStatusIdByKey($key) {
		if ($order_status_struct = OrderLogic::getOrderStatusByKey($key)) {
			return $order_status_struct->id;
		} else return false;
	}
	
	function getOrderStatus() {
		FrameworkManager::loadDAO('orderstatus');
		$order_status_dao = new OrderStatusDAO();
		return $order_status_dao->getOrderStatus();
	}
	
	// Order Sku
	function saveSku($order_sku_struct) {
		FrameworkManager::loadDAO('ordersku');
		$order_sku_dao = new OrderSkuDAO();
		return $order_sku_dao->save($order_sku_struct);
	}
	
	function getOrderSkusByOrderId($order_id) {
		FrameworkManager::loadDAO('ordersku');
		$order_sku_dao = new OrderSkuDAO();
		return $order_sku_dao->getOrderSkusByOrderId($order_id);
	}
	
	// Order Sku Parameter
	
	function getOrderSkuParameterById($id) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->load($id);
	}
	
	function getAllOrderSkuParameters() {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	function getOrderSkuParametersByOrderSkuId($order_sku_id) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->getOrderSkuParametersByOrderSkuId($order_sku_id);
	}
	
	function getOrderSkuParameterByOrderSkuIdAndParam($order_sku_id, $param) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->getByOrderSkuIdAndParam($order_sku_id, $param);
	}
	
	function saveOrderSkuParameter($parameter_struct) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	function deleteOrderSkuParameter($param_id) {
		FrameworkManager::loadDAO('orderskuparameter');
		$parameter_dao = new OrderSkuParameterDAO();
		return $parameter_dao->delete($param_id);
	}
	
	// Order Shipment
	
	function getOrderShipmentsByOrderId($order_id) {
		FrameworkManager::loadDAO('ordershipment');
		$order_shipment_dao = new OrderShipmentDAO();
		return $order_shipment_dao->getOrderShipmentsByOrderId($order_id);
	}
	
	function saveShipment($order_shipment_struct) {
		FrameworkManager::loadDAO('ordershipment');
		$order_shipment_dao = new OrderShipmentDAO();
		return $order_shipment_dao->save($order_shipment_struct);
	}
	
	// Order Sku Packages
	
	function getOrderSkuShipmentsByOrderShipmentId($order_shipment_id) {
		FrameworkManager::loadDAO('orderskushipment');
		$order_sku_shipment_dao = new OrderSkuShipmentDAO();
		return $order_sku_shipment_dao->getOrderSkuShipmentsByOrderShipmentId($order_shipment_id);
	}
	
	function saveSkuShipment($order_sku_shipment_struct) {
		FrameworkManager::loadDAO('orderskushipment');
		$order_sku_shipment_dao = new OrderSkuShipmentDAO();
		return $order_sku_shipment_dao->save($order_sku_shipment_struct);
	}
	
	// Order Payment
	
	function getOrderPaymentsByOrderId($order_id) {
		FrameworkManager::loadDAO('orderpayment');
		$order_payment_dao = new OrderPaymentDAO();
		return $order_payment_dao->getOrderPaymentsByOrderId($order_id);
	}
	
	function savePayment($order_payment_struct) {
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

?>