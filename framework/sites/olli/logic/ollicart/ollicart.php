<?php

class OlliCartLogic {
	
	function clearCart() {
		$dao = new DataAccessObject();

		$dao->commandQuery("DELETE FROM `" . DatabaseManager::getTable('cart') . "`");
		$dao->commandQuery("DELETE FROM `" . DatabaseManager::getTable('cart_addresses') . "`");
		$dao->commandQuery("DELETE FROM `" . DatabaseManager::getTable('cart_parameters') . "`");
		$dao->commandQuery("DELETE FROM `" . DatabaseManager::getTable('customer_cart_payments') . "`");
		$dao->commandQuery("DELETE FROM `" . DatabaseManager::getTable('customer_cart_shipments') . "`");
		
	}
	
}

?>