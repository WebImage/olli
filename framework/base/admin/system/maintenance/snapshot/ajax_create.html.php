<?php

class ArchiveFileData {
	var $localDir, $exportDir, $file, $modified;
	function __construct($local_dir, $export_dir, $file, $modified) {
		$this->localDir = $local_dir;
		$this->exportDir = $export_dir;
		$this->file = $file;
		$this->modified = $modified;
	}
}
function get_base_snapshot($dir_path, $level=0) {
	$dir_files = array();
	
	$configuration_base = ConfigurationManager::get('DIR_FS_FRAMEWORK_BASE');
	
	$dh = opendir($dir_path);
	while ($file = readdir($dh)) {
		if (!in_array($file, array('.', '..'))) {
			$local_system_path = $dir_path . $file;
			
			$export_dir = str_replace($configuration_base, '/', $dir_path);
			$export_path = $export_dir . $file;
		
			if (filetype($local_system_path) == 'dir') {
				$sub_dir = $local_system_path . '/';
				$dir_files = array_merge($dir_files, get_base_snapshot($sub_dir, $level+1));
			} else { // File
				array_push($dir_files, new ArchiveFileData($dir_path, $export_dir, $file, filemtime($local_system_path)) );
			}
		}
	}
	closedir($dh);
	
	return $dir_files;
}

/** 
 * Temporary path where framework snapshot will be stored
 */
$tmp_path = ConfigurationManager::get('DIR_FS_TMP');
$snapshot_date = date('YmdHis');
$snapshot_date = date('Ymd');

$snapshot_summary_text = '# Version: 1.0' . "\n" . '# Delimiter: |' . "\n" . '# Columns: Base File Path|Base System Modified Date|Export Date' . "\n" . '# Date Generated: ' . date('Y-m-d H:i:s') . "\n";

if (is_writable($tmp_path)) {
	$snapshot_dir = $tmp_path . 'snapshots/' . $snapshot_date;
	$snapshot_summary_file = $snapshot_dir . '/snapshot.info';
	
	if (!file_exists($snapshot_dir)) mkdir($snapshot_dir, 0777, true);
	
	$path = ConfigurationManager::get('DIR_FS_FRAMEWORK_BASE');
	#$path .= 'templates/';
	
	$files = get_base_snapshot($path);
	$total_files = 0;
	foreach($files as $file) {
		$total_files ++;
		$local_dir = $file->localDir;
		$export_dir = $file->exportDir;
		$file_name = $file->file;
		$modified = $file->modified;
		if (!file_exists($snapshot_dir . $export_dir)) {
			mkdir($snapshot_dir . $export_dir, 0777, true);
		}
		
		$copy_from = $local_dir . $file_name;
		$copy_to = $snapshot_dir . $export_dir . $file_name;
		copy($copy_from, $copy_to);
		/**
		 * File Format
		 * Each line represents one file with data in the format
		 * export_path_file|last_system_modified_date|last_export_date
		 */
		$snapshot_summary_text .= $export_dir.$file_name   .   '|'   .   $modified   .   '|'   .   mktime() . "\n";
	}
		
	file_put_contents($snapshot_summary_file, $snapshot_summary_text);

	// Return JSON object telling the caller that the process succeeded
	echo "{valid:true,message:'Success',snapshot:'" . $snapshot_date . "'}";

} else {
	// Return JSON object telling the caller that the process failed.
	echo "{valid:false,message='Cannot write to temporary location: " . $tmp_path . "'}";
}


?>