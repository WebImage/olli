<?php

/**
 * All required logic for OLLI members
 */
FrameworkManager::loadStruct('product');

/**
 * Extended product information for OLLI members
 */
class ProductMemberStruct {
	var $id, $object_id;
}

/**
 * Extended Member Sku object
 */
class MemberSkuStruct {
	var $created, $created_by, $id, $num_free_courses, $num_terms, $object_id, $role, $terms_same_year, $updated, $updated_by;
	// Optional
	var $code, $name, $price, $product_id, $sku_id; // Sku
	#var $course_code, $course_created, $course_created_by, $course_description, $course_enable, $course_id, $course_name, $course_updated, $course_updated_by; // Course
}


class MemberSkuDAO extends DataAccessObject {
	var $updateFields  = array('created', 'created_by', 'id', 'num_free_courses', 'num_terms', 'object_id', 'role', 'terms_same_year', 'updated', 'updated_by');
	var $modelName = 'MemberSkuStruct';
	function MemberSkuDAO() {
		$this->tableName = DatabaseManager::getTable('skus_members');
	}
	function getMemberSkuByObjectId($object_id) {
		$sql_select = "
			SELECT
				skus_members.*
			FROM `" . $this->tableName . "` skus_members
			WHERE skus_members.object_id = '" . $object_id . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
	function getMemberSkusByProductId($product_id) {
		$sql_select = "
			SELECT
				skus_members.*,
				skus.code, skus.enable, skus.name, skus.price, skus.product_id, skus.id AS sku_id, skus.sortorder
			FROM `" . $this->tableName . "` skus_members
				INNER JOIN `" . DatabaseManager::getTable('skus') . "` skus ON skus.id = skus_members.object_id
			WHERE skus.product_id = '" . $this->safeString($product_id) . "'
			ORDER BY skus.enable DESC, skus.sortorder, skus.name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}
class MemberSkuLogic {
	public static function getMembershipProductId() {
		FrameworkManager::loadLogic('product');
		
		if ($product_membership = ProductLogic::getProductByCode('MEMBERSHIP')) {
			return $product_membership->id;
		}
		/*
		$rs_product_membership = ProductLogic::searchByStringSimple('MEMBERSHIP');
		
		while ($row = $rs_product_membership->getNext()) {
			if ($row->code == 'MEMBERSHIP') {
				return $row->id;
			}
		}
		*/
		return false;
	}
	
	public static function getMemberSkuByObjectId($object_id) {
		$member_sku_dao = new MemberSkuDAO();
		return $member_sku_dao->getMemberSkuByObjectId($object_id);
	}
	public static function getMemberSkus() {
		
		if ($product_id = MemberSkuLogic::getMembershipProductId()) {
			
			$member_sku_dao = new MemberSkuDAO();
			return $member_sku_dao->getMemberSkusByProductId($product_id);
		}
		
		return new ResultSet();
	}
	public static function getAvailableMemberTypes() {
		FrameworkManager::loadLogic('term');
		
		$rs_member_types = new ResultSet();
		
		// Get all available membership types
		$member_skus = MemberSkuLogic::getMemberSkus();

		// get all remaining registration terms for the current academic year 
		$terms = TermLogic::getRemainingActiveRegistrationTerms();

		while ($member_sku = $member_skus->getNext()) {
			$num_terms = $member_sku->num_terms;
			if ($num_terms <= $terms->getCount()) {
				$rs_member_types->add($member_sku);
			}
		}
		
		return $rs_member_types;
	}
	public static function save($member_sku_struct) {
		$member_sku_dao = new MemberSkuDAO();
		return $member_sku_dao->save($member_sku_struct);
	}
}