<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>App Builder</title>
<script type="text/javascript" language="javascript" src="<?php echo ConfigurationManager::get('DIR_WS_GASSETS_JS') ?>jquery/jquery.js"></script>
<script type="text/javascript" language="javascript" src="<?php echo ConfigurationManager::get('DIR_WS_GASSETS_JS') ?>aim.js"></script>
<script type="text/javascript" language="javascript">
	var DIR_WS_APPBUILDER = '<?php echo ConfigurationManager::get('DIR_WS_ADMIN') ?>appbuilder/';
	function loadView(url, viewport_id) {
		url_split = url.split('?');
		url = url_split[0];
		query_string = '';
		if (url_split.length > 1) {
			query_string = url_split[1];
		}

		if (url.substr(0, 5) == 'views') {
			url = DIR_WS_APPBUILDER + url + '.html';
			if (query_string.length > 0) url += '?' + query_string;
		}
		$.get(url, function(data, status) {
			if (status == 'success') {
				$('#' + viewport_id).html(data);
			}
		});

	}
</script>
<style>
.datagrid table { border-collapse:collapse; }
.datagrid th, .datagrid td { padding: 5px; font-size:9.5pt; }
.datagrid th { background-color:#e1e1e1; border:1px solid #ccc; font-weight:bold; letter-spacing:1px; }
.datagrid td { border:1px solid #e1e1e1; }
</style>
</head>
<body>
<div style="background-color:#e1e1e1;padding:10px;margin:10px 0;">
	Header
</div>
<cms:Notification />
<cms:Error />
<cms:PlaceHolder id="mainview" />
<div style="background-color:#e1e1e1;padding:10px;margin:10px 0;">
	Footer
</div>
</body>
</html>
