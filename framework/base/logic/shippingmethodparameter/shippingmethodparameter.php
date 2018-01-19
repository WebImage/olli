<?php

FrameworkManager::loadDAO('shippingmethodparameter');

class ShippingMethodParameterLogic {

	public static function getShippingMethodParameterById($id) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->load($id);
	}
	
	public static function getAllShippingMethodParameters() {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	public static function getShippingMethodParametersByShippingMethodId($shipping_method_id) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->getShippingMethodParametersByShippingMethodId($shipping_method_id);
	}
	
	public static function save($parameter_struct) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	public static function delete($param_id) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->delete($param_id);
	}
}

?>