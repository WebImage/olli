<?php

FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('coursemember');

if (!$course_sku_id = Page::get('t')) { // t = term, as in the specific course sku (semester for a course)
	Page::redirect( ConfigurationManager::get('DIR_WS_ADMIN_HOME') );
}

$course_sku = CourseLogic::getCourseSkuBySkuId($course_sku_id);
Page::setTitle($course_sku->course_name . ' - ' . $course_sku->name);
Page::set('product_id', $course_sku->product_id); // Used for redirecting back to course details

$action = Page::get('action');

if ($action == 'dropstudent') {
	$membership_id = Page::get('membershipid');
	CourseMemberLogic::dropMembershipFromCourse($membership_id, $course_sku_id, 'Dropped via admin ' . date('m/d/Y H:i:s'));
	NotificationManager::addMessage('This student has been dropped from the selected course.');
}

$lbl_students_header = Page::getControlById('lbl_students_header');
$lbl_students_description = Page::getControlById('lbl_students_description');
$lbl_students_header->setText($course_sku->course_name);
$lbl_students_description->setText($course_sku->name);

$rs_course_members = CourseMemberLogic::getCourseMembersByCourseSkuId($course_sku_id);
$lbl_total_enrolled = Page::getControlById('lbl_total_enrolled');
$lbl_total_enrolled->setText($rs_course_members->getCount());

// Initialize membership types for statistics
$membership_types = array(
	'Non-member' => 0
);

while ($student = $rs_course_members->getNext()) {

	if (!empty($student->first_name) && !empty($student->last_name)) {
		$student->student_name = $student->first_name . ' ' . $student->last_name;
	} else {
		$student->student_name = 'Name not available';
	}

	$membership_type = (empty($student->sku_name)) ? 'Non-member': $student->sku_name;
	if (!isset($membership_types[$membership_type])) $membership_types[$membership_type] = 0;
	$membership_types[$membership_type] ++;

	if (empty($student->email)) $student->email = '';
	if (empty($student->phone1)) $student->phone1 = '';
	else {
		$student->phone1 = preg_replace('/[^0-9]/', '', $student->phone1);
		if (strlen($student->phone1) == 11 && substr($student->phone1, 0, 1) == 1) $student->phone1 = substr($student->phone1, 1);
		if (strlen($student->phone1) == 10) $student->phone1 = '(' . substr($student->phone1, 0, 3) . ') ' . substr($student->phone1, 3, 3) . '-' . substr($student->phone1, 6, 4);
	}

	if ($student->is_member == 0) $student->sku_name = '';

	$rs_course_members->setAt($rs_course_members->getCurrentIndex(), $student);
}

// Prepare member type stats data set
$rs_member_types = new ResultSet();
$chart_titles = array();
$chart_data = array();
$colors = array('A1BE4A', '63752B', 'C9DC8B');
$color_index = -1;
foreach($membership_types as $type=>$num_enrolled) {
	$color_index ++;
	if ($color_index > (count($colors)-1)) $color_index = 0;

	$row = new stdClass();
	$row->type = $type;
	$row->num_enrolled = $num_enrolled;
	$row->color = $colors[$color_index];
	$rs_member_types->add($row);
	array_push($chart_titles, $type);
	array_push($chart_data, $num_enrolled);
}

$dl_member_types = Page::getControlById('dl_member_types');
$dl_member_types->setData($rs_member_types);
if (count($chart_data) < count($colors)) $colors = array_slice($colors, 0, count($chart_data));

$chart_member_types = Page::getControlById('chart_member_types');
$chart_member_types->setText('<img src="http://chart.apis.google.com/chart?cht=p&chd=t:' . urlencode(implode(',', $chart_data)) . '&chs=234x70&chl=' . urlencode(implode('|', $chart_titles)) . '&chco=' . implode(',', $colors) . '&chf=bg,s,ffffff00" border="0" width="234" height="70" />');

// Set Students
$dg_students = Page::getControlById('dg_students');
$dg_students->setData($rs_course_members);

if (Page::get('export') == 1) {
	$lines = array();
	$field_headers = array('Last', 'First', 'Phone', 'Email', 'Address 1', 'Address 2', 'City', 'State', 'Zip', 'Member Type', 'Date Registered');
	$lines[] = 'Course Name:,' . $course_sku->course_name;
	$lines[] = implode(',', $field_headers);
	while ($member = $rs_course_members->getNext()) {

		$fields = array();
		$fields[] = $member->last_name;
		$fields[] = $member->first_name;
		$fields[] = $member->phone1;
		$fields[] = $member->email;
		$fields[] = $member->address1;
		$fields[] = $member->address2;
		$fields[] = $member->city;
		$fields[] = $member->state;
		$fields[] = $member->zip;
		$fields[] = $member->sku_name;
		$fields[] = $member->register_date;

		$lines[] = implode(',', $fields);
	}

	$output = implode("\r\n", $lines);

	FrameworkManager::loadLibrary('file.filedownload');
	$file_download = CWI_FILE_FileDownload::initWithFileContents($output, 'CourseExport-' . $course_sku_id . '.csv');
	#$file_download->setMimeType('application/vnd.ms-excel');
	$file_download->forceDownload();
	exit;
}

$export_link = Page::getControlById('export_link');
$export_link->setText('index.html?t=' . $course_sku_id . ' &export=1');

?>