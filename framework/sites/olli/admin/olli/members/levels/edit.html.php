<?php

FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('member');
FrameworkManager::loadLogic('sku');
FrameworkManager::loadLogic('role');
FrameworkManager::loadLogic('meta');

$sku = Page::getStruct('sku');
$member_sku = Page::getStruct('membersku');

if (Page::isPostBack()) {
	
	// Make sure enable always has a value (it will be defined only if the enable checkbox is checked
	if (empty($sku->enable)) $sku->enable = 0;
	
	// Check sku general
	if (empty($sku->name)) ErrorManager::addError('Please enter a name for this membership type.');
	
	if (strlen(trim($sku->price)) == 0) ErrorManager::addError('Please enter a price for this membership type.');
	else if (preg_match('/[^0-9\.]+/', $sku->price)) ErrorManager::addError('Price must be a valid number.');
	else {
		$sku->price = number_format($sku->price, 2); // Reformat
	}
	
	// Check sku specific 
	if (strlen($member_sku->num_free_courses) == 0) ErrorManager::addError('Please enter the number of free courses included with this membership.');
	else if (preg_match('/[^0-9]+/', $member_sku->num_free_courses)) ErrorManager::addError('Number of free courses must be a valid number.');
	
	if (empty($member_sku->num_terms)) ErrorManager::addError('Please enter the number of terms that this membership spans.');
	else if (preg_match('/[^0-9]+/', $member_sku->num_terms)) ErrorManager::addError('Number of terms must be a valid number.');
	
	if (empty($member_sku->role)) ErrorManager::addError('Please select a valid role for this membership type.');
	
	if ($meta_class = MetaLogic::getMetaClassByName('MemberSku')) {
		$sku->meta_class_id = $meta_class->id;
	} else {
		ErrorManager::addError('Unable to locate MemberSku meta class.  Please contact support ASAP.');
	}
	
	if (!ErrorManager::anyDisplayErrors()) {
		$sku = SkuLogic::save($sku);
		$member_sku->object_id = $sku->id;
		$member_sku = MemberSkuLogic::save($member_sku);
		Page::redirect('index.html');		
	}
} else {
	if ($sku_id = Page::get('skuid')) {
		if ($member_sku = MemberSkuLogic::getMemberSkuByObjectId($sku_id)) {
			$sku = SkuLogic::getSkuById($member_sku->object_id);
		} else {
			Page::redirect('index.html');
		}
	} else {
		
		$rs_product_membership = ProductLogic::searchByStringSimple('MEMBERSHIP');
		$found = false;
		
		while ($row = $rs_product_membership->getNext()) {
			if ($row->code == 'MEMBERSHIP') {
				$found = true;
				$sku->product_id = $row->id;
				break;
			}
		}
		
		if (!$found) Page::redirect('index.html');
	}
}


$roles = RoleLogic::getRoles();
$rs_roles = new ResultSet();
while ($role = $roles->getNext()) {
	if (substr($role->name, 0, 3) != 'Adm') {
		$obj = new stdClass();
		$obj->id = $role->name;
		$obj->name = $role->description;
		$rs_roles->add($obj);
	}
}
$cbo_roles = &Page::getControlById('cbo_roles');
$cbo_roles->setData($rs_roles);

Page::setStruct('sku', $sku);
Page::setStruct('membersku', $member_sku);

?>