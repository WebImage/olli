<?php

FrameworkManager::loadLibrary('db.daosearch');
FrameworkManager::loadLibrary('db.datehelper');

FrameworkManager::loadLogic('donation');

// Get fields
$start_month	= Page::get('start_month');
$start_day	= Page::get('start_day');
$start_year	= Page::get('start_year');

$end_month	= Page::get('end_month');
$end_day	= Page::get('end_day');
$end_year	= Page::get('end_year');

// Default dates
if (empty($start_month) && empty($start_day) && empty($start_year)) {
	$last_month	= strtotime('-3 month');
	$start_month	= date('m', $last_month);
	$start_day	= date('d', $last_month);
	$start_year	= date('Y', $last_month);
}

if (empty($end_month) && empty($end_day) && empty($end_year)) {
	$this_month = mktime();
	$end_month	= date('m', $this_month);
	$end_day	= date('d', $this_month);
	$end_year	= date('Y', $this_month);
}

// Build date result sets
$rs_months	= CWI_DB_DateHelper::createMonthResultSet();
$rs_days	= CWI_DB_DateHelper::createDayResultSet();
$rs_years	= CWI_DB_DateHelper::createYearResultSet(2010, date('Y'));

// Dates
$cbo_start_month	= Page::getControlById('start_month');
$cbo_start_day		= Page::getControlById('start_day');
$cbo_start_year		= Page::getControlById('start_year');

$cbo_end_month		= Page::getControlById('end_month');
$cbo_end_day		= Page::getControlById('end_day');
$cbo_end_year		= Page::getControlById('end_year');

// Popuplate date dropdowns
$cbo_start_month->setData($rs_months);
$cbo_start_day->setData($rs_days);
$cbo_start_year->setData($rs_years);

$cbo_end_month->setData($rs_months);
$cbo_end_day->setData($rs_days);
$cbo_end_year->setData($rs_years);

// Retrieve donations
$rs_donations = new ResultSet();
if (!checkdate($start_month, $start_day, $start_year)) ErrorManager::addError('The selected start date is invalid.');
if (!checkdate($end_month, $end_day, $end_year)) ErrorManager::addError('The selected end date is invalid.');

if (!ErrorManager::anyDisplayErrors()) {
	$filter_start = date('Y-m-d H:i:s', mktime(0, 0, 0, $start_month, $start_day, $start_year));
	$filter_end = date('Y-m-d H:i:s', mktime(23, 59, 59, $end_month, $end_day, $end_year));

	$rs_donations = DonationLogic::getDonations($filter_start, $filter_end, 1, 1000000);
	$missing_donations = DonationLogic::getMissingDonations($filter_start, $filter_end);

	while ($missing_donation = $missing_donations->getNext()) {
		ErrorManager::addError('A donation record was missing from order ' . $missing_donation->order_id . '. It has been manually injected into the report below');
	}
	$rs_donations->merge($missing_donations);

	$dg_donations = Page::getControlById('dg_donations');
	$dg_donations->setData($rs_donations);

	if (Page::get('export') == 1) {
		$lines = array();
		$lines[] = 'Filter Start: ' . $filter_start;
		$lines[] = 'Filter End: ' . $filter_end;
		$export_output = '';
		$export_fields = array(
			'Created'            => 'created',
			'FirstName'          => 'first_name',
			'LastName'           => 'last_name',
			'Phone'              => 'phone1',
			'IsCorporation'      => 'is_corporation',
			'IsAnonymous'        => 'is_anonymous',
			'Address1'           => 'address1',
			'Address2'           => 'address2',
			'City'               => 'city',
			'State'              => 'state',
			'Zip'                => 'zip',
			'TributeName'        => 'tribute_name',
			'TributeType'        => 'tribute_type',
			'TributeDescription' => 'tribute_description',
			'Comments'           => 'comments',
			'Amount'             => 'amount'
		);

		$headers = array();
		foreach($export_fields as $label=>$field) {
			$headers[] = '"' . str_replace('"', '""', $label) . '"';
		}
		$lines[] = implode(',', $headers);
		
		while ($donation = $rs_donations->getNext()) {
			$fields = array();
			foreach($export_fields as $label => $field_name) {
				$value = isset($donation->$field_name) ? $donation->$field_name : '';
				$fields[] = '"' . str_replace('"', '""', $value). '"';
			}
			$lines[] = implode(',', $fields);
		}
		
		FrameworkManager::loadLibrary('file.filedownload');
		$file_name = sprintf('DonationReport-%s-%s.csv', $start_year.$start_month.$start_day, $end_year.$end_month.$end_day);
		$file_download = CWI_FILE_FileDownload::initWithFileContents(implode("\r\n", $lines), $file_name);
		$file_download->forceDownload();
		exit;
	}
}

// Tally donations
$total_donations = 0;
while ($donation = $rs_donations->getNext()) {
	$total_donations += $donation->amount;
	
	$summary = array();
	if (isset($donation->tribute_name) && !empty($donation->tribute_name)) $summary[] = $donation->tribute_name;
	if (isset($donation->tribute_type) && !empty($donation->tribute_type)) $summary[] = $donation->tribute_type;
	if (isset($donation->tribute_description) && !empty($donation->tribute_description)) $summary[] = $donation->tribute_description;
	$donation->tribute_summary = implode('<br />', $summary);
	
	$designations = array();
	if (isset($donation->is_anonymous) && $donation->is_anonymous == 1) $designations[] = 'Anonymous';
	if (isset($donation->is_corporation) && $donation->is_corporation == 1) $designations[] = 'Corporate';
	if (!isset($donation->is_anonymous) && !isset($donation->is_corporation)) $designations[] = 'Order mismatch (manual)';
	$donation->designations = implode(', ', $designations);
	
	$person = array();
	$person[] = '<strong>' . $donation->first_name . ' ' . $donation->last_name . '</strong>';
	if (!empty($donation->address1)) $person[] = $donation->address1;
	if (!empty($donation->address2)) $person[] = $donation->address2;
	
	$city_state = array();
	if (!empty($donation->city)) $city_state[] = $donation->city;
	if (!empty($donation->state)) $city_state[] = $donation->state;
	$person[] = implode(', ', $city_state);
	
	if (!empty($donation->phone1)) $person[] = $donation->phone1;
	
	$donation->donor_summary = implode('<br />', $person);
}

$export_link = Page::getControlById('export_link');
$export_link->setText(sprintf('<a href="index.html?start_month=%s&start_day=%s&start_year=%s&end_month=%s&end_day=%s&end_year=%s&export=1"><span style="font-size:1.8em;">Export List</span></a>', $start_month, $start_day, $start_year, $end_month, $end_day, $end_year));

$lbl_total_donations = Page::getControlById('total_donations');
$lbl_total_donations->setText( '$' . number_format($total_donations, 2) );

// Reset date fields in case they have manually been updated
Page::set('start_month', $start_month);
Page::set('start_day', $start_day);
Page::set('start_year', $start_year);

Page::set('end_month', $end_month);
Page::set('end_day', $end_day);
Page::set('end_year', $end_year);