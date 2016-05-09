<?php

class CartComponent extends Object {
	var $user_type;
	var $user_id;
	var $cart_items = array();
	var $cart_loaded = false;
	var $user = null;
	
	function CartComponent($user_type, $user_id) {

		loadModel('Cart');
		$this->Cart = new Cart();
		
		$this->changeUser($user_type, $user_id);
		
	}
	
	function getCart() {
		if (!$this->cart_loaded) {
			$this->refreshCart();
			$this->cart_loaded = true;
		}
		return $this->cart_items;
	}
	
	function getTotalItems() {
		$this->getCart();
		return count($this->cart_items);
	}
	
	function getTotalQuantity() {
		$this->getCart();
		$quantity = 0;
		foreach($this->cart_items as $item) {
			$quantity += $item['Cart']['quantity'];
		}
		return $quantity;
	}
	
	function refreshCart() {
		if (!empty($this->user_type) && !empty($this->user_id)) {
			$this->cart_items = $this->Cart->loadCart($this->getUserType(), $this->getUserId());
			return $this->cart_items;
		} else return array(); // This shouldn't happen, but what the heck.
	}
	
	function changeUser($user_type, $user_id) {
		//if (!empty($this->getUserType()) || !empty($this->getUserId()) {

		if ( $this->getUserType() == 'Session' && $user_type == 'Member') { // Only update cart if session member is logging in as an actual user.
			$this->Cart->query("
				UPDATE " . $this->Cart->tablePrefix . $this->Cart->table ."
				SET
					member_id = '" . strip_tags(str_replace("'", "\'", $user_id)) . "',
					session_key = null
				WHERE 
					session_key = '" . strip_tags(str_replace("'", "\'", $this->getUserId())) . "'");
		}
		
		$this->user_type = $user_type;
		$this->user_id = $user_id;
		$this->refreshCart();
	} 
	
	/**
	 * Adds an item to the shopping cart 
	 */
	 
	function addItem($type, $item_id, $name='Cart Item', $quantity=1, $price=0, $key1=null) {
		if ($this->getUserType() == 'Session' || $this->getUserType() == 'Member') {
			if ($this->getUserType() == 'Session') {
				$item = $this->Cart->find("Cart.session_key = '" . $this->getUserId() . "' AND Cart.type = '" . $type . "' AND Cart.item_id = '" . $item_id . "'");
				$item['Cart']['session_key'] = $this->getUserId();
			} else if ($this->getUserType() == 'Member') {
				$item = $this->Cart->find("Cart.member_id = '" . $this->getUserId() . "' AND Cart.type = '" . $type . "' AND Cart.item_id = '" . $item_id . "'");
				$item['Cart']['member_id'] = $this->getUserId();
			}
			$item['Cart']['type']		= $type;
			$item['Cart']['item_id']	= $item_id;
			$item['Cart']['name']		= $name;
			$item['Cart']['quantity']	= $quantity;
			$item['Cart']['price']		= $price;
			$item['Cart']['key1']		= $key1;
			$this->Cart->save($item);
			$this->refreshCart();
		}
	}
	
	function removeCartItemById($id) {
		$this->Cart->delete($id);
	}
	
	function isItemInCart($type, $item_id) {
		if ($this->getUserType() == 'Session') {
			$item = $this->Cart->find("Cart.session_key = '" . $this->getUserId() . "' AND Cart.type = '" . $type . "' AND Cart.item_id = '" . $item_id . "'");
		} else if ($this->getUserType() == 'Member') {
			$item =$this->Cart->find("Cart.member_id = '" . $this->getUserId() . "' AND Cart.type = '" . $type . "' AND Cart.item_id = '" . $item_id . "'");
		}
		if (empty($item)) return false;
		else return true;
	}
	
	function getUserType() { return $this->user_type; }
	function getUserId() { return $this->user_id; }
	
	function getTotalPrice() {
		$items = $this->getCart();
		$total = 0;
		foreach($items as $item) {
			$total += ($item['Cart']['quantity'] * $item['Cart']['price']);
		}
		return $total;
	}
	
	function emptyCart() {
		if ($this->getUserType() == 'Session' || $this->getUserType() == 'Member') {
			if ($this->getUserType() == 'Session') {
				$item = $this->Cart->query("
					DELETE FROM " . $this->Cart->tablePrefix . $this->Cart->table . "
					WHERE session_key = '" . $this->getUserId() . "'");
			} else if ($this->getUserType() == 'Member') {
				$item = $this->Cart->query("
					DELETE FROM " . $this->Cart->tablePrefix . $this->Cart->table . "
					WHERE member_id = '" . $this->getUserId() . "'");
			}
		}
		$this->refreshCart();
	}
	
	function setUser(&$user) {
		$this->user = $user;
	}
	function setController(&$controller) {
		$this->controller = $controller;
	}
	
	function getItems($product_type_id=null) {
		$cart_items = $this->getCart();
		$items = array();

		foreach($cart_items as $item) {
			if (is_null($product_type_id) || $product_type_id == $item['Product']['product_type_id']) {
				$items[] = $item;
			}
		}
		return $items;
	}

}

class OlliCartComponent extends CartComponent {
	function OlliCartComponent($user_type, $user_id) {
		parent::CartComponent($user_type, $user_id);
	}
	function addCourse($course_id, $course_name, $price) {
	
		if ($this->isItemInCart(CART_TYPE_PRODUCT, $course_id)) {
			return false;
		} else {
			$this->addItem(CART_TYPE_PRODUCT, $course_id, $course_name, 1, $price);
		}
	}
	
	function prepOrderForUPay() {
		$items = $this->getItems();
		//foreach($items)
	}
	
	function addMembership($product_id, $name, $price) {
		if ($this->isItemInCart(CART_TYPE_PRODUCT, $product_id)) {
			return false;
		} else {
			$this->addItem(CART_TYPE_PRODUCT, $product_id, $name, 1, $price);
		}
	}
	
	function anyMembershipsInCart() {
		loadModel('Product');
		$this->Product = new Product();

		if ($this->getUserType() == 'Session' || $this->getUserType() == 'Member') {
			if ($this->getUserType() == 'Session') {
				$sql_where = "AND Cart.session_key = '" . $this->getUserId() . "'";
			} else if ($this->getUserType() == 'Member') {
				$sql_where = "AND Cart.member_id = '" . $this->getUserId() . "'";
			}
			$query = $this->Cart->query("
				SELECT *
				FROM " . $this->Cart->tablePrefix . $this->Cart->table . " Cart
					INNER JOIN " . $this->Product->tablePrefix . $this->Product->table . " Product ON Product.id = Cart.item_id
				WHERE 
					Cart.type = '" . CART_TYPE_PRODUCT . "' AND
					Product.product_type_id = 2
					" . $sql_where . "
					");
			if (empty($query)) return false;
			else return true;
		}	
		
		return false;
	}

}

?>