<?php

// Payment Structure
/*
class PaymentInfo {
	var $_authorizationCode;
	var $_bankAccountName;
	var $_bankAccountNumber;
	var $_bankAccountType;
	var $_bankName;
	var $_bankRoutingNumber;
	var $_billingAddressId;
	var $_checkNumber;
	var $_confirmationCode;
	var $_creditCardCsc;
	var $_creditCardExpiration;
	var $_creditCardName;
	var $_creditCardNumber;
	var $_creditCardType;
	var $_licenseDob;
	var $_licenseNumber;
	var $_licenseState;
	var $_paymentOptionId;
	var $_textResponse;
	
	function PaymentInfo($payment_info_struct=null) {
		if (!is_null($payment_info_struct)) {
		}
	}
	
	function getAuthorizationCode() { return $this->_authorizationCode; }
	function getBankAccountName() { return $this->_bankAccountName; }
	function getBankAccountNumber() { return $this->_bankAccountNumber; }
	function getBankAccountType() { return $this->_bankAccountType; }
	function getBankName() { return $this->_bankName; }
	function getBankRoutingNumber() { return $this->_bankRoutingNumber; }
	function getBillingAddressId() { return $this->_billingAddressId; }
	function getCheckNumber() { return $this->_checkNumber; }
	function getConfirmationCode() { return $this->_confirmationCode; }
	function getCreditCardCsc() { return $this->_creditCardCsc; }
	function getCreditCardExpiration() { return $this->_creditCardExpiration; }
	function getCreditCardName() { return $this->_creditCardName; }
	function getCreditCardNumber() { return $this->_creditCardNumber; }
	function getCreditCardType() { return $this->_creditCardType; }
	function getLicenseDob() { return $this->_licenseDob; }
	function getLicenseNumber() { return $this->_licenseNumber; }
	function getLicenseState() { return $this->_licenseState; }
	function getPaymentOptionId() { return $this->_paymentOptionId; }
	function getTextResponse() { return $this->_textResponse; }
	
	function setAuthorizationCode($authorization_code) { $this->_authorizationCode = $authorization_code; }
	function setBankAccountName($bank_account_name) { $this->_bankAccountName = $bank_account_name; }
	function setBankAccountNumber($bank_account_number) { $this->_bankAccountNumber = $bank_account_number; }
	function setBankAccountType($bank_account_type) { $this->_bankAccountType = $bank_account_type; }
	function setBankName($bank_name) { $this->_bankName = $bank_name; }
	function setBankRoutingNumber($bank_routing_number) { $this->_bankRoutingNumber = $bank_routing_number; }
	function setBillingAddressId($billing_address_id) { $this->_billingAddressId = $billing_address_id; }
	function setCheckNumber($check_number) { $this->_checkNumber = $check_number; }
	function setConfirmationCode($confirmation_code) { $this->_confirmationCode = $confirmation_code; }
	function setCreditCardCsc($credit_card_csc) { $this->_creditCardCsc = $credit_card_csc; }
	function setCreditCardExpiration($credit_card_expiration) { $this->_creditCardExpiration = $credit_card_expiration; }
	function setCreditCardName($credit_card_name) { $this->_creditCardName = $credit_card_name; }
	function setCreditCardNumber($credit_card_number) { $this->_creditCardNumber = $credit_card_number; }
	function setCreditCardType($credit_card_type) { $this->_creditCardType = $credit_card_type; }
	function setLicenseDob($license_dob) { $this->_licenseDob = $license_dob; }
	function setLicenseNumber($license_number) { $this->_licenseNumber = $license_number; }
	function setLicenseState($license_state) { $this->_licenseState = $license_state; }
	function setPaymentOptionId($payment_option_id) { $this->_paymentOptionId = $payment_option_id; }
	function setTextResponse($text_response) { $this->_textResponse = $text_response; }
}
*/
class IPaymentOption {
	var $_errors = array();
	var $_order;
	
	function validateForm() {}
	function addError($error_message) {}
	function getErrors() {}
	function anyErrors() {}
	function setOrder(&$order) {}
	function getOrder() {}
	function getInterface() {}
	function postProcess() { return true; }
}

