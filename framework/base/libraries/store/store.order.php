<?php

// Required constants
define('ORDER_PAYMENT_STATUS_CANCELLED', 	'c');
define('ORDER_PAYMENT_STATUS_UNPROCESSED', 	'u');
define('ORDER_PAYMENT_STATUS_PENDING', 		'n');
define('ORDER_PAYMENT_STATUS_PAID', 		'p');

define('TAX_LEVEL_GRANULARITY_GLOBAL',	1); // Global
define('TAX_LEVEL_GRANULARITY_COUNTRY',	2); // Country
define('TAX_LEVEL_GRANULARITY_STATE',	3); // State
define('TAX_LEVEL_GRANULARITY_CITY',	4); // City/Zip - Not yet implemented

// Load Logic
FrameworkManager::loadLogic('tax'); // Needed for OrderHelper
FrameworkManager::loadLogic('customercartpayment'); // Needed for OrderHelper

// Load Data Structures
FrameworkManager::loadStruct('store'); // Needed for Order & OrderHelper

class _OrderShipment {
	var $_orderShipmentStruct;
	function __construct($order_shipment_struct) {
		$this->_orderShipmentStruct = $order_shipment_struct;
	}
}

class _OrderSkuShipment {
	var $_orderSkuShipmentStruct;
	function __construct($order_sku_shipment_struct) {
		$this->_orderSkuShipmentStruct = $order_sku_shipment_struct;
	}
}

class Order {
	var $_orderStruct;
	var $_orderItems = array();
	var $_orderShipments = array();
	var $_orderPayments = array();
	var $_orderDiscounts = array();
	var $_errors = array();
	
	function __construct($order_struct=null) {
		if (is_null($order_struct)) {
			$order_struct = new OrderStruct();
		}
		$this->setOrderStruct($order_struct);
	}
	
	function addShipment($order_shipment_struct, $order_shipment_packages) {
		$order_shipment = array(
			'order_shipment_struct' => $order_shipment_struct,
			'order_shipment_packages' => $order_shipment_packages
			);
		array_push($this->_orderShipments, $order_shipment);
	}
	
	/**
	 * @param OrderSkuStruct $order_item_struct
	 */
	function addOrderItem($order_item_struct, $parameters=array(), $discounts=array()) {
		// Set number value columns to zero if they are not set
		foreach(array('price', 'total_price') as $var) {
			if (!is_numeric($order_item_struct->$var)) $order_item_struct->$var = 0;
		}

		$order_item = array(
			'order_item_struct'	=> $order_item_struct,
			'parameters'		=> $parameters,
			'discounts'		=> $discounts
			);
		array_push($this->_orderItems, $order_item);
	}
	
	function addOrderDiscount($order_discount_struct) {
		array_push($this->_orderDiscounts, $order_discount_struct);
	}
	
	function addPayment($payment) {
		array_push($this->_orderPayments, $payment);
	}
	
	function anyErrors() { return (count($this->_errors) > 0); }
	
	function getErrors() { return $this->_errors; }
	function getShipments() { return $this->_orderShipments; }
	function getPayments() { return $this->_orderPayments; }
	function getOrderDiscounts() { return $this->_orderDiscounts; }

	function getOrderItems() {
		return $this->_orderItems;
	}

	function getAffiliateId() { return $this->_orderStruct->affiliate_id; }
	function getAffiliatePercent() { return $this->_orderStruct->affiliate_percent; }
	
	function getCompleted() { return $this->_orderStruct->completed; }
	function getCreated() { return $this->_orderStruct->created; }
	function getCustomerDiscount() { return $this->_orderStruct->customer_discount; }
	function getCustomerId() { return $this->_orderStruct->customer_id; }
	function getEmail() { return $this->_orderStruct->email; }
	function getId() { return $this->_orderStruct->id; }
	
	function getOrderStatusId() { return $this->_orderStruct->order_status_id; }
	
	function getShippingCost() { return $this->_orderStruct->shipping_cost; }
	
	function getTax() { return $this->_orderStruct->tax; }
	function getTotal() { return $this->_orderStruct->total; }
	
	function getOrderStruct() { return $this->_orderStruct; }
	
