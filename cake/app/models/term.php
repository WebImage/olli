<?php

class Term extends AppModel {
	var $name = 'Term';
	var $belongsTo = array('AcademicYear'=>array(
		'name'=>'AcademicYear',
		'foreignKey'=>'academic_year_id'
		));
	function findAllActive() {
		return $this->findAll('Term.enable = 1 AND AcademicYear.enable = 1', null, 'Term.term_start');
	}
	function findAllByAcademicYearID($academic_year_id) {
		return $this->findAll('Term.enable = 1 AND AcademicYear.enable = 1 AND AcademicYear.id='.$academic_year_id, null, 'Term.term_start');
	}
	function findActiveTerm() {
		/*
		AcademicYear.active is no longer used because it can be determined by looking at Term.term_start & Term.term_end versus the current date (date())
		return $this->find("
			Term.enable = 1 AND 
			AcademicYear.enable = 1 AND 
			AcademicYear.active = 1 AND 
			Term.term_start <= '" . date('Y-m-d H:i:s') . "' AND
			Term.term_end >= '" . date('Y-m-d H:i:s') . "'");
		*/
		return $this->find("
			Term.enable = 1 AND 
			AcademicYear.enable = 1 AND 
			Term.term_start <= '" . date('Y-m-d H:i:s') . "' AND
			Term.term_end >= '" . date('Y-m-d H:i:s') . "'");
	}
	function findActiveRegistrationTerm() {
		/*
		AcademicYear.active is no longer used because it can be determined by looking at Term.term_start & Term.term_end versus the current date (date())
		return $this->find("
			Term.enable = 1 AND 
			AcademicYear.enable = 1 AND 
			AcademicYear.active = 1 AND 
			Term.registration_start <= '" . date('Y-m-d H:i:s') . "' AND
			Term.registration_end >= '" . date('Y-m-d H:i:s') . "'");
		*/
		return $this->find("
			Term.enable = 1 AND 
			AcademicYear.enable = 1 AND 
			Term.registration_start <= '" . date('Y-m-d H:i:s') . "' AND
			Term.registration_end >= '" . date('Y-m-d H:i:s') . "'");

	}
	
	function findNextActiveTerm() {
		$active = $this->findActiveTerm();
		$active_end = $active['Term']['term_end'];
		return $this->find("
			Term.enable = 1 AND 
			AcademicYear.enable = 1 AND 
			Term.term_start >= '" . $active_end . "'", null, 'Term.term_start');
	}
	
	function findNextActiveTermInAcademicYear() {
		$active = $this->findActiveTerm();
		$active_end = $active['Term']['term_end'];
		$academic_year_id = $active['Term']['academic_year_id'];
		return $this->find("
			Term.enable = 1 AND 
			AcademicYear.enable = 1 AND 
			Term.term_start >= '" . $active_end . "' AND
			Term.academic_year_id = '" . $academic_year_id . "'
			", null, 'Term.term_start');
	}
	
	function findNextActiveRegistrationTerm() {
		$active = $this->findActiveRegistrationTerm();
		$active_end = $active['Term']['registration_end'];
		return $this->find("
			Term.enable = 1 AND 
			AcademicYear.enable = 1 AND 
			Term.registration_start >= '" . $active_end . "'", null, 'Term.registration_end');
	}

}

?>