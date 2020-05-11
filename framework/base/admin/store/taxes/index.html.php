<?php

//Page::addCrumb('Tax Regions');

if (Page::isPostBack()) {
	FrameworkManager::loadLogic('tax');
	
	if ($new_tax = Page::get('tax')) {
		FrameworkManager::loadStruct('tax');
		$tax_struct = new TaxStruct();
		$tax_struct->name = $new_tax;
		TaxLogic::saveTax($tax_struct);
	}
	
	if ($new_tax_category = Page::get('taxcategory')) {
		FrameworkManager::loadStruct('taxcategory');
		$tax_category_struct = new TaxCategoryStruct();
		$tax_category_struct->name = $new_tax_category;
		TaxLogic::saveTaxCategory($tax_category_struct);
	}
}

?>