	/**
	 * Safe to remove?
	function getOrderStructWithEncryption() {
		FrameworkManager::loadLogic('encryption');
		
		$order_struct = $this->getOrderStruct();
		
		if (!empty($order_struct->bank_account_number))	$order_struct->bank_account_number	= EncryptionLogic::encrypt($order_struct->bank_account_number);
		if (!empty($order_struct->bank_routing_number))	$order_struct->bank_routing_number	= EncryptionLogic::encrypt($order_struct->bank_account_number);
		if (!empty($order_struct->credit_card_number))	$order_struct->credit_card_number	= EncryptionLogic::encrypt($order_struct->bank_account_number);
		if (!empty($order_struct->license_number))	$order_struct->license_number	 	= EncryptionLogic::encrypt($order_struct->bank_account_number);
		
		return $order_struct;
	}
	*/
	function addError($error_message) { array_push($this->_errors, $error_message); }
	function setAffiliateId($affiliate_id) { $this->_orderStruct->affiliate_id = $affiliate_id; }
	function setAffiliatePercent($affiliate_percent) { $this->_orderStruct->affiliate_percent = $affiliate_percent; }
	function setCompleted($completed) { $this->_orderStruct->completed = $completed; }
	
	function setCreated($created) { $this->_orderStruct->created = $created; }
	
	function setCustomerDiscount($customer_discount) { $this->_orderStruct->customer_discount = $customer_discount; }
	function setCustomerId($customer_id) { $this->_orderStruct->customer_id = $customer_id; }
	function setEmail($email) { $this->_orderStruct->email = $email; }
	function setId($id) { $this->_orderStruct->id = $id; }
	
	function setOrderStruct($order_struct) { $this->_orderStruct = $order_struct; }
	/**
	 * Set order item array
	 * @access private
	 */
	function _setOrderItems($order_items=array()) { $this->_orderItems = $order_items; }
	/**
	 * Set shipments array
	 * @access private
	 */
	function _setShipments($order_shipments) { $this->_orderShipments = $order_shipments; }
	/**
	 * Set payments array
	 * @access private
	*/
	function _setPayments($order_payments) { $this->_orderPayments = $order_payments; }
	
	function setOrderStatusId($order_status_id) { $this->_orderStruct->order_status_id = $order_status_id; }
	
	function setShippingCost($shipping_cost) { $this->_orderStruct->shipping_cost = $shipping_cost; }
	
	function setTax($tax) { $this->_orderStruct->tax = $tax; }
	function setTotal($total) { $this->_orderStruct->total = $total; }
		
	function onComplete() { return true; }
	
	function processPayments() {
		$payments = $this->getPayments();
		$success = true;
		foreach($payments as $payment) {
			$payment_option = PaymentManager::getPaymentOptionByPaymentOptionId($payment->payment_option_id);
			$payment_option->setOrder($this);
			$payment_option->setPayment( CustomerPaymentMethodLogic::unlockPaymentStruct($payment) );
			
			if (!$payment_option->charge()) $success = false;
			
			// Check for errors
			if ($payment_option->anyErrors()) {
				$success = false;
				// Retrieve errors
				$payment_option_errors = $payment_option->getErrors();
				// Merge payment_option errors into this objects error stack
				foreach($payment_option_errors as $payment_option_error) {
					$this->addError($payment_option_error);
				}
			}
		}
		return $success;
	}
	
