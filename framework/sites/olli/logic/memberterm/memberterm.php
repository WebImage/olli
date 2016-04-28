<?php

FrameworkManager::loadDAO('memberterm');
class MemberTermLogic {
	function getAllMemberTerms() {
		$member_term_dao = new MemberTermDAO();
		return $members_term_dao->loadAll();
	}
	function save($member_term_struct) {
		$member_term_dao = new MemberTermDAO();
		return $member_term_dao->save($member_term_struct);
	}
	
	function getMemberInTerm($membership_id, $term_id) {
		FrameworkManager::loadDAO('memberterm');
		$member_term_dao = new MemberTermDAO();
		$query = $member_term_dao->getMemberInTerm($membership_id, $term_id);
		return $query->getAt(0);
	}
	
	/**
	 * Check to see if a member is enrolled in a specific course.
	 * 
	 * @param int $member_id The membership id of the member to be checked
	 * @param int $term_id The term that we are checking
	 * @return boolean Whether or not student is already actively enrolled
	 */
	function isMemberInTerm($member_id, $term_id) {
		FrameworkManager::loadDAO('memberterm');
		$member_term_dao = new MemberTermDAO();
		if ($active_enrollments = $member_term_dao->getMemberInTerm($member_id, $term_id)) {
			return ($active_enrollments->getCount() > 0);
		} else return false;
		
	}
	
	/**
	 * Add a membership for a specific user to a term
	 *
	 * @param int $membership_id The membership id of the member to be added
	 * @param int $term_id The term that the member will be added to
	 * @param int $order_sku_id The order sku id from when the order was created
	 * @note string Any notes to be added and viewed from the admin later
	 * @return boolean Whether or not the member was added to the term.  Return false if the member is already in the term
	 */
	function addMemberToTerm($membership_id, $term_id, $order_sku_id=null, $note=null) {
		if (!MemberTermLogic::isMemberInTerm($membership_id, $term_id)) {
			FrameworkManager::loadStruct('memberterm');

			/**
			 * Setup member term data structure
			 */
			$member_term_struct = new MemberTermStruct();
			$member_term_struct->membership_id	= $membership_id;
			$member_term_struct->term_id		= $term_id;
			$member_term_struct->order_sku_id	= $order_sku_id;
			$member_term_struct->note		= $note;
			
			/**
			 * Setup data access object; save/add member to term
			 */
			$member_term_dao = new MemberTermDAO();
			$member_term_dao->setForceInsert(true);
			return $member_term_dao->save($member_term_struct);			
		}
		return false;
	}
	
	/**
	 *
	 */
	function getMemberTermsByOrderSkuId($order_sku_id) {
		$member_term_dao = new MemberTermDAO();
		return $member_term_dao->getMemberTermsByOrderSkuId($order_sku_id);
	}
	
	function getMemberTermsByMembershipId($membership_id) {
		$member_term_dao = new MemberTermDAO();
		return $member_term_dao->getMemberTermsByMembershipId($membership_id);
	}
}

?>