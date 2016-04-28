<?php

$img_wait = '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'busyanim/wait30trans.gif" alt="Waiting" width="30" height="30" border="0" align="absmiddle" />';

$message_building_snapshot = $img_wait . ' processing file will take a few moments.';
$message_unassigned_files = $img_wait . ' gathering unassigned files.';

#$start_html = '<a href="#" onclick="createSnapshot();return false;">Click here to get started.</a>';
$start_html = '<a href="#" onclick="processFiles(\\\'20090606\\\');return false;">Click here to get started.</a>';
Page::addScriptText("
	$(document).ready(function() {
		$('#status_text').html('" . $start_html . "');
	});
	
	/**
	 * Step 1
	 */
	function createSnapshot() {
		$('#status_text').html('" . $message_building_snapshot . "');
		$.getJSON('ajax_create.html', function(response, status) {
			if (response.valid) {
				processFiles(response.snapshot);
			} else {
				displayError(response.message);
			}
		});
	}
	
	/**
	 * Step 2
	 */
	function processFiles(snapshot) {
		$('#status_text').html('" . $message_unassigned_files . "');
		$.getJSON('ajax_processfiles.html?snapshot=' + snapshot, function (response, status) {
			if (response.valid) {
				/*
					response.unassigned_files
					response.packages
				*/
				//files = response.unassigned_files;
				show_files_html = '';
				select_html = '<option value=\"\">-- None --</option>';
				for (p=0; p < response.packages.length; p++) {
					select_html += '<option value=\"' + response.packages[p] + '\">' + response.packages[p] + '</option>';
				}
				
				for (f=0; f < response.unassigned_files.length; f++) {
					if ( (f%2) == 0 ) class=''; else class='class=\"altrow1\"';
					show_files_html += '<tr><td ' + class + '>' + response.unassigned_files[f] + '</td><td ' + class + '><input type=\"hidden\" name=\"file[]\" value=\"' + response.unassigned_files[f] + '\" /><select name=\"file_package[]\">' + select_html + '</select></td></tr>';
				}
				
				$('#status_text').html('<form method=\"post\" action=\"packages.html\"><input type=\"hidden\" name=\"action\" value=\"updateunassigned\" /><table cellspacing=5 cellpadding border=0 class=datagrid><tr><th>File</th><th>Package</th></tr>' + show_files_html + '</table><input type=\"submit\" value=\"Update Packages\" /></form>');
				//alert('tis valid: ' + response.unassigned_files.length + '; ' + response.packages.length);
			} else {
				displayError(response.message);
			}
		});
	}
	
	function displayError(error_message) {
		$('#status_text').text('Error: ' + error_message);
	}
");

?>