	/**
	 * Finalize order
	 */
	function complete() {
		FrameworkManager::loadLogic('order');
		
		/**
		 * Save Order Core
		 */
		// Get Order Structure
		$order_struct = $this->getOrderStruct();

		// Update the order 
		if (empty($order_struct->order_status_id)) {
			$new_status = OrderLogic::getOrderStatusByKey('new');
			$order_struct->order_status_id = $new_status->id;
			$this->setOrderStruct($order_struct); // Update object's order struct
		}
		
		
		
		if ($order_struct = OrderLogic::save($order_struct)) {
			$this->setOrderStruct($order_struct); // Update object's order struct
			
			/**
			 * Save Order Items
			 */
			$order_items = $this->getOrderItems();
			
			for ($i=0; $i < count($order_items); $i++) {
				//$order_sku_struct) {
				$order_items[$i]['order_item_struct']->order_id = $order_struct->id;
				// Save Order Item
				$order_sku = OrderLogic::saveSku($order_items[$i]['order_item_struct']);

				// Save Order Sku Parameters
				for ($pi=0; $pi < count($order_items[$i]['parameters']); $pi++) {
					$order_items[$i]['parameters'][$pi]->order_sku_id = $order_sku->id;
					OrderLogic::saveOrderSkuParameter($order_items[$i]['parameters'][$pi]);
				}
				
				// Need code for processing sku discounts here:
				
			}
			// Reset order items to saved values
			$this->_setOrderItems($order_items);
			
			/**
			 * Save Order Shipments
			 */
			$shipments = $this->getShipments();
			for ($i=0; $i < count($shipments); $i++) {
				$shipments[$i]['order_shipment_struct']->order_id = $order_struct->id;
				/**
				 * Not implemented, should set shipment status:
				 * $shipments[$i]['order_shipment_struct']->shipment_status_id = null;
				 */
				// Save
				if ($shipments[$i]['order_shipment_struct'] = OrderLogic::saveShipment($shipments[$i]['order_shipment_struct'])) {
					// Save Order Shipment Package to OrderShipment
					for ($spi = 0; $spi < count($shipments[$i]['order_shipment_packages']); $spi++) {
						$order_item_index = $shipments[$i]['order_shipment_packages'][$spi]['order_item_index'];
						if (isset($order_items[$order_item_index])) { // This should never be false, but that is exactly why we have to test for it
							$shipments[$i]['order_shipment_packages'][$spi]['order_sku_shipment']->order_shipment_id = $shipments[$i]['order_shipment_struct']->id;
							$shipments[$i]['order_shipment_packages'][$spi]['order_sku_shipment']->order_sku_id = $order_items[$order_item_index]['order_item_struct']->id; //$shipments[$i]['order_shipment_struct']->;
							if (!$shipments[$i]['order_shipment_packages'][$spi]['order_sku_shipment'] = OrderLogic::saveSkuShipment($shipments[$i]['order_shipment_packages'][$spi]['order_sku_shipment'])) {
								// FrameworkManager::log(LOG_LEVEL_CRITICAL, 'order_sku_package');
							}
						} else {
							// FrameworkManager::log(LOG_LEVEL_CRITICAL, 'order_sku_shipment');
						}
					}
				} else {
					// FrameworkManager::log(LOG_LEVEL_CRITICAL, 'order_shipment_struct');
				}
				
			}
			$this->_setShipments($shipments);
			/**
			 * Save Order Payments
			 */
			$payments = $this->getPayments();
			for ($i=0; $i < count($payments); $i++) {
				#$authorization_code
				$payments[$i]->order_id = $order_struct->id;
				$payments[$i] = OrderLogic::savePayment($payments[$i]);
			}
			$this->_setPayments($payments);
			
			// Save Order Discounts
		}
		$this->onStatusChange();
		return true;
	}
	
	function getExtendedOrderSkus() {
		$extended_order_skus = array();
		$order_items = $this->getOrderItems();
		foreach($order_items as $order_item) {
			$order_sku = OrderSkuFactory::createOrderSku($this, $order_item);
			array_push($extended_order_skus, $order_sku);
		}
		return $extended_order_skus;
	}
	
	function changeStatus($order_status_key) {
		FrameworkManager::loadLogic('order');
		$status = OrderLogic::getOrderStatusByKey($order_status_key);
		
		$order_struct = $this->getOrderStruct();
		$order_struct->order_status_id = $status->id;
		OrderLogic::save($order_struct);
		$this->setOrderStruct($order_struct); // Update object's order struct
		$this->onStatusChange();
	}
	
	function onStatusChange() {
		$extended_order_skus = $this->getExtendedOrderSkus();
		foreach($extended_order_skus as $order_item) {
			$order_item->onOrderStatusChange();
		}
	}
}
class OrderSku {
	private $_order;
	private $_orderSkuStruct;
	private $_parameters = array();
	private $_discounts = array();
	
	function getOrder() { return $this->_order; }

	/**
	 * @return OrderSkuStruct
	 */
	function getOrderSkuStruct() { return $this->_orderSkuStruct; }
	function getParameters() { return $this->_parameters; }
	/**
	 * Retrieves an order sku parameter.  
	 * These parameters are created from cart parameters that are set when an item is originally added to the user's cart.  This parameters allow cart items to be customized.  For example, a person's name could be added to a cart item to customize the cart item.
	 * This method assumes that only one parameter will match the name specified.  If multiple instances are needed, a new function will need to be added to accommodate this.
	 * @access public
	 * @param string $name The name of the parameters, i.e. persons_name
	 * @return string|false Returns the value of the specified parameter, or false if it does not exist
	 */
	function getParam($name) {
		$name = strtolower($name);
		
		$parameters = $this->getParameters();
		foreach($parameters as $parameter) {
			if ($parameter->parameter == $name) {
				return $parameter->value;
			}
		}
		return false;
	}
	function getDiscounts() { return $this->_discounts; }
	function setOrder($order) {
		$this->_order = $order;
	}
	function setOrderSkuStruct($order_sku_struct) {
		$this->_orderSkuStruct = $order_sku_struct;
	}
	function setParameters($parameters_array) {
		$this->_parameters = $parameters_array;
	}
	function setDiscounts($discount_array) {
		$this->_discounts = $discount_array;
	}
	function onOrderStatusChange() { return true; }
	
