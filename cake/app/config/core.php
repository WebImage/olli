<?php
/* SVN FILE: $Id: core.php 4409 2007-02-02 13:20:59Z phpnut $ */
/**
 * This is core configuration file.
 *
 * Use it to configure core behaviour ofCake.
 *
 * PHP versions 4 and 5
 *
 * CakePHP(tm) :  Rapid Development Framework <http://www.cakephp.org/>
 * Copyright 2005-2007, Cake Software Foundation, Inc.
 *								1785 E. Sahara Avenue, Suite 490-204
 *								Las Vegas, Nevada 89104
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @filesource
 * @copyright		Copyright 2005-2007, Cake Software Foundation, Inc.
 * @link				http://www.cakefoundation.org/projects/info/cakephp CakePHP(tm) Project
 * @package			cake
 * @subpackage		cake.app.config
 * @since			CakePHP(tm) v 0.2.9
 * @version			$Revision: 4409 $
 * @modifiedby		$LastChangedBy: phpnut $
 * @lastmodified	$Date: 2007-02-02 07:20:59 -0600 (Fri, 02 Feb 2007) $
 * @license			http://www.opensource.org/licenses/mit-license.php The MIT License
 */
/**
 * If you do not have mod rewrite on your system
 * or if you prefer to use CakePHP pretty urls.
 * uncomment the line below.
 * Note: If you do have mod rewrite but prefer the
 * CakePHP pretty urls, you also have to remove the
 * .htaccess files
 * release/.htaccess
 * release/app/.htaccess
 * release/app/webroot/.htaccess
 */
//	define ('BASE_URL', env('SCRIPT_NAME'));
/**
 * Set debug level here:
 * - 0: production
 * - 1: development
 * - 2: full debug with sql
 * - 3: full debug with sql and dump of the current object
 *
 * In production, the "flash messages" redirect after a time interval.
 * With the other debug levels you get to click the "flash message" to continue.
 *
 */
 if (isset($_GET['debug'])) {
 	define('DEBUG', 3);
 } else {
	define('DEBUG', 0);
}
/**
 * Turn of caching checking wide.
 * You must still use the controller var cacheAction inside you controller class.
 * You can either set it controller wide, or in each controller method.
 * use var $cacheAction = true; or in the controller method $this->cacheAction = true;
 */
	define('CACHE_CHECK', false);
/**
 * Error constant. Used for differentiating error logging and debugging.
 * Currently PHP supports LOG_DEBUG
 */
	define('LOG_ERROR', 2);
/**
 * CakePHP includes 3 types of session saves
 * database or file. Set this to your preferred method.
 * If you want to use your own save handler place it in
 * app/config/name.php DO NOT USE file or database as the name.
 * and use just the name portion below.
 *
 * Setting this to cake will save files to /cakedistro/tmp directory
 * Setting it to php will use the php default save path
 * Setting it to database will use the database
 *
 */
	define('CAKE_SESSION_SAVE', 'php');
/**
 * If using you own table name for storing sessions
 * set the table name here.
 * DO NOT INCLUDE PREFIX IF YOU HAVE SET ONE IN database.php
 *
 */
	define('CAKE_SESSION_TABLE', 'cake_sessions');
/**
 * Set a random string of used in session.
 *
 */
	define('CAKE_SESSION_STRING', 'DYhG93b0qyJfIxfs2guVoUubWwvniR2G0FgaC9mi');
/**
 * Set the name of session cookie
 *
 */
	define('CAKE_SESSION_COOKIE', 'CAKEPHP');
/**
 * Set level of Cake security.
 *
 */
	define('CAKE_SECURITY', 'high');
/**
 * Set Cake Session time out.
 * If CAKE_SECURITY define is set
 * high: multiplied by 10
 * medium: is multiplied by 100
 * low is: multiplied by 300
 *
 *  Number below is seconds.
 */
	define('CAKE_SESSION_TIMEOUT', '120');
/**
 * Uncomment the define below to use cake built in admin routes.
 * You can set this value to anything you want.
 * All methods related to the admin route should be prefixed with the
 * name you set CAKE_ADMIN to.
 * For example: admin_index, admin_edit
 */
	define('CAKE_ADMIN', 'admin');
/**
 *  The define below is used to turn cake built webservices
 *  on or off. Default setting is off.
 */
	define('WEBSERVICES', 'off');
