<?php
Page::addScript(ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_JS') . 'general.js');
Page::addScript(ConfigurationManager::get('DIR_WS_ADMIN_GASSETS_JS') . 'wysiwyg/wysiwyg.js');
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
		<?php if (Page::isAdminRequest() && Roles::isUserInRole('AdmBase')) { ?>
			<div style="background-color:#fafafa;padding:5px;border:1px solid #e1e1e1;border-left:0;border-right:0;margin-bottom:5px;">
				[ <a href="<?php echo ConfigurationManager::get('DIR_WS_ADMIN') ?>pages/edit.html?pageid=<?php echo Page::getPageId() ?>">Edit Meta Data</a> ]
				[ <a href="<?php echo ConfigurationManager::get('DIR_WS_ADMIN') ?>pages/edit.html">Create New Page</a> ]
			</div>
		<?php } ?>
		<div id="logo"><img src="/cms/assets/img/tpl/logo.gif" width="365" height="55" border="0" /></div>
		<div id="main-nav">
		</div>
		
	</div>
	<div id="bodycontainer">		
		<p><img src="<?php echo ConfigurationManager::get('DIR_WS_ASSETS_IMG') ?>sect/home/banners/alwaysnew.jpg" width="703" height="258" border="0" /></p>
		<div style="width:703px;margin-top:20px;">
			<cms:Error />
			<cms:EditableRegion id="ph_home" />
			<div style="width:214px;float:left;padding:5px;border:1px solid #e1e1e1;"><cms:EditableRegion id="ph_one_of_three" /></div>
			<div style="width:214px;float:left;padding:5px;margin-left:12px;margin-right:13px;border:1px solid #e1e1e1;"><cms:EditableRegion id="ph_two_of_three" /></div>
			<div style="width:214px;float:left;padding:5px;border:1px solid #e1e1e1;"><cms:EditableRegion id="ph_three_of_three" /></div>
			<br style="clear:both;" />
		</div>
	</div>
	<div id="footerbottom"></div>
</div>
</body>
</html>