<?php

class MembershipProvider extends ProviderBase {
	public function createUser($membership_struct) {}
	public function createUserAndLogin($membership_struct) {}
	public function deleteUser($user) {} // Deletes a user.
	public function updateUser($user) {} // Updates a user with new information.

	/**
	 * @param $user_id
	 * @return MembershipUser
	 */
	public function getUser($user_id=null) {} // Gets logged-in user if $user_id IS NULL, otherwise returns user defined by user_id
	/**
	 * @return MembershipUser[]
	 **/
	public function getUsers($email_or_username) {} // Returns a list of users.  OR Searches for users by username or e-mail address.
	/**
	 * @param $name
	 * @return MembershipUser|null|false|void
	 */
	public function findUserByName($name) {} // Finds a user by name or e-mail.
	public function findUserByEmail($email) {}

	/**
	 * @param $username
	 * @param $password
	 * @return MembershipUser|false|void
	 */
	public function validateUser($username, $password) {} // Validates (authenticates) a user.
	public function validateUserAndLogin($username, $password) {} // Validates (authenticates) a user.

	/**
	 * @param $user_id
	 * @return MembershipUser|void|bool|null
	 */
	public function loginAs($user_id) {}
	public function getUsersByOnline() {} // Gets the number of users online
	public function getParameter($parameter, $user_id=null) { return false; } // Get User Parameter
	public function setParameter($parameter, $value, $user_id=null) { return false; } // Set User Parameter
}