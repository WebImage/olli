<?php

class ResourceEmailDAO extends DataAccessObject
{
	var $updateFields = ['created', 'created_by', 'course_sku_id', 'email', 'membership_id'];
	public $modelName = ResourceEmailStruct::class;

	public function __construct()
	{
		$this->setTableName('resource_emails');
	}

	public function getResourceEmailsByEmail(string $email, int $courseSkuId = null)
	{
		$sql = "SELECT *
			FROM `" . DatabaseManager::getTable('resource_emails') . "`
 			WHERE email = '" . self::safeString($email) . "'";
		if ($courseSkuId !== null) {
			$sql .= " AND course_sku_id = " . (int)$courseSkuId;
		}
		return $this->selectQuery($sql, $this->modelName);
	}

	/**
	 * @param int $term_id
	 * @return ResultSet
	 */
	public function getResourceEmailsByTermId(int $term_id): ResultSet
	{
		$sql = "SELECT resource_emails.*, products.name AS course_name, terms.name AS term_name, terms.id AS term_id
		FROM `" . DatabaseManager::getTable('resource_emails') . "` resource_emails
		INNER JOIN `" . DatabaseManager::getTable('skus_courses') . "` skus_courses ON skus_courses.object_id = resource_emails.course_sku_id
		INNER JOIN `" . DatabaseManager::getTable('terms') . "` terms ON terms.id = skus_courses.term_id
		INNER JOIN `" . DatabaseManager::getTable('skus') . "` skus ON skus.id = skus_courses.object_id
		INNER JOIN `" . DatabaseManager::getTable('products') . "` products ON products.id = skus.product_id
		
		WHERE skus_courses.term_id = '" . $term_id . "'";

		return $this->selectQuery($sql, $this->modelName);
	}
}