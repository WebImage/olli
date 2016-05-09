<?php

class MembersCourses extends AppModel {
	var $name = 'MembersCourses';
	var $table = 'MembersCourses';
	var $belongsTo = array(
		'Member' => array(
			'name'=>'Member',
			'foreignKey'=>'member_id'
		),
		'Course' => array(
			'name' => 'Course',
			'foreignKey' => 'course_id'
		)
	);
	function findAllByMemberId($id, $columns=null, $sort_order=null) {
		$columns = (empty($columns)) ? '*':$columns;
		$sort_order = (empty($sort_order)) ? '':' ORDER BY ' . $sort_order;
		return $this->query("
			SELECT " . $columns . "
			FROM " . $this->tablePrefix . "members_courses MembersCourses
				LEFT JOIN " . $this->tablePrefix . "members Member ON Member.id = MembersCourses.member_id
				LEFT JOIN " . $this->tablePrefix . "courses Course ON Course.id = MembersCourses.course_id
				LEFT JOIN " . $this->tablePrefix . "products Product ON Product.id = Course.product_id
				LEFT JOIN " . $this->tablePrefix . "terms Term ON Term.id = MembersCourses.term_id
				LEFT JOIN " . $this->tablePrefix . "academic_years AcademicYear ON AcademicYear.id = Term.academic_year_id
			WHERE
				MembersCourses.member_id = '" . $id . "' AND
				MembersCourses.dropped = 0
				" . $sort_order);
		/*
			AcademicYear
				active
				enable
				id
				name
			Courses
				category_id
				course_num
				day
				enable
				facilitator
				fee
				id
				location
				product_id
				session
			MembersCourses
				member_id
				course_id
				id
				register_date
				term_id
			Product
				description
				id
				name
			Term
				academic_year_id
				enable
				id
				name
				registration_start
				registration_end
				term_start
				term_end
		*/
	}
	function dropMemberFromClassTerm($member_id, $course_id, $term_id, $note='') {
		$this->query("
			UPDATE " . $this->tablePrefix . "members_courses
			SET 
				dropped = 1,
				note = '" . str_replace("'", "\'", $note) . "'
			WHERE
				member_id = '" . $member_id . "' AND 
				course_id = '" . $course_id . "' AND 
				term_id = '" . $term_id . "'");
	}
}

?>