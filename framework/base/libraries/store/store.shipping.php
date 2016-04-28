<?php

// Shipping Structure
class IShipmentDelivery {
	var $_methodName; // String
	var $_serviceSpeed; // String
}

class ShipmentDelivery extends IShipmentDelivery { // using extend since we can't use implements
	var $_methodName;
	var $_serviceSpeed;
	function ShipmentDelivery($method_name, $service_speed=null) {
		$this->setMethodName($method_name);
		if (!is_null($service_speed)) $this->setServiceSpeed($service_speed);
	}
	function getMethodName() { return $this->_methodName; }
	function getServiceSpeed() { return $this->_serviceSpeed; }
	
	function setMethodName($method_name) { $this->_methodName = $method_name; }
	function setServiceSpeed($service_speed) { $this->_serviceSpeed = $service_speed; }
	
}

class IShipmentPackageItem {
	var $chargeItems; // IChargeItem
	var $isFree; // bool
	var $quantity; 
	var $sku; // Sku
}

class ShipmentPackageItem extends IShipmentPackageItem {
	public function getQuantity() { return $this->quantity; }
	public function getSku() { return $this->sku; }
}

class IShipment {
	var $deliveryMethod; // IShipmentDelivery 
	var $destinationAddress; // CustomerAddressStruct
	var $items = array(); // IShipment
	var $totalPrice; // Decimal
}

class Shipment extends IShipment {// using extend since we can't use implements
	public function getDestinationAddress() { return $this->destinationAddress; }
	public function getItems() { return $this->items; }
}

class IShippingGateway {
	function getRates($shipping_method_id, $package, &$message) {} //ShippingPackageOption[] GetRates(int shippingMethodId, IShipment shipment, ref string message);
}

// Start ShippingPackageOption
class ShippingMethodIdentifier extends IShipmentDelivery {// using extend since we can't use implements
	var $_methodName;
	var $_serviceSpeed;
	function ShippingMethodIdentifier($method_name, $service_speed=null) {
		$this->_methodName = $method_name;
		$this->_serviceSpeed = $service_speed;
	}
	
	// Get Methods
	function getMethodName() { return $this->_methodName; }
	function getServiceSpeed() { return $this->_serviceSpeed; }
	
	// Set Methods
	function setMethodName($method_name) { $this->_methodName = $method_name; }
	function setServiceSpeed($service_speed) { $this->_serviceSpeed = $service_speed; }
}


class ShippingPackageOption {
	var $_id; // ShippingMethodIdentifier
	//var $_currencyCode; // String
	var $_price; // Decimal
	var $_name; // String
	function ShippingPackageOption($shipping_method_identifier, $name, $price) { //, $currency_code=null) {
		$this->_id		= $shipping_method_identifier;
		$this->_name		= $name;
		$this->_price		= $price;
		// $this->_currencyCode	= $currency_code;
	}
	function getId() { return $this->_id; }
	function getPrice() { return $this->_price; }
	function getName() { return $this->_name; }
	// function getCurrencyCode() { return $this->_currencyCode; }
}
// End ShippingPackageoption

class ShippingOption {
	var $_id;
	var $_name;
	var $_price;
	
	function ShippingOption($shipping_method_name, $friendly_name, $price) {
		$this->_id	= $shipping_method_name;
		$this->_name	= $friendly_name;
		$this->_price	= $price;
	}
	function getId() { return $this->_id; }
	function getPrice() { return $this->_price; }
	function getName() { return $this->_name; }
}

class ShippingManager {

	function calculateShippingPrice($delivery_method, $package, &$price) {

		FrameworkManager::loadLogic('shippingmethod');
		
		if ($method = ShippingMethodLogic::getShippingMethodByName($delivery_method->getMethodName())) {

			Frameworkmanager::loadLogic('shippingoption');
			$shipping_option = ShippingOptionLogic::getShippingOptionById($method->shipping_option_id);

			// Initialize values
			$class_key	= $shipping_option->system_key;
			$file_key	= $shipping_option->file_key;
			$file_path	= '~/libraries/providers/shipping/' . $file_key . '/' . $file_key . '_gateway.php';
			
			$price		= 0;
			$message	= '';
			$class_name	= $class_key . 'Gateway';
			$class_file	= $file_path;

			if (is_null($class_name) || empty($class_name)) {
				return false;
			}
			
			if ($class_file_path = PathManager::translate($class_file)) {
				include_once($class_file_path);

				$method_id = $method->id;
				$shipping_options = ShippingManager::_getShippingRates($method_id, $package, $class_name, $message);

				if (!empty($message)) {
					return false;
				} else {
					while ($option = $shipping_options->getNext()) {
						$price = $option->getPrice();
						return true;
					}
				}
			}
		}

		return false;
	}
	
	function _getShippingRates($shipping_method_id, $package, $shipping_class, &$message) {
		$gateway = new $shipping_class;
		return $gateway->getRates($shipping_method_id, $package, $message);
	}
	
	function getShippingOptions($shipment_package) {
		$package_ids = array();
		foreach ($shipment_package->items as $package_item) {

			$sku = $package_item->sku;
			$package_id = $sku->getPackageId();
			if (!in_array($package_id, $package_ids)) {
				array_push($package_ids, $package_id);
			}
		}

		// Get available shipping options based on included packages
		FrameworkManager::loadLogic('shippingoption');
		$available_options = ShippingOptionLogic::getShippingOptionsByPackageIds($package_ids);

		return $available_options;
	}
}

?>