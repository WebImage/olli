<?php

FrameworkManager::loadDAO('sku');

class SkuLogic {
	
	public static function getSkuByCode($code) {
		$sku_dao = new SkuDAO();
		return $sku_dao->getSkuByCode($code);
	}
	
	public static function getSkuById($sku_id) {
		$sku_dao = new SkuDAO();
		return $sku_dao->load($sku_id);
	}
	public static function save($sku_struct) {
		$sku_dao = new SkuDAO();
		return $sku_dao->save($sku_struct);
	}
}

?>