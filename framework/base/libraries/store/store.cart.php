<?php

/**
 * CHANGES
 * 06/21/2009	(Robert Jones) Modified ShoppingCart::addCartItemByStruct() to use ShoppingCartItemFactory::createShoppingCartItemFromCartStruct($cart_struct) instead of calling new ShoppingCartItem() class directly
 * 07/16/2009	(Robert Jones) Added support for membership_id so that ShoppingCart doesn't necessarily have to be applied to the currently logged in user as it was previously
 * 08/01/2009	(Robert Jones) Modified CartShipmentFacilitator for the purpose of adding the shipments that apply to an item to the cart_items.  
 */
class ShoppingCart {
	var $_cartItems = array();
	var $_count;
	var $_membershipId;
	/**
	 * Removed because they are calculated/retrieved via getDiscount() & getDiscounts();
	 * var $_discount;
	 * var $_discounts;
	 */
	var $_sub_total;
	
	function ShoppingCart() {}
	
	function addCartItem($shopping_cart_item) {
		$shopping_cart_item->setShoppingCart($this);
		$this->_cartItems[] = $shopping_cart_item;
	}
	
	function addCartItemByStruct($cart_item_struct, $parameters=array()) { // $parameters = array of CartParameterStruct
		//$shopping_cart_item = new ShoppingCartItem($cart_item_struct);
		$shopping_cart_item = ShoppingCartItemFactory::createShoppingCartItemFromCartStruct($cart_item_struct);

		foreach($parameters as $param) {
			$shopping_cart_item->addParameter($param);
		}
		/*
		foreach($shipments as $address) {
			$shopping_cart_item->addAddress($address);
		}
		*/
		$this->addCartItem($shopping_cart_item);
		
	}
	
	function &getCartItems() { // MemberSkuShoppingCartItem
		return $this->_cartItems;
	}
	
	function getSubTotal() {
		$sub_total = 0;
		foreach ($this->getCartItems() as $item2) {
			$sub_total += $item2->getTotalPrice();
		}
		return $sub_total;
	}
	
	/*
	function getTax() {
		$tax = 0;
		foreach ($this->getCartItems() as $item2) {
			$tax += $item2->getTax();
		}
		return $tax;
	}
	*/
	#function getShippingCost() { return 0; }
			
	/*
	function getTotalPrice() {
		return ($this->getSubTotal() + $this->getTax() + $this->getShippingCost() - $this->getDiscount());
	}
	*/
	
	function getDiscount() {
		$quantity = 0;
		$customer_items = $this->getCartItems();//GetCustomerItems();
		if (count($customer_items) == 0) {
			return 0;
		}

		foreach($customer_items as $item2) {
			$quantity += $item2->getQuantity();
		}
		return DiscountManager::getOrderDiscount($quantity, $this->getSubTotal(), true);
	}

	function getDiscounts() {
		return DiscountManager::getOrderDiscounts(true);
	}
	
	function getMembershipId() {
		if (empty($this->_membershipId)) return false;
		else return $this->_membershipId;
	}
	function setMembershipId($membership_id) { $this->_membershipId = $membership_id; }
	
}

class ShoppingCartItemFactory {
	function createShoppingCartItemFromCartStruct($cart_struct) {

		FrameworkManager::loadLogic('discount');
		FrameworkManager::loadLogic('product');
		
		#$sku = new Sku( ProductLogic::getSkuById($cart_struct->sku_id) );
		$sku_base = ProductLogic::getSkuBaseById($cart_struct->sku_id);

		$file_key = strtolower($sku_base->getMetaClassName());
		
		// Check if overriding class exists, otherwise use the default ShoppingCartItem class.  The overriding class must 
		$item_created = false;
		
		if ($meta_class_path = PathManager::translate('~/libraries/metaclasses/shoppingcartitem_' . $file_key . '.php')) {
			include_once($meta_class_path);
			$shopping_cart_item_class = $sku_base->getMetaClassName() . 'ShoppingCartItem';
			if (class_exists($shopping_cart_item_class)) {
				$shopping_cart_item = new $shopping_cart_item_class();
				if (is_a($shopping_cart_item, 'ShoppingCartItem')) {
					$item_created = true;
				}
			}
		}
		
		
		if (!$item_created) $shopping_cart_item = new ShoppingCartItem();
				
		$shopping_cart_item->setQuantity($cart_struct->quantity);
		$shopping_cart_item->setId($cart_struct->id);
		
		/**
		 * Get sku information for cart item
		 */
		
		$shopping_cart_item->setSku($sku_base);
		
		/**
		 * Get product information for cart item (based on sku info)
		 */
		$product = ProductLogic::getProductById($sku_base->getProductId());
		$shopping_cart_item->setProduct( new Product($product) );

		return $shopping_cart_item;
	}
}
class ShoppingCartItem {
	/**
	 * Removed because they are calculated/retrieved via getDiscount() & getDiscounts();
	 * var $_discount;
	 * var $_discounts;
	 */
	var $_id; // cart_id
	var $_sku; // Sku
	var $_product; // ProductStruct
	var $_shoppingCart; // Reference to parent shopping cart object
	var $_shipments = array(); // Used during checkout to hold shipments for this particular item
	var $_quantity;
	var $_errors = array(); // Keep track of any errors that might occur
	
