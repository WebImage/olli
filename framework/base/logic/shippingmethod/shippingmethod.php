<?php

FrameworkManager::loadDAO('shippingmethod');

class ShippingMethodLogic {
	
	function getShippingMethodById($option_id) {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->load($option_id);
	}
	
	function getShippingMethodByName($name) {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->getShippingMethodByName($name);
	}
		
	function getAllShippingMethods() {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->loadAll();
	}
	
	function save($shipping_method_struct) {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->save($shipping_method_struct);
	}

}

?>