	/**
	 * @return string Special text instructions that can be displayed in an order email, or on the order details page (not yet implemented)
	 */
	function getUserInstructions() { return ''; }
	/**
	 * @return string Text shipping instructions for shipping department only (not yet implemented)
	 */
	function getShippingInstructions() { return ''; } 
}

class OrderSkuFactory {
    public static function createOrderSku($order, $order_item) {
		FrameworkManager::loadLogic('product');

		$sku_base = ProductLogic::getSkuBaseById($order_item['order_item_struct']->sku_id);

		$meta_class = $sku_base->getMetaClassName();
		$file_key = strtolower($meta_class);

		$order_sku_created = false;

		if ($meta_class_path = PathManager::translate('~/libraries/metaclasses/ordersku_' . $file_key . '.php')) {
			include_once($meta_class_path);
			$class_name = $meta_class . 'OrderSku';

			if (class_exists($class_name)) {
				$order_sku = new $class_name();
				if (is_a($order_sku, 'OrderSku')) { // $order_sku class should extend OrderSku
					$order_sku_created = true;
				}
			}
		}
		
		if (!$order_sku_created) $order_sku = new OrderSku();
		$order_sku->setOrder($order);
		$order_sku->setOrderSkuStruct($order_item['order_item_struct']);
		$order_sku->setParameters($order_item['parameters']);
		$order_sku->setDiscounts($order_item['discounts']);
		return $order_sku;
	}
}

class OrderHelper {

