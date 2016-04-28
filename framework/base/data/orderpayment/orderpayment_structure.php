<?php
/**
 * Data structure for OrderPayments 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
FrameworkManager::loadStruct('store');

class OrderPaymentStruct extends PaymentStruct {
	// Core
	var $created, $created_by, $updated, $updated_by;
}

?>