/**
 * Compress output CSS (removing comments, whitespace, repeating tags etc.)
 * This requires a/var/cache directory to be writable by the web server (caching).
 * To use, prefix the CSS link URL with '/ccss/' instead of '/css/' or use Controller::cssTag().
 */
	define('COMPRESS_CSS', false);
/**
 * If set to true, helpers would output data instead of returning it.
 */
	define('AUTO_OUTPUT', false);
/**
 * If set to false, session would not automatically be started.
 */
	define('AUTO_SESSION', true);
/**
 * Set the max size of file to use md5() .
 */
	define('MAX_MD5SIZE', (5 * 1024) * 1024);
/**
 * To use Access Control Lists with Cake...
 */
	define('ACL_CLASSNAME', 'DB_ACL');
	define('ACL_FILENAME', 'dbacl' . DS . 'db_acl');

/**
 * Custom functions and constants
 */
 	// Get an array index or return default value if it does not exist
	function cwi_get_param($arr, $name, $default=null) {
		if (isset($arr[$name])) {
			return $arr[$name];
		} else {
			return $default;
		}
	}
	
	function cwi_db_to_timestamp($db_date) {
		@list($date, $time) = explode(' ', $db_date);
		list($year, $month, $day) = explode('-', $date);
		if (!empty($time)) {
			list($hour, $minutes, $seconds) = explode(':', $time);
		} else {
			$hour = 0;
			$minutes =0;
			$seconds = 0;
		}
		return mktime($hour, $minutes, $seconds, $month, $day, $year);
	}
	
	function cwi_timestamp_to_db($timestamp) {
		return date('Y-m-d H:i:s', $timestamp);
	}
	
	function cwi_date_add ($interval, $number, $date) {
		$date_time_array  = getdate($date);
		$hours =  $date_time_array["hours"];
		$minutes =  $date_time_array["minutes"];
		$seconds =  $date_time_array["seconds"];
		$month =  $date_time_array["mon"];
		$day =  $date_time_array["mday"];
		$year =  $date_time_array["year"];
	
		switch ($interval) {
			case "yyyy": // Year
			$year +=$number;
			break;
			case "q": // Quarter
			$year +=($number*3);
			break;
			case "m": // Month
			$month +=$number;
			break;
			case "y": // Day of year
			case "d": // Day
			case "w": // Weekday
			$day+=$number;
			break;
			case "ww": // Week of year
			$day+=($number*7);
			break;
			case "h": // hour
			$hours+=$number;
			break;
	
			case "n": // Minute
			$minutes+=$number;
			break;
			case "s": // Second
			$seconds+=$number;
			break;
		}
		$timestamp =  mktime($hours ,$minutes, $seconds,$month ,$day, $year);
		return $timestamp;
	}
	/**
	 * Creates validation key for use with 
	 */
	function uPay_create_validation_key($ext_trans_id, $amount) {
		$key = UPAY_POSTING_KEY . $ext_trans_id . number_format($amount,2);
		
		//md5 key
		$key = md5($key);
		
		// Convert Hex to ASCII
		$p = '';
		for ($i=0; $i < strlen($key); $i=$i+2) {
			$p .= chr(hexdec(substr($key, $i, 2)));
		}
		// Return base64 encoded string
		return base64_encode($p);
	} 
	define('EMAIL_FROM', 'rjones@corporatewebimage.com');
	define('EMAIL_VOLUNTEERS', 'michele_crompton@csumb.edu');
	define('EMAIL_PROPOSECOURSE', EMAIL_FORM_VOLUNTEERS);
	define('EMAIL_ERRORS', 'rjones@corporatewebimage.com');
	
	//define('UPAY_SITE_ID', 3);
	define('UPAY_SITE_ID', 2); // new from marlene on Aug 13, 2007 - production
	define('UPAY_POSTING_KEY', 'OLLI');
	//define('UPAY_POST_LINK', 'https://epay.csumb.edu:8443/C20473test_upay/web/index.jsp');
	define('UPAY_POST_LINK', 'https://epay.csumb.edu/C20473_upay/web/index.jsp'); // new from marlene on Aug 13, 2007
	
	define('CART_TYPE_PRODUCT', 1);
	/*
	define('PRODUCT_TYPE_COURSE', 1);
	define('PRODUCT_TYPE_MEMBERSHIP', 2);
	*/
?>