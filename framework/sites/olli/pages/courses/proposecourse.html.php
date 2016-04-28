<?php

if (Page::isPostBack()) {

	$course_description	= Page::get('description');
	$person_contact		= Page::get('contact');
	$person_email		= Page::get('email');
	$person_phone		= Page::get('phone');
	
	$course_description	= Page::get('description');
	$course_structure	= Page::get('structure');
	$course_experience	= Page::get('experience');
	$course_equipment	= Page::get('equipment');
	$course_maxstudents	= Page::get('maxstudents');
	$course_dates		= Page::get('dates');
	
	if (empty($person_contact)) ErrorManager::addError('Please enter your name.');
	if (empty($person_email) && empty($person_phone)) ErrorManager::addError('Please enter an email address or phone number that we can use to follow up with you.');
	
	if (empty($course_description)) ErrorManager::addError('Please enter a brief (2-3) description.');
	if (empty($course_structure)) ErrorManager::addError('Please describe the structure for this course.');
	if (empty($course_experience)) ErrorManager::addError('Please enter your experience in the proposed topic area.');
	
	if (!ErrorManager::anyDisplayErrors()) {
		$message  = "Course proposal submitted on " . date("F d, Y") . " at " . date("H:i:s") . "\r\n\r\n";
		$message .= "============================================================\r\n";
		$message .= "CONTACT INFORMATION:\r\n";
		$message .= "============================================================\r\n";
		$message .= "\r\n";
		$message .= "Name: " . $person_contact . "\r\n";
		$message .= "Email: " . $person_email . "\r\n";
		$message .= "Phone: " . $person_phone . "\r\n";
		$message .= "\r\n";
		$message .= "============================================================\r\n";
		$message .= "PROPOSED COURSE:\r\n";
		$message .= "============================================================\r\n";
		$message .= "\r\n";
		$message .= "QUESTION:\r\n";
		$message .= "Please briefly describe (2-3 sentence) what you would like to offer as an educational session:\r\n" ;
		$message .= "\r\n";
		$message .= "ANSWER:\r\n";
		$message .= $course_description . "\r\n";
		$message .= "\r\n";
		$message .= "------------------------------------------------------------\r\n";
		$message .= "QUESTION:\r\n";
		$message .= "What is the structure of your educational session? ( e.g., # sessions, lecture, lecture &amp; discussion, hands-on instruction, field trip, bus trip, travel program):\r\n";
		$message .= "ANSWER:\r\n";
		$message .= $course_structure . "\r\n";
		$message .= "\r\n";
		$message .= "------------------------------------------------------------\r\n";
		$message .= "\r\n";
		$message .= "QUESTION:\r\n";
		$message .= "Please tell us about your experience in the proposed topic area.\r\n";
		$message .= "\r\n";
		$message .= "ANSWER:\r\n";
		$message .= $course_experience . "\r\n";
		$message .= "\r\n";
		$message .= "------------------------------------------------------------\r\n";
		$message .= "\r\n";
		$message .= "QUESTION:\r\n";
		$message .= "Are specific supplies, materials, facility rentals, and/or equipment needed? (Books, audio-visual equipment, conference room, classroom, art supplies, other)\r\n";
		$message .= "\r\n";
		$message .= "ANSWER:\r\n";
		$message .= $course_equipment . "\r\n";
		$message .= "\r\n";
		$message .= "------------------------------------------------------------\r\n";
		$message .= "\r\n";
		$message .= "QUESTION:\r\n";
		$message .= "What is the maximum number of students that you would suggest for this offering?\r\n";
		$message .= "\r\n";
		$message .= "ANSWER:\r\n";
		$message .= $course_maxstudents . "\r\n";
		$message .= "\r\n";
		$message .= "------------------------------------------------------------\r\n";
		$message .= "\r\n";
		$message .= "QUESTION:\r\n";
		$message .= "Please let us know what date(s) and time(s) you would prefer to deliver this class and let us know when you cannot deliver the class.\r\n";
		$message .= "ANSWER:\r\n";
		$message .= $course_dates . "\r\n";
		$message .= "\r\n";
		$message .= "------------------------------------------------------------\r\n";

		mail('michele_crompton@csumb.edu', 'Course Proposal Submission', $message, 'From:system@php.csumb.edu');
		Page::redirect('proposecoursethankyou.html');
	}
}

?>