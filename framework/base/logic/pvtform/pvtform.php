<?php

FrameworkManager::loadDAO('pvtform');

class PvtFormLogic {
	function getAllForms() {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->loadAll();
	}
	function getFormsByTable($table) {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->getFormsByTable($table);
	}
	function getFormById($id) {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->load($id);
	}
	function saveForm($pvt_form_struct) {
		$pvt_form_dao = new PvtFormDAO();
		return $pvt_form_dao->save($pvt_form_struct);
	}
	
	function getAllFormFields() {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->loadAll();
	}
	function getFormFieldsByFormId($form_id) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->getFormFieldsByFormId($form_id);
	}
	function getFormFieldById($id) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->load($id);
	}
	function saveFormField($pvt_form_field_struct) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->save($pvt_form_field_struct);
	}
	function deleteFormFieldsByFormId($form_id) {
		FrameworkManager::loadDAO('pvtformfield');
		$pvt_form_field_dao = new PvtFormFieldDAO();
		return $pvt_form_field_dao->deleteFormFieldsByFormId($form_id);
	}

}

?>