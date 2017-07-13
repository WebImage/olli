<?php

class MemberSkuShoppingCartItem extends ShoppingCartItem {
	function canChangeQuantity() { return false; }

	function canDelete() {
	    $cart = $this->getShoppingCart();
	    $items = $cart->getCartItems();
	    $has_course = false;
        foreach($items as $item) {
            if (is_a($item, 'CourseSkuShoppingCartItem')) $has_course = true;
        }
        return !$has_course;
    }

	function getDisplayName() {
		$product = $this->getProduct();
		$name = '';
		if (is_object($product)) {
			$name .= $product->getName();
			
			$sku = $this->getSku();
			if (is_object($product)) {
				$name .= ' - ' . $sku->getName();
			}
		}
		
		$arr_parameters = $this->getParameters();
		$parameters = new Dictionary();
		
		foreach($arr_parameters as $parameter) {
			$parameters->set($parameter->parameter, $parameter->value);
		}
		
		if ($parameters->get('is_gift') == 1) {
			$first	= $parameters->get('first_name');
			$last	= $parameters->get('last_name');
			#$email	= $parameters->get('email');
			if (empty($first) && empty($last)) {
				$name .= ' (for guest)';
			} else {
				$name .= ' (for ' . $first . ' ' . $last . ')';
			}
			
		}
		
		return $name;
	}
}

?>