/*
class IPaymentProvider {
	function Charge($ipayment_info) {
	}
} */

class IPaymentGateway {
	var $_paymentOption;
	function charge(&$message) {}
}

class PaymentGateway extends IPaymentGateway {
	var $_paymentOption;
	function charge(&$message) { return true; }
	
	function getPaymentOption() { return $this->_paymentOption; }	
	function setPaymentOption($payment_option) { $this->_paymentOption = $payment_option; }
}

/**
 * Consolidate payment interface display to one class.
 * At this time this helper class is only used by 
 * billing.html.php to build the payment interface.
 * It is not intended to be used anywhere else, or to be entirely flexible.
 */
class PaymentInterfaceHelper {
	function attachPaymentOptionsToControlByName($placeholder_name, $order) {
		// Get payment info
		$payments = $order->getPayments();
		if (isset($payments[0])) $payment = $payments[0];
		
		// Get object (no error checking)
		$placeholder_object = &Page::getControlById($placeholder_name);
		
		// Load required logic
		FrameworkManager::loadLogic('paymentoption');
		FrameworkManager::loadLogic('customerpaymentmethod');
		
		// Get available payment options
		$available_payment_options = PaymentOptionLogic::getPaymentOptions();
		
		// Add required javascript library
		Page::addScript(ConfigurationManager::get('DIR_WS_GASSETS_JS') . 'jquery/jquery.js');
		
		if ($available_payment_options->getCount() == 0) {
			$error_control = new LiteralControl();
			$error_control->setText('<p>There are not currently any payment methods available.  Site may be misconfigured.  If this problem persists, please contact support.');
			$placeholder_object->addControl($error_control);
		}
		// Iterate thru options
		while ($available_payment_option = $available_payment_options->getNext()) {

			$payment_option_id = 'payment_' . $available_payment_option->file_key;
			$payment_option_checkbox_id = 'payment_option_' . $available_payment_option->file_key;
			
			// Only display the payment option as an option if there are multiple options available
			if ($available_payment_options->getCount() > 1) {
				$input_type = 'radio';
			} else {
				$input_type = 'hidden';
			}
			
			// Create the input control (radio or hidden)
			$input_control_options = array(
				'id'		=> $payment_option_checkbox_id,
				'structKey'	=> 'payment_option',
				'type'		=> $input_type,
				'value'		=> $available_payment_option->file_key,
				'text'		=> $available_payment_option->name
			);

			$has_option = false;

			if ($payment_option = PaymentManager::getPaymentOption($available_payment_option)) {

				$payment_option_struct = $payment_option->getPaymentOption();
				
				if (isset($payment) && $payment_option_struct->id == $payment->payment_option_id) {

					$payment_option->setPayment( CustomerPaymentMethodLogic::unlockAndSummarizePaymentStruct($payment) );
				}
				
				$payment_option_interface = $payment_option->getInterface();
		
				$payment_method_control = new LiteralControl(array('class'=>'payment-option', 'style'=>'border:1px solid #ccc;'));
				$payment_method_control->setWrapOutput('<div%s>%s</div>');
				$payment_method_control->setId($payment_option_id);
				$payment_method_control->setText($payment_option_interface);

				$has_option = true;
				
			}
			
			$select_payment_option = new InputControl($input_control_options);

			if (Page::get('payment_option') != $available_payment_option->file_key && $available_payment_options->getCount() > 1) {
				$hide_payment_option = "$('#" . $payment_option_id . "').hide();";
			} else {
				$hide_payment_option = '';
			}

			// Wrap whole payment option
			$wrap_payment_method = new LiteralControl(array('class'=>'payment-option-container'));
			$wrap_payment_method->setWrapOutput('
								<div%s>%s
									<script type="text/javascript" language="javascript">
										' . $hide_payment_option . '
										$(\'#' . $payment_option_checkbox_id . '\').click(function() {
											$(\'#' . $placeholder_name . ' .payment-option:not(' . $payment_option_id . ')\').hide();
											$(\'#' . $payment_option_id . '\').show();
										});
									</script>
								</div>');
		
			// Wrap payment option label
			$wrap_payment_label = new LiteralControl(array('class'=>'payment-option-label'));
			$wrap_payment_label->setWrapOutput('<div%s>%s</div>');
			
			// Add select box to label
			$wrap_payment_label->addControl($select_payment_option);
			
			// Add label to payment option
			$wrap_payment_method->addControl($wrap_payment_label);
			
			if ($has_option) {
				$wrap_payment_method->addControl($payment_method_control);
			}
			
			// Add payment option to payment option list
			$placeholder_object->addControl($wrap_payment_method);
		
		}
	}
}

class PaymentOption {
	var $_errors = array();
	var $_order;
	var $_paymentOption;
	#var $_paymentInfo; // PaymentInfo
	var $_payment; // OrderPayment
	var $_params; // Dictionary
	
	function PaymentOption() {
		// Load required database structure
		FrameworkManager::loadStruct('orderpayment');
		
		$this->setPayment(new OrderPaymentStruct());
		$this->_params = new Dictionary();
	}
	
	function getFormFieldName($field_name) { 
		$payment_option = $this->getPaymentOption();
		return $payment_option->file_key . '_' . $field_name;
	}
	
	/**
	 * Double checks that all required fields are defined within the $this->_paymentInfo object
	 * Should be implemented within the implementing class
	 */
	function validatePaymentStruct() {}
	function validateForm() { 
		$this->resetErrors();
		$this->bindFormToPayment();
		return $this->validatePaymentStruct();
	}
	function addError($error_message) { array_push($this->_errors, $error_message); }
	function resetErrors() { $this->_errors = array(); }
	function anyErrors() { return (count($this->_errors) > 0); }
	
	function getErrors() { return $this->_errors; }
	function getOrder() { return $this->_order; }
	function getPayment() { return $this->_payment; }
	#function getPaymentInfo() { return $this->_paymentInfo; }
	function getDisplayControl() { return false; }
	function getPaymentOption() { return $this->_paymentOption; }
	function getParam($param_name) { return $this->_params->get($param_name); }
	
	function setOrder(&$order) { $this->_order = $order; }
	function setPayment($payment) { $this->_payment = $payment; }
	function setPaymentOption($payment_option_struct) {
		// Automatically set the payment info's payment_option_id
		/*
		$payment_info = $this->getPaymentInfo();
		$payment_info_option_id = $payment_info->getPaymentOptionId();
		if (empty($payment_info_option_id)) $payment_info->setPaymentOptionId($payment_option_struct->id);
		$this->setPaymentInfo($payment_info);
		// Store payment option
		*/
		$this->_paymentOption = $payment_option_struct;
	}
	#function setPaymentInfo($payment_info) { $this->_paymentInfo = $payment_info; }
	function setParam($param_name, $param_value) { $this->_params->set($param_name, $param_value); }
	
	function postProcess() { return true; }
	
	function charge() {
		$order = $this->getOrder();
		$order_struct = $order->getOrderStruct();
		$charge = $order_struct->total;
		
		if (empty($charge)) { // Checks for zero (0) or empty
			
			$order->complete();
			$this->postProcess();
			return true;
			
		} else {
			if ($payment_gateway = PaymentManager::getPaymentGateway($this)) {

				// Process order & payment
				$message = '';
				if ($payment_gateway->charge($message)) {
					$this->postProcess();
					return true;
				} else {
					$this->addError($message);			
				}
				
			} 
			
		}
		
		return false;

	}
	
	/**
	 * Translates $this->_paymentInfo to the form to be used
	 * Should be implemented within the implementing class
	 */
	function bindPaymentToForm() { return false; }
	/**
	 * Translates the form data to the $this->_paymentInfo object
	 * Should be implemented within the implementing class
	 */
	function bindFormToPayment() { return false; }
	
	/**
	 * Build the interface for the payment option
	 * Structure of compile taken primarily from ControlLogic::getCompiledControlContents(), which gets a control (.html) and processing files(.html.php) - if available
	 */
	function getInterface() {
		$output = '';
		
		if ($payment_option = $this->getPaymentOption()) {
			FrameworkManager::loadLogic('control');
		
			$control_file_src = '~/libraries/providers/payment/' . $payment_option->file_key . '/' . $payment_option->file_key . '.html';
			
			// Make sure control file exists
			if ($control_file = PathManager::translate($control_file_src)) {
				// Open file
				$fp = fopen($control_file, 'r');
				// Initialize control content
				$control_contents = '';
				// Open file
				if ($fp = fopen(PathManager::translate($control_file), 'r')) {
					// Read the file
					while ($read = fread($fp, 1024)) {
						// Pass contents to control content
						$control_contents .= $read;
					}
					// Close file pointer
					fclose($fp);
					
					$tag_matches = array();
					preg_match_all('/%getFormFieldName\(\'(.+?)\'\)%/', $control_contents, $tag_matches);
					
					if (isset($tag_matches[0]) && count($tag_matches[0]) > 0) {
						for ($i=0; $i < count($tag_matches[0]); $i++) {
							$control_contents = str_replace($tag_matches[0][$i], $this->getFormFieldName($tag_matches[1][$i]), $control_contents);
						}
					}
					
					// Compile Control
					$control_object = CompileControl::compile($control_contents);

					ob_start();
					eval($control_object->init_code);
					// Translate payment info to form
					$this->bindPaymentToForm();
#					if ($control_file_code_src = PathManager::translate($control_file_src . '.php')) {
#						include($control_file_code_src);
#					}
				
					eval($control_object->attach_init_code);
					eval($control_object->render_code);
					$output = ob_get_contents();
					ob_end_clean();
				}
			}
		}
		
		return $output;
	}
}


class PaymentManager {

	function getPaymentOptionByPaymentOptionId($payment_option_id) {
		FrameworkManager::loadLogic('paymentoption');
		$payment_option_struct = PaymentOptionLogic::getPaymentOptionById($payment_option_id);
		return PaymentManager::getPaymentOption($payment_option_struct);
	}
	
	#function getPaymentOption($payment_option_struct, $order=null) {
	function getPaymentOption($payment_option_struct) {
		
		if (is_object($payment_option_struct)) {
			$file_key	= $payment_option_struct->file_key;
			$system_key	= $payment_option_struct->system_key;
			$class_name	= $system_key . 'PaymentOption';

			if ($class_file = PathManager::translate('~/libraries/providers/payment/' . $file_key . '/' . $file_key . '_option.php')) {
				
				if (@include_once($class_file)) {

					if (class_exists($class_name)) {

						$payment_option = new $class_name;
						$payment_option->setPaymentOption($payment_option_struct);

						FrameworkManager::loadLogic('paymentoptionparameter');

						$params = PaymentOptionParameterLogic::getParametersByPaymentOptionId($payment_option_struct->id);
						
						if ($params) {
							while ($param = $params->getNext()) {
								$payment_option->setParam($param->parameter, $param->value);
							}
						}
						
						return $payment_option;					
					}
					
				}
			
			}
		}
		
		return false;
	}
	
	#function getPaymentOptionFromFileKey($payment_gateway_key, $order=null) {
	function getPaymentOptionFromFileKey($payment_gateway_key) {
		FrameworkManager::loadLogic('paymentoption');
		
		if ($payment_option_struct = PaymentOptionLogic::getPaymentOptionByFileKey($payment_gateway_key)) {
			#return PaymentManager::getPaymentOption($payment_option_struct, $order);
			return PaymentManager::getPaymentOption($payment_option_struct);
		}

		return false;
	}
	
	function getPaymentGateway($payment_option) { // $payment_option = PaymentOption
	
		if ($payment_option_struct = $payment_option->getPaymentOption()) {
			
			$class_name = $payment_option_struct->system_key . 'PaymentGateway';
			
			if ($class_file = PathManager::translate('~/libraries/providers/payment/' . $payment_option_struct->file_key . '/' . $payment_option_struct->file_key . '_gateway.php')) {

				if (@include_once($class_file)) {

					if (class_exists($class_name)) {

						$gateway = new $class_name;
						$gateway->setPaymentOption($payment_option);
						return $gateway;
						
						
					}
					
				}
				
			}
			
		} 

		return false;		
	}
	
}

?>