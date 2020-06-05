<?php

FrameworkManager::loadDAO('donation');

class DonationLogic {
	public static function getDonations($start_date=null, $end_date=null, $cur_page=null, $results_per_page=null) {
		$donation_dao = new DonationDAO();
		$donation_dao->paginate($cur_page, $results_per_page);
		return $donation_dao->getDonations($start_date, $end_date);
	}
	
	public static function getDonationByOrderSkuId($order_sku_id) {
		$donation_dao = new DonationDAO();
		return $donation_dao->getDonationByOrderSkuId($order_sku_id);
	}
	public static function save($donation_struct) {
		$donation_dao = new DonationDAO();
		
		if (!DonationLogic::getDonationByOrderSkuId($donation_struct->order_sku_id)) {
			$donation_dao->setForceInsert(true);
		}
		return $donation_dao->save($donation_struct);
	}

	public static function getMissingDonations($filter_start, $filter_end) {
		$discount_sku = SkuLogic::getSkuByCode('OPENDONATION');
		$order_search = new DAOSearch('order_skus');
		$order_search->addSelect('order_skus.total_price AS amount');
		$order_search->addSelect('order_skus.order_id');
		$order_search->addJoin(new DAOJoin('orders', 'INNER', ['orders.id' => 'order_skus.order_id'], ['created']));
		$order_search->addJoin(new DAOJoin('member_profiles', 'INNER',  ['member_profiles.membership_id' => 'orders.customer_id'], ['addr1' => 'address1', 'addr2' => 'address2', 'city', 'fname' => 'first_name', 'lname' => 'last_name', 'state', 'zip', 'phone1']));
		$order_search->addJoin(new DAOJoin('donations', 'LEFT', ['donations.order_sku_id' => 'order_skus.id']));

		$order_search->addSearchField(new DAOSearchField('order_skus', 'sku_id', $discount_sku->id));
		$order_search->addSearchField(new DAOSearchFieldNull('donations', 'order_sku_id'));
		$order_search->addSearchField(new DAOSearchFieldGreaterThanOrEqual('orders', 'created', $filter_start));
		$order_search->addSearchField(new DAOSearchFieldLessThanOrEqual('orders', 'created', $filter_end));
		$order_search->addSort('orders', 'created');

		$dao = new DataAccessObject();

		return $dao->search($order_search);
	}
}