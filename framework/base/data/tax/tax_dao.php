<?php
/**
 * DataAccessObject for Taxes
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class TaxDAO extends DataAccessObject {
	var $modelName = 'TaxStruct';
	var $updateFields = array('created', 'created_by', 'name', 'updated', 'updated_by');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('taxes');
	}
	
}

?>