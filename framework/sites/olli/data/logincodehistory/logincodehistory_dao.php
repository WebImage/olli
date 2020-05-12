<?php

class LoginCodeHistoryDAO extends DataAccessObject {
	public $updateFields = ['created', 'code', 'lookup_type', 'lookup_value', 'membership_id', 'used'];
	public $modelName = LoginCodeHistoryStruct::class;
	/**
	 * LoginCodeHistoryDAO constructor.
	 */
	public function __construct()
	{
		$this->tableName = DatabaseManager::getTable('login_code_history');
	}
}