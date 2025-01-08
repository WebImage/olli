<?php

namespace OLLI\String;

class PhoneHelper
{
	public static function validate(string $phone): bool
	{
		$phone = preg_replace('/[()\- ]+/', '', $phone);
		if (strlen($phone) < 10) return false;
		else if (!is_numeric($phone)) return false;

		return true;
	}
	public static function normalizePhone(string $phone)
	{
		$tPhone = preg_replace('/[()\- ]+/', '', $phone);
		if (is_numeric($tPhone)) {
			if (strlen($tPhone) == 11 && substr($tPhone, 0, 1) == '1') $tPhone = substr($tPhone, 1); // Drop country code
			if (strlen($tPhone) == 10) $tPhone = sprintf('(%s) %s-%s', substr($tPhone, 0, 3), substr($tPhone, 3, 3), substr($tPhone, 6));
			$phone = $tPhone;
		}
		return $phone;
	}
}