	public static function getFromCart(&$message, $skip_payment_check=false) {

		FrameworkManager::loadStruct('store');

		$customer = Membership::getProvider();
		$user = Membership::getUser();

		if ($user = $customer->getUser()) {
			$cart = $customer->getCart();
		} else {
			$message = 'You must be logged in to create an order.';
			return false;
		}
		
		$order_struct = new OrderStruct();
		#$order_struct->total				= $cart->getTotalPrice();
		$order_struct->customer_id			= $user->getId();
		$order_struct->email				= $user->getEmail();
		
		#$order_struct->tax				= $cart->getTax();

		$order = new Order($order_struct);

		$shipping_facilitator = new CartShipmentFacilitator($user->getId(), $cart);
		$cart_items = $shipping_facilitator->getCartItems();
		$shipments = $shipping_facilitator->getCartShipments();

		// Add cart items to order
		$order_total = 0;
		/** @var CourseSkuShoppingCartItem $cart_item */
		foreach($cart_items as $cart_item) {
			/** @var Product $product */
			$product = $cart_item->getProduct();
			/** @var SkuBase $sku */
			$sku = $cart_item->getSku();

			$order_sku = new OrderSkuStruct();

			$order_sku->price		    = $cart_item->getUnitPrice(); //$sku->getPrice();
			$order_sku->quantity		= $cart_item->getQuantity();
			$order_sku->shipped	    	= 0;
			$order_sku->sku_id		    = $sku->getId();
			$order_sku->product_code    = $product->getCode();
			$order_sku->product_name    = $product->getName();
			$order_sku->sku_code        = $sku->getCode();
			$order_sku->sku_name        = $sku->getName();

			$parameters			= array();
			$discounts			= array();
			
			// Get cart parameters ready for conversion to order_skus parameters
			foreach($cart_item->getParameters() as $parameter) {
				$param = new OrderSkuParameterStruct();
				$param->parameter	= $parameter->parameter;
				$param->value		= $parameter->value;
				array_push($parameters, $param);
			}
			
			$cart_item_discounts = $cart_item->getDiscounts();
			
			$order_sku_discount = 0;
			while ($discount = $cart_item_discounts->getNext()) {
				$discount_amount	= $discount->getDiscountAmount($order_sku->price * $order_sku->quantity);
				$order_sku_discount += $discount_amount;
				
				$discount_history_struct		= new DiscountHistoryStruct();
				$discount_history_struct->amount	= $discount_amount;
				$discount_history_struct->customer_id	= $user->getId();
				$discount_history_struct->discount_id	= $discount->getId();
				
			}
			
			$order_sku->discount		= $order_sku_discount;
			$order_sku->total_price		= ($order_sku->price * $order_sku->quantity) - $order_sku->discount;
			
			$order_total 			+= $order_sku->total_price;
			
			$order->addOrderItem($order_sku, $parameters, $discounts);

		}

		// Add shipments to order
		$order_shipping_cost = 0;
		foreach($shipments as $shipment) {
			#$shipment_tax = 0;
			
			// Address
			$shipment_address = $shipment->getCustomerCartShipmentStruct();
			
			$shipping_cost = $shipment->getShippingCost();
						
			// Shipment
			$order_shipment				= new OrderShipmentStruct();
			$order_shipment->customer_address_id	= $shipment_address->shipping_address_id;
			$order_shipment->shipping_cost		= $shipping_cost;
			$order_shipment->shipping_method_id	= $shipment_address->shipping_method_id;
			
			#$order_shipment->shipping_method_friendly_name	= $shipment_address->shipping_method_friendly_name;
			$order_shipment->customer_address_address1		= $shipment_address->shipment_address1;
			$order_shipment->customer_address_address2		= $shipment_address->shipment_address2;
			$order_shipment->customer_address_city			= $shipment_address->shipment_city;
			$order_shipment->customer_address_company		= $shipment_address->shipment_company;
			$order_shipment->customer_address_country_id		= $shipment_address->shipment_country_id;
			$order_shipment->customer_address_customer_id		= $shipment_address->customer_id;
			$order_shipment->customer_address_fax			= $shipment_address->shipment_fax;
			$order_shipment->customer_address_name			= $shipment_address->shipment_name;
			$order_shipment->customer_address_phone1		= $shipment_address->shipment_phone1;
			$order_shipment->customer_address_state_province_id	= $shipment_address->shipment_state_province_id;
			$order_shipment->customer_address_zip			= $shipment_address->shipment_zip;
			$order_shipment->state_province_name			= $shipment_address->shipment_state_province_name;
			$order_shipment->state_province_abbrev			= $shipment_address->shipment_state_province_abbrev;
			$order_shipment->country_name				= $shipment_address->shipment_country_name;
			$order_shipment->country_iso_code_2			= $shipment_address->shipment_country_iso_code_2;
			$order_shipment->country_iso_code_3			= $shipment_address->shipment_country_iso_code_3;

			$order_shipping_cost			+= $shipping_cost;

		/*
			order_id
			shipping_cost
			shipping_method_id
		*/	
			$packages = $shipment->getCartItemAddresses();
			
			$order_shipment_packages = array();

			foreach($packages as $package) {
			
				$cart_address_struct		= $package->getCartAddressStruct();
				
				$order_sku_shipment		= new OrderSkuShipmentStruct();
				$order_sku_shipment->quantity	= $cart_address_struct->quantity;
				
				$order_shipment_packages[] = array(
					'order_sku_shipment'	=> $order_sku_shipment,
					'order_item_index'	=> $package->getCartItemIndex()
				);
				
				/**
				 * Get the sku for this packaged item
				 */
				$sku = $package->getSku();

				/**
				 * Get the tax percentage based on sku tax category and location (country/state)
				 */
				#$tax_percentage = TaxLogic::getTaxPercentageByCategoryIdAndRegionParams($sku->getTaxCategoryId(), $shipment_address->shipment_country_id, $shipment_address->shipment_state_province_id);

				/**
				 * Retrieve the cart item to calculated the total item price.
				 */
				$cart_item = $cart_items[$package->getCartItemIndex()];
				
				/*
				 * Get cart item unit cost (which includes applied discounts)
				 */
				$cart_item_price = $cart_item->getAverageDiscountedUnitPrice();
				
				/**
				 * Tax calculation:
				 * Calculation is based on the discounted unit price x the total quantity going to this shipment address
				 */

				#$tax_value = round( ($cart_address_struct->quantity * $cart_item_price * $tax_percentage / 100), 2);

				#$shipment_tax += $tax_value;

			}
			#$order_shipment->tax = $shipment_tax;
			#$order_tax += $shipment_tax;

			$order->addShipment($order_shipment, $order_shipment_packages);
			
		}

		/**
		 * Track total payments
		 */
		$payment_total = 0;
		
		if ($payments = CustomerCartPaymentLogic::getUnusedCartPaymentsByCustomerId($user->getId())) {
			
			while ($payment = $payments->getNext()) {
				$payment_total += (float)$payment->charge;

				// Translate customer cart payment struct to order payment struct
				$order_payment = new PaymentStruct();
				$order_payment->charge				= $payment->charge;
				$order_payment->created				= $payment->created;
				$order_payment->created_by			= $payment->created_by;
				$order_payment->updated				= $payment->updated;
				$order_payment->updated_by			= $payment->updated_by;
				$order_payment->bank_account_name		= $payment->bank_account_name;
				$order_payment->bank_account_number		= $payment->bank_account_number;
				$order_payment->bank_account_type		= $payment->bank_account_type;
				$order_payment->bank_name			= $payment->bank_name;
				$order_payment->bank_routing_number		= $payment->bank_routing_number;
				$order_payment->billing_address_id		= $payment->billing_address_id;
				$order_payment->check_number			= $payment->check_number;
				$order_payment->credit_card_csc			= $payment->credit_card_csc;
				$order_payment->credit_card_expiration		= $payment->credit_card_expiration;
				$order_payment->credit_card_name		= $payment->credit_card_name;
				$order_payment->credit_card_number		= $payment->credit_card_number;
				$order_payment->credit_card_type		= $payment->credit_card_type;
				$order_payment->customer_cart_payment_id	= $payment->id;
				$order_payment->customer_discount		= $payment->customer_discount;
				$order_payment->customer_id			= $payment->customer_id;
				$order_payment->customer_payment_method_id	= $payment->customer_payment_method_id;
				$order_payment->id				= $payment->order_payment_id;
				$order_payment->license_number			= $payment->license_number;
				$order_payment->license_state			= $payment->license_state;
				$order_payment->license_dob			= $payment->license_dob;
				$order_payment->payment_option_id		= $payment->payment_option_id;
				$order_payment->billing_address1		= $payment->billing_address1;
				$order_payment->billing_address2		= $payment->billing_address2;
				$order_payment->billing_city			= $payment->billing_city;
				$order_payment->billing_company			= $payment->billing_company;
				$order_payment->billing_country_id		= $payment->billing_country_id;
				$order_payment->billing_fax			= $payment->billing_fax;
				$order_payment->billing_phone1			= $payment->billing_phone1;
				$order_payment->billing_state_province_id	= $payment->billing_state_province_id;
				$order_payment->billing_zip			= $payment->billing_zip;
				$order_payment->billing_name			= $payment->billing_name;
				$order_payment->billing_country_iso_code_2	= $payment->billing_country_iso_code_2;
				$order_payment->billing_country_iso_code_3	= $payment->billing_country_iso_code_3;
				$order_payment->billing_country_name		= $payment->billing_country_name;
				$order_payment->billing_state_abbrev		= $payment->billing_state_abbrev;
				$order_payment->billing_state_name		= $payment->billing_state_name;

				$order->addPayment($order_payment);
			}
			
			// Round the float/double values to a reasonable decimal place to account for the problem with comparing FLOATS in PHP (OS problem?)
			#$cart_total = round($cart->getTotalPrice(),3);
			$payment_total = round($payment_total,3);

			/*
			if (!$skip_payment_check && $payment_total != $cart_total) {
				$message = 'There was a problem with your payment information.  Please return to the billing page and re-enter you information.  If the problem persists, please contact support. (E-01)';
				return false;
			}
			*/
		} else {
			$message = 'There was a problem retrieving your payment information.  Please return to the billing information and re-enter your information.  If the problem persists, please contact support. (E-02)';
			return false;
		}
		
		/**
		 * Set tax for order
		 */
		
		$order_tax = 0;
		// Calculate tax
		for ($cart_index = 0; $cart_index < count($cart_items); $cart_index++) {
			$cart_item = $cart_items[$cart_index];
			
			$sku = $cart_items[$cart_index]->getSku();
			$tax_category_id = $sku->getTaxCategoryId();
			$tax_values = TaxLogic::getValuesByCategoryId($tax_category_id);

			$tax_addresses = array();
			
			while ($tax_value = $tax_values->getNext()) {

				if ($tax_value->percentage > 0) {

					switch ($tax_value->basis) {
					
						case TAX_BASIS_SHIPPING:
							if ($sku->isShipEnabled()) {
								$total_quantity = 0; // Initial total_quantity so that we can verify the shipment quantities with the cart quantities
								// Each item in different shipment - since we may need to check multiple addresses
								foreach($cart_items[$cart_index]->_shipments as $shipment) {
									$is_tax_potentially_applicable = false;
									
									$address = new stdClass();
									$address->country_id		= $shipment->shipment->shipment_country_id;
									$address->state_province_id	= $shipment->shipment->shipment_state_province_id;
									$address->zip			= $shipment->shipment->shipment_zip;
									$address->quantity		= $shipment->address->quantity;
									$address->tax_percentage	= $tax_value->percentage;
									$address->tax_id		= $tax_value->tax_id;
									$address->tax_name		= $tax_value->tax_name;
									$address->tax_country_id 	= $tax_value->country_id;
									$address->tax_state_province_id	= $tax_value->state_province_id;
									$address->tax_zip		= $tax_value->zip;
									$address->tax_granularity	= null;
									
									$total_quantity += $address->quantity;

									if ( empty($address->tax_country_id) && empty($address->tax_state_province_id) && empty($address->tax_zip) ) {
										$is_tax_potentially_applicable = true;
										$address->tax_granularity = TAX_LEVEL_GRANULARITY_GLOBAL;
									} else if ($address->tax_country_id == $address->country_id && empty($address->tax_state_province_id) && empty($address->tax_zip) ) {
										$is_tax_potentially_applicable = true;
										$address->tax_granularity = TAX_LEVEL_GRANULARITY_COUNTRY;
									} else if ($address->tax_country_id == $address->country_id && $address->tax_state_province_id == $address->state_province_id && empty($address->tax_zip)) {
										$is_tax_potentially_applicable = true;
										$address->tax_granularity = TAX_LEVEL_GRANULARITY_STATE;
									/**
									 * Zip code not impelemnted for now
									} else if (!empty($address->tax_zip)) {
										$address->tax_granularity = TAX_LEVEL_GRANULARITY_CITY;
									*/
									}
									
									if ($is_tax_potentially_applicable) {
										$key = 'tax_id_' . $address->tax_id;
										if (!isset($tax_addresses[$key])) $tax_addresses[$key] = array();
										array_push($tax_addresses[$key], $address);
									}

								}
								if ($total_quantity != $cart_item->getQuantity()) {
									$message = 'There is a problem with one of the items in your cart.  The specified shipped quantity does not match the cart item quantity.';
									return false;
								}
							} else {
								$address = new stdClass();
								$address->country_id = '';
								$address->state_province_id = '';
								$address->zip = '';
								$address->quantity = $cart_item->getQuantity();
								$address->tax_percentage = $tax_value->percentage;
								$address->tax_id = $tax_value->tax_id;
								$address->tax_name = $tax_value->tax_name;
								$address->tax_country_id  = $tax_value->country_id;
								$address->tax_state_province_id = $tax_value->state_province_id;
								$address->tax_granularity = TAX_LEVEL_GRANULARITY_GLOBAL;
								
								// Since this item does not have a shipment address, only taxes that apply globally will be applied to this item
								if ( empty($address->tax_country_id) && empty($address->tax_state_province_id) && empty($address->tax_zip) ) {
									$key = 'tax_id_' . $address->tax_id;
									if (!isset($tax_addresses[$key])) $tax_addresses[$key] = array();
									array_push($tax_addresses[$key], $address);
								}
							}

							break;
						case TAX_BASIS_BILLING:
							/**
							 * Still need to implement this... probably use order_payment->billing_country_id, etc.
							 */
							break;
						case TAX_BASIS_STORE:
							/**
							 * Still need to implement this... probably use the warehouse that this product will be shipped from
							 */
							break;
					}
				}
			}
			
			/**
			 * Now that the possible taxes have been added for this item, we need to check which ones ACTUALLY apply based on the most specific possible tax.  
			 * For example, if the same tax has a country version and state value, the state value will apply since it is more specific.
			 */
			 
			#$total_tax_percentage = 0;
			$total_item_tax = 0;
			foreach($tax_addresses as $tax_type_key=>$possible_taxes) {
				
				/**
				 * Only one possible value for each tax can be applied.  The most specific location in relation to the selected address is chosen
				 */
				$applied_tax = null;

				foreach($possible_taxes as $possible_tax) {
					if (is_null($applied_tax)) $applied_tax = $possible_tax;
					else {
						// Check if the possible_tax is more region specific than the currently selected applied_tax
						if ($possible_tax->tax_granularity > $applied_tax->tax_granularity) {
							$applied_tax = $possible_tax;
						}
					}
				}
				if (!is_null($applied_tax)) { // Shouldn't be null, but you never know
					/**
					 * Calculate tax value by applying the calculated tax percentage times 
					 * the quantity in this address set by the average discounted unit price
					 *
					 * Rounding is performed only once the entire order tax has been calculated 
					 * so that we do not inadvertantly cheat the government out of any
					 * extra pennies - which, as it turns our, also might be illegal in most 
					 * (if not all) tax jurisdictions.
					 */
					$tax_value = ( ($applied_tax->tax_percentage / 100) * ($applied_tax->quantity * $cart_item->getAverageDiscountedUnitPrice()) );

					$total_item_tax += $tax_value;
				}
			}

			$order_tax += $total_item_tax;

		}
		
		$order_tax = round($order_tax, 2);
		$order->setTax( $order_tax ); // Total tax, rounded to two decimal places
		$order->setShippingCost($order_shipping_cost);
		$order->setTotal($order_total + $order_tax + $order_shipping_cost);

		return $order;
	}

