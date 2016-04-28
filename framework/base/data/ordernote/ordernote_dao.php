<?php
/**
 * DataAccessObject for OrderNote
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
FrameworkManager::loadStruct('ordernote');

class OrderNoteDAO extends DataAccessObject {
	var $modelName = 'OrderNoteStruct';
	var $updateFields = array('note', 'order_id');
	
	function OrderPaymentDAO() {
		$this->tableName = DatabaseManager::getTable('order_notes');
	}
}

?>