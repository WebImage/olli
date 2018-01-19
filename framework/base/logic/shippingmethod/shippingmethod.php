<?php

FrameworkManager::loadDAO('shippingmethod');

class ShippingMethodLogic {
	
	public static function getShippingMethodById($option_id) {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->load($option_id);
	}
	
	public static function getShippingMethodByName($name) {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->getShippingMethodByName($name);
	}
		
	public static function getAllShippingMethods() {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->loadAll();
	}
	
	public static function save($shipping_method_struct) {
		$shipping_method_dao = new ShippingMethodDAO();
		return $shipping_method_dao->save($shipping_method_struct);
	}

}

?>