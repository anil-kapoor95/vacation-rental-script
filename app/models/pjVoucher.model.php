<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjVoucherModel extends pjAppModel
{
	protected $primaryKey = 'id';
	
	protected $table = 'vouchers';
	
	protected $schema = array(
		array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'code', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'type', 'type' => 'enum', 'default' => 'percent'),
		array('name' => 'discount', 'type' => 'decimal', 'default' => '0'),
		array('name' => 'valid_from', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'valid_to', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'valid', 'type' => 'enum', 'default' => 'period'),
		array('name' => 'every', 'type' => 'enum', 'default' => ':NULL'),
		array('name' => 'status', 'type' => 'enum', 'default' => 'T'),
		array('name' => 'created', 'type' => 'datetime', 'default' => ':NOW()'),
		array('name' => 'modified', 'type' => 'datetime', 'default' => ':NULL')
	);
	
	public static function factory($attr=array())
	{
		return new pjVoucherModel($attr);
	}
	
	/**
	 * @return array ids of the properties the voucher is assigned to
	 */
	public static function getListingIds($voucher_id)
	{
		$ids = array();
		$rows = pjVoucherListingModel::factory()->where('t1.voucher_id', (int) $voucher_id)->findAll()->getData();
		foreach ($rows as $row)
		{
			$ids[] = (int) $row['listing_id'];
		}
		sort($ids);
		return $ids;
	}
	
	/**
	 * Replaces the properties of the voucher with the given ids.
	 */
	public static function setListingIds($voucher_id, $listing_ids)
	{
		$voucher_id = (int) $voucher_id;
		pjVoucherListingModel::factory()->where('voucher_id', $voucher_id)->eraseAll();
		foreach (array_unique(array_map('intval', (array) $listing_ids)) as $lid)
		{
			if ($lid > 0)
			{
				pjVoucherListingModel::factory(array('voucher_id' => $voucher_id, 'listing_id' => $lid))->insert();
			}
		}
	}
	
	/**
	 * Is the code already used by another voucher that is assigned to one of the properties?
	 */
	public static function codeTaken($listing_ids, $code, $exclude_id=0)
	{
		$listing_ids = array_values(array_filter(array_map('intval', (array) $listing_ids)));
		if (empty($listing_ids))
		{
			return false;
		}
		$m = pjVoucherModel::factory()
			->join('pjVoucherListing', 't2.voucher_id=t1.id', 'inner')
			->whereIn('t2.listing_id', $listing_ids)
			->where('t1.code', self::normalize($code));
		if ((int) $exclude_id > 0)
		{
			$m->where('t1.id !=', (int) $exclude_id);
		}
		return $m->findCount()->getData() > 0;
	}
	
	/**
	 * Does the property have at least one active voucher?
	 */
	public static function hasActive($listing_id)
	{
		return pjVoucherModel::factory()
			->join('pjVoucherListing', 't2.voucher_id=t1.id', 'inner')
			->where('t2.listing_id', (int) $listing_id)
			->where('t1.status', 'T')
			->findCount()->getData() > 0;
	}
	
	/**
	 * Number of reservations that currently use the voucher (cancelled reservations do not count).
	 */
	public static function countUsed($voucher_id)
	{
		return (int) pjReservationModel::factory()
			->where('t1.voucher_id', (int) $voucher_id)
			->where("t1.status <> 'Cancelled'")
			->findCount()->getData();
	}
	
	/**
	 * One normal form for a voucher code everywhere (create, edit, check code, apply, reservation):
	 * leading/trailing white space (including non-breaking and zero-width spaces) is removed and the code is upper-cased.
	 */
	public static function normalize($code)
	{
		$code = (string) $code;
		$code = preg_replace('/^[\s\x{00A0}\x{200B}\x{FEFF}]+|[\s\x{00A0}\x{200B}\x{FEFF}]+$/u', '', $code);
		if ($code === NULL)
		{
			return '';
		}
		return strtoupper($code);
	}
	
	/**
	 * A normalized code must be 1-50 characters: letters, digits, dash, underscore, dot (no spaces).
	 */
	public static function isValidFormat($code)
	{
		return $code !== '' && strlen($code) <= 50 && preg_match('/^[A-Z0-9_\-\.]+$/', $code) === 1;
	}
	
	/**
	 * Validates a voucher code for a property and the price of the stay (before tax).
	 * Returns array('status' => 'OK'|'invalid'|'property'|'inactive'|'expired'|'notyet', 'voucher' => array|NULL, 'discount' => float)
	 * The discount can never be greater than the price of the stay.
	 */
	public static function check($listing_id, $code, $amount, $checkin=NULL)
	{
		$res = array('status' => 'invalid', 'voucher' => NULL, 'discount' => 0);
		$code = self::normalize($code);
		if ($code === '')
		{
			$res['status'] = 'empty';
			return $res;
		}
		if (!self::isValidFormat($code))
		{
			return $res;
		}
		$m = pjVoucherModel::factory();
		$voucher = $m->join('pjVoucherListing', 't2.voucher_id=t1.id', 'inner')->where('t2.listing_id', (int) $listing_id)->where('t1.code', $code)->limit(1)->findAll()->getDataIndex(0);
		if (!$voucher)
		{
			$other = pjVoucherModel::factory()->where('t1.code', $code)->findCount()->getData();
			$res['status'] = $other > 0 ? 'property' : 'invalid';
			return $res;
		}
		$res['voucher'] = $voucher;
		$checkin = !empty($checkin) ? date('Y-m-d', strtotime($checkin)) : date('Y-m-d');
		if ($voucher['status'] != 'T')
		{
			$res['status'] = 'inactive';
		} elseif (!self::isValidOn($voucher, $checkin)) {
			$res['status'] = 'date';
		} else {
			$discount = $voucher['type'] == 'percent' ? round((float) $amount * (float) $voucher['discount'] / 100, 2) : (float) $voucher['discount'];
			$res['discount'] = round(min($discount, (float) $amount), 2);
			$res['status'] = 'OK';
		}
		return $res;
	}
	
	/**
	 * Is the voucher valid for the check-in date (Y-m-d) of the booking?
	 * valid = period    : check-in date between valid_from and valid_to (either can be empty = no limit)
	 *         fixed     : check-in date is exactly valid_from
	 *         recurring : check-in date falls on the weekday in `every` (and, when set, between valid_from and valid_to)
	 */
	public static function isValidOn($voucher, $date)
	{
		$valid = !empty($voucher['valid']) ? $voucher['valid'] : 'period';
		if ($valid == 'fixed')
		{
			return !empty($voucher['valid_from']) && $voucher['valid_from'] == $date;
		}
		if (!empty($voucher['valid_from']) && $date < $voucher['valid_from'])
		{
			return false;
		}
		if (!empty($voucher['valid_to']) && $date > $voucher['valid_to'])
		{
			return false;
		}
		if ($valid == 'recurring')
		{
			return strtolower(date('l', strtotime($date))) == strtolower((string) $voucher['every']);
		}
		return true;
	}
	
	/**
	 * Short readable description of when the voucher is valid (dynamic labels, used in the admin grid).
	 */
	public static function validityText($voucher, $date_format)
	{
		$valid = !empty($voucher['valid']) ? $voucher['valid'] : 'period';
		$from = !empty($voucher['valid_from']) ? date($date_format, strtotime($voucher['valid_from'])) : NULL;
		$to = !empty($voucher['valid_to']) ? date($date_format, strtotime($voucher['valid_to'])) : NULL;
		if ($valid == 'fixed')
		{
			return (string) $from;
		}
		$range = ($from === NULL && $to === NULL) ? '' : (($from ?: '...') . ' - ' . ($to ?: '...'));
		if ($valid == 'recurring')
		{
			$days = __('days', true);
			$map = array('sunday' => 0, 'monday' => 1, 'tuesday' => 2, 'wednesday' => 3, 'thursday' => 4, 'friday' => 5, 'saturday' => 6);
			$k = strtolower((string) $voucher['every']);
			$day = isset($map[$k], $days[$map[$k]]) ? $days[$map[$k]] : ucfirst($k);
			return __('lblVoucherEvery', true) . ' ' . $day . ($range !== '' ? ' (' . $range . ')' : '');
		}
		return $range !== '' ? $range : __('lblVoucherNoLimit', true);
	}
	
	/**
	 * Customer-facing text (dynamic labels) for a voucher check result.
	 */
	public static function message($status, $code='')
	{
		switch ($status)
		{
			case 'OK':
				return sprintf(__('front_voucher_applied', true), pjSanitize::html($code));
			case 'property':
			case 'inactive':
			case 'expired':
			case 'notyet':
			case 'date':
			case 'empty':
				return __('front_voucher_err_' . $status, true);
			default:
				return __('front_voucher_err_invalid', true);
		}
	}
}
?>
