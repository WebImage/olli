<?php

FrameworkManager::loadDAO('discount');

class DiscountLogic {

	// Discount
	public static function getDiscountById($discount_id) {
		$discount_dao = new DiscountDAO();
		return $discount_dao->load($discount_id);
	}
	
	public static function getDiscounts() {
		$discount_dao = new DiscountDAO();
		return $discount_dao->getDiscounts();
	}
	
	public static function getAllDiscounts() {
		$discount_dao = new DiscountDAO();
		return $discount_dao->loadAll();
	}
	
	public static function save($discount_struct) {
		$discount_dao = new DiscountDAO();
		return $discount_dao->save($discount_struct);
	}
	
	// Discount Restriction
	public static function getDiscountRestrictionByDiscountId($discount_id) {
		FrameworkManager::loadDAO('discountrestriction');
		$discount_restriction_dao = new DiscountRestrictionDAO();
		return $discount_restriction_dao->getDiscountRestrictionByDiscountId($discount_id);
	}
	
	public static function saveDiscountRestriction($discount_restriction_struct) {
		FrameworkManager::loadDAO('discountrestriction');
		$discount_restriction_dao = new DiscountRestrictionDAO();
		return $discount_restriction_dao->save($discount_restriction_struct);
	}
	
	// SkuDiscount
	public static function getSkuDiscountsBySkuId($sku_id) {
		FrameworkManager::loadDAO('skudiscount');
		$sku_discount_dao = new SkuDiscountDAO();
		return $sku_discount_dao->getSkuDiscountsBySkuId($sku_id);
	}
	
	public static function getSkuDiscountsByDiscountId($discount_id) {
		FrameworkManager::loadDAO('skudiscount');
		$sku_discount_dao = new SkuDiscountDAO();
		return $sku_discount_dao->getSkuDiscountsByDiscountId($discount_id);
	}
	
	// RestrictionSku
	public static function getRestrictionSkusByRestrictionId($restriction_id) {
		FrameworkManager::loadDAO('restrictionsku');
		$restriction_sku_dao = new RestrictionSkuDAO();
		return $restriction_sku_dao->getRestrictionSkusByRestrictionId($restriction_id);
	}
	
	// Discount History
	public static function getAllHistoryRestrictionSkusByRestrictionId($restriction_id) {
		FrameworkManager::loadDAO('restrictionsku');
		$restriction_sku_dao = new RestrictionSkuDAO();
		return $restriction_sku_dao->getRestrictionSkusByRestrictionId($restriction_id);
	}

}

?>