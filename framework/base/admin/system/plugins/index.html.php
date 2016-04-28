<?php
FrameworkManager::loadLibrary('xml.compile');
FrameworkManager::loadLogic('plugin');

if ($install_plugin = Page::get('install')) {
	if (PluginLogic::installPluginByName($install_plugin)) {
		NotificationManager::addMessage('The plugin ' . $install_plugin . ' was installed.');
	} else {
		ErrorManage::addError('There was an error while installing the ' . $install_plugin . ' plugin.');
	}
}

$rs_installed_plugins = PluginLogic::getInstalledPlugins();
$dg_installed_plugins = &Page::getControlById('dg_installed_plugins');
$dg_installed_plugins->setData($rs_installed_plugins);

$rs_notinstalled_plugins = PluginLogic::getNotInstalledPlugins();
$dg_notinstalled_plugins = &Page::getControlById('dg_notinstalled_plugins');
$dg_notinstalled_plugins->setData($rs_notinstalled_plugins);

?>