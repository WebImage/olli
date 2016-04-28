<?php

FrameworkManager::loadDAO('shippingoption');

class ShippingOptionLogic {
	
	function getShippingOptionById($option_id) {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->load($option_id);
	}
	
	function getShippingOptions() {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->getShippingOptions();
	}
	
	function getAllShippingOptions() {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->loadAll();
	}
	
	function save($shipping_option_struct) {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->save($shipping_option_struct);
	}
	
	function getShippingOptionsByPackageIds($ids_array) {
		$shipping_option_dao = new ShippingOptionDAO();
		return $shipping_option_dao->getShippingOptionsByPackageIds($ids_array);
	}

}

?>