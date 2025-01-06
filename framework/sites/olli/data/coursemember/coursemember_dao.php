<?php

/**
 * DataAccessObject for CourseMembership
 *
 * @author Robert Jones II
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/12/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('coursemember');

class CourseMemberDAO extends DataAccessObject {
	var $modelName = 'CourseMemberStruct';
	var $updateFields = array('course_term_id','dropped','member_id','note','order_sku_id','register_date','term_id');
	public function __construct() {
		$this->tableName = DatabaseManager::getTable('courses_members');
	}

	public function getActiveMemberInCourse($member_id, $course_term_id) {
		$sql_select = "
			SELECT * 
			FROM `" . $this->tableName . "`
			WHERE
				dropped = 0 AND
				course_term_id = '" . $this->safeString($course_term_id) . "' AND
				member_id = '" . $this->safeString($member_id) . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}

	public function getCoursesByMembershipId($membership_id, $include_dropped=false, array $limit_academic_term_ids=null) {
		if ($limit_academic_term_ids !== null && count($limit_academic_term_ids) == 0) return new ResultSet();

		$sql_select = "
			SELECT 
				course_members.* ,
				terms.name AS term_name, terms.academic_year,
				products.name AS course_name
			FROM `" . $this->tableName . "` course_members
				LEFT JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = course_members.term_id
				LEFT JOIN `" . DatabaseManager::getTable('skus') . "` skus ON skus.id = course_members.course_term_id
				LEFT JOIN `" . DatabaseManager::getTable('products') . "` products ON products.id = skus.product_id
			WHERE ";
		if (!$include_dropped) {
			$sql_select .= "
				course_members.dropped = 0 AND ";
		}
		$sql_select .= "
				course_members.member_id = '" . $this->safeString($membership_id) . "'";

		if ($limit_academic_term_ids !== null) {
			$sql_select .= " AND course_members.term_id IN ('" . implode("','", $limit_academic_term_ids) . "')";
		}

		$sql_select .= "
		ORDER BY terms.academic_year DESC, terms.name ASC, products.name ASC";

		return $this->selectQuery($sql_select, $this->modelName);
	}

	/**
	 * Returns courses that a member is registered for in a specific term.
	 * Does not include courses that the student has been dropped from.
	 */
	public function getCoursesForMemberByTermId($member_id, $term_id) {

		$sql_select = "
			SELECT 
				course_members.*,
				skus.name AS sku_name, skus.price AS sku_price,
				order_skus.price AS order_sku_price,
				skus_courses.free_member_tuition, skus_courses.free_member_fee, skus_courses.exclude_free
			FROM `" . $this->tableName . "` course_members
				LEFT JOIN `" . DatabaseManager::getTable('order_skus') . "` order_skus ON order_skus.id = course_members.order_sku_id
				LEFT JOIN `" . DatabaseManager::getTable('skus') . "` skus ON skus.id = order_skus.sku_id
				LEFT JOIN `" . DatabaseManager::getTable('skus_courses') . "` skus_courses ON skus_courses.object_id = skus.id
			WHERE
				course_members.dropped = 0 AND
				course_members.member_id = '" . $this->safeString($member_id) . "' AND
				course_members.term_id = '" . $this->safeString($term_id) . "'";

		return $this->selectQuery($sql_select, $this->modelName);

	}

	public function getCourseMembersByCourseSkuId($course_sku_id) {
		$sql_select = "
			SELECT 
				courses_members.course_term_id, courses_members.dropped, courses_members.id, courses_members.member_id, courses_members.note, courses_members.order_sku_id, courses_members.register_date, courses_members.term_id,
				memberships.email,
				member_profiles.fname AS first_name, member_profiles.lname AS last_name,
				member_profiles.addr1 AS address1, member_profiles.addr2 AS address2, member_profiles.city, member_profiles.state, member_profiles.zip,
				member_profiles.phone1,
				NOT ISNULL(members_terms.membership_id) AS is_member,
				skus.name AS sku_name
			FROM `" . $this->tableName . "` courses_members
				LEFT JOIN `" . DatabaseManager::getTable('memberships') . "` memberships ON memberships.id = courses_members.member_id
				LEFT JOIN `" . DatabaseManager::getTable('member_profiles') . "` member_profiles ON member_profiles.membership_id = memberships.id
				LEFT JOIN `" . DatabaseManager::getTable('members_terms') . "` members_terms ON members_terms.membership_id = memberships.id AND members_terms.term_id = courses_members.term_id
				LEFT JOIN `" . DatabaseManager::getTable('order_skus') . "` order_skus ON order_skus.id = members_terms.order_sku_id
				LEFT JOIN `" . DatabaseManager::getTable('skus') . "` skus ON skus.id = order_skus.sku_id
			WHERE courses_members.dropped = 0 AND courses_members.course_term_id = '" . $this->safeString($course_sku_id) . "'
			GROUP BY courses_members.course_term_id, courses_members.dropped, courses_members.id, courses_members.member_id, courses_members.note, courses_members.order_sku_id, courses_members.register_date, courses_members.term_id,
				memberships.email,
				member_profiles.fname, member_profiles.lname,
				member_profiles.addr1, member_profiles.addr2, member_profiles.city, member_profiles.state, member_profiles.zip,
				member_profiles.phone1,
				NOT ISNULL(members_terms.membership_id),
				skus.name
			ORDER BY first_name, last_name";

		return $this->selectQuery($sql_select, $this->modelName);
	}

	public function getNumCourseMembersRegisteredForCourseSkuIds(array $course_term_id, $include_dropped=false) {

		$ids = array_map(
			function($id) {
				return "'" . $this->safeString($id) . "'";
			},
			$course_term_id
		);

		$sql = "SELECT course_term_id, COUNT(course_term_id) as total
			FROM `" . $this->tableName . "` course_members
			WHERE course_term_id IN (" . implode(',', $ids) . ")";

		if (!$include_dropped) {
			$sql .= " AND dropped != 1";
		}

		$sql .= " GROUP BY course_term_id";

		return $this->selectQuery($sql);
	}

	/**
	 *
	 */
	public function dropMembershipFromCourse($membership_id, $course_term_id, $note=null) {
		$sql_command = "
			UPDATE `" . DatabaseManager::getTable('courses_members') . "`
			SET 
				dropped = 1 ";
		if (!is_null($note)) {
			$sql_command .= "
				, note = '" . $this->safeString($note) . "'";
		}
		$sql_command .= "
			WHERE 
				member_id = '" . $this->safeString($membership_id) . "' AND 
				course_term_id = '" . $this->safeString($course_term_id) . "'";
		return $this->commandQuery($sql_command);
	}
}


?>