	var $_parameters = array();
	/*var $_addresses = array();*/
	
	/*
	function ShoppingCartItem($cart_struct) {
		FrameworkManager::loadLogic('discount');
		$this->setQuantity($cart_struct->quantity);
		FrameworkManager::loadLogic('product');
		$sku = ProductLogic::getSkuById($cart_struct->sku_id);
		$product = ProductLogic::getProductById($sku->product_id);
		$this->setId($cart_struct->id);
		$this->setSku( new Sku($sku) );
		$this->setProduct( new Product($product) );
	}*/
	function canChangeQuantity() { return true; }
	function canDelete() { return true; }
	
	function getId() { return $this->_id; }
	function getDisplayName() {
		$product = $this->getProduct();
		$name = '';
		if (is_object($product)) {
			$name .= $product->getName();
			
			$sku = $this->getSku();
			if (is_object($product)) {
				$name .= ' - ' . $sku->getName();
			}
		}
		return $name;
	}

    /**
     * @return ShoppingCart
     */
	function getShoppingCart() { // Gets reference to parent shopping cart object
		return $this->_shoppingCart;
	}
		
	function getTotalPrice() {
		$total_price = ($this->getUnitPrice() * $this->getQuantity()) - $this->getDiscount();
		if ($total_price < 0) $total_price = 0; // Prevent items from returning negative numbers;
		return $total_price;
	}
	
	function getUnitPrice() {
		/* Removed, because we should store the original price, not the average discount price return ($this->getTotalPrice() / $this->getQuantity()); */
		$sku = $this->getSku();
		return $sku->getPrice();
	}
	
	function getAverageDiscountedUnitPrice() {
		return ($this->getTotalPrice() / $this->getQuantity());
	}
	
	function getQuantity() { return $this->_quantity; }
	function getSku() { return $this->_sku; }
	function getProduct() { return $this->_product; }
	
	function setShoppingCart(&$shopping_cart) {
		$this->_shoppingCart = $shopping_cart;
	}
	
	/**
	 * @return float
	 */
	function getDiscount() {
		$shopping_cart = $this->getShoppingCart();
		$items = $shopping_cart->getCartItems();
		return DiscountManager::getDiscount($items, $this);
	}
	/**
	 * @return array Array of discounts
	 */
	function getDiscounts() {
		$shopping_cart = $this->getShoppingCart();
		$items = $shopping_cart->getCartItems();
		return DiscountManager::getDiscounts($items, $this);
	}
	/*
	function getTax() {
		FrameworkManager::loadLogic('tax');
		$sku = $this->getSku();
		$tax_percentage = TaxLogic::getTaxPercentageByCategoryIdAndRegionParams($sku->getTaxCategoryId(), 233, 5);
		$tax_value = round( ($this->getQuantity() * $this->getTotalPrice() * $tax_percentage / 100), 2);
		return $tax_value;
	}
	*/
	
	function setId($id) { $this->_id = $id; }
	function setQuantity($quantity) { $this->_quantity = $quantity; }
	function setSku($sku) { $this->_sku = $sku; }
	function setProduct($product) { $this->_product = $product; }
		
	/*
	function getFinalPrice() {
		return ($this->getTotalPrice() + $this->getTax());
	}*/
	
	function addParameter($parameter_struct) {
		array_push($this->_parameters, $parameter_struct);
	}
	
	/*
	function addAddress($shipping_cart_item_address) {
		array_push($this->_addresses, $shipping_cart_item_address);
	}
	
	function resetAddresses() { $this->_addresses = array(); }
	*/
	function getParameters() {
		return $this->_parameters;
	}
	
