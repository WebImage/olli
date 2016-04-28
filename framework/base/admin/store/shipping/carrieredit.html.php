<?php

FrameworkManager::loadLogic('shippingoption');
FrameworkManager::loadLogic('shippingpackage');
FrameworkManager::loadLogic('shippingoptionparameter');
FrameworkManager::loadStruct('store');

$shipping_option = Page::getStruct('shippingoption');

$is_new_carrier = true;

if (Page::isPostBack()) {
	if (empty($shipping_option->name)) 		ErrorManager::addError('Please enter a name.');
	if (empty($shipping_option->system_key))	ErrorManager::addError('Please enter a system key.');
	if (empty($shipping_option->file_key)) 		ErrorManager::addError('Please enter a file_key.');
	
	if (!empty($shipping_option->sortorder) && !is_numeric($shipping_option->sortorder)) ErrorManager::addError('Sort order must be a number.');
	if (!ErrorManager::anyDisplayErrors()) {
		$is_new_carrier = (empty($shipping_option->id)); // New record or existing
		$shipping_option = ShippingOptionLogic::save($shipping_option);
		
		if (!$is_new_carrier) {
			
			/**
			 * Assign Packages
			 */
			$packages		= Page::get('packages', array());
			$checked_packages	= Page::get('checkedpackages', array());
			
			foreach($packages as $package_id) {
				
				$package_name_field	= 'package_name_'.$package_id;
				$existing_id_field	= 'existing_id_'.$package_id;
				
				$package_checked	= in_array($package_id, $checked_packages);

				if ($package_checked) {

					$package_name = Page::get($package_name_field);

					if (empty($package_name)) {
						
						ErrorManager::addError('If a shipping package is checked, you must specify a name.');
						
					} else {
					
						$shipping_package			= new ShippingPackageStruct();
						$shipping_package->id			= Page::get($existing_id_field, null);
						$shipping_package->package_id		= $package_id;
						$shipping_package->package_name		= $package_name;
						$shipping_package->shipping_option_id	= $shipping_option->id;
						
						ShippingPackageLogic::save($shipping_package);
					}
					
				} else {
					
					$existing_id =Page::get($existing_id_field);
					if (!empty($existing_id)) {
						ShippingPackageLogic::delete($existing_id);
					}
					
				}
				
			}
			
			// Save Existing Params
			$parameters = Page::get('parameters', array());
			foreach($parameters as $parameter_id) {
				$save_param			= new ShippingOptionParameterStruct();
				$save_param->id			= $parameter_id;
				$save_param->parameter		= Page::get('parameter_name_' . $parameter_id);
				$save_param->value		= Page::get('parameter_value_' . $parameter_id);
				$save_param->shipping_option_id	= $shipping_option->id;
				ShippingOptionParameterLogic::save($save_param);
			}
			
			// Save New Param
			$new_param = Page::get('newparam');
			$new_param_value = Page::get('newparamvalue');
			
			if (!empty($new_param)) {
				$parameter_struct			= new ShippingOptionParameterStruct();
				$parameter_struct->parameter		= $new_param;
				$parameter_struct->shipping_option_id	= $shipping_option->id;
				$parameter_struct->value		= $new_param_value;
				ShippingOptionParameterLogic::save($parameter_struct);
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
			ShippingOptionParameterLogic::delete($param_id);
			break;
	}
	if ($shipping_option_id = Page::get('id')) {
		$shipping_option = ShippingOptionLogic::getShippingOptionById($shipping_option_id);
		$is_new_carrier = false;
	}
}

if (!$is_new_carrier) {

	// Packages
	$shipping_packages = ShippingPackageLogic::getAllPackagesByShippingOptionId($shipping_option->id);
	$packages = new ResultSet();
	
	while ($package = $shipping_packages->getNext()) {
		$package->checkbox_html = '';
		if (!empty($package->id)) $package->checkbox_html = ' checked="true"';
		$packages->add($package);
	}
	$dl_shipping_packages = &Page::getControlById('dl_shipping_packages');
	$dl_shipping_packages->setData($packages);
	
	// Parameters
	$option_parameters = ShippingOptionParameterLogic::getShippingOptionParametersByShippingOptionId($shipping_option->id);
	
	$dl_shipping_params = &Page::getControlById('dl_shipping_params');
	$dl_shipping_params->setData($option_parameters);
	
}

Page::setStruct('shippingoption', $shipping_option);

?>