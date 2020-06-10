<?php

class CourseCreditLogic {

	/**
	 * @param $id
	 *
	 * @return bool|CourseCreditStruct
	 */
	public static function getCourseCreditById($id) {
		$dao = new CourseCreditDAO();

		return $dao->load($id);
	}

	public static function getAvailableCredits($membership_id) {
		$dao = new CourseCreditDAO();

		return $dao->getAvailableCredits($membership_id);
	}

	public static function save(CourseCreditStruct $credit) {
		$dao = new CourseCreditDAO();

		return $dao->save($credit);
	}

	public static function getCreditHistory($membership_id) {
		$dao = new CourseCreditDAO();

		return $dao->getCreditHistory($membership_id);
	}
}