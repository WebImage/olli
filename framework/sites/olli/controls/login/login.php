<?php
/**
 * Changelog
 * 06/08/2010	Added the ability to customize the submit button
 */
class LoginControl extends WebControl {

	// Create User
	var $m_displayCreateUser	= false;
	var $m_createUserText		= 'Create new account';
	var $m_createUserUrl		= '/createaccount.html';

	// Remember me
	var $m_displayRememberMe	= false; // Not implemented
	var $m_rememberText		= 'Remember me';

	// Password recovery
	var $m_displayPasswordRecover	= false;
	var $m_passwordRecoveryText	= 'Forgotten your password?';
	var $m_passwordRecoveryUrl	= '/recoverpassword.html';

	// Login Text
	var $m_loginButtonText		= 'Login';
	var $m_loginButtonImage	= '';
	var $m_loginButtonImageWidth	= '';
	var $m_loginButtonImageHeight	= '';

	var $m_titleText		= ''; //Please log in';
	var $m_usernameText		= 'Username: <br />';
	var $m_passwordText		= 'Password: <br />';

	// Form Info
	var $m_formAction		= null;

	function __construct($init_array=array()) {
		if (empty($this->m_formAction)) $this->m_formAction = ConfigurationManager::get('DIR_WS_HOME') . 'login.html';
		parent::__construct($init_array);
	}

	function prepareContent() {
		static $n_instances = 0;
		$n_instances++;
		$id_user = sprintf('loginuser%d', $n_instances);
		$id_pass = sprintf('loginpass%d', $n_instances);

		$user_val = Page::isPostBack() ? Page::getStructFieldValue('membership', 'username') : Page::get('username');
		$pass_val = Page::isPostBack() ? Page::getStructFieldValue('membership', 'password'): '';

		$form_html = '<form id="login-form" method="post" action="' . $this->m_formAction . '">';
		if (!empty($this->m_titleText)) $form_html .= '<div id="login-title">'.$this->m_titleText .'</div>';
		$form_html .= '<div class="form-row"><label for="' . $id_user . '" class="input">' . $this->m_usernameText . '</label><input type="text" id="' . $id_user . '" name="auto[membership][username]" value="' . htmlentities($user_val) . '" class="full input" /></div>';
		$form_html .= '<div class="form-row"><label for="' . $id_pass . '" class="input">' . $this->m_passwordText . '</label><input type="password" id="' . $id_pass .'" name="auto[membership][password]" value="' . htmlentities($pass_val) . '" class="full input" /></div>';

		if ($return_path = Page::get('returnpath')) {
			$form_html .= '<input type="hidden" name="returnpath" value="' . $return_path . '" />';
		}

		$form_html .= '<div class="form-row">';
		$form_html .= '<input type="checkbox" name="agree_terms" id="agree_terms_login" value="true"' . (Page::get('agree_terms')=='true' ? ' checked="checked"': '') . ' /> ';
		$form_html .= '<label for="agree_terms_login">I have read and agree to the <a href="/terms.html" target="_blank">Terms and Conditions</a></label>';
		$form_html .= '</div>';

		if (empty($this->m_loginButtonImage)) { // Standard form button
			$form_html .= '<div class="form-row"><input type="submit" value="'.$this->m_loginButtonText.'" class="primary btn" /></div>';
		} else {
			$image_html = '<div class="form-row"><input type="image" src="' . ConfigurationManager::getValueFromString($this->m_loginButtonImage) . '"';
			if (!empty($this->m_loginButtonImageWidth)) $image_html .= ' width="' . $this->m_loginButtonImageWidth . '"';
			if (!empty($this->m_loginButtonImageHeight)) $image_html .= ' height="' . $this->m_loginButtonImageHeight . '"';
			if (!empty($this->m_loginButtonText)) $image_html .= ' alt="' . $this->m_loginButtonText . '" style="margin-top:10px;"';
			$image_html .= ' /></div>';
			$form_html .= $image_html;
		}

		$form_html .= '</form>';
		$this->setRenderedContent($form_html);
	}
}