<?php

FrameworkManager::loadDAO('pvtform');

class PvtFormLogic {
	public static function getAllForms() {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->loadAll();
	}
	public static function getFormsByTable($table) {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->getFormsByTable($table);
	}
	public static function getFormById($id) {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->load($id);
	}
	public static function saveForm($pvt_form_struct) {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->save($pvt_form_struct);
	}
	
	public static function getAllFormFields() {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->loadAll();
	}
	public static function getFormFieldsByFormId($form_id) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->getFormFieldsByFormId($form_id);
	}
	public static function getFormFieldById($id) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->load($id);
	}
	public static function saveFormField($pvt_form_field_struct) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->save($pvt_form_field_struct);
	}
	public static function deleteFormFieldsByFormId($form_id) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->deleteFormFieldsByFormId($form_id);
	}

}

?>