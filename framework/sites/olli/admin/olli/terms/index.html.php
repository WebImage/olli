<?php

FrameworkManager::loadLogic('academicyear');
FrameworkManager::loadLogic('term');
FrameworkManager::loadStruct('academicyear');

if ($action = Page::get('a')) {
	$academic_year = Page::get('y');
	$academic_year_struct = AcademicYearLogic::getAcademicYearByName($academic_year);
	if (!empty($academic_year_struct->name)) {
		switch ($action) {
			case 'makeactive':
				$academic_year_struct->enable = 1;
				AcademicYearLogic::save($academic_year_struct);
				
				break;
			case 'makeinactive':
				$academic_year_struct->enable = 0;
				AcademicYearLogic::save($academic_year_struct);
				break;
		}
	}
}

$academic_years = AcademicYearLogic::getAllAcademicYears();

$active_academic_year = 0;
if ($active_term = TermLogic::getActiveRegistrationTerm()) {
	$active_academic_year = $active_term->academic_year;
} else if ($active_term = TermLogic::getActiveTerm()) {
	$active_academic_year = $active_term->academic_year;
} else if ($active_term = TermLogic::getNextActiveTerm()) {
	$active_academic_year = $active_term->academic_year;
} else if ($active_term = TermLogic::getNextActiveRegistrationTerm()) {
	$active_academic_year = $active_term->academic_year;
}

$active_years = new ResultSet();
$inactive_years = new ResultSet();

// Sort by active and inactive years
while ($year = $academic_years->getNext()) {
	#if ($year->enable == 1) {
	if ($year->name == $active_academic_year) {
		$active_years->add($year);
	} else {
		$inactive_years->add($year);
	}
}

$dg_active = &Page::getControlById('dg_active');
$dg_active->setData($active_years);

$dg_inactive = &Page::getControlById('dg_inactive');
$dg_inactive->setData($inactive_years);

?>