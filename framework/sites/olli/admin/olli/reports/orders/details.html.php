<?php

Page::addStylesheet(ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_CSS') . 'store.css');

#FrameworkManager::loadLogic('order');
#FrameworkManager::loadLogic('customeraddress');
#FrameworkManager::loadLogic('stateprovince');

$order_id = Page::get('orderid');

FrameworkManager::loadLibrary('store');
FrameworkManager::loadLogic('order');
FrameworkManager::loadLogic('memberterm');
if (!$order = OrderHelper::getFromOrderId($order_id)) Page::redirect('index.html');

$shipments = $order->getShipments();
$payments = $order->getPayments();
$order_items = $order->getOrderItems();
$rs_order_items = new ResultSet();

foreach($order_items as $order_item) {
	
	$order_item_struct = $order_item['order_item_struct'];
	
	$parameters = new Dictionary();
	
	foreach($order_item['parameters'] as $parameter) {
		$parameters->set($parameter->parameter, $parameter->value);
	}
	
	if ($parameters->get('for_guest')) {
		$order_item_struct->product_name = '<img src="' . ConfigurationManager::get('DIR_WS_ASSETS_IMG') . 'icons/i_cake.gif" width="16" height="16" border="0" align="absmiddle" /> ' . $order_item_struct->product_name;
		$order_item_struct->product_name .= '<br /><em>&rarr; for guest: ' . $parameters->get('guest_first_name') . ' ' . $parameters->get('guest_last_name');
		$email = $parameters->get('email');
		if (!empty($email)) {
			$order_item_struct->product_name .= ' - <a href="mailto:' . $email . '">email at ' . $email . '</a>';
		}
		$order_item_struct->product_name .= '</em>';
	}
	
	if ($parameters->get('is_gift')) {
		$order_item_struct->product_name = '<img src="' . ConfigurationManager::get('DIR_WS_ASSETS_IMG') . 'icons/i_cake.gif" width="16" height="16" border="0" align="absmiddle" /> ' . $order_item_struct->product_name;
		$order_item_struct->product_name .= '<br /><em>';
		
		$gift_membership_terms = MemberTermLogic::getMemberTermsByOrderSkuId($order_item_struct->id);
		
		$gift_for = $parameters->get('first_name') . ' ' . $parameters->get('last_name');
		if ($first_term = $gift_membership_terms->getAt(0)) {
			if (!empty($first_term->membership_id)) {
				$gift_for = '<a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'olli/members/view.html?membershipid=' . $first_term->membership_id . '">' . $gift_for . '</a>';
			}
		}
		
		$order_item_struct->product_name .= '&rarr; gift for: ' . $gift_for;
		$email = $parameters->get('email');
		if (!empty($email)) {
			$order_item_struct->product_name .= ' - <a href="mailto:' . $email . '">email at ' . $email . '</a>';
		}
		$order_item_struct->product_name .= '<br />';
		$order_item_struct->product_name .= '&rarr; delivery method: ' . $parameters->get('delivery_method');
		$order_item_struct->product_name .= '</em>';
	}
	
	$rs_order_items->add($order_item_struct);
}

$dl_order_items = &Page::getControlById('dl_order_items');
$dl_order_items->setData($rs_order_items);

$order_struct = $order->getOrderStruct();

#$cbo_order_status_id = &Page::getControlById('cbo_order_status_id');
#$cbo_order_status_id->setValue($order_struct->order_status_id);
#$cbo_order_status_id->setData( OrderLogic::getOrderStatus() );

$order_id = &Page::getControlById('order_id');
#$order_id->setText(OrderHelper::getFormattedIdFromStruct($order_struct));
$order_id->setText($order_struct->id);

$email = &Page::getControlById('email');
$email->setText($order_struct->email);

$order_date = &Page::getControlById('order_date');
$order_date->setText(database_format_date('M. d', $order_struct->created));
$order_date_year = &Page::getControlById('order_date_year');
$order_date_year->setText(database_format_date('Y', $order_struct->created));

$order_total = &Page::getControlById('order_total');
$order_total->setText(number_format($order_struct->total, 2));

#$order_completed = &Page::getControlById('order_completed');
#if (empty($order_struct->completed)) $order_completed->setText('n/a'); else $order_completed->setText($order_struct->completed);

$order_status = &Page::getControlById('order_status');
$order_status->setText($order_struct->order_status);

$lbl_customer_id = Page::getControlById('lbl_customer_id');
$lbl_customer_id->setText($order->getCustomerId());

$rs_shipment = new ResultSet();
$shipment_number = 0;

foreach($shipments as $shipment) {
	$order_shipment_struct = $shipment['order_shipment_struct'];
	$shipment_number ++;
	foreach($shipment['order_shipment_packages'] as $order_shipment_packages) {
		$order_sku_shipment = $order_shipment_packages['order_sku_shipment'];

		if (empty($order_sku_shipment->shipped)) {
			$order_sku_shipment->shipped = 0;
			$order_sku_shipment->shipped_status_class = 'sku-status-none';
		} else if ($order_sku_shipment->shipped == $order_sku_shipment->quantity) {
			$order_sku_shipment->shipped_status_class = 'sku-status-allshipped';
		} else {
			$order_sku_shipment->shipped_status_class = 'sku-status-partial';
		}
		
		$order_sku_shipment->shipment_number = $shipment_number . ' of ' . count($shipments);
#		echo '<pre>';
#		print_r($order_sku_shipment);exit;
		$order_sku_shipment->shipping_method_friendly_name		= $order_shipment_struct->shipping_method_friendly_name;
		$order_sku_shipment->order_shipment_charge			= $order_shipment_struct->charge;
		$order_sku_shipment->order_shipment_customer_address_id		= $order_shipment_struct->customer_address_id;
		$order_sku_shipment->order_shipment_order_id			= $order_shipment_struct->order_id;
		$order_sku_shipment->order_shipment_shipping_cost		= $order_shipment_struct->shipping_cost;
		$order_sku_shipment->order_shipment_shipment_date		= $order_shipment_struct->shipment_date;
		$order_sku_shipment->order_shipment_shipment_details		= $order_shipment_struct->shipment_details;
		$order_sku_shipment->order_shipment_shipping_method_id		= $order_shipment_struct->shipping_method_id;
		$order_sku_shipment->order_shipment_shipment_status_id		= $order_shipment_struct->shipment_status_id;
		$order_sku_shipment->order_shipment_tax				= $order_shipment_struct->tax;
		$order_sku_shipment->order_shipment_tracking_number		= $order_shipment_struct->tracking_number;
		$order_sku_shipment->customer_address_address1			= $order_shipment_struct->customer_address_address1;
		$order_sku_shipment->customer_address_address2			= $order_shipment_struct->customer_address_address2;
		$order_sku_shipment->customer_address_city			= $order_shipment_struct->customer_address_city;
		$order_sku_shipment->customer_address_company			= $order_shipment_struct->customer_address_company;
		$order_sku_shipment->customer_address_country_id		= $order_shipment_struct->customer_address_country_id;
		$order_sku_shipment->customer_address_customer_id		= $order_shipment_struct->customer_address_customer_id;
		$order_sku_shipment->customer_address_fax			= $order_shipment_struct->customer_address_fax;
		$order_sku_shipment->customer_address_name			= $order_shipment_struct->customer_address_name;
		$order_sku_shipment->customer_address_phone1			= $order_shipment_struct->customer_address_phone1;
		$order_sku_shipment->customer_address_state_province_id		= $order_shipment_struct->customer_address_state_province_id;
		$order_sku_shipment->customer_address_zip			= $order_shipment_struct->customer_address_zip;
		$order_sku_shipment->state_province_name			= $order_shipment_struct->state_province_name;
		$order_sku_shipment->state_province_abbrev			= $order_shipment_struct->state_province_abbrev;
		$order_sku_shipment->country_name				= $order_shipment_struct->country_name;
		$order_sku_shipment->country_iso_code_2				= $order_shipment_struct->country_iso_code_2;
		$order_sku_shipment->country_iso_code_3				= $order_shipment_struct->country_iso_code_3;
		
		if (empty($order_sku_shipment->order_shipment_tracking_number)) $order_sku_shipment->order_shipment_tracking_number = 'N/A';
		
		$order_sku_shipment->shipment_info = '';
		if (!empty($order_sku_shipment->customer_address_name))		$order_sku_shipment->shipment_info .= $order_sku_shipment->customer_address_name . '<br />';
		if (!empty($order_sku_shipment->customer_address_company))	$order_sku_shipment->shipment_info .= $order_sku_shipment->customer_address_company . '<br />';
		if (!empty($order_sku_shipment->customer_address_address1))	$order_sku_shipment->shipment_info .= $order_sku_shipment->customer_address_address1 . '<br />';
		if (!empty($order_sku_shipment->customer_address_address2))	$order_sku_shipment->shipment_info .= $order_sku_shipment->customer_address_address2 . '<br />';
		$order_sku_shipment->shipment_info .= $order_sku_shipment->customer_address_city . ', ' . $order_sku_shipment->state_province_abbrev . ' ' . $order_sku_shipment->customer_address_zip . ' ' . $order_sku_shipment->country_iso_code_3;
		
/*
$order_sku_shipment->shipment_info .= $order_sku_shipment->customer_address_fax
		$order_sku_shipment->shipment_info .= $order_sku_shipment->customer_address_phone1
		
		Shipping Cost: <Data field="order_shipment_shipping_cost" /><br />
		Shipping Date: <Data field="order_shipment_shipment_date" format="database_format_date('m/d/Y', '%field', 'N/A')" /><br />
		Shipment Tax: <Data field="order_shipment_tax" /><br />
		Tracking Number: <Data field="order_shipment_tracking_number" /><br />
*/
		
		$rs_shipment->add($order_sku_shipment);
	}
}

#$dl_order_shipments = &Page::getControlById('dl_order_shipments');
#$dl_order_shipments->setData($rs_shipment);

#$shipping_address		= CustomerAddressLogic::getCustomerAddressById($order->shipping_address_id);
#$billing_address		= CustomerAddressLogic::getCustomerAddressById($order->billing_address_id);

// Replace numeric state id with name
#$shipping_state			= StateProvinceLogic::getStateProvinceById($shipping_address->state);
#$billing_state			= StateProvinceLogic::getStateProvinceById($billing_address->state);

#$shipping_address->state	= $shipping_state->name;
#$billing_address->state		= $billing_state->name;

?>