	/**
	 * @param $order_id
	 * @return bool|Order
	 */
    public static function getFromOrderId($order_id) {
		FrameworkManager::loadLogic('order');
		
		if (!$order_struct = OrderLogic::getOrderById($order_id)) return false;
		
		$order = new Order($order_struct);

		$order_skus = OrderLogic::getOrderSkusByOrderId($order_id);
		
		while ($order_sku = $order_skus->getNext()) {

			$parameters			= array();
			$discounts			= array();
			
			// Get cart parameters ready for conversion to order_skus parameters
			$order_sku_parameters = OrderLogic::getOrderSkuParametersByOrderSkuId($order_sku->id);
			while ($param = $order_sku_parameters->getNext()) {
				array_push($parameters, $param);
			}
			
			$order->addOrderItem($order_sku, $parameters, $discounts);

		}
		
		/**
		 * Shipments
		 */
		$order_shipments = OrderLogic::getOrderShipmentsByOrderId($order_id);
		$order_tax = 0;
		$order_shipping_cost = 0;
		while($order_shipment = $order_shipments->getNext()) {
		
			$order_shipment_packages = array();

			$order_sku_shipments = OrderLogic::getOrderSkuShipmentsByOrderShipmentId($order_shipment->id);

			while ($order_sku_shipment = $order_sku_shipments->getNext()) {
			
				$order_shipment_packages[] = array(
					'order_sku_shipment'	=> $order_sku_shipment,
					'order_item_index'	=> 0 /*$package->getCartItemIndex()*/
				);
				
			}
			$order->addShipment($order_shipment, $order_shipment_packages);
			
		}
		
		/**
		 * Payments
		 */
		$payments = OrderLogic::getOrderPaymentsByOrderId($order_id);

		while ($payment = $payments->getNext()) {
			$order->addPayment($payment);
		}

		return $order;
	}

