<?php

Page::addCrumb('Tax Category');

FrameworkManager::loadLogic('tax');

$tax_category = Page::getStruct('taxcategory');

/**
 * Selected Taxes
 */
/*
$associated_taxes = TaxLogic::getValuesByCategoryId($tax_category->id);
$selected_taxes = array();
while ($t = $associated_taxes->getNext()) {
	$selected_taxes[] = $t->id;
}
*/

if (Page::isPostBack()) {
	/*$taxes = Page::get('taxes', array());
	
	if (count($taxes) > 0) {
		// Check which taxes need to be added
		foreach($taxes as $tax) {
			if (!in_array($tax, $selected_taxes)) {
				$selected_taxes[] = $tax;
				// Associated tax & tax category
				FrameworkManager::loadStruct('taxvalue');
				$tax_value_struct = new TaxValueStruct();
				$tax_value_struct->tax_id = $tax;
				$tax_value_struct->tax_category_id = $tax_category->id;
				TaxLogic::saveValue($tax_value_struct);
			}
		}
	}
	// Check which taxes need to be removed
	
	$any_taxes = (count($taxes) > 0);
	$new_selected_taxes = array();
	foreach($selected_taxes as $tax) {
		$keep_tax = false;
		if ($any_taxes) {
			if (in_array($tax, $taxes)) $keep_tax = true;
		} else {
			//$keep_tax = false;
		}
		if ($keep_tax) {
			$new_selected_taxes[] = $tax;
		} else {
			TaxLogic::deleteValueByTaxIdAndTaxCategoryId($tax, $tax_category->id);
		}
	}
	$selected_taxes = $new_selected_taxes;
	*/
	
	if (!ErrorManager::anyDisplayErrors()) {
		if ($tax_category = TaxLogic::saveTaxCategory($tax_category)) {
			Page::redirect('configure.html');
			//NotificationManager::addMessage('Tax Category Saved.');
		}
	}
} else {
	if ($tax_category_id = Page::get('taxcategoryid')) {
		$tax_category = TaxLogic::getTaxCategoryById($tax_category_id);
	}
}
/*
$taxes = TaxLogic::getAllTaxes();
*/
	
Page::setStruct('taxcategory', $tax_category);

?>