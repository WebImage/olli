<?php

class MetaLogic {
	function getDataTypes() {
		FrameworkManager::loadDAO('metadatatype');
		$meta_data_type_dao = new MetaDataTypeDAO();
		return $meta_data_type_dao->getAll();
	}
	
	// Meta Classes
	function getAllMetaClasses() {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->loadAll();
	}
	
	function getAllSystemMetaClasses() {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->getAllSystemMetaClasses();
	}
	
	function getAllNonSystemMetaClasses($parent_id=null) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->getAllNonSystemMetaClasses($parent_id);
	}
	
	function getMetaClassById($meta_class_id) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->load($meta_class_id);
	}
	
	function getMetaClassByName($meta_class_name) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->getMetaClassByName($meta_class_name);
	}
	
	function saveMetaClass($meta_class) {
		FrameworkManager::loadDAO('metaclass');
		$meta_class_dao = new MetaClassDAO();
		return $meta_class_dao->save($meta_class);
	}
	
	function getMetaFieldsByMetaClassId($meta_class_id, $include_system_fields=true) {
		FrameworkManager::loadDAO('metaclassmetafield');
		$dao = new MetaClassMetaFieldDAO();
		return $dao->getMetaFieldsByMetaClassId($meta_class_id, $include_system_fields);
	}
	
	function resetMetaClassFields($meta_class_id) {
		FrameworkManager::loadDAO('metaclassmetafield');
		$dao = new MetaClassMetaFieldDAO();
		return $dao->resetMetaClassFields($meta_class_id);
	}
	
	function saveMetaClassMetaField($meta_class_meta_field_struct) {
		FrameworkManager::loadDAO('metaclassmetafield');
		$dao = new MetaClassMetaFieldDAO();
		return $dao->saveMetaClassMetaField($meta_class_meta_field_struct);
	}
	
	//
	// Meta Fields
	//
	function getAllMetaFields() {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->loadAll();
	}
	
	function getAllNonSystemMetaFields() {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->getAllNonSystemMetaFields();
	}
	
	function getMetaFieldById($meta_field_id) {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->load($meta_field_id);
	}
	function saveMetaField($data_field_struct) {
		FrameworkManager::loadDAO('metafield');
		$meta_field_dao = new MetaFieldDAO();
		return $meta_field_dao->save($data_field_struct);
	}
	
	//
	// Dictionary Values
	//
	function getDictionaryValueById($dictionary_id) {
		FrameworkManager::loadDAO('metaclassdictionary');
		$dictionary_dao = new MetaClassDictionaryDAO();
		return $dictionary_dao->load($dictionary_id);
	}

	function getDictionaryValuesByMetaFieldId($meta_field_id) {
		FrameworkManager::loadDAO('metaclassdictionary');
		$dictionary_dao = new MetaClassDictionaryDAO();
		return $dictionary_dao->getValuesByMetaFieldId($meta_field_id);
	}
	
}

?>