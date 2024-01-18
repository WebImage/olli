<?php

/**
 * DataAccessObject for MemberTerms
 *
 * @author Robert Jones II
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/12/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('passwordreset');

class PasswordResetDAO extends DataAccessObject {
	var $modelName = 'PasswordResetStruct';
	var $updateFields = array('created', 'email', 'membership_id', 'message', 'sent');
	var $primaryKey = 'id';
	function __construct() {
		$this->tableName = DatabaseManager::getTable('password_resets');
	}

	public function getRecent()
	{
		$sql = "SELECT * 
			FROM `" . $this->tableName . "`
			WHERE created >= '" . date('Y-m-d H:i:s', strtotime('-7 days')) . "'
			ORDER BY sent";

		return $this->selectQuery($sql);
	}

	public function markSent(int $id) {
		/** @var PasswordResetStruct $existing */
		$existing = $this->load($id);
		if (!$existing) return;
		$existing->sent = 1;
		$this->save($existing);
	}

	public function createEntry($membership_id, $email, $message) {
		$reset = new PasswordResetStruct();
		$reset->created = date('Y-m-d H:i:s');
		$reset->email = $email;
		$reset->membership_id = $membership_id;
		$reset->message = $message;
		$reset->sent = 0;
		$this->save($reset);
	}
}
