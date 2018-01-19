<?php

FrameworkManager::loadDAO('customercartshipment');

class CustomerCartShipmentLogic {
	
	// Delete all CartShipments and CartAddresses associated with $customer_id
	public static function deleteAllByCustomerId($customer_id) {
		
		$shipment_dao = new CustomerCartShipmentDAO();
		$shipments = $shipment_dao->getShipmentsByCustomerId($customer_id);
		$shipment_dao->deleteAllByCustomerId($customer_id);
		
		FrameworkManager::loadDAO('cartaddress');
		$cart_address = new CartAddressDAO();
		while ($shipment = $shipments->getNext()) {
			$cart_address->deleteAllByCustomerCartShipmentId($shipment->id);
		}
		
	}
	
	public static function createSingleShipment($customer_id, $shipping_address_id, $shipping_method_id, $shopping_cart_items=array()) {
		FrameworkManager::loadDAO('cartaddress');
		FrameworkManager::loadStruct('cartaddress');
		
		$customer_cart_shipment_dao = new CustomerCartShipmentDAO();
		
		if (count($shopping_cart_items) > 0) {
			
			if ($shipment_struct = $customer_cart_shipment_dao->getShipmentByCustomerIdAndShippingAddressId($customer_id, $shipping_address_id)) {

				if ($shipment_struct->shipping_method_id != $shipping_method_id) {
					$shipment_struct->shipping_method_id = $shipping_method_id;
					if (!$shipment_struct = $customer_cart_shipment_dao->save($shipment_struct)) {
						return false;
					}
				}
				
			} else {

				FrameworkManager::loadstruct('customercartshipment');
				$shipment_struct = new CustomerCartShipmentStruct();
				$shipment_struct->customer_id = $customer_id;
				$shipment_struct->shipping_method_id = $shipping_method_id;
				$shipment_struct->shipping_address_id = $shipping_address_id;
				
				if (!$shipment_struct = $customer_cart_shipment_dao->save($shipment_struct)) return false;
			}

			$cart_address_dao = new CartAddressDAO();
			$cart_address_dao->deleteAllByCustomerCartShipmentId($shipment_struct->id);

			foreach($shopping_cart_items as $shopping_cart_item) {
				$sku_base = $shopping_cart_item->getSku();
				// No sense in adding an item to a shipment if it is not shippable (i.e. downloadable products, services, etc.)
				if ($sku_base->isShipEnabled()) {
					$cart_address_dao				= new CartAddressDAO();
					$cart_address_struct				= new CartAddressStruct();
					$cart_address_struct->cart_id			= $shopping_cart_item->getId();
					$cart_address_struct->quantity			= $shopping_cart_item->getQuantity();
					$cart_address_struct->customer_cart_shipment_id	= $shipment_struct->id;
					$cart_address_dao->save($cart_address_struct);
				}
			}
			
			return true;
		} else {
			return false;
		}
	}
	
	public static function createMockSingleShipmentFromCustomerAddress($customer_id, $customer_address, $shipping_method_id, $shopping_cart_items=array()) {

		$customer_cart_shipment_dao = new CustomerCartShipmentDAO();

		if (count($shopping_cart_items) > 0) {
			
			if ($shipment_struct = $customer_cart_shipment_dao->getShipmentByCustomerIdAndShippingAddressId($customer_id, $shipping_address_id)) {
				
				if ($shipment_struct->shipping_method_id != $shipping_method_id) {
					$shipment_struct->shipping_method_id = $shipping_method_id;
					if (!$shipment_struct = $customer_cart_shipment_dao->save($shipment_struct)) {
						return false;
					}
				}
				return true;
			} else {
				
				FrameworkManager::loadstruct('customercartshipment');
				$shipment_struct = new CustomerCartShipmentStruct();
				$shipment_struct->customer_id = $customer_id;
				$shipment_struct->shipping_method_id = $shipping_method_id;
				$shipment_struct->shipping_address_id = $shipping_address_id;
				
				if ($customer_cart_shipment_dao->save($shipment_struct)) return true;
				else return false;
			}
			
		} else {
			return false;
		}
	}
	
	public static function getShipmentsByCustomerId($customer_id) {
		$shipment_dao = new CustomerCartShipmentDAO();
		return $shipment_dao->getShipmentsByCustomerId($customer_id);
	}
	
	public static function getCartShipmentItemsByCustomerCartShipmentId($customer_cart_shipment_id) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address = new CartAddressDAO();
		return $cart_address->getCartShipmentItemsByCustomerCartShipmentId($customer_cart_shipment_id);
	}
	
	// CartAddress
	public static function getCartAddressesByCustomerCartShipmentId($customer_cart_shipment_id) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address = new CartAddressDAO();
		return $cart_address->getCartAddressesByCustomerCartShipmentId($customer_cart_shipment_id);
	}
	
	public static function getCartAddressesByCartId($cart_id) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address = new CartAddressDAO();
		return $cart_address->getCartAddressesByCartId($cart_id);
	}
	public static function saveCartAddress($cart_address_struct) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address = new CartAddressDAO();
		return $cart_address->save($cart_address_struct);
	}
	public static function deleteCartAddressByCartId($cart_id) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address = new CartAddressDAO();
		return $cart_address->deleteAddressesByCartId($cart_id);
	}
}

?>