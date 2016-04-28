<?php

class UPayPaymentGateway extends PaymentGateway {
	function charge(&$message) {
		FrameworkManager::loadLogic('order');
		
		$payment_option = $this->getPaymentOption();
		$order = $payment_option->getOrder();
		$order_struct = $order->getOrderStruct();
		
		// Mark order as incomplete until it comes back from uPay
		$order_struct->order_status_id = OrderLogic::getOrderStatusIdByKey('incomplete');
		$order->setOrderStruct($order_struct);
		
		$order->complete();
		
		Membership::setParameter('CHECKOUT_ORDER_ID', $order->getId());
		
		// Forward to uPay for payment
		Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/gotopayment.html');
		
		// Not necessary, but what the heck
		return true;
	}
}
