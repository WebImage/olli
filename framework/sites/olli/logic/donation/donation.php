<?php

FrameworkManager::loadDAO('donation');

class DonationLogic {
	
	public function getDonations($start_date=null, $end_date=null, $cur_page=null, $results_per_page=null) {
		$donation_dao = new DonationDAO();
		$donation_dao->paginate($cur_page, $results_per_page);
		return $donation_dao->getDonations($start_date, $end_date);
	}
	
	public function getDonationByOrderSkuId($order_sku_id) {
		$donation_dao = new DonationDAO();
		return $donation_dao->getDonationByOrderSkuId($order_sku_id);
	}
	public function save($donation_struct) {
		$donation_dao = new DonationDAO();
		
		if (!DonationLogic::getDonationByOrderSkuId($donation_struct->order_sku_id)) {
			$donation_dao->setForceInsert(true);
		}
		return $donation_dao->save($donation_struct);
	}
	
}

?>