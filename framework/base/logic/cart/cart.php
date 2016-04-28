<?php

FrameworkManager::loadDAO('cart');

class CartLogic {
	
	function save($cart_struct) {
		$cart_dao = new CartDAO();
		return $cart_dao->save($cart_struct);
	}
	
	function getCartTotalItemsByCustomerId($customer_id) {
		$cart_dao = new CartDAO();
		return $cart_dao->getCartTotalItemsByCustomerId($customer_id);
	} 
	
	function getCartTotalItemsBySessionKey($session_key) {
		$cart_dao = new CartDAO();
		return $cart_dao->getCartTotalItemsBySessionKey($session_key);
	}
	
	function getCartByCustomerId($customer_id) {
		$cart_dao = new CartDAO();
		return $cart_dao->getCartByCustomerId($customer_id);
	}
	
	function getCartBySessionKey($key) {
		$cart_dao = new CartDAO();
		return $cart_dao->getCartBySessionKey($key);
	}
	
	function getCartItemById($cart_id) {
		$cart_dao = new CartDAO();
		return $cart_dao->load($cart_id);
	}
	
	function getCartItemByCustomerIdAndSkuId($customer_id, $sku_id) {
		$cart_dao = new CartDAO();
		return $cart_dao->getCartItemByCustomerIdAndSkuId($customer_id, $sku_id);
	}
	
	function getCartItemBySessionKeyAndSkuId($session_key, $sku_id) {
		$cart_dao = new CartDAO();
		return $cart_dao->getCartItemBySessionKeyAndSkuId($session_key, $sku_id);
	}
	
	function sessionToCustomer($session_key, $customer_id) {
		$cart_dao = new CartDAO();
		return $cart_dao->sessionToCustomer($session_key, $customer_id);
	}
	
	function deleteCartItemById($cart_id) {
		$cart_dao = new CartDAO();
		return $cart_dao->delete($cart_id);
	}
	
	function deleteCartByCustomerId($customer_id) {
		$cart_dao = new CartDAO();
		
		// Get Cart Items
		$cart_items = $cart_dao->getCartByCustomerId($customer_id);
		$cart_item_ids = array();
		while ($cart_item = $cart_items->getNext()) {
			$cart_item_ids[] = $cart_item->id;
		}
		
		// Delete associated cart data
		CartLogic::deleteParametersByCartId($cart_item_ids);
		CartLogic::deleteAddressesByCartId($cart_item_ids);
		
		return $cart_dao->deleteCartByCustomerId($customer_id);
	}
	
	function deleteCartBySessionKey($session_key) {
		$cart_dao = new CartDAO();
		
		// Get Cart Items
		$cart_items = $cart_dao->getCartBySessionKey($session_key);
		$cart_item_ids = array();
		while ($cart_item = $cart_items->getNext()) {
			$cart_item_ids[] = $cart_item->id;
		}
		
		// Delete associated cart data
		CartLogic::deleteParametersByCartId($cart_item_ids);
		CartLogic::deleteAddressesByCartId($cart_item_ids);
		
		return $cart_dao->deleteCartBySessionKey($session_key);
	}
	
	// Cart Addresses
	
	function getCartAddressesByCartId($cart_id) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address_dao = new CartAddressDAO();
		return $cart_address_dao->getCartAddressesByCartId($cart_id);
	}
	
	function setCartItemAddressId($customer_id, $cart_id, $address_id, $quantity) {
		FrameworkManager::loadDAO('cartaddress');
		FrameworkManager::loadStruct('cartaddress');
		$cart_address_dao = new CartAddressDAO();
		if ($cart_address = $cart_address_dao->getCartAddressesByCartId($cart_id)) {
			if ($cart_address->getCount() > 0) { 
				while ($cart_address_struct = $cart_address->getNext()) {
					$cart_address_struct->address_id = $address_id;
					$cart_address_struct->quantity = $quantity;
					CartLogic::saveCartItemAddress($cart_address_struct);
				}
			} else {
				$cart_address_struct = new CartAddressStruct();
				$cart_address_struct->cart_id = $cart_id;
				$cart_address_struct->customer_address_id = $address_id;
				$cart_address_struct->quantity = $quantity;
				return CartLogic::saveCartItemAddress($cart_address_struct);
			}
			return true;
		}
		return false;
	}
	
	function saveCartItemAddress($cart_address_struct) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address_dao = new CartAddressDAO();
		$cart_address_dao->save($cart_address_struct);
	}
	
	function deleteAddressesByCartId($cart_id) {
		FrameworkManager::loadDAO('cartaddress');
		$cart_address_dao = new CartAddressDAO();
		$cart_address_dao->deleteAddressesByCartId($cart_id);
	}
	
	// Cart Parameters
	
	function getCartParameterById($id) {
		FrameworkManager::loadDAO('cartparameter');
		$parameter_dao = new CartParameterDAO();
		return $parameter_dao->load($id);
	}
	
	function getAllCartParameters() {
		FrameworkManager::loadDAO('cartparameter');
		$parameter_dao = new CartParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	function getCartParametersByCartId($cart_id) {
		FrameworkManager::loadDAO('cartparameter');
		$parameter_dao = new CartParameterDAO();
		return $parameter_dao->getCartParametersByCartId($cart_id);
	}
	
	function getCartParameterByCartIdAndParam($cart_id, $param) {
		FrameworkManager::loadDAO('cartparameter');
		$parameter_dao = new CartParameterDAO();
		return $parameter_dao->getByCartIdAndParam($cart_id, $param);
	}

	function saveParameter($parameter_struct) {
		FrameworkManager::loadDAO('cartparameter');
		$parameter_dao = new CartParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	function setOrCreateCartParameterByCartIdAndParam($cart_item_id, $param, $value) {
		$cart_item_param = CartLogic::getCartParameterByCartIdAndParam($cart_item_id, $param);
		if (empty($cart_item_param)) {
			$cart_item_param		= new CartParameterStruct();
			$cart_item_param->cart_id	= $cart_item_id;
			$cart_item_param->parameter	= $param;
		}
		$cart_item_param->value = $value;
		return CartLogic::saveParameter($cart_item_param);
	}
	
	function deleteParameter($param_id) {
		FrameworkManager::loadDAO('cartparameter');
		$parameter_dao = new CartParameterDAO();
		return $parameter_dao->delete($param_id);
	}
	
	function deleteParametersByCartId($cart_id) {
		FrameworkManager::loadDAO('cartparameter');
		$parameter_dao = new CartParameterDAO();
		return $parameter_dao->deleteParametersByCartId($cart_id);
	}
}

?>