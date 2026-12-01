<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
/**
 * Vouchers are property-specific. Admin manages all vouchers; an owner manages only the vouchers of the properties he owns.
 */
class pjAdminVouchers extends pjAdmin
{
	/**
	 * Properties the current user may attach vouchers to (all for admin, own for an owner).
	 */
	private function getAllowedListings()
	{
		$m = pjListingModel::factory()
			->select("t1.id, t1.owner_id, t2.content AS title, t1.listing_refid, t3.name AS owner_name, t3.email AS owner_email")
			->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='%u'", $this->getLocaleId()), 'left outer')
			->join('pjAuthUser', 't3.id=t1.owner_id', 'left outer');
		if ($this->isOwner())
		{
			$m->where('t1.owner_id', $this->getUserId());
		}
		return $m->orderBy('title ASC')->findAll()->getData();
	}
	
	/**
	 * Returns the voucher (with `listing_ids` = its properties) or NULL when it does not exist.
	 * An owner can only reach a voucher whose properties are all his own.
	 */
	private function getVoucherForUser($id)
	{
		$id = (int) $id;
		if ($id <= 0)
		{
			return NULL;
		}
		$arr = pjVoucherModel::factory()->find($id)->getData();
		if (empty($arr))
		{
			return NULL;
		}
		$arr['listing_ids'] = pjVoucherModel::getListingIds($id);
		if ($this->isOwner())
		{
			$own = array();
			foreach ($this->getAllowedListings() as $l) { $own[] = (int) $l['id']; }
			if (empty($arr['listing_ids']) || count(array_diff($arr['listing_ids'], $own)) > 0)
			{
				return NULL;
			}
		}
		return $arr;
	}
	
	/**
	 * Cleans and validates posted data. Returns array(data, ok).
	 */
	private $voucher_listing_ids = array();
	
