<?php

require(__DIR__ . '/framework.php');

$clear_date = date('Y-m-d H:i:s', strtotime('-1 week'));
$dao = new DataAccessObject();
$query = $dao->commandQuery("DELETE FROM " . DatabaseManager::getTable('cart') . " WHERE created <= '" . $clear_date . "'");
