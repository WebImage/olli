<?php

FrameworkManager::loadLogic('tax');
FrameworkManager::loadControl('select');

/**
 * Hard coded tax basis options.  Constants come from tax logic file
 */
$rs_tax_basis = ResultSetHelper::buildResultSetFromArray(
	array(
		0			=> '-- Select Basis --',
		TAX_BASIS_SHIPPING	=> 'Shipping Address'
		)
);

$tax_region_id = Page::get('regionid');
$tax_category_id = Page::get('categoryid');

if ($tax_region_id && $tax_category_id) {

	if (Page::isPostBack()) {
		
		FrameworkManager::loadLogic('tax');
		FrameworkManager::loadStruct('taxvalue');
		
		#$tax_value_id	= Page::get('id');
		#$tax_id		= Page::get('taxid');
		#$percentage	= Page::get('percentage');
		
		$taxes = Page::get('taxes', array());
		if (!is_array($taxes)) $taxes = array();
		
		foreach($taxes as $tax_id) {
			if (!empty($tax_id)) {
				$check_percentage	= Page::get('percentage_' . $tax_id);
				$check_basis		= Page::get('basis_' . $tax_id);
				if (!empty($check_percentage) && !is_numeric($check_percentage)) ErrorManager::addError('Percentage must be a positive number.');
				else if (!empty($check_percentage) && is_numeric($check_percentage) && $check_percentage > 0 && empty($check_basis)) ErrorManager::addError('You must select a tax basis for all taxes whose percentage is greater than 0');
			}
		}
		if (!ErrorManager::anyDisplayErrors()) {
			foreach($taxes as $tax_id) {
				if (!empty($tax_id)) {
					$tax_value = new TaxValueStruct();
					
					// Dynamic values
					$tax_value->id			= Page::get('id_' . $tax_id);
					$tax_value->basis		= Page::get('basis_' . $tax_id);
					$tax_value->percentage		= Page::get('percentage_' . $tax_id);
					
					// Hard-coded values
					$tax_value->tax_id		= $tax_id;
					$tax_value->tax_region_id	= $tax_region_id;
					$tax_value->tax_category_id	= $tax_category_id;
				
					TaxLogic::saveValue($tax_value);
				}
			}

			Page::redirect('taxvalues.html?regionid=' . $tax_region_id);	
		}
	}	
} else {
	Page::redirect('index.html');
}


$tax_region = TaxLogic::getRegionById($tax_region_id);
$tax_category = TaxLogic::getTaxCategoryById($tax_category_id);

$lbl_location_category = &Page::getControlById('lbl_location_category');
if (empty($tax_region->country_id)) {
	$location_category = 'Jurisdiction: All Locations';
} else if (!empty($tax_region->country_id) && empty($tax_region->state_province_id)) {
	$location_category = 'Jurisdiction: All States/Provinces in ' . $tax_region->country_name;
} else if (!empty($tax_region->state_province_name)) {
	$location_category = 'Jurisdiction: ' . $tax_region->country_name . ' &gt; ' . $tax_region->state_province_name;
} else {
	$location_category = 'Jurisdiction: Unknown.  This may be a bug.  Please contact support.';
}
// Add spaces
#for ($i=0; $i < 10; $i++) $location_category .= '&nbsp;';

$location_category .= ' &gt; ' . $tax_category->name;
$lbl_location_category->setText($location_category);

$rs_tax_values = TaxLogic::getValueCombinationsByRegionIdAndCategoryId($tax_region_id, $tax_category_id);

#if (Page::isPostBack()) { // We generally are still here only if the was an error
	while ($tax_value = $rs_tax_values->getNext()) {
		// Create basis select/dropdown box
		$control_select_basis = new SelectControl();
		$control_select_basis->setData($rs_tax_basis);
		$control_select_basis->setId('basis_' . $tax_value->tax_id);
		$control_select_basis->setValue($tax_value->basis);
		
		if (Page::isPostBack()) { // Make sure we update values to reflect posted values instead of the current database values
			$control_select_basis->setValue( Page::get('basis_' . $tax_value->tax_id) );
			$tax_value->percentage = Page::get('percentage_' . $tax_value->tax_id);
		}
		
		$tax_value->cbo_basis = $control_select_basis->render();
		
		$rs_tax_values->setAt( $rs_tax_values->getCurrentIndex(), $tax_value );
	}

#}

$tax_value_list = &Page::getControlById('taxvaluelist');
$tax_value_list->setData($rs_tax_values);


?>