	/*
	function getAddresses() { 
		return $this->_addresses;
	}
	*/
	function anyErrors() {
	}
	function onPreAddToCart() { return true; } // Occurs just prior to an item actually being added to the user's cart to determine whether this action is allowed
	function onPreCheckout() { return true; } // Occurs just prior to checkout to ensure that this item is still valid in the shopping cart
	
}

class _CartShipment {
	var $_address;
	var $_packages = array();
	function _CartShipment($cart_address_struct) {
		$this->_address = $cart_address_struct;
	}
	function addPackage($sku, $quantity, $cart_item_index) {
		array_push($this->_packages, new _CartPackage($sku, $quantity, $cart_item_index));
	}
	function getPackages() {
		return $this->_packages;
	}
	
	function getAddress() { return $this->_address; }
	
	function getTotalWeight() {
		$packages = $this->getPackages();
		$weight = 0;
		foreach($packages as $package) {
			$weight += $package->getWeight();
		}
		return $weight;
	}
}
class _CartPackage {
	var $_cartItemIndex;
	var $_sku; // Sku Object
	var $_quantity;
	function _CartPackage($sku, $quantity, $cart_item_index) {
		$this->_cartItemIndex = $cart_item_index;
		$this->_sku = $sku;
		$this->_quantity = $quantity;
	}
	
	function getCartItemIndex() { return $this->_cartItemIndex; }
	function getSku() { return $this->_sku; }
	function getQuantity() { return $this->_quantity; }
	function getPackage() {
		$sku = $this->getSku();
		return $sku->getPackage();
	}
	
	function getWeight() {
		$sku = $this->getSku();
		return ($sku->getWeight() * $this->getQuantity());
	}
}
class _CartShipmentWrapper { // Wrapper for CustomerCartShipmentStruct to store _CartItemAddressWrapper
	var $_customerCartShipmentStruct;
	var $_cartItemAddresses = array();
	
	function _CartShipmentWrapper($customer_cart_shipment_struct) {
		$this->setCustomerCartShipmentStruct($customer_cart_shipment_struct);
	}
	function setCustomerCartShipmentStruct($customer_cart_shipment_struct) {
		$this->_customerCartShipmentStruct = $customer_cart_shipment_struct;
	}
	
	function addCartItemAddress($cart_item_address_wrapper) {
		array_push($this->_cartItemAddresses, $cart_item_address_wrapper);
	}
	
	function getCustomerCartShipmentStruct() { return $this->_customerCartShipmentStruct; }
	function getCartItemAddresses() { return $this->_cartItemAddresses; }
	
	function getShipment() {
		$shipment = new Shipment();
		
		FrameworkManager::loadStruct('store');
		
		$customer_cart_shipment_struct			= $this->getCustomerCartShipmentStruct();
		
		$shipment_delivery = new ShipmentDelivery($customer_cart_shipment_struct->shipping_method_name);
		
		$customer_address				= new CustomerAddressStruct();
		$customer_address->address1			= $customer_cart_shipment_struct->shipment_address1;
		$customer_address->address2			= $customer_cart_shipment_struct->shipment_address2;
		$customer_address->city				= $customer_cart_shipment_struct->shipment_city;
		$customer_address->company			= $customer_cart_shipment_struct->shipment_company;
		$customer_address->country_id			= $customer_cart_shipment_struct->shipment_country_id;
		$customer_address->customer_id			= $customer_cart_shipment_struct->shipment_customer_id;
		$customer_address->fax				= $customer_cart_shipment_struct->shipment_fax;
		$customer_address->name				= $customer_cart_shipment_struct->shipment_name;
		$customer_address->phone1			= $customer_cart_shipment_struct->shipment_phone1;
		$customer_address->state_province_id		= $customer_cart_shipment_struct->shipment_state_province_id;
		$customer_address->zip				= $customer_cart_shipment_struct->shipment_zip;
			
		$customer_address->country_iso_code_2		= $customer_cart_shipment_struct->shipment_country_iso_code_2;
		$customer_address->country_iso_code_3		= $customer_cart_shipment_struct->shipment_country_iso_code_3;
		$customer_address->country_name			= $customer_cart_shipment_struct->shipment_country_name;
		$customer_address->state_province_name		= $customer_cart_shipment_struct->shipment_state_province_name;
		$customer_address->state_province_abbrev	= $customer_cart_shipment_struct->shipment_state_province_abbrev;

		$shipment->destinationAddress			= $customer_address;
		$shipment->deliveryMethod			= $shipment_delivery;
		
		$cart_item_addresses				= $this->getCartItemAddresses();

		foreach($cart_item_addresses as $cart_item_address) {
			$shipment->items = array_merge($shipment->items, $cart_item_address->getPackages());
		}
		
		return $shipment;
	}
	
