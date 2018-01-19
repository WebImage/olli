<?php

class MetaLogic {
	public static function getDataTypes() {
		FrameworkManager::loadDAO('metadatatype');
		$meta_data_type_dao = new MetaDataTypeDAO();
		return $meta_data_type_dao->getAll();
	}
	
	// Meta Classes
	public static function getAllMetaClasses() {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->loadAll();
	}
	
	public static function getAllSystemMetaClasses() {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->getAllSystemMetaClasses();
	}
	
	public static function getAllNonSystemMetaClasses($parent_id=null) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->getAllNonSystemMetaClasses($parent_id);
	}
	
	public static function getMetaClassById($meta_class_id) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->load($meta_class_id);
	}
	
	public static function getMetaClassByName($meta_class_name) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->getMetaClassByName($meta_class_name);
	}
	
	public static function saveMetaClass($meta_class) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->save($meta_class);
	}
	
	public static function getMetaFieldsByMetaClassId($meta_class_id, $include_system_fields=true) {
		FrameworkManager::loadDAO('metaclassmetafield');
		$dao = new MetaClassMetaFieldDAO();
		return $dao->getMetaFieldsByMetaClassId($meta_class_id, $include_system_fields);
	}
	
	public static function resetMetaClassFields($meta_class_id) {
		FrameworkManager::loadDAO('metaclassmetafield');
		$dao = new MetaClassMetaFieldDAO();
		return $dao->resetMetaClassFields($meta_class_id);
	}
	
	public static function saveMetaClassMetaField($meta_class_meta_field_struct) {
		FrameworkManager::loadDAO('metaclassmetafield');
		$dao = new MetaClassMetaFieldDAO();
		return $dao->saveMetaClassMetaField($meta_class_meta_field_struct);
	}
	
	//
	// Meta Fields
	//
	public static function getAllMetaFields() {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->loadAll();
	}
	
	public static function getAllNonSystemMetaFields() {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->getAllNonSystemMetaFields();
	}
	
	public static function getMetaFieldById($meta_field_id) {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->load($meta_field_id);
	}
	public static function saveMetaField($data_field_struct) {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->save($data_field_struct);
	}
	
	//
	// Dictionary Values
	//
	public static function getDictionaryValueById($dictionary_id) {
		FrameworkManager::loadDAO('metaclassdictionary');
		$dictionary_dao = new MetaClassDictionaryDAO();
		return $dictionary_dao->load($dictionary_id);
	}

	public static function getDictionaryValuesByMetaFieldId($meta_field_id) {
		FrameworkManager::loadDAO('metaclassdictionary');
		$dictionary_dao = new MetaClassDictionaryDAO();
		return $dictionary_dao->getValuesByMetaFieldId($meta_field_id);
	}
	
}

?>