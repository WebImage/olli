<?php

FrameworkManager::loadDAO('academicyear');
class AcademicYearLogic {
	function getAllAcademicYears() {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->getAllAcademicYears();
	}
	function getAcademicYearByName($name) {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->load($name);
	}
	function save($academic_year_struct) {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->save($academic_year_struct);
	}
}

?>