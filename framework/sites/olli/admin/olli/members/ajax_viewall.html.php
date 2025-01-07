<?php
FrameworkManager::loadLibrary('db.daosearch');

function normalize_student_phone_number($phone) {
	$phone = preg_replace('/[^0-9]+/', '', $phone);
	if (substr($phone, 0, 1) == 1) $phone = substr($phone, 1);
	if (strlen($phone) == 10) {
		return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6, 4);
	} else if (strlen($phone) == 7) {
		return substr($phone, 0, 3) . '-' . substr($phone, 3, 4);
	} else return $phone;
}


FrameworkManager::loadLogic('membership');
FrameworkManager::loadLogic('memberprofile');

$first_name      = Page::get('first');
$last_name       = Page::get('last');
$email           = Page::get('email');
$course_term_id  = Page::get('coursetermid');
$member_term_id  = Page::get('membertermid');
$membership_type = Page::get('membertype');
$include_archived = Page::get('archived', 0) == 1;

// Save values so that they can be retrieved vy viewall.html.php
SessionManager::set('search_first_name', $first_name);
SessionManager::set('search_last_name', $last_name);
SessionManager::set('search_email', $email);
SessionManager::set('search_course_term', $course_term_id);
SessionManager::set('search_member_term', $member_term_id);
SessionManager::set('search_membership_type', $membership_type);

$dl_member_profiles = Page::getControlById('dl_member_profiles');

$dao = new DataAccessObject();

$search = new DAOSearch('member_profiles');
$search->addJoin(new DAOJoin('memberships', DAOJoin::JOIN_INNER, ['memberships.id' => 'member_profiles.membership_id'], ['email' => 'membership_email', 'username']));

if (!empty($first_name) || !empty($last_name)) {
	$name_group = new DAOSearchGroup();
	if (!empty($first_name)) $name_group->addSearchField(new DAOSearchFieldWildcard('member_profiles', 'fname', $first_name));
	if (!empty($last_name)) $name_group->addSearchField(new DAOSearchFieldWildcard('member_profiles', 'lname', $last_name));
	$search->addSearchField($name_group);
}

if (!empty($email)) {
	$user_group = new DAOSearchOrGroup();
	$user_group->addSearchField(new DAOSearchFieldWildcard('memberships', 'email', $email));
	$user_group->addSearchField(new DAOSearchFieldWildcard('memberships', 'username', $email));
	$search->addSearchField($user_group);
}

$archive_days = ConfigurationManager::get('days', 'archive');
if (!$include_archived && !empty($archive_days)) {
	$archive_date = date('Y-m-d H:i:s', strtotime(sprintf('-%d years', $archive_days)));
	$search->addSearchField(new DAOSearchFieldLessThan('memberships', 'last_login', $archive_date));
}

$filter_membership_ids = null;

/**
 * Filter users by course term enrollment
 */
if (!empty($course_term_id)) {
	$search_course_registrations = new DAOSearch('courses_members');
	$search_course_registrations->addSelect('member_id');
	$search_course_registrations->addSearchField(new DAOSearchField('courses_members', 'term_id', $course_term_id));
	$search_course_registrations->addSearchField(new DAOSearchField('courses_members', 'dropped', 0));
	$results = $dao->search($search_course_registrations);

	$course_term_member_ids = [];
	foreach($results as $result) {
		$course_term_member_ids[] = $result->member_id;
	}
	if ($filter_membership_ids === null) {
		$filter_membership_ids = $course_term_member_ids;
	} else {
		$filter_membership_ids = array_intersect($filter_membership_ids, $course_term_member_ids);
	}
}

/**
 * Filter users by membership types and periods
 */
if (!empty($membership_type) || !empty($member_term_id)) {

	$search_memberships = new DAOSearch('members_terms');
	$search_memberships->addSelect('membership_id');
	$search_memberships->addJoin(new DAOJoin('order_skus', 'INNER', ['order_skus.id' => 'members_terms.order_sku_id']));
	if (!empty($membership_type)) $search_memberships->addSearchField(new DAOSearchField('order_skus', 'sku_id', $membership_type));
	if (!empty($member_term_id)) $search_memberships->addSearchField(new DAOSearchField('members_terms', 'term_id', $member_term_id));
	$results = $dao->search($search_memberships);

	$term_member_ids = [];
	foreach($results as $result) {
		$term_member_ids[] = $result->membership_id;
	}

	if ($filter_membership_ids === null) {
		$filter_membership_ids = $term_member_ids;
	} else {
		$filter_membership_ids = array_intersect($filter_membership_ids, $term_member_ids);
	}
}

$member_profiles = new ResultSet();

if (is_array($filter_membership_ids)) $search->addSearchField(new DAOSearchFieldValues('member_profiles', 'membership_id', $filter_membership_ids));

if ($filter_membership_ids === null || count($filter_membership_ids) > 0) {
	$member_profiles = $dao->search($search);
}

$membership_ids  = [];

while ($member = $member_profiles->getNext()) {
	$membership_ids[] = $member->membership_id;
}

$credit_search = new DAOSearch('course_credits');
$credit_search->addSelect('membership_id');
$credit_search->addSelect('COUNT(*) AS total');
$credit_search->addSearchField(new DAOSearchFieldValues('course_credits', 'membership_id', $membership_ids));
$credit_search->addSearchField(new DAOSearchField('course_credits', 'deleted', 0));
$credit_search->addSearchField(new DAOSearchField('course_credits', 'used', 0));
$credit_search->addGroup('course_credits', 'membership_id');
$credit_results = $dao->search($credit_search);

$credit_lookup = new \WebImage\Core\Dictionary();
foreach($credit_results as $result) {
	$credit_lookup->set($result->membership_id, $result->total);
}

while ($member = $member_profiles->getNext()) {
	$member->num_credits = $credit_lookup->isDefined($member->membership_id) ? $credit_lookup->get($member->membership_id) : 0;
	$member->phone1_formatted = normalize_student_phone_number($member->phone1);
}

header('Content-type: application/json');
echo json_encode($member_profiles->getAll());
exit;