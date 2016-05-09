<?php

class CartController extends AppController {
	var $name = 'Cart';
	var $uses = array('Cart');
	
	function admin_index() {
	}
	
	function admin_view($member_type, $member_id) {
		$member_type = cwi_get_param($this->params['form'], 'member_type', 'Member');
		$member_id = cwi_get_param($this->params['form'], 'member_id');
		
		$cart = array();
		switch ($member_type) {
			case 'Member':
				$cart = $this->Cart->findAll("Cart.member_id = '" . $member_id . "'");
				break;
			case 'Session':
				break;
		}
		$this->set('cart', $cart);
	}
	
	function admin_member($member_id) {
		$cart = $this->Cart->findAll("Cart.member_id = '" . $member_id . "'");
		$this->set('cart', $cart);
	}

}

?>