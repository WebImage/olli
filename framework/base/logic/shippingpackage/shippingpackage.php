<?php

FrameworkManager::loadDAO('shippingpackage');

class ShippingPackageLogic {
	
	public static function getShippingPackageById($id) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->load($id);
	}
	
	public static function getAllShippingPackages() {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->loadAll();
	}
	
	public static function save($shipping_package_struct) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->save($shipping_package_struct);
	}
	
	public static function getAllPackagesByShippingOptionId($shipping_option_id) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->getAllPackagesByShippingOptionId($shipping_option_id);
	}
	
	public static function delete($shipping_package_id) {
		$shipping_package_dao = new ShippingPackageDAO();
		return $shipping_package_dao->delete($shipping_package_id);
	}
}

?>