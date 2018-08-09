<?php

class CourseWaitlistDAO extends DataAccessObject {
	var $updateFields = array('course_term_id', 'created', 'created_by', 'email', 'member_id', 'name', 'status', 'phone');
	var $modelName = 'CourseWaitlistStruct';

	public function __construct() {
		$this->tableName = DatabaseManager::getTable('course_waitlist');
	}

	public function getCourseWaitlistUserByEmail($course_term_id, $email) {
		return $this->selectQuery("SELECT * 
				FROM `" . $this->tableName . "`
				WHERE email = '" . $this->safeString($email) . "'", $this->modelName)
			->getAt(0);
	}

	public function getCourseWaitlistUserByMemberId($course_term_id, $member_id) {
		return $this->selectQuery(
				"SELECT * 
				FROM `" . $this->tableName . "`
				WHERE course_term_id = '" . $course_term_id . "' AND 
				member_id = '" . $this->safeString($member_id) . "'",
			$this->modelName)
			->getAt(0);
	}

	public function getCourseWaitlistByCourseTermId($course_term_id) {
		return $this->selectQuery(
			"SELECT * 
				FROM `" . $this->tableName . "`
				WHERE course_term_id = '" . $this->safeString($course_term_id) . "'
				ORDER BY created",
			$this->modelName);
	}

	public function getNumCourseWaitlistByCourseTermIds(array $course_term_ids) {
		$ids = array_map(
			function($id) {
				return "'" . $this->safeString($id) . "'";
			},
			$course_term_ids
		);

		return $this->selectQuery(
			"SELECT course_term_id, COUNT(course_term_id) AS total
				FROM `" . $this->tableName . "`
				WHERE course_term_id IN (" . implode(', ', $ids) . ")
				GROUP BY course_term_id");
	}
}