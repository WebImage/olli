<?php
/**
 * DataAccessObject for Zips
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class ZipDAO extends DataAccessObject {
	var $modelName = 'ZipStruct';
	
	function __construct() {
		$this->tableName = DatabaseManager::getTable('zips');
	}
	
	function getZipByZip($zip) {
		$sql_select = "
			SELECT zips.city, zips.county, zips.dst, zips.st, zips.state_province_id, zips.tz, zips.zip
			FROM " . $this->tableName . " zips
				INNER JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = zips.state_province_id
			WHERE zips.zip = '" . $zip . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}

}

?>