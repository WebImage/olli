<?php

FrameworkManager::loadLibrary('store');
FrameworkManager::loadLogic('discount');

$discount = Page::getStruct('discount');
$discount_restriction = Page::getStruct('discountrestriction');

$restriction_select_skus	= Page::getControlById('restriction_select_skus');
$restriction_on_or_after_date	= Page::getControlById('restriction_on_or_after_date');
$restriction_within_days	= Page::getControlById('restriction_within_days');
$restriction_customer_assigned	= Page::getControlById('restriction_customer_assigned');
$restriction_category_assigned	= Page::getControlById('restriction_category_assigned');

$discount_select_skus		= Page::getControlById('discount_select_skus');
$discount_category_assigned	= Page::getControlById('discount_category_assigned');

if (Page::isPostBack()) {
	$fixed_or_percent = Page::get('fixed_or_percent');
	
	// Discount item default values
	if (empty($discount->enable))			$discount->enable = 1;
	if (empty($discount->quantity))			$discount->quantity = 0;
	
	// Discount restriction item default values
	if (empty($discount_restriction->min_items))	$discount_restriction->min_items = 0;
	if (empty($discount_restriction->min_order_total)) $discount_restriction->min_order_total = 0;
	
	// Error checking
	if (empty($discount->name))		ErrorManager::addError('Name required.');
	
	if (!empty($discount->fixed_price) && !empty($discount->percentage) && !empty($fixed_or_percent)) {
		if ($fixed_or_percent == 'fixed') {
			$discount->percentage = 0;
		} else if ($fixed_or_percent == 'percentage') {
			$discount->fixed_price = 0;
		} else { // Shouldn't ever happen
			ErrorManager::addError('Invalid price selection type.  Please select fixed price or percentage and enter a value.');
		}
	} else if ($fixed_or_percent == 'fixed' && empty($discount->fixed_price)) {
		ErrorManager::addError('Please enter a fixed price to be subtracted from the item(s) or order.');
	} else if ($fixed_or_percent == 'percentage' && empty($discount->percentage)) {
		ErrorManager::addError('Please enter a percentage to be subtracted from the item(s) or order.');
	}
	
	if (Page::get('requirecoupon') && empty($discount_restriction->coupon_code)) ErrorManager::addError('If you select &quot;Require Coupon Code&quot; you must specify a coupon code.');
	
	if (!ErrorManager::anyDisplayErrors()) {
		$discount = DiscountLogic::save($discount);
		$discount_restriction->discount_id = $discount->id;
		$discount_restriction = DiscountLogic::saveDiscountRestriction($discount_restriction);
		NotificationManager::addMessage('Discount saved.');
	}
	
} else {
	if ($discount_id = Page::get('discountid')) {
		$discount = DiscountLogic::getDiscountById($discount_id);
		$discount_restriction = DiscountLogic::getDiscountRestrictionByDiscountId($discount_id);
	}
}

$requirements = array(
	DISCOUNTREQUIREMENTS_NONE                         => 'None',
	DISCOUNTREQUIREMENTS_PURCHASEDALLSKUS             => 'Must purchase all of these SKUs',
	DISCOUNTREQUIREMENTS_PURCHASEDALLSKUSAFTERDATE    => 'Had purchased all of these SKUs on or after',
	DISCOUNTREQUIREMENTS_PURCHASEDALLSKUSWITHINNDAYS  => 'Had purchased all of these SKUs within n days',
	DISCOUNTREQUIREMENTS_PURCHASEDONEOFSKUS           => 'Must purchase one of these SKUs',
	DISCOUNTREQUIREMENTS_PURCHASEDONEOFSKUAFTERDATE   => 'Had purchased one of these SKUs on or after',
	DISCOUNTREQUIREMENTS_PURCHASEDONEOFSKUWITHINNDAYS => 'Had purchased one of these SKUs within n days',
	DISCOUNTREQUIREMENTS_CUSTOMERASSIGNED             => 'Discount must be assigned to customer',
	DISCOUNTREQUIREMENTS_CATEGORYASSIGNED             => 'Discount must be assigned to category'
);

