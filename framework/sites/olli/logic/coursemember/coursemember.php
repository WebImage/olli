<?php

FrameworkManager::loadDAO('coursemember');
FrameworkManager::loadStruct('coursemember'); 
class CourseMemberLogic {
	/*function getAllCourseMembers() {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->loadAll();
	}*/
	function getCourseMemberById($id) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->load($id);
	}
	function save($course_member_struct) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->save($course_member_struct);
	}
	
	function getCoursesForMemberByTermId($member_id, $term_id) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->getCoursesForMemberByTermId($member_id, $term_id);
	}
	
	function getCoursesByMembershipId($membership_id, $include_dropped=false) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->getCoursesByMembershipId($membership_id, $include_dropped);
	}
	
	function getCourseMembersByCourseSkuId($course_sku_id) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->getCourseMembersByCourseSkuId($course_sku_id);
	}
	function dropMembershipFromCourse($membership_id, $course_term_id, $note=null) {
		$course_member_dao = new CourseMemberDAO();
		return $course_member_dao->dropMembershipFromCourse($membership_id, $course_term_id, $note);
	}
	/** 
	 * Checks a CourseMemberStruct record and determines whether it should be counted against a member's free course
	 * @param CourseMemberStruct $course_member_struct The working database record
	 * @return boolean TRUE if this CourseMemberStruct should be counted against the member's free courses and FALSE if not
	 **/
	function doesCourseMemberStructCountAgainstMembership(CourseMemberStruct $course_member_struct) {
		
		// If a course has been excluded from being able to be counted towards a member's free courses, then return true
		if ($course_member_struct->exclude_free == 1) return false;
		
		// If a course is free for members then do not count this course against the allowed free courses
		if ($course_member_struct->free_member_tuition == 1) return false;
		
		// If the price the member paid was zero (order_sku_price), and the course was free (sku_price) then do not count against a member's free course
		if (floatval($course_member_struct->order_sku_price) == 0 && floatval($course_member_struct->sku_price) == 0) return false;
		
		return true;
		
	}
}

?>