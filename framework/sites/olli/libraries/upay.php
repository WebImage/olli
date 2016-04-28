<?php
/**
 * Creates validation key for use with 
 */
function uPay_create_validation_key($upay_posting_key, $ext_trans_id, $amount) {
	$key = $upay_posting_key . $ext_trans_id . number_format($amount,2);
	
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