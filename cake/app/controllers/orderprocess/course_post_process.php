<?php

function course_post_process($order=null,$line_items=null, $li=null) {

	loadModel('Course');
	loadModel('MembersCourses');
	loadModel('Term');
	
	$Course = new Course();
	$MembersCourses = new MembersCourses();
	$Term = new Term();
	$term = $Term->findActiveRegistrationTerm();
	
	$class = $Course->find("Course.product_id = '" . $li['Product']['id'] . "'");
	$course_id = $class['Course']['id'];
	$member_id = $order['Order']['member_id'];
	$term_id = $term['Term']['id'];
	
	$registered = $MembersCourses->find("MembersCourses.course_id = '" . $course_id . "' AND MembersCourses.member_id = '" . $member_id . "'");

	if (empty($registered)) { // Prevents users from being registered twice in the same class
		$register_user = array(
			'member_id' => $member_id,
			'course_id' => $course_id,
			'register_date' => date('Y-m-d'),
			'term_id'=>$term_id
		);
		$MembersCourses->save($register_user);
	}
	
}

?>