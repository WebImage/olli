<?php

FrameworkManager::loadDAO('coursemember');
FrameworkManager::loadStruct('coursemember');
class CourseMemberLogic {
	/*public static function getAllCourseMembers() {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->loadAll();
	}*/
	public static function getCourseMemberById($id) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->load($id);
	}
	public static function save($course_member_struct) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->save($course_member_struct);
	}

	public static function getCoursesForMemberByTermId($member_id, $term_id) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->getCoursesForMemberByTermId($member_id, $term_id);
	}

	public static function getCoursesByMembershipId($membership_id, $include_dropped=false, array $limit_academic_terms=null) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->getCoursesByMembershipId($membership_id, $include_dropped, $limit_academic_terms);
	}

	public static function getCourseMembersByCourseSkuId($course_sku_id) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->getCourseMembersByCourseSkuId($course_sku_id);
	}

	/**
	 * @param int $course_sku_id
	 *
	 * @return int
	 */
	public static function getNumCourseMembersRegisteredForCourseSkuId($course_sku_id) {

		$lookup = self::createNumRegistrantsLookupForCourseSkuIds(array($course_sku_id));
		$total = $lookup->get($course_sku_id);

		if (!$total) $total = 0;

		return $total;
	}

	/**
	 * @param array $course_sku_ids
	 * @param bool $include_dropped
	 *
	 * @return Dictionary
	 */
	public static function createNumRegistrantsLookupForCourseSkuIds(array $course_sku_ids, $include_dropped=false) {
		$dao = new CourseMemberDAO();
		$results = $dao->getNumCourseMembersRegisteredForCourseSkuIds($course_sku_ids, $include_dropped);

		$d = new Dictionary();

		while ($result = $results->getNext()) {
			$d->set($result->course_term_id, $result->total);
		}

		return $d;
	}


	public static function dropMembershipFromCourse($membership_id, $course_term_id, $note=null) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->dropMembershipFromCourse($membership_id, $course_term_id, $note);
	}
	/**
	 * Checks a CourseMemberStruct record and determines whether it should be counted against a member's free course
	 * @param CourseMemberStruct $course_member_struct The working database record
	 * @return boolean TRUE if this CourseMemberStruct should be counted against the member's free courses and FALSE if not
	 **/
	public static function doesCourseMemberStructCountAgainstMembership(CourseMemberStruct $course_member_struct) {

		// If a course has been excluded from being able to be counted towards a member's free courses, then return true
		if ($course_member_struct->exclude_free == 1) return false;

		// If a course is free for members then do not count this course against the allowed free courses
		if ($course_member_struct->free_member_tuition == 1) return false;

		// If the price the member paid was zero (order_sku_price), and the course was free (sku_price) then do not count against a member's free course
		if (floatval($course_member_struct->order_sku_price) == 0 && floatval($course_member_struct->sku_price) == 0) return false;

		return true;

	}

	/**
	 * Checks whether an existing course has reached capacity
	 *
	 * @param CourseSkuStruct $course_sku
	 * @param Dictionary $num_enrolled_lookup
	 *
	 * @return int
	 */
	public static function isCourseFull(CourseSkuStruct $course_sku, Dictionary $num_enrolled_lookup=null) {
		if ($course_sku->auto_waitlist != 1) return false;

		$num_registered = 0;

		if (null !== $num_enrolled_lookup) {
			$n = $num_enrolled_lookup->get($course_sku->object_id);
			if ($n) $num_registered = $n;
		} else {
			$num_registered = CourseMemberLogic::getNumCourseMembersRegisteredForCourseSkuId($course_sku->object_id);
		}

		return ($num_registered >= $course_sku->stock_qty);
	}

	/**
	 * @param CourseSkuStruct $course_sku
	 * @param Dictionary|null $num_enrolled_lookup A lookup that was created with self::createNumRegistrantsLookupForCourseSkuIds(...)
	 *
	 * @return bool
	 */
	public static function isCourseUsingWaitlist(CourseSkuStruct $course_sku, Dictionary $num_enrolled_lookup=null) {
		$is_course_full = self::isCourseFull($course_sku, $num_enrolled_lookup);

		return ($course_sku->using_waitlist == 1 || ($course_sku->auto_waitlist == 1 && $is_course_full));
	}
}