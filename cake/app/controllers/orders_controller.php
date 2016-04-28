<?php

class OrdersController extends AppController {
	var $uses = array('Order', 'Lineitem');
	
	function index() { $this->redirect(DIR_WS_HOME); }
	
	function admin_index() {
		//$this->set('orders', $this->Order->findAllOrders());
		
		if (isset($this->params['url'])) {
			$where = array();
			if (isset($this->params['url']['status'])) $where[] = " Order.status='" . $this->params['url']['status'] . "'";
			$where = (count($where) > 0) ? implode(' AND ', $where):null;
		} else {
			$where = null;
		}
		$orders = $this->Order->findAll($where);

		$this->set('orders', $orders);
	}
	function admin_view($member_id, $order_id) {
		// Set Order
		$order = $this->Order->read('*', $order_id);
		$this->set('order', $order);
		
		// Set Member
		loadModel('Member');
		$this->Members = new Member();
		$member = $this->Members->read('*',  $order['Order']['member_id']);

		$this->set('member', $member);
		
		// Set line items for order
		$this->set('line_items', $this->Lineitem->findAllByTransaction($order_id));
	}
	

}

?>