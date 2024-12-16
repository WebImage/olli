<?php

class ResourceEmailLogic
{
	public static function getResourceEmailsByEmail(string $email, int $course_sku_id=null): ResultSet
	{
		$dao = new ResourceEmailDAO();
		return $dao->getResourceEmailsByEmail($email, $course_sku_id);
	}

	public static function create(string $email, int $course_sku_id, int $membership_id = null) {
		$resource_email = new ResourceEmailStruct();
		$resource_email->email = $email;
		$resource_email->course_sku_id = $course_sku_id;
		$resource_email->membership_id = $membership_id;
		return self::save($resource_email);
	}

	public static function getCurrentResourceEmails(): ResultSet
	{
		// Try to get term from currently active term
		$term = TermLogic::getActiveTerm();
		// If that doesn't work, look for the active registration period
		if (!$term) $term = TermLogic::getActiveRegistrationTerm();
		if (!$term) return new ResultSet();

		return self::getResourceEmailsByTermId($term->id);
	}

	public static function getResourceEmailsByTermId(int $term_id): ResultSet
	{
		$dao = new ResourceEmailDAO();
		return $dao->getResourceEmailsByTermId($term_id);
	}

	public static function save(ResourceEmailStruct $resourceEmail) {
		if (count(self::getResourceEmailsByEmail($resourceEmail->email, $resourceEmail->course_sku_id)) == 0) {
			$resourceEmail->membership_id = empty($resourceEmail->membership_id) ? 0 : $resourceEmail->membership_id;
			$dao = new ResourceEmailDAO();
			$dao->save($resourceEmail);
		}

		return $resourceEmail;
	}
}
