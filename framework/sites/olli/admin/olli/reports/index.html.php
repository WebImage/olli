<?php
define('MEMBER_TYPE_STANDARD', 'Standard');
define('GOOGLE_CHART_PIE', 'p3');
define('GOOGLE_CHART_BAR', 'bvg');

// Get required logic
FrameworkManager::loadLogic('term');

if (!$term_id = Page::get('termid')) {
	if ($term = TermLogic::getActiveRegistrationTerm()) {
		$term_id = $term->id;
		Page::set('termid', $term_id);
	}
}
$filter = Page::get('filter');

/**
 * Setup Term dropdown
 */
$rs_terms = TermLogic::getCurrentAndPreviousRegistrationTerms();
$rs_terms_dropdown = new ResultSet();
while ($term = $rs_terms->getNext()) {
	$term->name = $term->academic_year . ' - ' . $term->name;
	$rs_terms_dropdown->insert($term);
	#$rs_terms->setAt($rs_terms->getCurrentIndex(), $term);
}
$cbo_terms = Page::getControlById('termid');
$cbo_terms->setData($rs_terms_dropdown);

/**
 * Setup filter dropdown
 */
$cbo_filter = Page::getControlById('filter');
$cbo_filter->setData( ResultSetHelper::buildResultSetFromArray(array(
	'active' => 'Active Only',
	'inactive' => 'Inactive Only'
	)) );
/**
 * Get statistics for member vs. non-members
 */
 
// Data Object
$dao = new DataAccessObject();
$rs_term_members = new ResultSet();

/**
 * Build Statistics for PLUM Memberships
 */
$sql_select = "
	SELECT 
		t.*,
		p.name AS product_name,
		s.name AS sku_name,
		m.email,
		mp.addr1 AS address1, mp.addr2 AS address2, mp.city, mp.state, mp.zip, mp.fname, mp.lname, mp.phone1
	FROM ollicms_members_terms t
		LEFT JOIN ollicms_order_skus os ON os.id = t.order_sku_id
		LEFT JOIN ollicms_skus s ON s.id = os.sku_id
		LEFT JOIN ollicms_products p ON p.id = s.product_id
		LEFT JOIN ollicms_memberships m ON m.id = t.membership_id
		LEFT JOIN ollicms_member_profiles mp ON mp.membership_id = t.membership_id
	WHERE t.term_id = '" . $term_id . "'
	ORDER BY s.sortorder, mp.fname, mp.lname";
// Query statistics
$query_members = $dao->selectQuery($sql_select);

$term_members = array();

$duplicate_ids = array(); // Keep track of duplicate memberships so that we can display a warning

while ($member = $query_members->getNext()) {
	if (isset($term_members[$member->membership_id])) {
		array_push($duplicate_ids, $member->membership_id);
	} else {
		$term_members[$member->membership_id] = new stdClass();
		
		$term_members[$member->membership_id]->term_id		= $member->term_id;
		
		$term_members[$member->membership_id]->membership_id	= $member->membership_id;
		$term_members[$member->membership_id]->membership_type	= $member->sku_name;
		$term_members[$member->membership_id]->name		= $member->fname . ' ' . $member->lname;
		
		$term_members[$member->membership_id]->first_name	= $member->fname;
		$term_members[$member->membership_id]->last_name	= $member->lname;
		$term_members[$member->membership_id]->address1		= $member->address1;
		$term_members[$member->membership_id]->address2		= $member->address2;
		$term_members[$member->membership_id]->city		= $member->city;
		$term_members[$member->membership_id]->state		= $member->state;
		$term_members[$member->membership_id]->zip		= $member->zip;
		$term_members[$member->membership_id]->phone1		= $member->phone1;
		
		$term_members[$member->membership_id]->email		= $member->email;
		$term_members[$member->membership_id]->num_courses	= 0;
		
		$rs_term_members->add($term_members[$member->membership_id]);	
	}
}
if (count($duplicate_ids)> 0) ErrorManager::addError('The following membership ids appear to have duplicate memberships for this term: ' . implode(', ', $duplicate_ids) . '.  For the sake of this report, only the original record is kept.');

