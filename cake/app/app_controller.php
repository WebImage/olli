<?php

class AppController extends Controller {
	var $user;
	function beforeFilter() {
		loadComponent('User');

		// Create User
		$this->user = new OlliUserComponent();
		$this->user->startup($this);
		
		// Create Cart
		$this->user->initCart();
		
		loadComponent('AdminUser');
		$this->admin_user = new AdminUserComponent();
		$this->admin_user->startup($this);
		
		if (isset($this->params['admin']) && !$this->admin_user->isLoggedIn()) {
			$this->redirect(DIR_WS_HOME . 'admin/login');
		}
		
		/**
		 * Select Template Tabs
		 */
		switch ($this->name) {
			case 'Pages':
				switch ($this->here) {
					case '/pages/education/index':
						$this->set('tab_selected', 'education');
						break;
					case '/pages/about/iwantto':
						$this->set('tab_selected', 'iwantto');
						break;
					case '/pages/events/index':
						$this->set('tab_selected', 'events');
						break;
					case '/pages/volunteers/index':
						$this->set('tab_selected', 'volunteers');
						break;
					case '/pages/about/directions':
						$this->set('tab_selected', 'directions');
						break;
					case '/pages/about/contact';
						$this->set('tab_selected', 'contact');
						break;
					default:
						$this->set('tab_selected', 'home');
						break;
				}
				break;
			case 'Members':
				switch ($this->action) {
					case 'cart':
						$this->set('tab_selected', 'cart');
						break;
				}
				break;
			case 'Courses':
			case 'SpeakerSeries':
				$this->set('tab_selected', 'education');
				break;
			case 'Volunteers':
				$this->set('tab_selected', 'volunteers');
				break;
			default:
				$this->set('tab_selected', 'home');
		}
	}
}

?>