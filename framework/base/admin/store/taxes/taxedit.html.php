<?php

Page::addCrumb('Edit Tax');
FrameworkManager::loadLogic('tax');
$tax = Page::getStruct('tax');

if (Page::isPostBack()) {
	if (empty($tax->name)) ErrorManager::addError('Name required.');
	
	if (!ErrorManager::anyDisplayErrors()) {
		if ($tax = TaxLogic::saveTax($tax)) {
			NotificationManager::addMessage('Tax Saved.');
		}
	}
} else {
	if ($tax_id = Page::get('taxid')) {
		$tax = TaxLogic::getTaxById($tax_id);
	}
}
	
Page::setStruct('tax', $tax);

?>