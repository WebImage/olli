<?php

FrameworkManager::loadLogic('membership');

/*
FrameworkManager::loadStruct('membership');

$membership_struct = new MembershipStruct();
$membership_struct->username = 'cwiweb';
$membership_struct->password = 'password';

$membership = Membership::createUser($membership_struct);
*/
##################################

$keyword = Page::get('q');
$page = Page::get('p', 1);

$memberships = MembershipLogic::searchMembershipsByKeyword($keyword, $page);

$dg_membership = &Page::getControlById('dg_membership');
$dg_membership->setData($memberships);

?>