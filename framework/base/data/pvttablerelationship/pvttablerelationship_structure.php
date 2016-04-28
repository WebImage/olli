<?php

/**
 * Data structure for PvtTableRelationships
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (05/06/2009), Athena_v1.0
 */

class PvtTableRelationshipStruct {
	var $table1, $table1_key, $table2, $table2_key, $type;
	var $table1_instance_name, $table1_friendly_name, $table2_instance_name, $table2_friendly_name; // PvtTables
}

?>