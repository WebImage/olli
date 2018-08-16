<?php
/**
 * DataAccessObject for PvtApps
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('pvtapp');

class PvtAppDAO extends DataAccessObject {
	var $modelName = 'PvtAppStruct';
	var $updateFields = array('name');
	function __construct() { $this->tableName = DatabaseManager::getTable('pvt_apps'); }
}

?>