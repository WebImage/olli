<?php

FrameworkManager::loadDAO('shippingmethodparameter');

class ShippingMethodParameterLogic {

	function getShippingMethodParameterById($id) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->load($id);
	}
	
	function getAllShippingMethodParameters() {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	function getShippingMethodParametersByShippingMethodId($shipping_method_id) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->getShippingMethodParametersByShippingMethodId($shipping_method_id);
	}
	
	function save($parameter_struct) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	function delete($param_id) {
		$parameter_dao = new ShippingMethodParameterDAO();
		return $parameter_dao->delete($param_id);
	}
}

?>