/**
 * Check currently registered courses for students that are registered for a course, but who are not associated with a membership.  These students are "Standard" members
 */

$sql_select = "
	SELECT 
		m.member_id,
		mbr.email,
		mp.addr1 AS address1, mp.addr2 AS address2, mp.city, mp.state, mp.zip, mp.fname, mp.lname, mp.phone1,
		COUNT(m.member_id) AS num_courses
	FROM ollicms_courses_members m 
		LEFT JOIN ollicms_memberships mbr ON mbr.id = m.member_id
		LEFT JOIN ollicms_member_profiles mp ON mp.membership_id = m.member_id
	WHERE m.term_id = '" . $term_id . "' AND m.dropped = 0 
	GROUP BY m.member_id, mp.fname, mp.lname
	ORDER BY mp.fname, mp.lname";
// Execute query
$query_users = $dao->selectQuery($sql_select);	

while ($user = $query_users->getNext()) {

	// Check if user is a member
	if (isset($term_members[$user->member_id])) {
		$term_members[$user->member_id]->num_courses += $user->num_courses;
	} else {
		$term_members[$user->member_id] = new stdClass();
		$term_members[$user->member_id]->membership_id		= $user->member_id;
		$term_members[$user->member_id]->membership_type	= MEMBER_TYPE_STANDARD;
		$term_members[$user->member_id]->email			= $user->email;
		$term_members[$user->member_id]->name			= $user->fname . ' ' . $user->lname;
		$term_members[$user->member_id]->num_courses		= $user->num_courses;
		
		$term_members[$user->member_id]->first_name		= $user->fname;
		$term_members[$user->member_id]->last_name		= $user->lname;
		$term_members[$user->member_id]->address1		= $user->address1;
		$term_members[$user->member_id]->address2		= $user->address2;
		$term_members[$user->member_id]->city			= $user->city;
		$term_members[$user->member_id]->state			= $user->state;
		$term_members[$user->member_id]->zip			= $user->zip;
		$term_members[$user->member_id]->phone1			= $user->phone1;
		
		$rs_term_members->add($term_members[$user->member_id]);
	}
}

/**
 * Calculate stats
 **/
$temp_term_members = new ResultSet();
$member_type_stats = array(MEMBER_TYPE_STANDARD => array('num_students' => 0, 'num_courses' => 0, 'avg_courses_per_student' => 'N/A'));
	
while ($member = $rs_term_members->getNext()) {
	if ( ! isset($member_type_stats[$member->membership_type])) {
		$member_type_stats[$member->membership_type] = array(
			'num_students' => 0,
			'num_courses' => 0,
			'avg_courses_per_student' => 'N/A'
		);
	}
	
	// Apply the appropriate filter
	if (
		empty($filter) ||
		($filter == 'active' && $member->num_courses > 0)  ||
		($filter == 'inactive' && $member->num_courses == 0)
	) {
		$temp_term_members->add($member);

		$stats = &$member_type_stats[$member->membership_type];
		$num_students = &$stats['num_students'];
		$num_courses = &$stats['num_courses'];
		$avg = &$stats['avg_courses_per_student'];
		$num_students ++;
		$num_courses += $member->num_courses;
		$avg = round($num_courses / $num_students, 2);
	}
}
$rs_term_members = $temp_term_members;

$chart_data_array = array();
$chart_label_array = array();

$chart_mem_type_data = array();
$chart_mem_type_label = array();

$rs_stats = new ResultSet();