	private function prepareData($listing_ids, $current_id=0, $multi=false)
	{
		$post = $this->_post->raw();
		$data = array();
		$ok = true;
		$chosen = isset($post['listing_id']) ? (array) $post['listing_id'] : array();
		$chosen = array_values(array_unique(array_map('intval', $multi ? $chosen : array_slice($chosen, 0, 1))));
		if (!$multi && empty($chosen) && isset($post['listing_id']))
		{
			$chosen = array((int) $post['listing_id']);
		}
		if (empty($chosen))
		{
			$ok = false;
		}
		foreach ($chosen as $cid)
		{
			if (!in_array($cid, $listing_ids, true))
			{
				$ok = false;
			}
		}
		$this->voucher_listing_ids = $chosen;
		$data['code'] = isset($post['code']) ? pjVoucherModel::normalize($post['code']) : '';
		if (!pjVoucherModel::isValidFormat($data['code']))
		{
			$ok = false;
		}
		$data['type'] = isset($post['type']) && $post['type'] == 'amount' ? 'amount' : 'percent';
		$discount = isset($post['discount']) ? str_replace(',', '.', trim($post['discount'])) : '';
		if (!is_numeric($discount) || (float) $discount <= 0 || ($data['type'] == 'percent' && (float) $discount > 100))
		{
			$ok = false;
		}
		$data['discount'] = $ok ? round((float) $discount, 2) : 0;
		$data['valid'] = isset($post['valid']) && in_array($post['valid'], array('period', 'fixed', 'recurring'), true) ? $post['valid'] : 'period';
		$weekdays = array('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');
		$data['every'] = ':NULL';
		if ($data['valid'] == 'recurring')
		{
			if (isset($post['every']) && in_array($post['every'], $weekdays, true))
			{
				$data['every'] = $post['every'];
			} else {
				$ok = false;
			}
		}
		foreach (array('valid_from', 'valid_to') as $f)
		{
			$v = isset($post[$f]) ? trim($post[$f]) : '';
			if ($data['valid'] == 'fixed' && $f == 'valid_to')
			{
				$v = '';
			}
			if ($v === '')
			{
				$data[$f] = ':NULL';
			} elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) !== false) {
				$data[$f] = $v;
			} else {
				$ok = false;
			}
		}
		if ($data['valid'] == 'fixed' && $data['valid_from'] === ':NULL')
		{
			$ok = false;
		}
		if ($ok && $data['valid_from'] !== ':NULL' && $data['valid_to'] !== ':NULL' && $data['valid_from'] > $data['valid_to'])
		{
			$ok = false;
		}
		$data['status'] = $this->_post->check('status') ? 'T' : 'F';
		if ($ok)
		{
			if (pjVoucherModel::codeTaken($this->voucher_listing_ids, $data['code'], $current_id))
			{
				$ok = false;
			}
		}
		return array($data, $ok);
	}
	
	public function pjActionIndex()
	{
		$this->checkLogin();
		if (!pjAuth::factory()->hasAccess())
		{
			$this->sendForbidden();
			return;
		}
		$listing_arr = $this->getAllowedListings();
		$owner_arr = array();
		if (!$this->isOwner())
		{
			foreach ($listing_arr as $l)
			{
				if ((int) $l['owner_id'] > 0)
				{
					$owner_arr[$l['owner_id']] = $l['owner_name'] != '' ? $l['owner_name'] : $l['owner_email'];
				}
			}
			asort($owner_arr);
		}
		$this->set('listing_arr', $listing_arr);
		$this->set('owner_arr', $owner_arr);
		
		$this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
		$this->appendJs('pjAdminVouchers.js');
	}
	
	public function pjActionGetVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR())
		{
			$listing_ids = array();
			foreach ($this->getAllowedListings() as $l) { $listing_ids[] = (int) $l['id']; }
			
			$pjVoucherModel = pjVoucherModel::factory();
			$tblVL = pjVoucherListingModel::factory()->getTable();
			$tblL = pjListingModel::factory()->getTable();
			$tblML = pjMultiLangModel::factory()->getTable();
			$tblU = pjAuthUserModel::factory()->getTable();
			if (empty($listing_ids))
			{
				$pjVoucherModel->where('1=0');
			} elseif ($this->isOwner()) {
				# an owner sees the vouchers whose properties are all his own
				$pjVoucherModel->where(sprintf("EXISTS (SELECT 1 FROM `%1\$s` AS X WHERE X.voucher_id = t1.id) AND NOT EXISTS (SELECT 1 FROM `%1\$s` AS X WHERE X.voucher_id = t1.id AND X.listing_id NOT IN (%2\$s))", $tblVL, implode(',', $listing_ids)));
			}
			if ($q = $this->_get->toString('q'))
			{
				$q = pjObject::escapeString($q);
				$pjVoucherModel->where(sprintf("(t1.code LIKE '%%%2\$s%%' OR EXISTS (SELECT 1 FROM `%1\$s` AS X INNER JOIN `%3\$s` AS M ON M.model='pjListing' AND M.foreign_id=X.listing_id AND M.field='title' WHERE X.voucher_id = t1.id AND M.content LIKE '%%%2\$s%%'))", $tblVL, $q, $tblML));
			}
			if (in_array($this->_get->toString('status'), array('T', 'F')))
			{
				$pjVoucherModel->where('t1.status', $this->_get->toString('status'));
			}
			if ($this->_get->toInt('listing_id') > 0)
			{
				$pjVoucherModel->where(sprintf("EXISTS (SELECT 1 FROM `%s` AS X WHERE X.voucher_id = t1.id AND X.listing_id = %u)", $tblVL, $this->_get->toInt('listing_id')));
			}
			if (!$this->isOwner() && $this->_get->toInt('owner_id') > 0)
			{
				$pjVoucherModel->where(sprintf("EXISTS (SELECT 1 FROM `%s` AS X INNER JOIN `%s` AS L ON L.id=X.listing_id WHERE X.voucher_id = t1.id AND L.owner_id = %u)", $tblVL, $tblL, $this->_get->toInt('owner_id')));
			}
			
			$column = 'created';
			$direction = 'DESC';
			$sortable = array('code' => 't1.code', 'listing_title' => 'listing_title', 'owner_name' => 'owner_name', 'discount_text' => 't1.discount', 'validity' => 't1.valid_from', 'status' => 't1.status');
			$order_by = 't1.created';
			if ($this->_get->toString('column') && isset($sortable[$this->_get->toString('column')]) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
			{
				$column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
				$direction = strtoupper($this->_get->toString('direction'));
				$order_by = $sortable[$column];
			}
			
			$total = $pjVoucherModel->findCount()->getData();
			$rowCount = $this->_get->toInt('rowCount') ?: 10;
			$pages = ceil($total / $rowCount);
			$page = $this->_get->toInt('page') ?: 1;
			$offset = ((int) $page - 1) * $rowCount;
			if ($page > $pages)
			{
				$page = $pages;
			}
			
			$data = $pjVoucherModel
				->select(sprintf("t1.*,
					(SELECT GROUP_CONCAT(M.content ORDER BY M.content SEPARATOR ', ') FROM `%1\$s` AS X INNER JOIN `%2\$s` AS M ON M.model='pjListing' AND M.foreign_id=X.listing_id AND M.field='title' AND M.locale=%5\$u WHERE X.voucher_id = t1.id) AS listing_title,
					(SELECT GROUP_CONCAT(DISTINCT IF(U.name IS NULL OR U.name = '', U.email, U.name) ORDER BY U.name SEPARATOR ', ') FROM `%1\$s` AS X INNER JOIN `%3\$s` AS L ON L.id=X.listing_id INNER JOIN `%4\$s` AS U ON U.id=L.owner_id WHERE X.voucher_id = t1.id) AS owner_name",
					$tblVL, $tblML, $tblL, $tblU, $this->getLocaleId()))
				->orderBy("$order_by $direction")
				->limit($rowCount, $offset)
				->findAll()
				->getData();
			
			foreach ($data as $k => $item)
			{
				$data[$k]['discount_text'] = $item['type'] == 'percent' ? rtrim(rtrim(number_format((float) $item['discount'], 2, '.', ''), '0'), '.') . '%' : pjCurrency::formatPrice($item['discount']);
				$data[$k]['validity'] = pjVoucherModel::validityText($item, $this->option_arr['o_date_format']);
				$data[$k]['listing_title'] = (string) $item['listing_title'];
			}
			pjAppController::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
		}
		exit;
	}
	
	public function pjActionCreate()
	{
		$this->checkLogin();
		if (!pjAuth::factory()->hasAccess())
		{
			$this->sendForbidden();
			return;
		}
		$listing_arr = $this->getAllowedListings();
		$listing_ids = array();
		foreach ($listing_arr as $l) { $listing_ids[] = (int) $l['id']; }
		
		if (self::isPost() && $this->_post->toInt('voucher_create'))
		{
			list($data, $ok) = $this->prepareData($listing_ids, 0, true);
			$err = 'AV04';
			if ($ok)
			{
				$data['created'] = date('Y-m-d H:i:s');
				$id = pjVoucherModel::factory($data)->insert()->getInsertId();
				if ($id !== false && (int) $id > 0)
				{
					pjVoucherModel::setListingIds($id, $this->voucher_listing_ids);
					$err = 'AV01';
				}
			}
			pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=$err");
		}
		
		if (self::isGet())
		{
			$this->set('listing_arr', $listing_arr);
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminVouchers.js');
		}
	}
	
	public function pjActionUpdate()
	{
		$this->checkLogin();
		if (!pjAuth::factory()->hasAccess())
		{
			$this->sendForbidden();
			return;
		}
		$listing_arr = $this->getAllowedListings();
		$listing_ids = array();
		foreach ($listing_arr as $l) { $listing_ids[] = (int) $l['id']; }
		
		if (self::isPost() && $this->_post->toInt('voucher_update'))
		{
			$id = $this->_post->toInt('id');
			if (!$this->getVoucherForUser($id))
			{
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=AV08");
			}
			list($data, $ok) = $this->prepareData($listing_ids, $id, true);
			if ($ok)
			{
				$data['modified'] = date('Y-m-d H:i:s');
				pjVoucherModel::factory()->set('id', $id)->modify($data);
				pjVoucherModel::setListingIds($id, $this->voucher_listing_ids);
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=AV03");
			}
			pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionUpdate&id=$id&err=AV04");
		}
		
		if (self::isGet())
		{
			$arr = $this->getVoucherForUser($this->_get->toInt('id'));
			if (empty($arr))
			{
				pjUtil::redirect(PJ_INSTALL_URL . "index.php?controller=pjAdminVouchers&action=pjActionIndex&err=AV08");
			}
			$usage_arr = pjReservationModel::factory()
				->select('t1.id, t1.name, t1.created, t1.date_from, t1.date_to, t1.status, t1.discount, t1.amount')
				->where('t1.voucher_id', $arr['id'])
				->orderBy('t1.created DESC')
				->findAll()->getData();
			$this->set('arr', $arr);
			$this->set('usage_arr', $usage_arr);
			$this->set('listing_arr', $listing_arr);
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminVouchers.js');
		}
	}
	
	public function pjActionCheckCode()
	{
		$this->setAjax(true);
		if ($this->isXHR())
		{
			$code = pjVoucherModel::normalize($this->_get->toString('code'));
			$id = $this->_get->toInt('id');
			$allowed_ids = array();
			foreach ($this->getAllowedListings() as $l) { $allowed_ids[] = (int) $l['id']; }
			$listing_ids = array_values(array_intersect($allowed_ids, array_map('intval', explode(',', $this->_get->toString('listing_id')))));
			if (empty($listing_ids) || $code === '')
			{
				echo 'true';
				exit;
			}
			echo pjVoucherModel::codeTaken($listing_ids, $code, $id) ? 'false' : 'true';
		}
		exit;
	}
	
	public function pjActionSaveVoucher()
	{
		$this->setAjax(true);
		if (!$this->isXHR())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
		}
		if (!self::isPost())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
		}
		if (!pjAuth::factory('pjAdminVouchers', 'pjActionUpdate')->hasAccess())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Access denied.'));
		}
		$id = $this->_get->toInt('id');
		$column = $this->_post->toString('column');
		$value = $this->_post->toString('value');
		if ($column !== 'status' || !in_array($value, array('T', 'F')) || !$this->getVoucherForUser($id))
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
		}
		pjVoucherModel::factory()->set('id', $id)->modify(array('status' => $value, 'modified' => date('Y-m-d H:i:s')));
		self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Voucher has been updated.'));
	}
	
	public function pjActionStatusVoucher()
	{
		$this->setAjax(true);
		if (!$this->isXHR())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
		}
		if (!self::isPost())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
		}
		if (!pjAuth::factory('pjAdminVouchers', 'pjActionUpdate')->hasAccess())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Access denied.'));
		}
		$record = $this->_post->toArray('record');
		if (empty($record))
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
		}
		foreach ($record as $id)
		{
			$v = $this->getVoucherForUser($id);
			if ($v)
			{
				pjVoucherModel::factory()->set('id', $v['id'])->modify(array('status' => $v['status'] == 'T' ? 'F' : 'T', 'modified' => date('Y-m-d H:i:s')));
			}
		}
		self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Status has been updated.'));
	}
	
	public function pjActionDeleteVoucher()
	{
		$this->setAjax(true);
		if (!$this->isXHR())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
		}
		if (!self::isPost())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
		}
		if (!pjAuth::factory()->hasAccess())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Access denied.'));
		}
		$v = $this->getVoucherForUser($this->_get->toInt('id'));
		if (!$v)
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
		}
		if (pjReservationModel::factory()->where('t1.voucher_id', $v['id'])->findCount()->getData() > 0)
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => __('lblVoucherInUse', true)));
		}
		pjVoucherModel::setListingIds($v['id'], array());
		pjVoucherModel::factory()->set('id', $v['id'])->erase();
		self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Voucher has been deleted.'));
	}
	
	public function pjActionDeleteVoucherBulk()
	{
		$this->setAjax(true);
		if (!$this->isXHR())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
		}
		if (!self::isPost())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
		}
		if (!pjAuth::factory()->hasAccess())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Access denied.'));
		}
		$record = $this->_post->toArray('record');
		if (empty($record))
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
		}
		$deleted = 0;
		$skipped = 0;
		foreach ($record as $id)
		{
			$v = $this->getVoucherForUser($id);
			if (!$v)
			{
				continue;
			}
			if (pjReservationModel::factory()->where('t1.voucher_id', $v['id'])->findCount()->getData() > 0)
			{
				$skipped++;
				continue;
			}
			pjVoucherModel::setListingIds($v['id'], array());
		pjVoucherModel::factory()->set('id', $v['id'])->erase();
			$deleted++;
		}
		if ($skipped > 0 && $deleted == 0)
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => __('lblVoucherInUse', true)));
		}
		self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Voucher(s) has been deleted.'));
	}
}
?>