	function getShippingCost() {
		$package_shipment = $this->getShipment();
		$total_shipping_price = 0;
		if (ShippingManager::calculateShippingPrice($package_shipment->deliveryMethod, $package_shipment, $total_shipping_price)) {
			return $total_shipping_price;
		}
		return false;
		
	}
	
}
class _CartItemAddressWrapper { // Wrapper for CartAddressStruct to store additional info
	var $_cartAddressStruct;
	var $_cartItemIndex;
	var $_sku;
	
	function _CartItemAddressWrapper($cart_address_struct, $sku, $cart_item_index=null) {
		$this->setCartItemIndex($cart_item_index);
		$this->setCartAddressStruct($cart_address_struct);
		$this->setSku($sku);
	}
	
	// Getters
	function getCartItemIndex() { return $this->_cartItemIndex; }
	function getCartAddressStruct() { return $this->_cartAddressStruct; }
	function getSku() { return $this->_sku; }
	
	function getPackages() {
		$sku			= $this->getSku();
		$cart_address_struct	= $this->getCartAddressStruct();

		$skus_per_package	= $sku->getPackageQty();
		$quantity_to_ship	= $cart_address_struct->quantity;
		
		$packages_to_create	= ceil($quantity_to_ship / $skus_per_package);
		$qty_in_package		= $skus_per_package;
		
		$packages		= array();
		
		while ($packages_to_create > 0) {
			if ($qty_in_package > $packages_to_create) $qty_in_package = $packages_to_create;
			$packages_to_create -= $qty_in_package;

			$shipment_package_item			= new ShipmentPackageItem();
			$shipment_package_item->quantity	= $qty_in_package;
			$shipment_package_item->sku		= $sku;
			array_push($packages, $shipment_package_item);
		}

		return $packages;
	}
	
	// Setters
	function setCartItemIndex($index) { $this->_cartItemIndex = $index; }
	function setCartAddressStruct($cart_address_struct) { $this->_cartAddressStruct = $cart_address_struct; }
	function setSku($sku) { $this->_sku = $sku; }
	
}
class CartShipmentFacilitator {
	var $_customerId;
	var $_cart;
	var $_cartItems = array();
	
	var $_cartShipments = array(); // Array of CustomerCartShipmentStruct
	
	/*
	var $_customerAddressIds = array(); // Keep track of shipment addresses
	
	var $_validAddresses = true;
	*/
	
	var $_isInitialized = false;
	
	function CartShipmentFacilitator($customer_id, $cart) {
		$this->setCustomerId($customer_id);
		$this->setCart($cart);
		$this->setCartItems($cart->getCartItems());
	}
	
	function getCustomerId() { return $this->_customerId; }
	function getCartItems() { 
		$this->_initialize();
		return $this->_cartItems;
	}
	
	function setCart($cart) { $this->_cart = $cart; }
	function setCustomerId($customer_id) { $this->_customerId = $customer_id; }
	function setCartItems($cart_items=array()) { $this->_cartItems = $cart_items; }
	
	function getCartShipments() {
		$this->_initialize();
		return $this->_cartShipments;
	}
	
	function _getCartIndex($cart_id) {
		$cart_items = $this->getCartItems();
		for ($ci=0; $ci < count($cart_items); $ci++) {
			if ($cart_items[$ci]->getId() == $cart_id) {
				return $ci;
			}
		}
		return false;
	}
	
	function isShippingRequired() {
		$cart_items = $this->getCartItems();
		// Iterate through cart items to check if shipping is required
		foreach($cart_items as $cart_item) {
			$sku = $cart_item->getSku();
			$ship_enabled = $sku->getShipEnabled();
			
			// Return true on first instance found
			if ($ship_enabled == 1) return true;
		}
		return false;
	}
	
