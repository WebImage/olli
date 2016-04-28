<?php

#FrameworkManager::loadLibrary('mail');

class DonationSkuOrderSku extends OrderSku {
	function onOrderStatusChange() {
		FrameworkManager::loadLogic('order');

		$order = $this->getOrder();
		$order_struct = $order->getOrderStruct();
		
		$order_items = $order->getOrderItems();
		
		$order_status_id = $order->getOrderStatusId();
		$order_status = OrderLogic::getOrderStatusById($order_status_id);

		switch ($order_status->key) {
			case 'new':
		
				$donation_amount	= $this->getParam('donation_amount');
				$is_corporate		= ($this->getParam('is_corporate')==1) ? 1 : 0;
				$is_anonymous		= ($this->getParam('is_anonymous')==1) ? 1 : 0;
				$comments		= $this->getParam('comments');
				$tribute_name		= $this->getParam('tribute_name');
				$tribute_type		= $this->getParam('tribute_type');
				$tribute_description	= $this->getParam('tribute_description');

				$order_sku = $this->getOrderSkuStruct();
				$order_sku_id = $order_sku->id;
				
				FrameworkManager::loadLogic('donation');
				FrameworkManager::loadStruct('donation');

				$donation = new DonationStruct();
				$donation->order_sku_id		= $order_sku_id;
				$donation->amount		= $donation_amount;
				$donation->is_corporation	= $is_corporate;
				$donation->is_anonymous		= $is_anonymous;
				$donation->comments		= $comments;
				$donation->tribute_name		= $tribute_name;
				$donation->tribute_type		= $tribute_type;
				$donation->tribute_description	= $tribute_description;
				
				DonationLogic::save($donation);
				
				break;
		}
		return true;
	}
	
}

?>