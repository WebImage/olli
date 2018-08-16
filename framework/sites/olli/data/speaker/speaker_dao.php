<?php

/**
 * DataAccessObject for Speakers
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/26/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('speaker');

class SpeakerDAO extends DataAccessObject {
	var $modelName = 'SpeakerStruct';
	var $updateFields = array('created','created_by','date','description','enable','location','name','speaker','time','updated','updated_by');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('speaker_series');
	}
	function getSpeakers() {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE enable = 1 
			ORDER BY `date`";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>