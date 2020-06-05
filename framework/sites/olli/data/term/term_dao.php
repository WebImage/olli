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
	function __construct() {
		$this->tableName = DatabaseManager::getTable('terms');
	}

    /**
     * Returns $today value, if formatted properly, or defaults to today
     * @param string $today yyyy-mm-dd hh:ii:ss
     * @return string DateTime
     */
	private function getToday($today=null) {
	    if (null !== $today && preg_match('/[0-9]{4}-[0-9]{2}-[0-9]{2} [0-9]{2}:[0-9]{2}:[0-9]{2}/', $today)) {
	        return $today;
        }

	    return date('Y-m-d H:i:s');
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
    /**
     * @param string $today In format yyyy-mm-dd hh:ii:ss
     */
	function getActiveTerm($today=null) {
	    $today = $this->getToday($today);
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				term_start <= '" . $today . "' AND
				term_end >= '" . $today . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);

		return $query->getAt(0);
	}
	
	function getCurrentAndPreviousRegistrationTerms($today=null) {
	    $today = $this->getToday($today);
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				registration_start <= '" . $today . "'";

		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getActiveRegistrationTerm($today=null) {
        $today = $this->getToday($today);
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				registration_start <= '" . $today . "' AND
				registration_end >= '" . $today . "'";

		$query = $this->selectQuery($sql_select, $this->modelName);

		return $query->getAt(0);
	}
	
	function getNextActiveTerm($today=null) {
		if ($active = $this->getActiveTerm($today)) {
			$sql_select = "
				SELECT *
				FROM `" . $this->tableName . "`
				WHERE 
					enable = 1 AND 
					term_start >= '" . $active->term_end. "'";
			$query = $this->selectQuery($sql_select, $this->modelName);

			return $query->getAt(0);
		}

		return false;
	}
	
	function getNextActiveTermInAcademicYear($today=null) {
		if ($active = $this->getActiveTerm($today)) {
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
		}
		return false;
	}
	
	function getNextActiveRegistrationTerm($today=null) {
        $today = $this->getToday($today);
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE 
				enable = 1 AND
				registration_start >= '" . $today . "'
			ORDER BY registration_start";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}

	function getNextNActiveRegistrationTerms($num_terms, $today=null) {
	    $today = $this->getToday($today);
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE
				enable = 1 AND 
				registration_end >= '" . $today . "'
			ORDER BY registration_start
			LIMIT 0, " . $num_terms;

		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getRemainingActiveRegistrationTerms($today=null) {
		$rs_terms = new ResultSet();
		if ($active = $this->getActiveRegistrationTerm($today)) {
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

	function getTerms($oldest_first=true) {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE enable = 1
			ORDER BY term_start";
		if (!$oldest_first) $sql_select .= " DESC";

		return $this->selectQuery($sql_select, $this->modelName);
	}
}