	function setGlobalAddress($customer_address_struct) {
		FrameworkManager::loadLogic('package');
		
		if (empty($customer_address_struct->country_id) || empty($customer_address_struct->state_province_id)) return false;
		
		// Load Logic
		FrameworkManager::loadLogic('country');
		FrameworkManager::loadLogic('stateprovince');
		
		// Load Structs
		FrameworkManager::loadStruct('customercartshipment');
		FrameworkManager::loadStruct('cartaddress');
		
		// Get Additional Location (Country, State) Info
		$country	= CountryLogic::getCountryById($customer_address_struct->country_id);
		$state		= StateProvinceLogic::getStateProvinceById($customer_address_struct->state_province_id);
		
		// Convert customer_address to CustomerCartShipmentStruct
		$cart_shipment = new CustomerCartShipmentStruct();
		
		$cart_shipment->customer_id			= $customer_address_struct->customer_id;
		$cart_shipment->shipment_address1		= $customer_address_struct->address1;
		$cart_shipment->shipment_address2		= $customer_address_struct->address2;
		$cart_shipment->shipment_city			= $customer_address_struct->city;
		$cart_shipment->shipment_company		= $customer_address_struct->company;
		$cart_shipment->shipment_country_id		= $customer_address_struct->country_id;
		$cart_shipment->shipment_fax			= $customer_address_struct->fax;
		$cart_shipment->shipment_name			= $customer_address_struct->name;
		$cart_shipment->shipment_phone1			= $customer_address_struct->phone1;
		$cart_shipment->shipment_state_province_id	= $customer_address_struct->state_province_id;
		$cart_shipment->shipment_zip			= $customer_address_struct->zip;
		$cart_shipment->shipment_country_iso_code_2	= $country->iso_code_2;
		$cart_shipment->shipment_country_iso_code_3	= $country->iso_code_3;
		$cart_shipment->shipment_country_name		= $country->name;
		$cart_shipment->shipment_state_province_abbrev	= $state->abbrev;
		$cart_shipment->shipment_state_province_name	= $state->name;
		$cart_shipment->shipment_customer_id		= $customer_address_struct->customer_id;
		
		$shipment = new _CartShipmentWrapper($cart_shipment);
		
		$cart_items = $this->getCartItems();
		
		$this->_cartShipments = array();

		for($ci=0; $ci < count($cart_items); $ci++) {
			$sku = $cart_items[$ci]->getSku();
			
			if ($sku->isShipEnabled()) {
				$cart_address_struct = new CartAddressStruct();
				$cart_address_struct->cart_id = $cart_items[$ci]->getId();
				$cart_address_struct->quantity = $cart_items[$ci]->getQuantity();
				$cart_item_address = new _CartItemAddressWrapper($cart_address_struct, $cart_items[$ci]->getSku(), $ci);
				
				$shipment->addCartItemAddress($cart_item_address);
			}
		}
		
		array_push($this->_cartShipments, $shipment);
		
		$this->_isInitialized = true; // Prevent _initialize() from running
	}
	
	function _initialize() {
		if (!$this->_isInitialized) {
			$this->_isInitialized = true;
			FrameworkManager::loadLogic('customercartshipment');
			
			$customer_cart_shipments = CustomerCartShipmentLogic::getShipmentsByCustomerId($this->getCustomerId());
			
			if (!$this->_isShippingRequired() && $customer_cart_shipments->getCount() > 0) { // This shouldn't happen, but if it does, remove entries for customer cart shipments
				CustomerCartShipmentLogic::deleteAllByCustomerId($this->getCustomerId());
				return 0;
			} 

			$cart_items = $this->getCartItems();

			while ($cart_shipment = $customer_cart_shipments->getNext()) {

				$shipment = new _CartShipmentWrapper($cart_shipment);

				// Add Shipment Items
				$cart_shipment_items = CustomerCartShipmentLogic::getCartAddressesByCustomerCartShipmentId($cart_shipment->id);
				while ($cart_address_struct = $cart_shipment_items->getNext()) {

					$cart_index = $this->_getCartIndex($cart_address_struct->cart_id);
										
					$cart_item_sku = $cart_items[$cart_index]->getSku();
					
					if ($cart_item_sku->isShipEnabled()) {
					
						$cart_item_address = new _CartItemAddressWrapper($cart_address_struct, $cart_items[$cart_index]->getSku(), $cart_index);
						
#						if (!isset($cart_items[$cart_index]->_shipments)) $cart_items[$cart_index]->_shipments = array();
						
						$this_cart_shipment = new stdClass();
						$this_cart_shipment->shipment = $shipment->getCustomerCartShipmentStruct();
						$this_cart_shipment->address = $cart_address_struct;
						
						array_push($cart_items[$cart_index]->_shipments, $this_cart_shipment);

						$shipment->addCartItemAddress($cart_item_address);
					}
				}
				
				// Add Shipment
				array_push($this->_cartShipments, $shipment);
			}
			
			$this->setCartItems($cart_items);

		}
	}
	
