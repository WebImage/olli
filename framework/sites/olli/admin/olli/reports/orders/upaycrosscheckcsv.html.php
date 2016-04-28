<?php

FrameworkManager::loadLogic('order');

$csv = Page::get('csv');

if (Page::isPostBack()) {
	$lines = explode("\n", $csv);
	$upay_rows = array();
	foreach($lines as $line) {
		$line = substr(trim($line), 1, -1);
		$fields = explode('","', $line);
		
		$upay_rows[] = $fields;
	}
	if (count($upay_rows) > 1) {
		$field_locations = array(
			'date' => array(
				'index'	=> -1,
				'header' => 'Date/Time'
				),
			'order_id' => array(
				'index'	=> -1,
				'header' => 'External Trans ID'
				),
			'status' => array(
				'index'	=> -1,
				'header' => 'Payment Status'
				),
			'url' => array(
				'index'	=> -1,
				'header' => 'Posting URL'
				),
			'post_status' => array(
				'index'	=> -1,
				'header' => 'Posting Status'
				)
		);
		
		$header_row_fields = $upay_rows[0];
		array_shift($upay_rows);
		
		for($i=0; $i < count($header_row_fields); $i++) {
			
			foreach($field_locations as $field_key=>$field_value) {
				if ($field_value['header'] == $header_row_fields[$i]) {
					$field_locations[$field_key]['index'] = $i;
				}
			}
		}
		
		if ($field_locations['order_id']['index'] == -1 || $field_locations['status']['index'] == -1) {
			ErrorManager::addError('Could not find a valid order id field.  Please contact support.');
		} else {
			$order_id_key_index = $field_locations['order_id']['index'];
			$status_key_index = $field_locations['status']['index'];
			
			$order_ids = array();
			
			foreach($upay_rows as $row) {
				$order_id = $row[$order_id_key_index];
				if (!empty($order_id)) {
					array_push($order_ids, $order_id);
				}
			}
			
			$rs_orders = OrderLogic::searchOrders($order_ids);
			
			while ($order_struct = $rs_orders->getNext()) {
				$order_struct->upay_status = 'Unknown';
				$order_struct->upay_notes = 'Looks okay';
				
				
				foreach($upay_rows as $row) {
					$row_order_id = $row[$order_id_key_index];
					$row_order_status = $row[$status_key_index];
					if ($row_order_id == $order_struct->id) {
						$order_struct->upay_status = $row_order_status;
						if ($row_order_status == 'Success' && $order_struct->order_status_id != 2) $order_struct->upay_notes = '<span style="color:red;">Possible Mismatch</span>';
						else if ($row_order_status == 'Cancel' && $order_struct->order_status_id != 1) $order_struct->upay_notes = '<span style="color:red;">Possible Mismatch</span>';
						else if ($row_order_status != 'Success' && $row_order_status != 'Cancel') $order_struct->upay_notes = 'Unknown uPay Status';
					}
				}
				$rs_orders->setAt($rs_orders->getCurrentIndex(), $order_struct);
			}
			
			$dg_orders = Page::getControlById('dg_orders');
			$dg_orders->setData($rs_orders);
			
		}
	}
}

	
?>