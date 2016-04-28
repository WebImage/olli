<?php

FrameworkManager::loadStruct('store');
FrameworkManager::loadLogic('shippingmethodparameter');

/*
	var $base_price;
	var $deleted;
	var $friendly_name;
	var $id;
	var $name;
	var $shipping_option_id;
*/

FrameworkManager::loadLogic('shippingmethod');

$shipping_method = Page::getStruct('shippingmethod');

$is_new_method = true;

if (Page::isPostBack()) {
	if (empty($shipping_method->name)) 			ErrorManager::addError('Please enter a name.');
	if (empty($shipping_method->friendly_name))		ErrorManager::addError('Please enter a friendly name.');
	if (strlen($shipping_method->base_price) == 0) 		ErrorManager::addError('Please enter a base price.');
	if (empty($shipping_method->shipping_option_id)) 	ErrorManager::addError('Select a shipping option.');

	if (!ErrorManager::anyDisplayErrors()) {
		ShippingMethodLogic::save($shipping_method);
		$is_new_method = false;
		
		if (!$is_new_method) {

			// Save Existing Params
			$parameters = Page::get('parameters', array());
			foreach($parameters as $parameter_id) {
				$save_param			= new ShippingMethodParameterStruct();
				$save_param->id			= $parameter_id;
				$save_param->parameter		= Page::get('parameter_name_' . $parameter_id);
				$save_param->value		= Page::get('parameter_value_' . $parameter_id);
				$save_param->shipping_method_id	= $shipping_method->id;
				ShippingMethodParameterLogic::save($save_param);
			}
			
			// Save New Param
			$new_param = Page::get('newparam');
			$new_param_value = Page::get('newparamvalue');
			
			if (!empty($new_param)) {
				$parameter_struct			= new ShippingMethodParameterStruct();
				$parameter_struct->parameter		= $new_param;
				$parameter_struct->shipping_method_id	= $shipping_method->id;
				$parameter_struct->value		= $new_param_value;
				ShippingMethodParameterLogic::save($parameter_struct);
			}
		}
		
		if (!ErrorManager::anyDisplayErrors()) {
			NotificationManager::addMessage('Shipping option saved.');
		}

	}
} else {
	$action = Page::get('action');
	switch ($action) {
		case 'deleteparam':
			$param_id = Page::get('paramid');
			ShippingMethodParameterLogic::delete($param_id);
			break;
	}
	
	if ($shipping_method_id = Page::get('id')) {
		$shipping_method = ShippingMethodLogic::getShippingMethodById($shipping_method_id);
		$is_new_method = false;
	}
}

$shipping_method->base_price = number_format($shipping_method->base_price, 2); // Make sure 2 decimal points are included.

if (!$is_new_method) {

	// Parameters
	$option_parameters = ShippingMethodParameterLogic::getShippingMethodParametersByShippingMethodId($shipping_method->id);
	
	$dl_method_params = &Page::getControlById('dl_method_params');
	$dl_method_params->setData($option_parameters);
	
}

Page::setStruct('shippingmethod', $shipping_method);

?>