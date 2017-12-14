<?php

FrameworkManager::loadLogic('member');

// Reset Set
$rs_member_levels = MemberSkuLogic::getMemberSkus();


while ($member_level = $rs_member_levels->getNext()) {
	
	if ($member_level->enable != 1) {
		$member_level->name = '<span style="text-decoration:line-through">' . $member_level->name . '</span>';
	}
	if ($member_level->terms_same_year == 1) {
		$member_level->multi_year = 'No';
	} else {
		$member_level->multi_year = 'Yes';
	}

	$member_level->display_price = $member_level->price == 0 ? 'Free' : '$'.number_format($member_level->price, 2);
	$rs_member_levels->setAt( $rs_member_levels->getCurrentIndex(), $member_level);
}

// Datagrid
$dg_member_levels = &Page::getControlById('dg_member_levels');
$dg_member_levels->setData($rs_member_levels);

?>