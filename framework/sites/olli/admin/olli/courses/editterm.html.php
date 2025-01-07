<?php
ini_set('display_errors', 1); error_reporting(E_ALL);
FrameworkManager::loadLogic('sku');
FrameworkManager::loadLogic('term');
FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('meta');
FrameworkManager::loadStruct('sku');

$course_id = Page::get('cid');
if (empty($course_id)) Page::redirect('index.html');

/** @var SkuStruct $sku_struct */
$sku_struct = Page::getStruct('sku');
/** @var CourseSkuStruct $course_sku_struct */
$course_sku_struct = Page::getStruct('coursesku');
$is_new = (Page::get('new') == 'true');

if (Page::isPostBack()) {

	if (empty($course_sku_struct->term_id)) ErrorManager::addError('Please select a term for this course.');
	else {
		$term_struct = TermLogic::getTermById($course_sku_struct->term_id);
		$sku_struct->name = $term_struct->name . ' ' . $term_struct->academic_year;
	}

	if (strlen($sku_struct->price) == 0) ErrorManager::addError('You must specify a price for this course.');
	else if (!is_numeric($sku_struct->price)) ErrorManager::addError('The price must be a numeric value.');

	if (strlen($course_sku_struct->fee) > 0 && !is_numeric($course_sku_struct->fee)) ErrorManager::addError('The fee must be a numeric value.');
	if (strlen($sku_struct->enable) == 0) $sku_struct->enable = 1;

	if (strlen($sku_struct->stock_qty) > 0 && preg_match('/[^0-9]+/', $sku_struct->stock_qty)) ErrorManager::addError('Class size should be a numeric value.');

	$meta_class = MetaLogic::getMetaClassByName('CourseSku');
	$sku_struct->meta_class_id = $meta_class->id;
	$sku_struct->out_of_stock_visible = 1;
	$sku_struct->product_id = $course_id;
	$sku_struct->ship_enabled = 0;
	$sku_struct->tax_category_id = 0;
	$sku_struct->visible = 1;

	if (!ErrorManager::anyDisplayErrors()) {
		// Default required int fields to zero if not set
		foreach(['stock_qty'] as $var) if (!is_numeric($sku_struct->$var)) $sku_struct->$var = 0;

		$sku_struct = SkuLogic::save($sku_struct);

		$course_sku_struct->object_id = $sku_struct->id;
		$course_sku_struct->disable_registration = ($course_sku_struct->disable_registration == 1) ? $course_sku_struct->disable_registration : 0;
		$course_sku_struct->exclude_free = ($course_sku_struct->exclude_free == 1) ? $course_sku_struct->exclude_free : 0;
		$course_sku_struct->free_member_tuition = ($course_sku_struct->free_member_tuition == 1) ? $course_sku_struct->free_member_tuition : 0;
		$course_sku_struct->free_member_fee = ($course_sku_struct->free_member_fee == 1) ? $course_sku_struct->free_member_fee : 0;
		$course_sku_struct->show_resources = ($course_sku_struct->show_resources == 1) ? $course_sku_struct->show_resources : 0;

		$course_sku_struct->auto_waitlist = ($course_sku_struct->auto_waitlist == 1) ? $course_sku_struct->auto_waitlist : 0;
		$course_sku_struct->using_waitlist = ($course_sku_struct->using_waitlist == 1) ? $course_sku_struct->using_waitlist : 0;
		$course_sku_struct->fee = is_numeric($course_sku_struct->fee) ? $course_sku_struct->fee : 0;

		$course_sku_struct = CourseSkuLogic::save($course_sku_struct);

		Page::redirect('view.html?cid=' . $course_id);
	}

} else {
	if ($term_id = Page::get('t')) {
		$sku_struct = SkuLogic::getSkuById($term_id);
		$course_sku_struct = CourseSkuLogic::getCourseSkuByObjectId($sku_struct->id);
	} else {
		$sku_struct->enable = 1;
	}
}

$course_struct = CourseLogic::getCourseById($course_id);
Page::setTitle(Page::getTitle() . ' for ' . $course_struct->name);

$lbl_course_name = Page::getControlById('lbl_course_name');
$lbl_course_name->setText($course_struct->name);

$max_desc_len = 120;
$course_description = strip_tags($course_struct->description);
if (strlen($course_description) > $max_desc_len) $course_description = substr($course_description, 0, ($max_desc_len-3)) . '...';
$course_description .= ' [ <a href="edit.html?cid=' . $course_struct->id . '">Edit</a> ]';

$lbl_course_description = Page::getControlById('lbl_course_description');
$lbl_course_description->setText($course_description);

/**
 * Set Terms Select Box
 */
$terms = TermLogic::getAllTerms();

$rs_terms = new ResultSet();
while ($term = $terms->getNext()) {
	if ($term->enable == 0 && $term->id != $course_sku_struct->term_id) continue; // If not an active term or the currently assigned term, skip it
	$term_struct = new stdClass();
	$term_struct->id = $term->id;
	$term_struct->name = $term->name . ' (' . $term->academic_year . ')';
	$term_struct->name = $term->academic_year . ' - ' .  $term->name;
	$rs_terms->add($term_struct);
}
$cbo_skus_course_term_id = Page::getControlById('skus_course_term_id');
$cbo_skus_course_term_id->setData($rs_terms);

if ($is_new) {
    NotificationManager::addMessage('Add a term for this course');

    $term = TermLogic::getActiveRegistrationTerm();
    if (!$term) $term = TermLogic::getNextActiveRegistrationTerm();

    if ($term) {
        $course_sku_struct->term_id = $term->id;
    }
}

Page::setStruct('sku', $sku_struct);
Page::setStruct('coursesku', $course_sku_struct);