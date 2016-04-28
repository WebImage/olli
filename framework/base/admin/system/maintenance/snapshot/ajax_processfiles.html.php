<?php

FrameworkManager::loadLogic('syspackage');

function ajax_process_files_error($error_message) {
	echo "{valid:false,message:'" . $error_message . "'}";
	exit;
}

$snapshot = Page::get('snapshot');

if (empty($snapshot)) {
	ajax_process_files_error('Invalid snapshot passed.');
	exit;
}

$tmp_path = ConfigurationManager::get('DIR_FS_TMP');
$snapshots = $tmp_path . 'snapshots/';

$this_snapshot = $snapshots . $snapshot . '/';

$registered_files = '';
$unassigned_files = array();
$packages = array();

if (file_exists($this_snapshot)) {
	$snapshot_info_file = $this_snapshot . 'snapshot.info';
	if (file_exists($snapshot_info_file)) {
		$snapshot_info = file_get_contents($snapshot_info_file);
		$sys_packages = SysPackageLogic::getPackages();

		while ($package = $sys_packages->getNext()) {
			$registered_files .= "\n" . $package->files;
			array_push($packages, $package->name);
		}
		
		$snapshot_files = explode("\n", $snapshot_info);
		foreach($snapshot_files as $snapshot_file) {
			if (!empty($snapshot_file) && substr($snapshot_file, 0, 1) != '#') {
				$snapshot_file_info = trim($snapshot_file);
				list($snapshot_file) = explode('|', $snapshot_file_info);
				if (strpos($registered_files, $snapshot_file) !== false) {
					//echo 'Y: ' . $snapshot_file . '<br />';
				} else {
					array_push($unassigned_files, $snapshot_file);				}
			}
		}
		echo "{valid:true,\nunassigned_files:['" . implode("','", $unassigned_files) . "'],\npackages:['" . implode("','", $packages) . "']}";
		exit;
				
	} else {
		ajax_process_files_error('snapshot.info file not found.');
	}
} else {
	ajax_process_files_error('Snapshot files not found.');
}


?>