<?php

/**
 * Created 7/7/2009 by Robert Jones II 
 * Copyright (c) 2009 Corporate Web Image, Inc.
 */
class CourseControl extends WebControl {
	function __construct($init_array) {
		parent::__construct($init_array);
	}
	
	function prepareContent() {
		FrameworkManager::loadLogic('course');
		
		$courses = CourseLogic::getActiveRegistrationCourses();

		if ($courses->getCount() == 0) {
			$this->setRenderedContent('<p>There are not currently courses available for registration.  Please check back shortly.');
			return false;
		} else {
			FrameworkManager::loadControl('datalist');

			while ($course = $courses->getNext()) {
				$url_friendly_course_name = strtolower(preg_replace('/[^a-z]+/i', '-', $course->course_name));
				if (substr($url_friendly_course_name, 0, 1) == '-') $url_friendly_course_name = substr($url_friendly_course_name, 1);
				if (substr($url_friendly_course_name, -1) == '-') $url_friendly_course_name = substr($url_friendly_course_name, 0, -1);
				$course->course_details_link = ConfigurationManager::get('DIR_WS_HOME') . 'courses/view/' . $url_friendly_course_name . '-' . $course->sku_id . '.html';
				$courses->setAt($courses->getCurrentIndex(), $course);
			}
			
			$dl = new DataListControl();
			
			#$dl->setHeaderTemplate('<table cellspacing="0" cellpadding="0" border="0" width="100%">');
			/*
			$dl->setHeaderTemplate('<table cellspacing="0" cellpadding="0" border="0" class="datagrid" width="100%">
				<tr><th colspan="2">Course Name</th></tr>');
			$dl->addItemTemplateByHtml('
				<tr>
					<td><a href="<Data field="course_details_link" />"><Data field="course_name" /></a></td>
					<td><Data field="day_info" /></td>
				</tr>
			');
			$dl->addItemTemplateByHtml('
				<tr>
					<td class="even"><a href="<Data field="course_details_link" />"><Data field="course_name" /></a></td>
					<td class="even"><Data field="day_info" /></td>
				</tr>
			');
			*/
			$dl->addItemTemplateByHtml('
				<p class="class-listing"><a href="<Data field="course_details_link" />"><Data field="course_name" /></a><br />
				<Data field="day_info" /></p>
			');
			$dl->addItemTemplateByHtml('
				<p class="class-listing-alt"><a href="<Data field="course_details_link" />"><Data field="course_name" /></a><br />
				<Data field="day_info" /></p>
			');
			#$dl->setFooterTemplate('</table>');
			
#var $created, $created_by, $day_info, $facilitator, $fee, $id, $location, $object_id, $term_id, $updated, $updated_by;
// Optional
#var $code, $name, $price; // Sku
#var $term_name; // Terms
#var $academic_year; // AcademicYear
#var $course_code, $course_created, $course_created_by, $course_description, $course_enable, $course_id, $course_name, $course_updated, $course_updated_by; // Course


			$dl->setData($courses);
			$this->setRenderedContent($dl->render());
		}
	}
}

?>