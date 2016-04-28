<?php

class DonationSkuShoppingCartItem extends ShoppingCartItem {
	function canChangeQuantity() { return false; }
	
	
	private function getDonationParamValue($name) {
		$parameters = $this->getParameters();
		foreach($parameters as $param) {
			if ($param->parameter == $name) return $param->value;
		}
		return false;
	}
	
	function getUnitPrice() {
		$donation_amount = $this->getDonationParamValue('donation_amount');
		return $donation_amount;
	}
	
	
	function getDisplayName() {
		$is_anonymous = $this->getDonationParamValue('is_anonymous');
		$is_corporate = $this->getDonationParamValue('is_corporate');
		
		$sku = $this->getSku();
		
		$name = sprintf('%s in the amount of $%.02f', $sku->getName(), number_format($this->getUnitPrice()));
		
		if (!empty($is_corporate)) $name .= ' [corporate]';
		if (!empty($is_anonymous)) $name .= ' [anonymous]';
		
		return $name;
	}
	
	/*
	canChangeQuantity
	getId
	getDisplayName
	getShoppingCart
	getTotalPrice
	getUnitPrice
	getAverageDiscountedUnitPrice
	getQuantity
	getSku
	getProduct
	getDiscount
	getDiscounts
	getParameters
	*/
}

?>
