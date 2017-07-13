<?php

FrameworkManager::loadDAO('membership');

class MembershipLogic {
	public static function save($membership_struct) {
		$membership_dao = new MembershipDAO();
		return $membership_dao->save($membership_struct);
	}
	
	public static function getNumMembershipsByUsername($username) {
		$membership_dao = new MembershipDAO();
		return $membership_dao->getNumMembershipsByUsername($username);
	}
	
	public static function getNumMembershipsByEmail($email) {
		$membership_dao = new MembershipDAO();
		return $membership_dao->getNumMembershipsByEmail($email);
	}
	
	public static function searchMemberships($username=null, $email=null, $keyword=null, $current_page=null, $results_per_page=null) {
		if (!empty($current_page) && empty($results_per_page)) $results_per_page = 10;
		$dao_membership = new MembershipDAO();
		return $dao_membership->searchMemberships($username, $email, $keyword, $current_page, $results_per_page);
	}
	
	public static function searchMembershipsByKeyword($keyword=null, $current_page=null, $results_per_page=null) {
		return MembershipLogic::searchMemberships(null, null, $keyword, $current_page, $results_per_page);
	}
	
	public static function getParametersByMembershipId($membership_id) {
		FrameworkManager::loadDAO('membershipparameter');
		$membership_parameter_dao = new MembershipParameterDAO();
		return $membership_parameter_dao->getParametersByMembershipId($membership_id);
	}
	
	public static function getMembershipByUsernameOrEmail($username_or_email) {
		$dao_membership = new MembershipDAO();
		return $dao_membership->getMembershipByUsernameOrEmail($username_or_email);
	}
	
	public static function getMembershipsByUsernameOrEmail($username_or_email) {
		$dao_membership = new MembershipDAO();
		return $dao_membership->getMembershipsByUsernameOrEmail($username_or_email);
	}
	
	public static function getParameterByMembershipIdAndParameter($membership_id, $parameter) {
		FrameworkManager::loadDAO('membershipparameter');
		$membership_parameter_dao = new MembershipParameterDAO();
		return $membership_parameter_dao->getParameterByMembershipIdAndParameter($membership_id, $parameter);
	}
	
	public static function saveParameter($parameter_struct) {
		FrameworkManager::loadDAO('membershipparameter');
		$membership_parameter_dao = new MembershipParameterDAO();
		return $membership_parameter_dao->save($parameter_struct);
	}
}