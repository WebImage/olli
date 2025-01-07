<?php

FrameworkManager::loadDAO('academicyear');
class AcademicYearLogic {
	public static function getAllAcademicYears() {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->getAllAcademicYears();
	}
	public static function getAcademicYears() {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->getAcademicYears();
	}
	public static function getAcademicYearByName($name) {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->load($name);
	}
	public static function save($academic_year_struct) {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->save($academic_year_struct);
	}

	public static function create($academic_year_struct) {
		$academic_year_dao = new AcademicYearDAO();
		$academic_year_dao->setForceInsert(true);

		return $academic_year_dao->save($academic_year_struct);
	}

	public static function activate($academic_year_struct) {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->setActiveStatus($academic_year_struct, 1);
	}

	public static function deactivate($academic_year_struct) {
		$academic_year_dao = new AcademicYearDAO();
		return $academic_year_dao->setActiveStatus($academic_year_struct, 0);
	}
}