	function _getNumCartShippableItems() { 
		$num_shippable = 0;
		$cart_items = $this->getCartItems();
		foreach($cart_items as $cart_item) {
			$sku = $cart_item->getSku();
			if ($sku->isShipEnabled()) $num_shippable ++;
		}

		return $num_shippable;
	}

	function getPackageShipments() {
		$this->_initialize();
		
		$cart_shipments = $this->getCartShipments();

		$shipments = array();
		foreach($cart_shipments as $cart_shipment) {
			$shipment = $cart_shipment->getShipment();
			array_push($shipments, $shipment);
		}

		return $shipments;
	}
	
	function getPackageIds() {
		// Don't think this is needed here: $this->_initialize();
		
		$package_ids = array();
		$package_shipments = $this->getPackageShipments();
		
		foreach($package_shipments as $package_shipment) {
			foreach($package_shipment->items as $item) {
				$sku = $item->sku;
				$package = $sku->getPackage();
				if (!in_array($package->id, $package_ids)) array_push($package_ids, $package->id);
			}
		}
		return $package_ids;
	}
	
	function _isShippingRequired() {
		$package_ids = $this->getPackageIds();
		if ( (count($package_ids) == 0)  && ($this->_getNumCartShippableItems() == 0) ) return false;
		return true;
	}
	
	function getShippingOptions() {
		$this->_initialize();
		
		$return_options = new Collection();
		$package_shipments = $this->getPackageShipments();
		$package_ids = $this->getPackageIds();

		if ($this->_isShippingRequired()) {
			FrameworkManager::loadLogic('shippingoption');
			
			if ($available_options = ShippingOptionLogic::getShippingOptionsByPackageIds($this->getPackageIds())) {

				$total_price = 0;
		
				while ($shipping_option_shipping_method_struct = $available_options->getNext()) {
					
					$shipping_method_price = 0;
					$include_method = true;

					foreach($package_shipments as $package_shipment) {
						$price = 0;
						
						$shipment_delivery = new ShipmentDelivery($shipping_option_shipping_method_struct->shipping_method_name);
						
						if (ShippingManager::calculateShippingPrice($shipment_delivery, $package_shipment, $price)) {
							$shipping_method_price += $price;
						} else {
							$include_method = false;
						}
					}
					
					if ($include_method) {
						$option			= new stdClass();
						$option->name		= $shipping_option_shipping_method_struct->shipping_method_name;
						$option->friendly_name	= $shipping_option_shipping_method_struct->friendly_name . ' - $' . number_format($shipping_method_price,2);
						$option->price		= $shipping_method_price;

						$return_options->add($option);
					}
		
				}
				
			}
			
			/*
			if ($return_options->getCount() == 0) {
				$option	= new stdClass();
				$option->name	= '';
				$option->friendly_name = '-- Not Available --';
				$option->price = '';
				$return_options->add($option);
			}*/
		} else {
			/**
			 * Prevent scenario where the number of packages is zero, but the number of shippable cart items is greater than zero.
			 * This happens, for example, when an address has not been specified, therefore cart_shipments have not been setup.
			 */
			if ($this->_getNumCartShippableItems() > 0) {
				// Do Nothing
			} else { // No physical shipments
				$option = new stdClass();
				$option->name = '0';
				$option->friendly_name = '-- Shipping Not Required --';
				$option->price = '';
				$return_options->add($option);
			}
		}
	
	
		return $return_options;
	}
	
	function getShippingOptionsData() {
		return $this->getShippingOptions();
	}
	
	/*
	function getShippingCost() {
		if ($this->_isShippingRequired()) {
			$package_shipments = $this->getPackageShipments();
			
			$total_shipping_price = 0;
			foreach($package_shipments as $package_shipment) {
				$price = 0;
				if (ShippingManager::calculateShippingPrice($package_shipment->deliveryMethod, $package_shipment, $price)) {
					$total_shipping_price += $price;
				} else {
					$include_method = false;
				}
			}
			return $total_shipping_price;
		} else return 0;
	}
	*/
}
?>