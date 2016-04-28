<?php

Page::addCrumb('Tax Values');

FrameworkManager::loadLogic('tax');

if ($region_id = Page::get('regionid')) {
	$tax_region = TaxLogic::getRegionById($region_id);
} else Page::redirect('index.html');

$lbl_location = &Page::getControlById('lbl_location');
if (empty($tax_region->country_id)) {
	$lbl_location->setText('Jurisdiction: All Locations');
} else if (!empty($tax_region->country_id) && empty($tax_region->state_province_id)) {
	$lbl_location->setText('Jurisdiction: All States/Provinces in ' . $tax_region->country_name);
} else if (!empty($tax_region->state_province_name)) {
	$lbl_location->setText('Jurisdiction: ' . $tax_region->country_name . ' &gt; ' . $tax_region->state_province_name);
} else {
	$lbl_location->setText('Jurisdiction: Unknown.  This may be a bug.  Please contact support.');
}


$rs_tax_categories = TaxLogic::getAllTaxCategories();

$dg_taxlist = &Page::getControlById('dg_taxlist');
$dg_taxlist->setData($rs_tax_categories);

?>