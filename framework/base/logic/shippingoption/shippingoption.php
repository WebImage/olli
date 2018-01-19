<?php

FrameworkManager::loadDAO('shippingoption');

class ShippingOptionLogic {
	
	public static function getShippingOptionById($option_id) {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->load($option_id);
	}
	
	public static function getShippingOptions() {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->getShippingOptions();
	}
	
	public static function getAllShippingOptions() {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->loadAll();
	}
	
	public static function save($shipping_option_struct) {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->save($shipping_option_struct);
	}
	
	public static function getShippingOptionsByPackageIds($ids_array) {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->getShippingOptionsByPackageIds($ids_array);
	}

}

?>