    public static function getFormattedIdFromStruct($order_struct) {
		$order_id = '';
		if (is_object($order_struct)) {
			if (isset($order_struct->id)) {
				$order_id = $order_struct->id;
				if (strlen($order_id) < 3) $order_id = sprintf('%03d', $order_id);
				
				if (!empty($order_struct->created)) {
					$order_id = database_format_date('Ymd', $order_struct->created) . '-' . $order_id;
				}
			}
			
		}
		return $order_id;

	}

	public static function getConfirmationHtmlEmail(Order $order) {
			$html = '';
			$html .= '<html><body bgcolor="#e1e1e1" style="background-color:#e1e1e1;font-family: sans-serif; font-size: 12pt;">';
			$html .= '<div style="width:600px;padding:20px;background-color:#fff;margin: 0 auto;">';
			$html .= '<p><a href="http://olli.csumb.edu/"><img src="http://olli.csumb.edu/assets/olli/img/store/emailheaderlogo.jpg" width="600" height="136" border="0" /></a></p>';
			$html .= '<h1 style="font-family: sans-serif; font-size:14pt;">Purchase Confirmation</h1>';
			$html .= '<p>Thank you for your order</p>';
			$html .= '<table cellpadding="2" cellspacing="0" border="0" width="560" bgcolor="#ffffff">';
			$html .= '<tr>';
			$html .= '<th>Item</th>';
			$html .= '<th>Unit Price</th>';
			$html .= '<th>Quantity</th>';
			$html .= '<th>Total</th>';
			$html .= '</tr>';
			/** @var OrderSkuStruct $item */
			foreach($order->getOrderItems() as $item) {
				$html .= '<tr>';
				$html .= '<td>' . htmlentities($item['order_item_struct']->product_name) . ' - ' . htmlentities($item['order_item_struct']->sku_name) . '</td>';
				$html .= '<td align="right">$' . number_format($item['order_item_struct']->price, 2) . '</td>';
				$html .= '<td align="center">' . $item['order_item_struct']->quantity . '</td>';
				$html .= '<td align="right">$' . number_format($item['order_item_struct']->total_price, 2) . '</td>';
				$html .= '</tr>';
			}
			$html .= '<tr>';
			$html .= '<td colspan="3" align="right"><b>Total:</b></td>';
			$html .= '<td align="right">$' . number_format($order->getTotal(), 2) . '</td>';
			$html .= '</tr>';
			$html .= '</table>';

			$html .= '<p>Order Date: ' . date('m/d/Y', strtotime($order->getCreated())) . '<br />';
			$html .= 'Order Number: ' . $order->getId() . '</p>';

			$html .= '</div>';
			$html .= '</body></html>';

			return $html;
	}
}

?>