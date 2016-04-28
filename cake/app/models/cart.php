<?php

class Cart extends AppModel {
	var $name = 'Cart';
	var $useTable = 'cart';
	var $belongsTo = array('Product'=>array(
		'name'=>'Product',
		'foreignKey'=>'item_id'
	));
	
	/**
	 * @var $user_type = member|session
	 * @var $user_id = numeric customer_id or string session_key
	 */
	function loadCart($user_type, $user_id) {
		$cart_items = array();
		switch ($user_type) {
			case 'Member':
				$cart_items = $this->findAll("Cart.member_id='".$user_id."'");
				break;
			case 'Session':
				$cart_items = $this->findAll("Cart.session_key='".$user_id."'");
				break;
		}
		return $cart_items;
	}
	
}

?>