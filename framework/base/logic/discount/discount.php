<?php

FrameworkManager::loadDAO('discount');

class DiscountLogic {

	// Discount
	function getDiscountById($discount_id) {
		$discount_dao = new DiscountDAO();
		return $discount_dao->load($discount_id);
	}
	
	function getDiscounts() {
		$discount_dao = new DiscountDAO();
		return $discount_dao->getDiscounts();
	}
	
	function getAllDiscounts() {
		$discount_dao = new DiscountDAO();
		return $discount_dao->loadAll();
	}
	
	function save($discount_struct) {
		$discount_dao = new DiscountDAO();
		return $discount_dao->save($discount_struct);
	}
	
	// Discount Restriction
	function getDiscountRestrictionByDiscountId($discount_id) {
		FrameworkManager::loadDAO('discountrestriction');
		$discount_restriction_dao = new DiscountRestrictionDAO();
		return $discount_restriction_dao->getDiscountRestrictionByDiscountId($discount_id);
	}
	
	function saveDiscountRestriction($discount_restriction_struct) {
		FrameworkManager::loadDAO('discountrestriction');
		$discount_restriction_dao = new DiscountRestrictionDAO();
		return $discount_restriction_dao->save($discount_restriction_struct);
	}
	
	// SkuDiscount
	function getSkuDiscountsBySkuId($sku_id) {
		FrameworkManager::loadDAO('skudiscount');
		$sku_discount_dao = new SkuDiscountDAO();
		return $sku_discount_dao->getSkuDiscountsBySkuId($sku_id);
	}
	
	function getSkuDiscountsByDiscountId($discount_id) {
		FrameworkManager::loadDAO('skudiscount');
		$sku_discount_dao = new SkuDiscountDAO();
		return $sku_discount_dao->getSkuDiscountsByDiscountId($discount_id);
	}
	
	// RestrictionSku
	function getRestrictionSkusByRestrictionId($restriction_id) {
		FrameworkManager::loadDAO('restrictionsku');
		$restriction_sku_dao = new RestrictionSkuDAO();
		return $restriction_sku_dao->getRestrictionSkusByRestrictionId($restriction_id);
	}
	
	// Discount History
	function getAllHistoryRestrictionSkusByRestrictionId($restriction_id) {
		FrameworkManager::loadDAO('restrictionsku');
		$restriction_sku_dao = new RestrictionSkuDAO();
		return $restriction_sku_dao->getRestrictionSkusByRestrictionId($restriction_id);
	}

}

?>