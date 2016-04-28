<?php

$table = Page::get('table');

FrameworkManager::loadLogic('pvttable');

$fields = PvtTableLogic::getTableFieldsByTable($table);

/**
 * Set Title
 */
$table_struct = PvtTableLogic::getTableByName($table);
Page::setTitle($table_struct->instance_name . ' Records');

$query_fields = array();
$result_fields = array();
$headers = array();
while ($field = $fields->getNext()) {
	$table = $field->table;
	$field_name = $field->name;
	$field_key = $table . '__' . $field_name;
	array_push($query_fields, $table . '.' . $field_name . ' AS ' . $field_key);
#	$result_fields[$field_key] = $field->label;
	array_push($result_fields, $field_key);
	array_push($headers, $field->label); 
}

$dao = new DataAccessObject();

$rows = $dao->selectQuery("SELECT " . implode(', ', $query_fields) . " FROM " . $table);

#$header_style = 'background-color:#efefef;border-right:1px solid #d9d9d9;padding:4px 10px;border-bottom:1px solid #ccc';
#echo '<table cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;border:1px solid #666;">';
$table_html = '<table cellspacing="0" cellpadding="0" border="0" class="datagrid">';
#echo '<th style="'.$header_style.'">' . implode('</th><th style="'.$header_style .'">', $headers) . '</th>';
$table_html .= '<th>' . implode('</th><th>', $headers) . '</th>';
$row_index = 0;
while ($row = $rows->getNext()) {
	$row_index ++;
	
	$table_html .= ($row_index%2==0) ? '<tr>' : '<tr class="altrow1">';
	for($i=0; $i < count($result_fields); $i++) {
		$field = $result_fields[$i];
		$field_value = $row->$field;
		if (strlen($field_value) == 0) $field_value = '&nbsp;';
		#$style = 'padding:4px 10px;';
		#$style .= 'border-right:1px solid #d9d9d9;';
		#echo '<td style="'.$style.'">' . $row->$field . '</td>';
		$table_html .= '<td>' . $row->$field . '</td>';
	}
	$table_html .= '</tr>';
}
if ($rows->getCount() == 0) $table_html .= '<tr><td align="center" colspan="' . count($headers) . '">There are not currently any records in this table.</td></tr>';
$table_html .= '</table>';
$datagrid = &Page::getControlById('datagrid');
$datagrid->setText($table_html);
?>