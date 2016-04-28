<?php

if (!$user = Membership::getUser()) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));
else {
	$customer = Membership::getProvider();
	if ($customer->getCartTotalItems() == 0) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'shop/');
}

$cart = $customer->getCart();
$cart_items = $cart->getCartItems();

FrameworkManager::loadLogic('country');
FrameworkManager::loadLogic('customeraddress');
FrameworkManager::loadLogic('customercartshipment');
FrameworkManager::loadStruct('store');

$customer_address	= Page::getStruct('customeraddress');

$same_billing		= Page::get('same_billing', 0);
$shipping_method_key	= Page::get('lst_shipping_method');

if (Page::isPostBack()) {

	if (empty($customer_address->name))			ErrorManager::addError('Name is required.');
	if (empty($customer_address->address1))			ErrorManager::addError('Address is required.');
	if (empty($customer_address->city))			ErrorManager::addError('City is required.');
	if (empty($customer_address->country_id))		ErrorManager::addError('Country is required.');
	if (empty($customer_address->phone1))			ErrorManager::addError('Phone is required.');
	
	if (!empty($customer_address->country_id)) {
		$country_struct = CountryLogic::getCountryById($customer_address->country_id);
		if ($country_struct->iso_code_3 == 'USA' && empty($customer_address->state_province_id))ErrorManager::addError('State/province is required.');
	}
	
	if (empty($customer_address->zip))			ErrorManager::addError('Zip is required.');

	if (!ErrorManager::anyDisplayErrors()) {
		// Create Shipping Addresses
		$customer_address->customer_id = $user->getId();
		
		if ($customer_address = CustomerAddressLogic::save($customer_address)) {
			if (!empty($customer_address) && is_object($customer_address) && !empty($customer_address->id)) {
				
				if (strlen($shipping_method_key) == 0) {
					NotificationManager::addMessage('Select a shipping method.');
				} else {
					FrameworkManager::loadLogic('shippingmethod');
					$shipping_method_struct = ShippingMethodLogic::getShippingMethodByName($shipping_method_key);
					
					if (CustomerCartShipmentLogic::createSingleShipment($user->getId(), $customer_address->id, $shipping_method_struct->id, $cart_items)) {
						Page::redirect('billing.html');
					} else {
						ErrorManager::addError('There was a problem creating the shipments for your order.  Please try to re-submit your shipping information.  If the problem persist, please contact support.', 'Problem with CustomerCartShipmentLogic::createSingleShipment in shipping.html.php - returned false.');
					}
				}
			} else {
				ErrorManager::addError('Unable to retrieve shipping address.  Please contact support.', 'Problem retrieving shipping address in shipping.html.php');
			}
		} else {
			ErrorManager::addError('There was a problem saving your shipping address.  Please contact support.', 'There was a problem saving shipping address in shipping.html.php');
		}

	}
	
} else {
	// Assume that only one address is used
	if ($shipments = CustomerCartShipmentLogic::getShipmentsByCustomerId($user->getId())) {
		if ($shipment = $shipments->getAt(0)) {
			if ($get_address = CustomerAddressLogic::getCustomerAddressById($shipment->shipping_address_id)) {
				$customer_address = $get_address;
			}
		}
	}
	
}

Page::setStruct('customeraddress', $customer_address);

$shipment_manager = new CartShipmentFacilitator($user->getId(), $cart);
$shipment_manager->setGlobalAddress($customer_address);
if (!$shipment_manager->isShippingRequired()) {
	Page::redirect('billing.html');
}

FrameworkManager::loadStruct('cartaddress');

$shipping_options		= $shipment_manager->getShippingOptionsData();

$lbl_shipping_method		= &Page::getControlById('lbl_shipping_method');
$lst_shipping_method_control	= &Page::getControlById('lst_shipping_method');

// Set label test
$lbl_shipping_method->setText('<strong>Shipping &amp; Handling:</strong><br />');

if ($shipping_options->getCount() > 0) {
	$lst_shipping_method_control->setData($shipping_options);
} else {
	$lbl_shipping_method->setText($lbl_shipping_method->getText() . '<em>First enter an address, then click &quot;continue&quot;.</em>');
	$lst_shipping_method_control->visible(false);
}

?>