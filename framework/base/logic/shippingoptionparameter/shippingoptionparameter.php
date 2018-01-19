<?php

FrameworkManager::loadDAO('shippingoptionparameter');

class ShippingOptionParameterLogic {

	public static function getShippingOptionParameterById($id) {
		$parameter_dao = new ShippingOptionParameterDAO();
		return $parameter_dao->load($id);
	}
	
	public static function getAllShippingOptionParameters() {
		$parameter_dao = new ShippingOptionParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	public static function getShippingOptionParametersByShippingOptionId($shipping_option_id) {
		$parameter_dao = new ShippingOptionParameterDAO();
		return $parameter_dao->getShippingOptionParametersByShippingOptionId($shipping_option_id);
	}
	
	public static function save($parameter_struct) {
		$parameter_dao = new ShippingOptionParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	public static function delete($param_id) {
		$parameter_dao = new ShippingOptionParameterDAO();
		return $parameter_dao->delete($param_id);
	}
	
}
?>