$discounts = array(
	DISCOUNTTYPE_WHOLEORDER           => 'Whole Order',
	DISCOUNTTYPE_WHOLEORDEREXCEPTSKUS => 'Whole Order Except these SKUs',
	DISCOUNTTYPE_MOSTEXPENSIVESKU     => 'One of these SKUs (most expensive)',
	DISCOUNTTYPE_ALLSKUS              => 'All of these SKUs',
	DISCOUNTTYPE_FREESHIPPING         => 'Free Shipping',
	DISCOUNTTYPE_CATEGORYASSIGNED     => 'Assigned category(s)'
);

$limits = array(
	DISCOUNTLIMIT_UNLIMITED          => 'Unlimited',
	DISCOUNTLIMIT_ONETIMEONLY        => 'One time only',
	DISCOUNTLIMIT_ONETIMEPERCUSTOMER => 'One time per customer',
	DISCOUNTLIMIT_FIRSTNCUSTOMERS    => 'First n customers'
);

switch ($discount_restriction->restriction_type_id) {
	case DISCOUNTREQUIREMENTS_NONE:
		break;
	case DISCOUNTREQUIREMENTS_PURCHASEDALLSKUS:
		$restriction_select_skus->visible(true);
		break;
	case DISCOUNTREQUIREMENTS_PURCHASEDALLSKUSAFTERDATE:
		$restriction_select_skus->visible(true);
		$restriction_on_or_after_date->visible(true);
		break;
	case DISCOUNTREQUIREMENTS_PURCHASEDALLSKUSWITHINNDAYS:
		$restriction_select_skus->visible(true);
		$restriction_within_days->visible(true);
		break;
	case DISCOUNTREQUIREMENTS_PURCHASEDONEOFSKUS:
		$restriction_select_skus->visible(true);
		break;
	case DISCOUNTREQUIREMENTS_PURCHASEDONEOFSKUAFTERDATE:
		$restriction_select_skus->visible(true);
		$restriction_on_or_after_date->visible(true);
		break;
	case DISCOUNTREQUIREMENTS_PURCHASEDONEOFSKUWITHINNDAYS:
		$restriction_select_skus->visible(true);
		$restriction_within_days->visible(true);
		break;
	case DISCOUNTREQUIREMENTS_CUSTOMERASSIGNED:
		$restriction_customer_assigned->visible(true);
		break;
	case DISCOUNTREQUIREMENTS_CATEGORYASSIGNED:
		$restriction_category_assigned->visible(true);
		break;
}

switch ($discount->discount_type_id) {
	case DISCOUNTTYPE_MOSTEXPENSIVESKU:
	case DISCOUNTTYPE_MOSTEXPENSIVESKU:
	case DISCOUNTTYPE_ALLSKUS:
		$discount_select_skus->visible(true);
		break;
	case DISCOUNTTYPE_CATEGORYASSIGNED:
		$discount_category_assigned->visible(true);
		break;
}

$fixed_or_percent = null;
if (!empty($discount->fixed_price) && is_numeric($discount->fixed_price) && $discount->fixed_price > 0) $fixed_or_percent = 'fixed';
else if (!empty($discount->percentage) && is_numeric($discount->percentage) && $discount->percentage > 0) $fixed_or_percent = 'percentage';

/*
$restriction_select_skus->visible(false);
$restriction_on_or_after_date->visible(false);
$restriction_within_days->visible(false);
$restriction_customer_assigned->visible(false);
$restriction_category_assigned->visible(false);
$discount_select_skus->visible(false);
$discount_category_assigned->visible(false);
*/
Page::setStruct('discount', $discount);
Page::setStruct('discountrestriction', $discount_restriction);