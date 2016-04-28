<?php

class AdminRequestHandler extends RequestHandler {
	private $requestHandler;
	function canHandleRequest() {
		if ($this->isAdminRequest()) {

			$request_url = $this->getPageRequest()->getInternalUrl();
			
			$check_admin_content = substr($request_url, 0, strlen(ConfigurationManager::get('DIR_WS_ADMIN_CONTENT')));
			
			if ($check_admin_content == ConfigurationManager::get('DIR_WS_ADMIN_CONTENT')) { // Editing content page
				$request_url = str_replace(ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'), ConfigurationManager::get('DIR_WS_HOME'), $request_url);
				
				FrameworkManager::loadLibrary('providers.requesthandlers.database.database');
				
				$database_request = new DatabaseRequestHandler();
				
				$new_page_request = clone $this->getPageRequest();
				$new_page_request->setInternalUrl($request_url);
				
				$database_request->setPageRequest( $new_page_request );
				
				if ($database_request->canHandleRequest()) { // Database managed page
					$this->requestHandler = $database_request;
					return true;
				} else {
					FrameworkManager::loadLibrary('providers.requesthandlers.file.file');
					$file_request = new FileRequestHandler();
					$file_request->setPageRequest($new_page_request);
					
					if ($file_request->canHandleRequest()) {
						die('<div style="width:600px;margin:10px auto;padding:20px;border:1px solid #ccc;">The page you have requested is valid, but is not editable in admin mode.  Please use your browser\'s back button to return to the previous page.</div>');
						#$this->requestHandler = $file_request;
						#return true;
					}					
				}
				
			} else { // Page within the admin
				
				$request_url = str_replace(ConfigurationManager::get('DIR_WS_ADMIN'), ConfigurationManager::get('DIR_WS_HOME'), $request_url);

				FrameworkManager::loadLibrary('providers.requesthandlers.file.file');
				
				$file_request = new FileRequestHandler();
				
				$system_path = '~/admin/';
				
				if (substr($request_url, 0, 8) == '/plugins') {
					$path_parts = explode('/', $request_url, 4);
					$plugin_name = $path_parts[2];
					$request_url = '/' . $path_parts[3];
					$system_path = ConfigurationManager::get('DIR_FS_PLUGINS') . $plugin_name . '/admin/';
#FrameworkManager::debug('Rewriting system path for plugins: ' . $system_path);
				}

				$file_page_request = clone $this->getPageRequest();
				$file_page_request->setInternalUrl($request_url);
				
				$file_request->setPageRequest($file_page_request);
				$file_request->setSystemPath($system_path);

				if ($file_request->canHandleRequest()) {
					$this->requestHandler = $file_request;
					return true;
				}
			}
			
		}
		
		return false;
	}
	
	function isAdminRequest() {
		$dir_ws_admin = substr(ConfigurationManager::get('DIR_WS_ADMIN'), 0, -1);
		$check_admin = substr(Page::getPath(), 0, strlen($dir_ws_admin));
		if ($dir_ws_admin == $check_admin) return true;
		return false;
	}
	
	function getPageId() {
		if ($request_handler = $this->getRequestHandler()) {
			return $request_handler->getPageId();
		}
		return false;
	}
	
	function getRequestHandler() {
		if (is_object($this->requestHandler) && is_a($this->requestHandler, 'RequestHandler')) {
			return $this->requestHandler;
		}
		return false;
	}
	
	function render() {
		if ($this->getRequestHandler()) {
			$output = $this->requestHandler->render();
			
			if (is_a($this->requestHandler, 'DatabaseRequestHandler')) {

				/* ******** */
				$admin_controls_content = '
					<div class="admin-header-controls">
						<div class="admin-header-controls-left">
							
							<a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'pages/"><span><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_back.gif" align="absmiddle" /> PAGES</span></a>
						';
				
				if ($page_id = $this->requestHandler->getPageId()) $admin_controls_content .= '
							<a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'pages/edit.html?pageid=' . $page_id . '"><span><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_cog.gif" align="absmiddle" /> META</span></a>';
							
				$admin_controls_content .= '
						</div>
						<div class="admin-header-controls-right"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'logo.png" width="235" height="37" alt="AthenaCMS" /></div>
						<br style="clear:both;" />
					</div>';
					
				$admin_controls = preg_replace("#[\n|\r|\t]+#", '', $admin_controls_content);
				$output = preg_replace('/(<\/body.*?>)/', '$1'.$admin_controls, $output);
				/* ******** */
			}
			return $output;
		}
		else return '';
	}
}

?>