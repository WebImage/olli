<?php

FrameworkManager::loadLogic('tax');

$region = Page::getStruct('taxregion');

if (Page::isPostBack()) {
	if (!empty($region->state_province_id)) {
		FrameworkManager::loadLogic('stateprovince');
		if ($state_province_struct = StateProvinceLogic::getStateProvinceById($region->state_province_id)) {
			if (empty($region->country_id)) { // The user probably just forgot to select a country - fix that here
				$region->country_id = $state_province_struct->country_id;
			} else if ($state_province_struct->country_id != $region->country_id) {
				ErrorManager::addError('The state/province you selected is not in the country that was selected.  If you believe this message to be an error, please contact support.');
			}
		} else {
			ErrorManager::addError('There was an error with the state/province you selected.  There may be a bug in the system.  Please contact support.');
		}
	}
		
	if (!ErrorManager::anyDisplayErrors()) {
		if ($region = TaxLogic::saveRegion($region)) {
			//NotificationManager::addMessage('Region saved.');
			Page::redirect('index.html');
		}
	}
} else {
	if ($region_id = Page::get('regionid')) {
		$region = TaxLogic::getRegionById($region_id);
	}
}

Page::setStruct('taxregion', $region);

?>