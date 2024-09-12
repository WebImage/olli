<?php

class CourseResourceListControl extends WebControl
{
	public function prepareContent()
	{
		$courses = CourseLogic::getActiveRegistrationCoursesWithResources();

		$output = '';

		if (count($courses) == 0) {
			$output .= '<p>There is not currently any course information available.</p>';
		} else {
//			$output .= '<p>Select the course that you are enrolled in below to view all the info for that course.</p>';

			foreach ($courses as $course) {
				$output .= '<p><a href="/courses/resources/view.html?c=' . $course->sku_id . '">' . htmlentities($course->course_name) . '</a></p>';
			}
		}

		$this->setRenderedContent($output);
	}
}