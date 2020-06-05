<?php

class CourseCreditLogic {
	public static function getAvailableCredits($membership_id) {
		$dao = new CourseCreditDAO();

		return $dao->getAvailableCredits($membership_id);
	}

	public static function save(CourseCreditStruct $credit) {
		$dao = new CourseCreditDAO();

		return $dao->save($credit);
	}
}