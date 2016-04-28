<?php

FrameworkManager::loadLibrary('string.urlmanipulator');
FrameworkManager::loadLogic('order');
FrameworkManager::loadLibrary('store');

// Setup Search Values
$order_id		= null;
$order_total_low	= Page::get('price_low');
$order_total_high	= Page::get('price_high');
$created_start		= null;
$created_end		= null;
$status_id		= Page::get('status');
$keywords		= Page::get('k');
$current_page		= Page::get('p', 1);
$results_per_page	= 20;

$order_id = Page::get('o');
if (preg_match('/[0-9]{8}-([0-9]+)/', $order_id, $matches)) $order_id = (int)$matches[1];


$orders = OrderLogic::searchOrders($order_id, $order_total_low, $order_total_high, $created_start, $created_end, $status_id, $keywords, $current_page, $results_per_page);

$rs_orders = new ResultSet();
$rs_orders->setTotalResults( $orders->getTotalResults() );
$rs_orders->setCurrentPage( $orders->getCurrentPage() );
$rs_orders->setResultsPerPage( $orders->getResultsPerPage() );

$pager = &Page::getControlById('pager');
$link_base = 'search.html';
if (!empty($order_id))		$link_base = CWI_STRING_UrlManipulator::appendUrl($link_base, 'o', $order_id);
if (!empty($order_total_low))	$link_base = CWI_STRING_UrlManipulator::appendUrl($link_base, 'price_low', $order_total_low);
if (!empty($order_total_high))	$link_base = CWI_STRING_UrlManipulator::appendUrl($link_base, 'price_high', $order_total_high);
if (!empty($status_id))		$link_base = CWI_STRING_UrlManipulator::appendUrl($link_base, 'status', $status_id);
if (!empty($keywords))		$link_base = CWI_STRING_UrlManipulator::appendUrl($link_base, 'k', $keywords);
$pager->setLinkBase($link_base);

while ($order = $orders->getNext()) {
	$display_id = $order->id;
	if (strlen($display_id) < 3) $display_id = sprintf('%03d', $display_id);
	
	// Retrieve additional information
	$order_payments = OrderLogic::getOrderPaymentsByOrderId($order->id);
	$order_shipments = OrderLogic::getOrderShipmentsByOrderId($order->id);
	
	// Set defaults for added items:
	$order->billing_name = 'N/A';
	$order->shipping_name = 'N/A';

	// Assume only one payment and shipment for now
	if ($order_payment = $order_payments->getAt(0)) $order->billing_name = $order_payment->billing_name;
	if ($order_shipment = $order_shipments->getAt(0)) $order->shipping_name = $order_shipment->customer_address_name;
	
	$order->display_id = OrderHelper::getFormattedIdFromStruct($order);
	$order->created = database_format_date('m/d', $order->created);
	
	$rs_orders->add($order);
}

$dl_order = &Page::getControlById('dl_order');
$dl_order->setData($rs_orders);

if ($rs_orders->getCount() == 0) {
	$order_information = &Page::getControlById('order_information');
	$order_information->setText('<p align="center">There are not any results that match your criteria.</p>');
}

?>