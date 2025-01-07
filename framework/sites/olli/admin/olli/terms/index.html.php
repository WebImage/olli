<?php

FrameworkManager::loadLogic('academicyear');
FrameworkManager::loadLogic('term');
FrameworkManager::loadStruct('academicyear');

if ($action = Page::get('a')) {
	$academic_year = Page::get('y');
	$academic_year_struct = AcademicYearLogic::getAcademicYearByName($academic_year);
	if (!empty($academic_year_struct->name)) {
		switch ($action) {
			case 'activate':
				AcademicYearLogic::activate($academic_year_struct);
//				echo '<pre>';print_r($academic_year_struct); die(__FILE__ . ':' . __LINE__ . PHP_EOL);
//				die(__FILE__ . ':' . __LINE__ . '<br />' . PHP_EOL);

				break;
			case 'deactivate':
				AcademicYearLogic::deactivate($academic_year_struct);
				break;
		}
	}
}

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

// Note current and next year to ensure these records exist
$required_years = [
	($year = date('Y')) . '-' . ++$year, // This year
	$year . '-' . ++$year // Next year
];
$found_years = [];

$academic_years = AcademicYearLogic::getAllAcademicYears();
$active_years = new ResultSet();
$inactive_years = new ResultSet();

// Sort by active and inactive years
while ($year = $academic_years->getNext()) {
	if (in_array($year->name, $required_years) && !in_array($year->name, $found_years)) $found_years[] = $year->name;

	if ($year->enable == 1) {
		$active_years->add($year);
	} else {
		$inactive_years->add($year);
	}
}

// Add any missing academic years
foreach($required_years as $academic_year) {
	if (!in_array($academic_year, $found_years)) {
		$year = new AcademicYearStruct();
		$year->enable = 0;
		$year->name = $academic_year;
		AcademicYearLogic::create($year);

		if ($year->name == $active_academic_year) {
			$active_years->insert($year);
		} else {
			$inactive_years->insert($year);
		}
	}
}

$dg_active = Page::getControlById('dg_active');
$dg_active->setData($active_years);

$dg_inactive = Page::getControlById('dg_inactive');
$dg_inactive->setData($inactive_years);