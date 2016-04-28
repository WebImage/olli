<?php

FrameworkManager::loadDAO('shippingpackage');

class ShippingPackageLogic {
	
	function getShippingPackageById($id) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->load($id);
	}
	
	function getAllShippingPackages() {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->loadAll();
	}
	
	function save($shipping_package_struct) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->save($shipping_package_struct);
	}
	
	function getAllPackagesByShippingOptionId($shipping_option_id) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->getAllPackagesByShippingOptionId($shipping_option_id);
	}
	
	function delete($shipping_package_id) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->delete($shipping_package_id);
	}
}

?>