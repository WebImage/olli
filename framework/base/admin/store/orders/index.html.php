<?php

FrameworkManager::loadLogic('order');
FrameworkManager::loadLibrary('store');

$new_status = OrderLogic::getOrderStatusByKey('new');


$page = Page::get('p', 1);
$results_per_page = 100;

$new_orders = OrderLogic::searchOrders(null, null, null, null, null, $new_status->id, null, $page, $results_per_page);

while ($new_order = $new_orders->getNext()) {
	// Retrieve additional information
	$order_payments = OrderLogic::getOrderPaymentsByOrderId($new_order->id);
	$order_shipments = OrderLogic::getOrderShipmentsByOrderId($new_order->id);
	
	// Set defaults for added items:
	$new_order->billing_name = 'N/A';
	$new_order->shipping_name = 'N/A';
	
	// Assume only one payment and shipment for now
	if ($order_payment = $order_payments->getAt(0)) $new_order->billing_name = $order_payment->billing_name;
	if ($order_shipment = $order_shipments->getAt(0)) $new_order->shipping_name = $order_shipment->customer_address_name;
	
	$new_order->display_id = OrderHelper::getFormattedIdFromStruct($new_order);
	$new_orders->setAt($new_orders->getCurrentIndex(), $new_order);
}

$dl_order = Page::getControlById('dl_order');
$dl_order->setData($new_orders);

?>