foreach($member_type_stats as $member_type=>$stats) {
	// Membership Pie Chart
	array_push($chart_label_array, $member_type . ' (' . $stats['num_students'] . ')');
	array_push($chart_data_array, $stats['num_students']);
	
	// Course Average Chart
	array_push($chart_mem_type_label, $member_type . '(' . $stats['avg_courses_per_student'] . ' per student)');
	array_push($chart_mem_type_data, $stats['avg_courses_per_student']);

	// Course Average Table
	$stat = new stdClass;
	$stat->member_type = $member_type;
	$stat->num_students = $stats['num_students'];
	$stat->num_courses = $stats['num_courses'];
	$stat->avg = $stats['avg_courses_per_student'];
	$rs_stats->add($stat);
}
$ctl_summary = Page::getControlById('dg_summary');
if ($ctl_summary) $ctl_summary->setData($rs_stats);

/**
 * Membership Pie Chart
 */
$chart_data = implode(',', $chart_data_array);
$chart_labels = implode('|', $chart_label_array);

$member_nonmember_chart = &Page::getControlById('member_nonmember_chart');
if (count($chart_data_array) > 0) {
	$member_nonmember_chart->setText('<img src="http://chart.apis.google.com/chart?cht=' . GOOGLE_CHART_PIE . '&chd=t:' . $chart_data . '&chs=500x180&chl=' . $chart_labels . '&chco=19607f&chf=bg,s,ffffff00" border="0" width="500" height="180" />');
} else {
	$member_nonmember_chart->setText('No chart available.  Select a different term.');
}
/**
 * Avg Courses Bar Chart
 */
$chart_data = implode(',', $chart_mem_type_data);
$chart_labels = implode('|', array_map(function($label) {return urlencode($label);}, $chart_mem_type_label));

$avg_courses_chart = Page::getControlById('avg_courses_chart');
if (count($chart_mem_type_data) > 0) {
	$avg_courses_chart->setText('<img src="http://chart.apis.google.com/chart?cht=' . GOOGLE_CHART_PIE . '&chd=t:' . $chart_data . '&chs=600x180&chma=0,0,0,0&chl=' . $chart_labels . '&chco=19607f&chf=bg,s,ffffff00" border="0" />');
} else {
	$avg_courses_chart->setText('No chart available.  Select a different term.');
}

$dg_members = &Page::getControlById('dg_members');
$dg_members->setData($rs_term_members);

$export = Page::get('export');

if ($export) {
	$lines = array();

	$export_file_name = '';

	if ($export == 'studentreport') {

		$field_headers = array('Last', 'First', 'Phone', 'Email', 'Address 1', 'Address 2', 'City', 'State', 'Zip', 'Registered Courses', 'Membership Type');
		$lines[] = implode(',', $field_headers);

		while ($member = $rs_term_members->getNext()) {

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
			$fields[] = $member->num_courses;
			$fields[] = $member->membership_type;
			
			$lines[] = implode(',', $fields);
		}

		$export_file_name = 'TermExport-' . $term_id . '.csv';

	} else if ($export == 'avgcourses') {

		$field_headers = array('Membership Type', 'Students', 'Courses', 'Average');
		$lines[] = implode(',', $field_headers);

		while ($stat = $rs_stats->getNext()) {
			$fields = array();
			$fields[] = $stat->member_type;
			$fields[] = $stat->num_students;
			$fields[] = $stat->num_courses;
			$fields[] = $stat->avg;

			$lines[] = implode(',', $fields);
		}

		$export_file_name = 'AvgCourses-' . $term_id . '.csv';

	} else {
		die('Unsupported export');
	}

	$output = implode("\r\n", $lines);
	
	FrameworkManager::loadLibrary('file.filedownload');
	$file_download = CWI_FILE_FileDownload::initWithFileContents($output, $export_file_name);
	#$file_download->setMimeType('application/vnd.ms-excel');
	$file_download->forceDownload();
	exit;

}
#echo 'Total Users: ' . $count_users . '<br />';
#echo 'Total Members: ' . $count_members . '<br />';
#echo '<div align="center" style="background-color:#fafafa;width:400px;border:1px solid #000;"></div>';
