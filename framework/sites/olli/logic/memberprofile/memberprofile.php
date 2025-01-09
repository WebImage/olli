<?php

FrameworkManager::loadDAO('memberprofile');
class MemberProfileLogic {
	public static function getMemberProfiles() {
		$member_profile_dao = new MemberProfileDAO();
		$query = $member_profile_dao->getMemberProfiles();
		return $member_profile_dao->getMemberProfiles();
	}

	/**
	 * @param $num_to_retrieve
	 * @param DateTime|null $exclude_older_than
	 * @return ResultSet|null
	 */
	public static function getRecentMemberProfiles($num_to_retrieve = 20, DateTime $exclude_older_than = null) {
		if (!is_numeric($num_to_retrieve)) $num_to_retrieve = 20;
		$member_profile_dao = new MemberProfileDAO();
		return $member_profile_dao->getMemberProfiles($num_to_retrieve, $exclude_older_than);
	}

	public static function getMemberProfilesByFirstNameAndLastName($first_name, $last_name) {
		$member_profile_dao = new MemberProfileDAO();
		return $member_profile_dao->getMemberProfilesByFirstNameAndLastName($first_name, $last_name);
	}

	public static function getMemberProfileById($id) {
		$member_profile_dao = new MemberProfileDAO();
		return $member_profile_dao->load($id);
	}

	/**
	 * @param $membership_id
	 * @return false|MemberProfileStruct
	 */
	public static function getMemberProfileByMembershipId($membership_id) {
		$member_profile_dao = new MemberProfileDAO();
		return $member_profile_dao->getMemberProfileByMembershipId($membership_id);
	}

	public static function memberNeedsToFillInProfile(int $membership_id): bool
	{
		$member_profile = MemberProfileLogic::getMemberProfileByMembershipId($membership_id);
		if (!$member_profile) return true;

		// Make sure the profile has been updated recently
		if (!empty($member_profile->updated) && strtotime($member_profile->updated) < strtotime('-1 year')) return true;

		if (empty($member_profile->fname)) return true;
		if (empty($member_profile->lname)) return true;
		if (empty($member_profile->addr1)) return true;
		if (empty($member_profile->city)) return true;
		if (empty($member_profile->state)) return true;
		if (empty($member_profile->zip)) return true;
		if (empty($member_profile->phone1)) return true;

		return false;
	}

	/**
	 * @param MemberProfileStruct $member_profile_struct
	 *
	 * @return mixed
	 */
	public static function save($member_profile_struct) {
		/**
		 * Check if membership_id is defined but no id.
		 * Member profiles have a 1:1 relationship with memberships,
		 * therefore if membership_id is not empty but id is then
		 * we should double check that this user does not already have a
		 * membership_profile record.
		 */
		if (strlen($member_profile_struct->id) == 0 && strlen($member_profile_struct->membership_id) > 0) {
			/**
			 * If an existing profile record exists, add the id so that this record
			 * will be updated instead of inserted as a new profile record
			 */
			if ($profile_struct = MemberProfileLogic::getMemberProfileByMembershipId($member_profile_struct->membership_id)) {
				$member_profile_struct->id = $profile_struct->id;
			}
		}

		// Save the record
		$member_profile_dao = new MemberProfileDAO();
		$member_profile_struct->phone1 = preg_replace('/[^0-9]+/', '', $member_profile_struct->phone1);

		return $member_profile_dao->save($member_profile_struct);
	}
}