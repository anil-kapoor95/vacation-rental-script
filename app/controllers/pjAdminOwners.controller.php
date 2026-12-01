<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminOwners extends pjAdmin
{
	/**
	 * Server-side validation shared by create/update. Returns array(data, errorCode|null).
	 */
	private function validateOwnerInput($id = 0, $require_password = true)
	{
		$raw = pjAppController::cleanArray($this->_post->raw());
		$name = pjAppController::cleanText(isset($raw['name']) ? $raw['name'] : '');
		$email = pjAppController::cleanText(isset($raw['email']) ? $raw['email'] : '');
		$phone = pjAppController::cleanText(isset($raw['phone']) ? $raw['phone'] : '');
		$password = isset($raw['password']) ? (string) $raw['password'] : '';
		$data = array('name' => $name, 'email' => $email, 'phone' => $phone);
		if (pjAppController::isBlank($name) || pjAppController::isBlank($email))
		{
			return array($data, 'VAL01');
		}
		if (mb_strlen($name) > 255 || mb_strlen($phone) > 255)
		{
			return array($data, 'VAL05');
		}
		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255)
		{
			return array($data, 'VAL02');
		}
		$dup = pjAuthUserModel::factory()->where('t1.email', $email);
		if ((int) $id > 0)
		{
			$dup->where('t1.id !=', (int) $id);
		}
		if ($dup->findCount()->getData() > 0)
		{
			return array($data, 'VAL03');
		}
		if ($password !== '' || $require_password)
		{
			if (pjAppController::isBlank($password))
			{
				return array($data, 'VAL01');
			}
			$res = pjAuth::init()->validatePassword($password);
			if (!isset($res['status']) || $res['status'] !== 'OK')
			{
				return array($data, 'VAL04');
			}
			$data['password'] = $password;
		}
		return array($data, null);
	}
	
	public function pjActionCheckEmail()
	{
		$this->setAjax(true);
	
		if ($this->isXHR() && $this->isLoged())
		{
			if (!$this->_get->check('email') || $this->_get->toString('email') == '')
			{
				echo 'false';
				exit;
			}
			$pjOwnerModel = pjOwnerModel::factory();
			$pjOwnerModel->where('role_id', 3);
			$pjOwnerModel->where('t1.email', $this->_get->toString('email'));
			if ($this->isOwner())
			{
				$pjOwnerModel->where('t1.id !=', $this->getUserId());
			} elseif ($this->_get->check('id') && $this->_get->toInt('id') > 0) {
				$pjOwnerModel->where('t1.id !=', $this->_get->toInt('id'));
			}

			echo $pjOwnerModel->findCount()->getData() == 0 ? 'true' : 'false';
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
		
		if (self::isPost() && $this->_post->toInt('owner_create'))
		{
			$data = array();
			$data['role_id'] = 3;
			$data['status'] = $this->_post->check('status') ? 'T' : 'F';
			$data['ip'] = pjUtil::getClientIp();
			list($clean, $val_err) = $this->validateOwnerInput(0, true);
			if ($val_err !== null)
			{
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOwners&action=pjActionCreate&err=" . $val_err);
			}
			$id = pjOwnerModel::factory(array_merge($clean, $data))->insert()->getInsertId();
			if ($id !== false && (int) $id > 0)
			{
			    $err = 'AOW03';
			} else {
				$err = 'AOW04';
			}
			pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOwners&action=pjActionIndex&err=$err");
		}
		
		if (self::isGet())
		{
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminOwners.js');
		}
	}
	
	public function pjActionDeleteOwner()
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
		
		if ($this->_get->check('id') && $this->_get->toInt('id') > 0)
		{
			$pjOwnerModel = pjOwnerModel::factory();
			$arr = $pjOwnerModel->find($this->_get->toInt('id'))->getData();
			if (!empty($arr) && (int) $arr['role_id'] === 3 && pjListingModel::factory()->where('t1.owner_id', (int) $arr['id'])->findCount()->getData() > 0)
			{
				self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => __('lblOwnerHasProperties', true)));
			}
			if (!empty($arr) && (int) $arr['role_id'] === 3 && $pjOwnerModel->reset()->set('id', $arr['id'])->erase()->getAffectedRows() == 1)
			{
				self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Owner have been deleted.'));
			}
			self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Owner not found.'));
		}
		self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Missing, empty or invalid parameters.'));
	}
	
	public function pjActionDeleteOwnerBulk()
	{
		$this->setAjax(true);
	
		if (!$this->isXHR())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
		}
		
		if (!self::isPost())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'HTTP method not allowed.'));
		}
		
		$record = $this->_post->toArray('record');
		if (count($record))
		{
			$pjOwnerModel = pjOwnerModel::factory();
			$arr = pjOwnerModel::factory()->where('t1.role_id', 3)->whereIn('id', $record)->findAll()->getData();
			$free = array();
			foreach ($arr as $o)
			{
				if (pjListingModel::factory()->where('t1.owner_id', (int) $o['id'])->findCount()->getData() == 0)
				{
					$free[] = (int) $o['id'];
				}
			}
			if (!empty($arr) && empty($free))
			{
				self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => __('lblOwnerHasProperties', true)));
			}
			if (!empty($arr))
			{
				$pjOwnerModel->reset()->where('t1.role_id', 3)->whereIn('id', $free)->eraseAll();
				
				self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Owner(s) have been deleted.'));
			}
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Owner(s) not found.'));
		}
		self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing, empty or invalid parameters.'));
	}
	
	public function pjActionGetOwner()
	{
		$this->setAjax(true);
	
		if (!$this->isXHR())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
		}
		
		if (!pjAuth::factory('pjAdminOwners')->hasAccess())
		{
			$this->sendForbidden();
			return;
		}
		
		$pjOwnerModel = pjOwnerModel::factory();
		$pjOwnerModel->where('role_id', 3);
		if ($q = $this->_get->toString('q'))
		{
			$q = str_replace(array('%', '_'), array('\%', '\_'), trim($q));
			$pjOwnerModel->where(sprintf("t1.name LIKE '%1\$s' OR t1.email LIKE '%1\$s' OR t1.phone LIKE '%1\$s'", "%$q%"));
		}
		if (in_array($this->_get->toString('status'), array('T', 'F')))
		{
		    $pjOwnerModel->where('t1.status', $this->_get->toString('status'));
		}
		$column = 'name';
		$direction = 'ASC';
		$allowed_columns = array('name', 'email', 'last_login', 'status');
		if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
		{
			$column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
			$direction = strtoupper($this->_get->toString('direction'));
		}
		
		$total = $pjOwnerModel->findCount()->getData();
		$rowCount = $this->_get->toInt('rowCount') ? $this->_get->toInt('rowCount') : 10;
		$pages = ceil($total / $rowCount);
		$page = $this->_get->toInt('page') ? $this->_get->toInt('page') : 1;
		$offset = ((int) $page - 1) * $rowCount;
		if ($page > $pages)
		{
			$page = $pages;
		}

		$data = $pjOwnerModel
		->select('t1.id, t1.email, t1.name, DATE(t1.created) AS `created`, DATE(t1.last_login) AS `last_login`, t1.status, t1.is_active, t1.locked, t1.role_id')
		->orderBy("$column $direction")
		->limit($rowCount, $offset)
		->findAll()
		->getData();
		
		foreach($data as $k => $v) 
		{
		    $data[$k]['name'] = pjSanitize::clean($v['name']);
		    $data[$k]['email'] = pjSanitize::clean($v['email']);
		}

		self::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
	}
	
	public function pjActionIndex()
	{
		$this->checkLogin();
		
		if (!pjAuth::factory('pjAdminOwners')->hasAccess())
		{
			$this->sendForbidden();
			return;
		}
		
		$this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
		$this->appendJs('pjAdminOwners.js');
	}
	
	public function pjActionSaveOwner()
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
		if (!pjAuth::factory('pjAdminOwners', 'pjActionUpdate')->hasAccess())
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Access denied.'));
		}
		
		$params = array(
				'id' => $this->_get->toInt('id'),
				'column' => $this->_post->toString('column'),
				'value' => pjAppController::cleanText($this->_post->toString('value')),
		);
		if (!in_array($params['column'], array('status'), true) || !in_array($params['value'], array('T', 'F'), true))
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
		}
		if (!(isset($params['id'], $params['column'], $params['value'])
				&& pjValidation::pjActionNumeric($params['id'])
				&& pjValidation::pjActionNotEmpty($params['column'])))
		{
			self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
		}
		
		$pjOwnerModel = pjOwnerModel::factory();
		$pjOwnerModel->where('t1.role_id', 3)->where('t1.id', (int) $params['id'])->limit(1)->modifyAll(array($params['column'] => $params['value']));
		
		self::jsonResponse(array('status' => 'OK', 'code' => 200));
	}
	
	public function pjActionUpdate()
	{
		$this->checkLogin();
		
		if (!pjAuth::factory()->hasAccess())
		{
			$this->sendForbidden();
			return;
		}
			
		if (self::isPost() && $this->_post->toInt('owner_update'))
		{
			$data = array();
			$data['role_id'] = 3;
			$data['status'] = $this->_post->check('status') ? 'T' : 'F';
			$owner_id = $this->_post->toInt('id');
			$cur = pjOwnerModel::factory()->find($owner_id)->getData();
			if (empty($cur) || (int) $cur['role_id'] !== 3)
			{
				pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminOwners&action=pjActionIndex&err=AOW08");
			}
			list($clean, $val_err) = $this->validateOwnerInput($owner_id, false);
			if ($val_err !== null)
			{
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOwners&action=pjActionUpdate&id=" . $owner_id . "&err=" . $val_err);
			}
			pjOwnerModel::factory()->set('id', $owner_id)->modify(array_merge($clean, $data));

			pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOwners&action=pjActionIndex&err=AOW01");
		} 
		
		if (self::isGet())
		{
			$arr = pjOwnerModel::factory()->find($this->_get->toInt('id'))->getData();
			if (count($arr) === 0)
			{
				pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminOwners&action=pjActionIndex&err=AOW08");
			}
			$this->set('arr', $arr);
			
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminOwners.js');
		}
	}
}
?>