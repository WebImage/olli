<?php

header('Content-type: application/json');

if (!Page::isPostBack()) {
	echo json_encode(['success' => false, 'errors' => ['GET requests not supported']]);
	exit;
}

$action = Page::get('action');
$num_credits = Page::get('numcredits');
$description = Page::get('description');
$str_members = Page::get('members', '');
$members = strlen($str_members) > 0 ? explode(',', $str_members) : [];

$errors = [];
if (!is_numeric($num_credits)) $errors[] = 'Number of credits must be numeric';
if (empty($description)) $errors[] = 'Description is required';
if (count($members) == 0) $errors[] = 'At least one user must be selected';

if (count($errors) > 0) {
	echo json_encode(['success' => false, 'errors' => $errors]);
	exit;
}

for($i=0; $i < $num_credits; $i++) {
	foreach ($members as $member_id) {
		$credit                = new CourseCreditStruct();
		$credit->membership_id = $member_id;
		$credit->name          = $description;
		$credit->used          = 0;
		$credit->deleted       = 0;

		CourseCreditLogic::save($credit);
	}
}

echo json_encode(['success' => true]);