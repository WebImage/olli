<?php

/**
 * DataAccessObject for Terms
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/12/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('term');

class TermDAO extends DataAccessObject {
	var $modelName = 'TermStruct';
	var $updateFields = array('academic_year','enable','name','registration_start','registration_end','term_start','term_end');
	function TermDAO() {
		$this->tableName = DatabaseManager::getTable('terms');
	}
	
	function getTermsByAcademicYear($academic_year) {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE enable = 1 AND academic_year = '" . $this->safeString($academic_year) . "'
			ORDER BY term_start";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	/*
	function getAllActive() {
		return $this->findAll('Term.enable = 1 AND AcademicYear.enable = 1', null, 'Term.term_start');
	}
	function getAllByAcademicYearID($academic_year_id) {
		return $this->findAll('Term.enable = 1 AND AcademicYear.enable = 1 AND AcademicYear.id='.$academic_year_id, null, 'Term.term_start');
	}
	*/
	function getActiveTerm() {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				term_start <= '" . date('Y-m-d H:i:s') . "' AND
				term_end >= '" . date('Y-m-d H:i:s') . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
	function getCurrentAndPreviousRegistrationTerms() {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				registration_start <= '" . date('Y-m-d H:i:s') . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getActiveRegistrationTerm() {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				registration_start <= '" . date('Y-m-d H:i:s') . "' AND
				registration_end >= '" . date('Y-m-d H:i:s') . "'";

		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
	function getNextActiveTerm() {
		if ($active = $this->getActiveTerm()) {
			$sql_select = "
				SELECT *
				FROM `" . $this->tableName . "`
				WHERE 
					enable = 1 AND 
					term_start >= '" . $active->term_end. "'";
			$query = $this->selectQuery($sql_select, $this->modelName);
			return $query->getAt(0);
		} else return false;
	}
	
	function getNextActiveTermInAcademicYear() {
		if ($active = $this->getActiveTerm()) {
			$active_end = $active->term_end;
			$academic_year = $active->academic_year;
			$sql_select = "
				SELECT *
				FROM `" . $this->tableName . "`
				WHERE 
					enable = 1 AND 
					term_start >= '" . $active_end . "' AND
					academic_year = '" . $academic_year . "'";
			$query = $this->selectQuery($sql_select, $this->modelName);
			return $query->getAt(0);
		} else return false;
	}
	
	function getNextActiveRegistrationTerm() {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				registration_start >= '" . date('Y-m-d H:i:s') . "'
			ORDER BY registration_start";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}

	function getNextNActiveRegistrationTerms($num_terms) {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE
				enable = 1 AND 
				registration_end >= '" . date('Y-m-d') . "'
			ORDER BY registration_start
			LIMIT 0, " . $num_terms;
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getRemainingActiveRegistrationTerms() {
		$rs_terms = new ResultSet();
		if ($active = $this->getActiveRegistrationTerm()) {
			$active_start = $active->term_start;
			$academic_year = $active->academic_year;

			$sql_select = "
				SELECT *
				FROM `" . $this->tableName . "`
				WHERE 
					enable = 1 AND 
					term_start >= '" . $active_start . "' AND
					academic_year = '" . $academic_year . "'";
			return $this->selectQuery($sql_select, $this->modelName);
		}
		return $rs_terms;
	}
	
}

?>