<?php

FrameworkManager::loadLogic('term');

if ($action = Page::get('a')) {
	switch ($action) {
		case 'delete':
			$term_id = Page::get('t');
			if ($term = TermLogic::getTermById($term_id)) {
				$term->enable = 0;
				TermLogic::save($term);
				NotificationManager::addMessage($term->name . ' was successfully removed.');
			}
			break;
	}
}

$year = Page::get('y');
if (empty($year) || !preg_match('/[0-9]{4}-[0-9]{4}/', $year)) Page::redirect('index.html');

Page::setTitle('Semesters for ' . $year);
 
$terms = TermLogic::getTermsByAcademicYear($year);

if ($terms->getCount() > 0) {
	$dg_terms = &Page::getControlById('dg_terms');
	$dg_terms->setData($terms);
} else {
	$lbl_noterms = &Page::getControlById('lbl_noterms');
	$lbl_noterms->visible(true);
}

?>