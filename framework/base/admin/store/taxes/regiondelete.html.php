<?php

FrameworkManager::loadLogic('tax');
	
if (!$region_id = Page::get('regionid')) Page::redirect('index.html');

if (!$tax_region = TaxLogic::getRegionById($region_id)) Page::redirect('index.html');

if (Page::get('confirm') == 1) {
	TaxLogic::deleteRegionById($region_id);
	TaxLogic::deleteValuesByRegionId($region_id);
	Page::redirect('index.html');
}



$lbl_region_name = &Page::getControlById('lbl_region_name');

if (empty($tax_region->country_id)) {
	$lbl_region_name->setText('All Locations');
} else if (!empty($tax_region->country_id) && empty($tax_region->state_province_id)) {
	$lbl_region_name->setText($tax_region->country_name);
} else if (!empty($tax_region->state_province_name)) {
	$lbl_region_name->setText($tax_region->country_name . ' &gt; ' . $tax_region->state_province_name);
} else {
	$lbl_region_name->setText('Unknown');
}
	
?>