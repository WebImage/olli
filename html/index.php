<?php

// Welcome to AthenaCMS
#header('Location: /backsoon.html');
include_once(__DIR__ . '/../vendor/autoload.php');
$dotenv = \Dotenv\Dotenv::create(__DIR__ . '/../');
$dotenv->safeLoad();

if (getenv('OFFLINE') == 'true' && substr($_SERVER['SCRIPT_URL'], 0, 6) != '/admin') {
	http_response_code(302);
	header('Location: /backsoon.html?lastchecked=' . date('Y-m-d:H:i:s'));
	exit;
}
// Optional setup file
//$setup_file = __DIR__ . '/../framework/sites/global/config/setup.php';
//if (file_exists($setup_file)) require($setup_file);
//require_once(__DIR__ . '/../framework/base/config/config.php');
require_once(__DIR__ . '/../framework/base/managers/framework_manager.php');
FrameworkManager::init();

ConfigurationManager::set('FILE_ORDER_LOG', getenv('ORDER_LOG'));
ConfigurationManager::set('CASHNET_URL', getenv('CASHNET_URL') ?: 'https://commerce.cashnet.com/csumbhir2'); // TEST=https://train.cashnet.com/csumbhir2test
ConfigurationManager::set('CASHNET_ITEM_CODE', getenv('CASHNET_ITEM_CODE') ?: 'HIR2FEE');

if (Roles::isUserInRole('AdmBase')) {
    $override_today = Page::get('overridetoday');
    if ($override_today) {
        SessionManager::set('overridetoday', date('Y-m-d H:i:s', strtotime($override_today)));
    }
}

if (Page::getPath() == '/admin') Page::redirect('/admin/');

/*
$model_files = glob(__DIR__ . '/../framework/base/models/*.xml');
//FrameworkManager::loadLibrary('sync.databasehelper');
FrameworkManager::loadLibrary('db.databasehelper');
FrameworkManager::loadLibrary('db.tablecreatorfactory');

try {
	foreach($model_files as $file) {
		$target_model = CWI_DB_DatabaseHelper::convertXmlToModel(file_get_contents($file));
		$exists = true;
		try {
			$existing_model = CWI_DB_DatabaseHelper::createModelFromTableKey($target_model->getTableName());
		} catch (Exception $e) {
			$exists = false;
		}

		$creator = CWI_DB_TableCreatorFactory::createFromModel($target_model);

		$sqls = [];
		if ($creator->tableExists()) {
			$diff = CWI_DB_ModelDiff::compareModels($existing_model, $target_model);
			$sqls = $creator->updateTableFieldsSql($diff);
			if (count($sqls) == 0) continue;
		} else {
			$sqls[] = $creator->createTableSql();
		}

		echo '<hr>';
		echo 'Table: ' . $target_model->getTableName() . ' - ' . ($creator->tableExists() ? 'Exists' : 'New') . '<br>';

		foreach($sqls as $sql) {
			echo $sql . ';<br>';
		}
	}
} catch (Exception $e) {
	echo 'Caught exception: ' . $e->getMessage() . '<br>';
}
*/

echo Page::render();