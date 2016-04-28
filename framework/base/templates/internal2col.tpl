<?php
Page::addStylesheet('/cms/assets/css/sample.css');
?>
<!DOCTYPE html 
     PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
     "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
<?php echo Page::renderHeader(true); ?>
</head>
<body>
<div id="sitecontainer">
	<div id="headertop">
		<div id="logo"><img src="/cms/assets/img/tpl/logo.gif" width="365" height="55" border="0" /></div>
		<div id="main-nav">
			<div style="width:703px;">
				<div style="width:74px;margin-left:10px;padding-left:21px;float:left;"><a href="<?php if (Page::isAdminRequest()) echo ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'); else echo ConfigurationManager::get('DIR_WS_HOME'); ?>about/index.html">About Us</a></div>
				<div style="width:74px;margin-left:20px;padding-left:21px;float:left;border-left:1px solid #e1e1e1;"><a href="<?php if (Page::isAdminRequest()) echo ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'); else echo ConfigurationManager::get('DIR_WS_HOME'); ?>solutions/index.html">Solutions</a></div>
				<div style="width:74px;margin-left:20px;padding-left:21px;float:left;border-left:1px solid #e1e1e1;"><a href="<?php if (Page::isAdminRequest()) echo ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'); else echo ConfigurationManager::get('DIR_WS_HOME'); ?>products/index.html">Products</a></div>
				<div style="width:74px;margin-left:20px;padding-left:21px;float:left;border-left:1px solid #e1e1e1;"><a href="<?php if (Page::isAdminRequest()) echo ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'); else echo ConfigurationManager::get('DIR_WS_HOME'); ?>clients/index.html">Clients</a></div>
				<div style="width:74px;margin-left:20px;padding-left:21px;float:left;border-left:1px solid #e1e1e1;"><a href="<?php if (Page::isAdminRequest()) echo ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'); else echo ConfigurationManager::get('DIR_WS_HOME'); ?>services/index.html">Services</a></div>
				<div style="width:74px;margin-left:20px;padding-left:21px;float:left;border-left:1px solid #e1e1e1;"><a href="<?php if (Page::isAdminRequest()) echo ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'); else echo ConfigurationManager::get('DIR_WS_HOME'); ?>about/contact.html">Contacts</a></div>
				<br style="clear:both;" />
			</div>
		</div>
	</div>
	<div id="bodycontainer">
		<?php if (Page::isAdminRequest()) { ?>
			<div style="background-color:#fafafa;padding:5px;border:1px solid #e1e1e1;margin-bottom:5px;">
				[ <a href="/cms/admin/pages/edit.html?pageid=<?php echo Page::getPageId() ?>">Edit Meta Data</a> ]
				[ <a href="/cms/admin/pages/edit.html">Create New Page</a> ]
			</div>
		<?php } ?>
		
		<div class="body-internal">
			<cms:Error />
			<div style="width:464px;float:left;margin-right:13px;"><cms:EditableRegion id="ph_one_of_two" /></div>
			<div style="width:226px;float:left;"><cms:EditableRegion id="ph_two_of_two" /></div>
			<br style="clear:both;" />
		</div>
	</div>
	<div id="footerbottom"></div>
</div>
</body>
</html>