<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminReservations extends pjAdmin
{
    /**
     * Owners may only act on reservations of their own properties.
     */
    public function beforeFilter()
    {
        if (!parent::beforeFilter())
        {
            return false;
        }
        if ($this->isOwner() && !$this->ownerScopeAllowed())
        {
            if ($this->isXHR())
            {
                self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Access denied.'));
            }
            pjUtil::redirect(PJ_INSTALL_URL . "index.php?controller=pjAdminReservations&action=pjActionIndex&err=AR10");
        }
        return true;
    }
    
    private function ownerScopeAllowed()
    {
        $action = $this->_get->toString('action');
        $listing_ids = array();
        $res_ids = array();
        foreach (array('listing_id') as $k)
        {
            if ($this->_get->check($k) && $this->_get->toInt($k) > 0) { $listing_ids[] = $this->_get->toInt($k); }
            if ($this->_post->check($k) && $this->_post->toInt($k) > 0) { $listing_ids[] = $this->_post->toInt($k); }
        }
        if (in_array($action, array('pjActionUpdate', 'pjActionDeleteReservation'), true))
        {
            if ($this->_get->toInt('id') > 0) { $res_ids[] = $this->_get->toInt('id'); }
            if ($this->_post->toInt('id') > 0) { $res_ids[] = $this->_post->toInt('id'); }
        }
        if (in_array($action, array('pjActionEmailConfirmation', 'pjActionSmsConfirmation'), true))
        {
            if ($this->_get->toInt('reservation_id') > 0) { $res_ids[] = $this->_get->toInt('reservation_id'); }
            if ($this->_post->toInt('id') > 0) { $res_ids[] = $this->_post->toInt('id'); }
            if ($this->_post->toInt('reservation_id') > 0) { $res_ids[] = $this->_post->toInt('reservation_id'); }
        }
        if ($action === 'pjActionDeleteReservationBulk' && $this->_post->check('record'))
        {
            foreach ($this->_post->toArray('record') as $rid) { if ((int) $rid > 0) { $res_ids[] = (int) $rid; } }
        }
        foreach ($res_ids as $rid)
        {
            $r = pjReservationModel::factory()->find($rid)->getData();
            if (empty($r)) { return false; }
            $listing_ids[] = (int) $r['listing_id'];
        }
        foreach (array_unique($listing_ids) as $lid)
        {
            if (!$this->canAccessListing($lid)) { return false; }
        }
        return true;
    }
    
    /**
     * Server-side validation + clean-up of a reservation submitted from the admin form.
     * Returns a VAL error code or NULL. $post is cleaned in place (whitelisted columns only).
     */
    private function cleanReservationPost(&$post, $is_update)
    {
        $allowed = array('uuid', 'listing_id', 'status', 'payment_method', 'date_from', 'date_to', 'amount', 'tax', 'security', 'deposit', 'name', 'email', 'phone', 'notes', 'voucher_code', 'id', 'dates', 'days');
        $post = array_intersect_key(pjAppController::cleanArray($post), array_flip($allowed));
        foreach (array('name', 'email', 'phone', 'uuid') as $k)
        {
            if (isset($post[$k])) { $post[$k] = pjAppController::cleanText($post[$k]); }
        }
        if (pjAppController::isBlank(isset($post['name']) ? $post['name'] : '')) { return 'VAL01'; }
        if (mb_strlen($post['name']) > 255 || (isset($post['phone']) && mb_strlen($post['phone']) > 255)) { return 'VAL05'; }
        if (isset($post['email']) && $post['email'] !== '' && (!filter_var($post['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($post['email']) > 255)) { return 'VAL02'; }
        if (!isset($post['status']) || !in_array($post['status'], array('Confirmed', 'Pending', 'Cancelled'), true)) { return 'VAL01'; }
        foreach (array('amount', 'tax', 'security', 'deposit') as $k)
        {
            if (isset($post[$k]) && $post[$k] !== '')
            {
                if (!is_numeric($post[$k]) || (float) $post[$k] < 0 || (float) $post[$k] > 99999999) { return 'VAL06'; }
            }
        }
        if ($is_update && isset($post['uuid']))
        {
            if (pjAppController::isBlank($post['uuid'])) { return 'VAL01'; }
            if (pjReservationModel::factory()->where('t1.uuid', $post['uuid'])->where('t1.id !=', (int) $post['id'])->findCount()->getData() > 0) { return 'VAL03'; }
        }
        return null;
    }

    
    private function pjActionGetDays($data, $format=true)
    {
        $response = array('code' => 100);
        if (isset($data['listing_id']) && (int) $data['listing_id'] > 0 &&
            isset($data['date_from']) && isset($data['date_to']) &&
            !empty($data['date_from']) && !empty($data['date_to']))
        {
            if ($format)
            {
                $date_from = pjDateTime::formatDate($data['date_from'], $this->option_arr['o_date_format']);
                $date_to = pjDateTime::formatDate($data['date_to'], $this->option_arr['o_date_format']);
            } else {
                $date_from = $data['date_from'];
                $date_to = $data['date_to'];
            }
            $from = strtotime($date_from);
            $to = strtotime($date_to);
            if ($from > $to)
            {
                $tmp = $from;
                $from = $to;
                $to = $tmp;
            }
            
            $arr = pjListingModel::factory()->find($data['listing_id'])->getData();
            if (!empty($arr))
            {
                $nights = ceil(abs($to - $from) / 86400);
                if ((int) $arr['o_price_based_on'] === 1)
                {
                    $nights += 1;
                }
                
                if ($arr['o_min_booking_lenght'] <= $nights && $arr['o_max_booking_lenght'] >= $nights)
                {
                    $response['code'] = 200;
                }
            }
        }
        return $response;
    }
    
    private function pjActionGetAvailability($data, $format=true)
    {
        $response = array('code' => 100);
        if (isset($data['listing_id']) && (int) $data['listing_id'] > 0 &&
            isset($data['date_from']) && isset($data['date_to']) &&
            !empty($data['date_from']) && !empty($data['date_to']))
        {
            if ($format)
            {
                $date_from = pjDateTime::formatDate($data['date_from'], $this->option_arr['o_date_format']);
                $date_to = pjDateTime::formatDate($data['date_to'], $this->option_arr['o_date_format']);
            } else {
                $date_from = $data['date_from'];
                $date_to = $data['date_to'];
            }
            if (strtotime($date_from) > strtotime($date_to))
            {
                $tmp = $date_from;
                $date_from = $date_to;
                $date_to = $tmp;
            }
            
            $arr = pjListingModel::factory()->find($data['listing_id'])->getData();
            if (empty($arr))
            {
                return $response;
            }
            
            $nightMode = (int) $arr['o_price_based_on'] === 2;
            
            $where_str = "(t1.status='Confirmed')";
            if($arr['o_book_pending'] == 0)
            {
                $where_str = "(t1.status='Confirmed' OR t1.status='Pending')";
            }
            
            $pjReservationModel = pjReservationModel::factory()
            ->where('t1.listing_id', $data['listing_id'])
            ->where($where_str)
            ->where(sprintf('t1.date_from %s', $nightMode ? '<' : '<='), $date_to)
            ->where(sprintf('t1.date_to %s', $nightMode ?  '>' : '>='), $date_from)
            ;
            if (isset($data['id']) && (int) $data['id'])
            {
                $pjReservationModel->where('t1.id !=', $data['id']);
            }
            
            if (0 == $pjReservationModel->findCount()->getData())
            {
                $response['code'] = 200;
            }
        }
        return $response;
    }
    
    /**
     * True when every day of the stay has a usable rate (see pjPriceModel::getQuote). Dates come in the display format.
     */
    private function pjActionHasRates($data)
    {
        if (!isset($data['listing_id']) || (int) $data['listing_id'] <= 0 || empty($data['date_from']) || empty($data['date_to']))
        {
            return false;
        }
        $arr = pjListingModel::factory()->find((int) $data['listing_id'])->getData();
        if (empty($arr))
        {
            return false;
        }
        $from = strtotime(pjDateTime::formatDate($data['date_from'], $this->option_arr['o_date_format']));
        $to = strtotime(pjDateTime::formatDate($data['date_to'], $this->option_arr['o_date_format']));
        if ($from === false || $to === false)
        {
            return false;
        }
        if ($from > $to)
        {
            $tmp = $from;
            $from = $to;
            $to = $tmp;
        }
        $quote = pjPriceModel::factory()->getQuote($from, $to, (int) $arr['id'], (int) $arr['o_price_based_on']);
        return empty($quote['missing']) && $quote['amount'] > 0;
    }
    
	public function pjActionCheckDays()
	{
		$this->setAjax(true);
		
		if ($this->isXHR())
		{
			pjAppController::jsonResponse($this->pjActionGetDays($this->_post->raw()));
		}
		exit;
	}
	
	public function pjActionCheckAvailability()
	{
		$this->setAjax(true);
		
		if ($this->isXHR())
		{
		    $post = $this->_post->raw();
		    $arr = pjListingModel::factory()->find($post['listing_id'])->getData();
		    $check_availability = true;
		    if($post['status'] == 'Cancelled' || ($arr['o_book_pending'] == 1 && $post['status'] == 'Pending'))
		    {
		        $check_availability = false;
		    }
		    if($check_availability)
		    {
		        pjAppController::jsonResponse($this->pjActionGetAvailability($post));
		    }else{
		        self::jsonResponse(array('code' => 200));
		    }
		}
		exit;
	}
	
	public function pjActionCheckUuid()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
		    if (!$this->_get->check('uuid') || $this->_get->isEmpty('uuid'))
			{
				echo 'false';
				exit;
			}
			$pjReservationModel = pjReservationModel::factory()->where('t1.uuid', $this->_get->toString('uuid'));
			if ($this->_get->check('id')&& $this->_get->toInt('id') > 0)
			{
			    $pjReservationModel->where('t1.id !=', $this->_get->toInt('id'));
			}
			echo $pjReservationModel->findCount()->getData() == 0 ? 'true' : 'false';
		}
		exit;
	}
	
	/**
	 * Server-side voucher decision for a reservation saved by the admin (the client is never trusted).
	 * Returns array('ok' => bool, 'voucher_id' => int|':NULL', 'voucher_code' => string|':NULL', 'discount' => float).
	 * $data: listing_id, date_from (Y-m-d), date_to (Y-m-d), voucher_code. $existing: stored reservation (update only).
	 */
	private function resolveVoucher($data, $existing=NULL)
	{
	    # ':NULL' is the framework's way of writing a real SQL NULL (plain NULLs are skipped on update, so a removed voucher would stay)
	    $none = array('ok' => true, 'voucher_id' => ':NULL', 'voucher_code' => ':NULL', 'discount' => 0);
	    $code = isset($data['voucher_code']) ? pjVoucherModel::normalize($data['voucher_code']) : '';
	    if ($code === '')
	    {
	        return $none;
	    }
	    if ($existing && !empty($existing['voucher_code']) && !empty($existing['voucher_id'])
	        && pjVoucherModel::normalize($existing['voucher_code']) === $code
	        && (int) $existing['listing_id'] === (int) $data['listing_id']
	        && $existing['date_from'] === $data['date_from'])
	    {
	        # voucher already used by this reservation and nothing it depends on changed: keep it as it was
	        return array('ok' => true, 'voucher_id' => (int) $existing['voucher_id'], 'voucher_code' => $existing['voucher_code'], 'discount' => (float) $existing['discount']);
	    }
	    $price = pjAppController::pjActionGetPrices(array('listing_id' => (int) $data['listing_id'], 'date_from' => $data['date_from'], 'date_to' => $data['date_to']));
	    $v = pjVoucherModel::check((int) $data['listing_id'], $code, (float) $price['amount_orig'], $data['date_from']);
	    if ($v['status'] != 'OK' || (float) $price['amount_orig'] <= 0)
	    {
	        $none['ok'] = false;
	        return $none;
	    }
	    return array('ok' => true, 'voucher_id' => (int) $v['voucher']['id'], 'voucher_code' => $v['voucher']['code'], 'discount' => (float) $v['discount']);
	}
	
	public function pjActionCreate()
	{
	    $this->checkLogin();
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    if(self::isPost() && $this->_post->check('reservation_create'))
	    {
	        $post = $this->_post->raw();
	        $val_err = $this->cleanReservationPost($post, false);
	        if ($val_err !== null)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionCreate&err=" . $val_err);
	        }
	        if (!$this->canAccessListing(isset($post['listing_id']) ? $post['listing_id'] : 0))
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        $response = $this->pjActionGetDays($post);
	        if ($response['code'] != 200)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        $response = $this->pjActionGetAvailability($post);
	        if ($response['code'] != 200)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        if ($post['status'] != 'Cancelled' && !$this->pjActionHasRates($post))
	        {
	            # no (or incomplete) rates for the selected dates: the reservation would get a wrong total
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        
	        $data = array();
	        $data['uuid'] = pjUtil::uuid();
	        $data['locale_id'] = $this->getLocaleId();
	        $data['date_from'] = pjDateTime::formatDate($post['date_from'], $this->option_arr['o_date_format']);
	        $data['date_to'] = pjDateTime::formatDate($post['date_to'], $this->option_arr['o_date_format']);
	        
	        if (strtotime($data['date_from']) > strtotime($data['date_to']))
	        {
	            $tmp = $data['date_from'];
	            $data['date_from'] = $data['date_to'];
	            $data['date_to'] = $tmp;
	        }
	        
	        $data['ip'] = pjUtil::getClientIp();
	        
	        $pjReservationModel = pjReservationModel::factory();
	        $post = array_merge($post, $data);
	        
	        $vch = $this->resolveVoucher($post);
	        if (!$vch['ok'])
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        unset($vch['ok']);
	        $post = array_merge($post, $vch);
	        
	        if (!$pjReservationModel->validates($post))
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        
	        $insert_id = $pjReservationModel->setAttributes($post)->insert()->getInsertId();
	        if ($insert_id !== false && (int) $insert_id > 0)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR03");
	        } else {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	    }
	    if(self::isGet())
	    {
    	    $pjListingModel = pjListingModel::factory()
    	    ->select('t1.id, t1.listing_refid, t2.content AS title, t1.o_accept_bookings')
    	    ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
    	    ->orderBy('title ASC, t1.listing_refid ASC');
    	    if ($this->isOwner())
    	    {
    	        $pjListingModel->where('t1.owner_id', $this->getUserId());
    	    }
    	    $listing_arr = $pjListingModel->findAll()->getData();
    	    $this->set('listing_arr', $listing_arr);
    	    
    	    $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
    	    $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
    	    $this->appendCss('datepicker3.css', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
    	    $this->appendJs('bootstrap-datepicker.js', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
    	    $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
    	    $this->appendJs('pjAdminReservations.js');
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
	    $pjReservationModel = pjReservationModel::factory();
	    if(self::isPost() && $this->_post->toInt('reservation_update') == 1)
	    {
	        $post = $this->_post->raw();
	        $val_err = $this->cleanReservationPost($post, true);
	        if ($val_err !== null)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionUpdate&id=" . $this->_post->toInt('id') . "&err=" . $val_err);
	        }
	        if (!$this->canAccessListing(isset($post['listing_id']) ? $post['listing_id'] : 0) || empty(pjReservationModel::factory()->find($this->_post->toInt('id'))->getData()))
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        $response = $this->pjActionGetDays($post);
	        if ($response['code'] != 200)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        $arr = pjListingModel::factory()->find($post['listing_id'])->getData();
	        $check_availability = true;
	        if($post['status'] == 'Cancelled' || ($arr['o_book_pending'] == 1 && $post['status'] == 'Pending'))
	        {
	            $check_availability = false;
	        }
	        $reservation = $pjReservationModel->reset()->find($post['id'])->getData();
	        if($check_availability && $reservation['status'] != $post['status'])
	        {
    	        $response = $this->pjActionGetAvailability($post);
    	        if ($response['code'] != 200)
    	        {
    	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
    	        }
	        }
	        $new_from = pjDateTime::formatDate($post['date_from'], $this->option_arr['o_date_format']);
	        $new_to = pjDateTime::formatDate($post['date_to'], $this->option_arr['o_date_format']);
	        $stay_changed = (int) $reservation['listing_id'] !== (int) $post['listing_id'] || $reservation['date_from'] !== $new_from || $reservation['date_to'] !== $new_to
	            || ($reservation['status'] == 'Cancelled' && $post['status'] != 'Cancelled');
	        if ($post['status'] != 'Cancelled' && $stay_changed && !$this->pjActionHasRates($post))
	        {
	            # editing other details of an existing reservation stays possible; moving/re-opening a stay needs complete rates
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        $data = array();
	        $data['locale_id'] = $this->getLocaleId();
	        $data['date_from'] = $new_from;
	        $data['date_to'] = $new_to;
	        $data['modified'] = date('Y-m-d H:i:s');
	        $post = array_merge($post, $data);
	        
	        $vch = $this->resolveVoucher($post, $reservation);
	        if (!$vch['ok'])
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR04");
	        }
	        unset($vch['ok']);
	        $post = array_merge($post, $vch);
	        
	        $pjReservationModel->reset()->set('id', $post['id'])->modify($post);
	        
	        pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR01");
	    }
	    if(self::isGet() && $this->_get->toInt('id') > 0)
	    {
	        $id = $this->_get->toInt('id');
	        $reservation = $pjReservationModel->find($id)->getData();
	        
	        if (empty($reservation) || count($reservation) == 0)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR08");
	        }
	        $property = pjListingModel::factory()->find($reservation['listing_id'])->getData();
	        if (empty($property) || count($property) == 0)
	        {
	            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR09");
	        }
	        if ($this->isOwner())
	        {
	            if ($property['owner_id'] != $this->getUserId())
	            {
	                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminReservations&action=pjActionIndex&err=AR10");
	            }
	        }
	        $this->set('arr', $reservation);
	        
	        $pjListingModel = pjListingModel::factory()
	        ->select('t1.id, t1.listing_refid, t2.content AS title, t1.o_accept_bookings')
	        ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
	        ->orderBy('title ASC, t1.listing_refid ASC');
	        if ($this->isOwner())
	        {
	            $pjListingModel->where('t1.owner_id', $this->getUserId());
	        }
	        $listing_arr = $pjListingModel->findAll()->getData();
	        $this->set('listing_arr', $listing_arr);
	        $this->set('property', $property);
	        
	        if(pjObject::getPlugin('pjPayments') !== NULL)
	        {
	            $this->set('payment_option_arr', pjPaymentOptionModel::factory()->getOptions($reservation['listing_id']));
	            $this->set('payment_titles', pjPayments::getPaymentTitles($reservation['listing_id'], $this->getLocaleId()));
	        }else{
	            $this->set('payment_titles', __('payment_methods', true));
	        }
	        
	        $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
	        $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
	        $this->appendCss('datepicker3.css', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
	        $this->appendJs('bootstrap-datepicker.js', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
	        $this->appendJs('tinymce.min.js', PJ_THIRD_PARTY_PATH . 'tinymce/');
	        $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
	        $this->appendJs('pjAdminReservations.js');
	    }
	}
	
	public function pjActionDeleteReservation()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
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
		    if (!($this->_get->toInt('id')))
		    {
		        self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
		    }
		    $id = $this->_get->toInt('id');
		    if (pjReservationModel::factory()->setAttributes(array('id' => $id))->erase()->getAffectedRows() == 1)
		    {
		        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'The reservation has been deleted.'));
		    }else{
		        self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'The reservation has not been deleted.'));
		    }
		}
		exit;
	}
	
	public function pjActionDeleteReservationBulk()
	{
		$this->setAjax(true);
	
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
		if (!$this->_post->has('record'))
		{
		    self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
		}
		$record = $this->_post->toArray('record');
		if (empty($record))
		{
		    self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Missing, empty or invalid parameters.'));
		}
		
		pjReservationModel::factory()->whereIn('id', $record)->limit(count($record))->eraseAll();
		
		self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Reservations have been deleted.'));
		exit;
	}
	
	public function pjActionGetReservation()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$pjReservationModel = pjReservationModel::factory()
			->join('pjListing', 't2.id=t1.listing_id')
			->join('pjMultiLang', sprintf("t3.model='pjListing' AND t3.foreign_id=t1.listing_id AND t3.field='title' AND t3.locale='%s'", $this->getLocaleId()), 'left outer');
			
			if ($this->_get->toInt('listing_id') > 0)
			{
			    $pjReservationModel->where('t1.listing_id', $this->_get->toInt('listing_id'));
			}
				
			if (!$this->_get->isEmpty('status'))
			{
			    $pjReservationModel->where('t1.status', $this->_get->toString('status'));
			}
			if (!$this->_get->isEmpty('uuid'))
			{
			    $pjReservationModel->where('t1.uuid', $this->_get->toString('uuid'));
			}
			if (!$this->_get->isEmpty('made'))
			{
			    $pjReservationModel->where("(DATE(t1.created) = CURDATE())");
			}
			if (!$this->_get->isEmpty('upcoming'))
			{
			    $pjReservationModel->where("(t1.date_from >= CURDATE())");
			}
			if ($this->_get->toString('date_from') && $this->_get->toString('date_to'))
			{
			    $date_from = pjDateTime::formatDate($this->_get->toString('date_from'), $this->option_arr['o_date_format']);
			    $date_to = pjDateTime::formatDate($this->_get->toString('date_to'), $this->option_arr['o_date_format']);
			    $pjReservationModel->where(sprintf("(t1.date_from <= '%2\$s' AND t1.date_to >='%1\$s')", $date_from, $date_to));
			}else{
			    if ($this->_get->toString('date_from'))
			    {
			        $date_from = pjDateTime::formatDate($this->_get->toString('date_from'), $this->option_arr['o_date_format']);
			        $pjReservationModel->where(sprintf("(t1.`date_from` >= '%s')", $date_from));
			    }
			    if ($this->_get->toString('date_to'))
			    {
			        $date_to = pjDateTime::formatDate($this->_get->toString('date_to'), $this->option_arr['o_date_format']);
			        $pjReservationModel->where(sprintf("(t1.`date_to` <= '%s')", $date_to));
			    }
			}
			
			if ($this->isOwner())
			{
				$pjReservationModel->where('t2.owner_id', $this->getUserId());
			}
			
			if (!$this->_get->isEmpty('q'))
			{
			    $q = $pjReservationModel->escapeStr($this->_get->toString('q'));
				$q = str_replace(array('%', '_'), array('\%', '\_'), trim($q));
				$pjReservationModel->where(sprintf("(t1.uuid LIKE '%1\$s' OR t1.name LIKE '%1\$s' OR t1.email LIKE '%1\$s' OR t1.notes LIKE '%1\$s' OR t3.content LIKE '%1\$s')", "%$q%"));
			}
			if (!$this->_get->isEmpty('period'))
			{
			    if ($this->_get->toString('period') == 'today')
			    {
			        $pjReservationModel->where("(DATE(t1.created) = CURDATE())");
			    }
			    if ($this->_get->toString('period') == 'month')
			    {
			        $first_date_of_month = date('Y-m-01');
			        $last_date_of_month = date('Y-m-t');
			        $pjReservationModel->where(sprintf("(DATE(t1.created) BETWEEN '%1\$s' AND '%2\$s')", $first_date_of_month, $last_date_of_month));
			    }
			}
			$column = 'date_from';
			$direction = 'DESC';
			$allowed_columns = array('listing_title', 'date_from', 'name', 'nights', 'uuid', 'status');
			if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
			{
			    $column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
			    $direction = strtoupper($this->_get->toString('direction'));
			}

			$total = $pjReservationModel->findCount()->getData();
			$rowCount = $this->_get->toInt('rowCount') ?: 10;
			$pages = ceil($total / $rowCount);
			$page = $this->_get->toInt('page') ?: 1;
			$offset = ((int) $page - 1) * $rowCount;
			if ($page > $pages)
			{
				$page = $pages;
			}
			$data = $pjReservationModel
			->select('t1.id, t1.listing_id, t1.uuid, t1.date_from, t1.date_to, t1.status, t1.amount, t1.deposit, t1.name, t1.email, t3.content AS listing_title,
				IF(t2.o_price_based_on=2, DATEDIFF(t1.date_to, t1.date_from), DATEDIFF(t1.date_to, t1.date_from) + 1) AS nights')
			->orderBy("$column $direction")->limit($rowCount, $offset)->findAll()->getData();
			foreach($data as $k => $v)
			{
			    $v['name'] = pjSanitize::clean($v['name']);
			    $v['email'] = pjSanitize::clean($v['email']);
			    $v['date_from'] = date($this->option_arr['o_date_format'], strtotime($v['date_from']));
			    $v['date_to'] = date($this->option_arr['o_date_format'], strtotime($v['date_to']));
			    $v['amount_formated'] = pjCurrency::formatPrice($v['amount']);
			    $data[$k] = $v;
			}
			pjAppController::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
		}
		exit;
	}
	
	public function pjActionIndex()
	{
	    $this->checkLogin();
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    $pjListingModel = pjListingModel::factory()
	    ->select('t1.id, t1.listing_refid, t2.content AS title')
	    ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
	    ->orderBy('title ASC, t1.listing_refid ASC');
	    if ($this->isOwner())
	    {
	        $pjListingModel->where('t1.owner_id', $this->getUserId());
	    }
	    $listing_arr = $pjListingModel->findAll()->getData();
	    $this->set('listing_arr', $listing_arr);
	    
	    $this->appendCss('datepicker3.css', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
	    $this->appendJs('bootstrap-datepicker.js', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
	    $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
	    $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
	    $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
	    $this->appendJs('pjAdminReservations.js');
	}
	
	public function pjActionCalcPrices()
	{
		$this->setAjax(true);
		
		if ($this->isXHR())
		{
			$data = array();
			$data['listing_id'] = $this->_post->toInt('listing_id');
			$data['date_from'] = pjDateTime::formatDate($this->_post->toString('date_from'), $this->option_arr['o_date_format']);
			$data['date_to'] = pjDateTime::formatDate($this->_post->toString('date_to'), $this->option_arr['o_date_format']);
			$data['voucher_code'] = pjVoucherModel::normalize($this->_post->toString('voucher_code'));
			$price_arr = pjAppController::pjActionGetPrices($data);
			$price_arr['voucher_asked'] = $data['voucher_code'] !== '';
			$price_arr['voucher_message'] = ($price_arr['voucher_asked'] && $price_arr['voucher_status'] != 'OK') ? pjVoucherModel::message($price_arr['voucher_status'] ? $price_arr['voucher_status'] : 'invalid', '') : '';
			$price_arr['discount_f'] = pjCurrency::formatPrice($price_arr['discount']);
			$price_arr['amount_orig_f'] = pjCurrency::formatPrice($price_arr['amount_orig']);
			pjAppController::jsonResponse($price_arr);
		}
		exit;
	}
	
	public function pjActionGetPMs()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $listing_id = $this->_get->toInt('listing_id');
	        
	        if(pjObject::getPlugin('pjPayments') !== NULL)
	        {
	            $this->set('payment_option_arr', pjPaymentOptionModel::factory()->getOptions($listing_id));
	            $this->set('payment_titles', pjPayments::getPaymentTitles($listing_id, $this->getLocaleId()));
	        }else{
	            $this->set('payment_titles', __('payment_methods', true));
	        }
	        
	        $listing_arr = pjListingModel::factory()->find($listing_id)->getData();
	        $this->set('listing_arr', $listing_arr);
	    }
	}
	
	public function pjActionScheduler()
	{
	    $this->checkLogin();
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    
	    $this->appendJs('pjAdminReservations.js');
	}
	
	public function pjActionGetScheduler()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $date = date('Y-m-01');
	        if($this->_get->check('date') && !$this->_get->isEmpty('date'))
	        {
	            $date = $this->_get->toString('date');
	        }
	        $ts = strtotime($date);
	        $first_day_of_month = date('Y-m-01', $ts);
	        $last_day_of_month  = date('Y-m-t', $ts);
	        
	        $pjListingModel = pjListingModel::factory()
	        ->select('t1.id, t1.listing_refid, t2.content AS title')
	        ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
	        ->orderBy('title ASC, t1.listing_refid ASC');
	        if ($this->isOwner())
	        {
	            $pjListingModel->where('t1.owner_id', $this->getUserId());
	        }
	        $total = $pjListingModel->findCount()->getData();
	        $rowCount = $this->_get->toInt('rowCount') ?: 10;
	        $pages = ceil($total / $rowCount);
	        $page = $this->_get->toInt('page') ?: 1;
	        $offset = ((int) $page - 1) * $rowCount;
	        if ($page > $pages)
	        {
	            $page = $pages;
	        }
	        $listing_arr = $pjListingModel->limit($rowCount, $offset)->findAll()->getData();
	        $listing_id_arr = $pjListingModel->findAll()->getDataPair(null, 'id');
	        $reservation_arr = array();
	        if(!empty($listing_id_arr))
	        {
	            $pjReservationModel = pjReservationModel::factory();
	            $pjReservationModel->where('status <>', 'Cancelled');
	            $pjReservationModel->whereIn('t1.listing_id', $listing_id_arr);
	            $res_arr = pjReservationModel::factory()
	            ->where('status <>', 'Cancelled')
	            ->whereIn('t1.listing_id', $listing_id_arr)
	            ->where(sprintf("t1.date_from <= '%2\$s' AND t1.date_to >= '%1\$s'", $first_day_of_month, $last_day_of_month))
	            ->findAll()->getData();
	            foreach($res_arr as $v)
	            {
	                $reservation_arr[$v['listing_id']][] = $v;
	            }
	        }
	        
	        $this->set('listing_arr', $listing_arr);
	        $this->set('reservation_arr', $reservation_arr);
	        $this->set('paginator', compact('total', 'pages', 'page', 'rowCount'));
	        
	        $this->set('date', $date);
	        $this->set('first_day_of_month', $first_day_of_month);
	        $this->set('last_day_of_month', $last_day_of_month);
	    }
	}
	
	public function pjActionEmailConfirmation()
	{
	    $this->checkLogin();
	    
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        if (self::isPost())
	        {
	            if($this->_post->toInt('send_email') && $this->_post->toString('to') && $this->_post->toString('subject') && $this->_post->toString('message') && $this->_post->toInt('id'))
	            {
	                $Email = self::getMailer($this->option_arr);
	                $r = $Email
	                ->setTo($this->_post->toString('to'))
	                ->setSubject($this->_post->toString('subject'))
	                ->send($this->_post->toString('message'));
	                if (isset($r) && $r)
	                {
	                    pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
	                }
	                pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
	            }
	        }
	        if (self::isGet())
	        {
	            if($reservation_id = $this->_get->toInt('reservation_id'))
	            {
	                $pjNotificationModel = pjNotificationModel::factory();
	                $pjReservationModel = pjReservationModel::factory();
	                
	                $reservation = $pjReservationModel->find($reservation_id)->getData();
	                $notification = $pjNotificationModel->reset()->where('foreign_id', $reservation['listing_id'])->where('recipient', 'client')->where('transport', 'email')->where('variant', 'new_reservation')->findAll()->getDataIndex(0);
	                
	                if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
	                {
	                    $locale_id = (int) $reservation['locale_id'] > 0 ? $reservation['locale_id'] : $this->getLocaleId();
	                    $tokens = pjAppController::getTokens($reservation_id, $this->option_arr, $locale_id);
	                    $resp = pjAppController::getSubjectMessage($notification, $locale_id);
	                    
	                    $lang_message = $resp['lang_message'];
	                    $lang_subject = $resp['lang_subject'];
	                    
	                    $subject_client = $message_client = '';
	                    if (isset($lang_subject[0]['content']) && !empty($lang_subject[0]['content'])) {
	                       $subject_client = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
	                    }
	                    if (isset($lang_message[0]['content']) && !empty($lang_message[0]['content'])) { 
	                       $message_client = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	                    }	                    
	                    $this->set('arr', array(
	                        'id' => $reservation_id,
	                        'to' => $reservation['email'],
	                        'message' => $message_client,
	                        'subject' => $subject_client
	                    ));
	                }
	            }
	        }
	    }
	}
	
	public function pjActionSmsConfirmation()
	{
	    $this->checkLogin();
	    
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        if (self::isPost())
	        {
	            if($this->_post->toInt('send_sms') && $this->_post->toString('to') && $this->_post->toString('message') && $this->_post->toInt('id'))
	            {
	                $params = array(
	                    'text' => stripslashes($this->_post->toString('message')),
	                    'type' => 'unicode',
	                    'key' => md5($this->option_arr['private_key'] . PJ_SALT)
	                );
	                $params['number'] = $this->_post->toString('to');
	                $response = pjBaseSms::init($params)->pjActionSend();
	                if($response == 1)
	                {
	                    pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
	                }else{
	                    pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
	                }
	            }
	        }
	        if (self::isGet())
	        {
	            if($reservation_id = $this->_get->toInt('reservation_id'))
	            {
	                $pjNotificationModel = pjNotificationModel::factory();
	                $pjReservationModel = pjReservationModel::factory();
	                
	                $reservation = $pjReservationModel->find($reservation_id)->getData();
	                $notification = $pjNotificationModel->reset()->where('foreign_id', $reservation['listing_id'])->where('recipient', 'client')->where('transport', 'sms')->where('variant', 'new_reservation')->findAll()->getDataIndex(0);
	                
	                if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
	                {
	                    $locale_id = (int) $reservation['locale_id'] > 0 ? $reservation['locale_id'] : $this->getLocaleId();
	                    $tokens = pjAppController::getTokens($reservation_id, $this->option_arr, $locale_id);
	                    $resp = pjAppController::getSmsMessage($notification, $locale_id);
	                    
	                    $lang_message = $resp['lang_message'];
	                    
	                    $message_client = isset($lang_message[0]['content']) && !empty($lang_message[0]['content']) ? str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']) : '';
	                    
	                    $this->set('arr', array(
	                        'id' => $reservation_id,
	                        'to' => $reservation['phone'],
	                        'message' => $message_client
	                    ));
	                }
	            }
	        }
	    }
	}
	
	public function pjActionExport()
	{
	    $this->checkLogin();
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    if($this->_post->check('reservations_export'))
	    {
	        $pjReservationModel = pjReservationModel::factory()
	        ->select('t1.*, t2.content as title')
	        ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.listing_id AND t2.field='title' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
	        ->join('pjListing', 't1.listing_id=t3.id', 'left');
	        
	        if($this->_post->toString('period') == 'next')
	        {
	            $column = 't1.date_from';
	            $direction = 'ASC';
	            
	            $where_str = pjUtil::getComingWhere($this->_post->toString('coming_period'), $this->option_arr['o_week_start']);
	            if($where_str != '')
	            {
	                $pjReservationModel->where($where_str);
	            }
	        }else{
	            $column = 't1.created';
	            $direction = 'ASC';
	            $where_str = pjUtil::getMadeWhere($this->_post->toString('made_period'), $this->option_arr['o_week_start']);
	            if($where_str != '')
	            {
	                $pjReservationModel->where($where_str);
	            }
	        }
	        if($this->_post->toInt('listing_id') > 0)
	        {
	            $pjReservationModel->where('t1.listing_id', $this->_post->toInt('listing_id'));
	        }
	        if($this->isOwner())
	        {
	            $pjReservationModel->where(sprintf("(t1.listing_id IN(SELECT `TL`.id FROM `%s` AS `TL` WHERE `TL`.owner_id=%u))", pjListingModel::factory()->getTable(), $this->getUserId()));
	        }
	        $arr= $pjReservationModel->orderBy("$column $direction")->findAll()->getData();
	        
	        if($this->_post->toString('type') == 'file')
	        {
	            $this->setLayout('pjActionEmpty');
	            if($this->_post->toString('format') == 'csv')
	            {
	                $csv = new pjCSV();
	                $csv
	                ->setHeader(true)
	                ->setName("Export-".time().".csv")
	                ->process($arr)
	                ->download();
	            }
	            if($this->_post->toString('format') == 'xml')
	            {
	                $xml = new pjXML();
	                $xml
	                ->setEncoding('UTF-8')
	                ->setName("Export-".time().".xml")
	                ->process($arr)
	                ->download();
	            }
	            if($this->_post->toString('format') == 'ical')
	            {
	                foreach($arr as $k => $v)
	                {
	                    $v['uuid'] = $v['uuid'] . '-' . $k;
	                    $v['date_from'] = $v['date_from'] . ' ' . "00:00:00";
	                    $v['date_to'] = $v['date_to'] . ' ' . "23:59:59";
	                    
	                    $_arr = array();
	                    if(!empty($v['name']))
	                    {
	                        $_arr[] = pjSanitize::html($v['name']);
	                    }
	                    if(!empty($v['listing']))
	                    {
	                        $_arr[] = 'Property: ' . pjSanitize::html($v['title']);
	                    }
	                    if(!empty($v['email']))
	                    {
	                        $_arr[] = 'Email: ' . pjSanitize::html($v['email']);
	                    }
	                    if(!empty($v['phone']))
	                    {
	                        $_arr[] = 'Phone: ' . pjSanitize::html($v['phone']);
	                    }
	                    if(!empty($v['amount']))
	                    {
	                        $_arr[] = 'Amount: ' . pjSanitize::html($v['amount']);
	                    }
	                    if(!empty($v['notes']))
	                    {
	                        $_arr[] = 'Notes: ' . pjSanitize::html(preg_replace('/\n|\r|\r\n/', ' ', $v['notes']));
	                    }
	                    $_arr[] = 'Status: ' . pjSanitize::html($v['status']);
	                    
	                    $v['desc'] = join("\; ", $_arr);
	                    $v['location'] = pjSanitize::html($v['title']);
	                    $v['summary'] = 'Reservation';
	                    $arr[$k] = $v;
	                }
	                
	                $ical = new pjICal();
	                $ical
	                ->setName("Export-".time().".ics")
	                ->setProdID('Vacation Rental Listing')
	                ->setSummary('summary')
	                ->setCName('desc')
	                ->setLocation('location')
	                ->setVersion("VERSION:2.0")
	                ->setTimezone("UTC/GMT")
	                ->process($arr)
	                ->download();
	            }
	            exit;
	        }else{
	            $pjPasswordModel = pjPasswordModel::factory();
	            $password = md5($this->_post->toString('password').PJ_SALT);
	            $period = $this->_post->toString('period') == 'next' ? $this->_post->toString('coming_period') : $this->_post->toString('made_period');
	            if((int) $this->_post->toInt('listing_id') > 0)
	            {
	                $pjPasswordModel->where('t1.listing_id', $this->_post->toInt('listing_id'));
	            }
	            if($this->isOwner())
	            {
	                $pjPasswordModel->where('t1.owner_id', $this->getUserId());
	            }
	            $arr = $pjPasswordModel
	            ->where("t1.password", $password)
	            ->where("t1.format", $this->_post->toString('format'))
	            ->where("t1.type", $this->_post->toString('period'))
	            ->where("t1.period", $period)
	            ->limit(1)
	            ->findAll()
	            ->getData();
	            
	            if (count($arr) != 1)
	            {
	                $p_data = array();
	                $p_data['password'] = $password;
	                $p_data['format'] = $this->_post->toString('format');
	                $p_data['type'] = $this->_post->toString('period');
	                $p_data['period'] = $period;
	                if((int) $this->_post->toInt('listing_id') > 0)
	                {
	                    $p_data['listing_id'] = $this->_post->toInt('listing_id');
	                }
	                if($this->isOwner())
	                {
	                    $p_data['owner_id'] = $this->getUserId();
	                }
	                $pjPasswordModel->setAttributes($p_data)->insert();
	            }
	            $this->set('password', $password);
	            $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
	        }
	    }
	    
	    $pjListingModel = pjListingModel::factory()
	    ->select('t1.id, t1.listing_refid, t2.content AS title')
	    ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
	    ->orderBy('title ASC, t1.listing_refid ASC');
	    if ($this->isOwner())
	    {
	        $pjListingModel->where('t1.owner_id', $this->getUserId());
	    }
	    $listing_arr = $pjListingModel->findAll()->getData();
	    $this->set('listing_arr', $listing_arr);
	    
	    $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
	    $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
	    $this->appendCss('awesome-bootstrap-checkbox.css', PJ_THIRD_PARTY_PATH . 'awesome_bootstrap_checkbox/');
	    $this->appendJs('pjAdminReservations.js');
	}
	
	public function pjActionGetPassword()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $pjPasswordModel = pjPasswordModel::factory();
	        if((int) $this->_get->toInt('listing_id') > 0)
	        {
	            $pjPasswordModel->where('t1.listing_id', $this->_get->toInt('listing_id'));
	        }
	        if($this->isOwner())
	        {
	            $pjPasswordModel->where('t1.owner_id', $this->getUserId());
	        }
	        $column = 'id';
	        $direction = 'ASC';
	        $allowed_columns = array('format', 'type', 'period');
	        if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
	        {
	            $column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
	            $direction = strtoupper($this->_get->toString('direction'));
	        }
	        
	        $total = $pjPasswordModel->findCount()->getData();
	        $rowCount = $this->_get->toInt('rowCount') ?: 10;
	        $pages = ceil($total / $rowCount);
	        $page = $this->_get->toInt('page') ?: 1;
	        $offset = ((int) $page - 1) * $rowCount;
	        if ($page > $pages)
	        {
	            $page = $pages;
	        }
	        
	        $data = $pjPasswordModel
	        ->orderBy("$column $direction")->limit($rowCount, $offset)->findAll()->getData();
	        
	        $export_formats = __('export_formats', true, false);
	        $coming_arr = __('coming_arr', true, false);
	        $made_arr = __('made_arr', true, false);
	        $export_periods = __('export_periods', true, false);
	        foreach($data as $k => $v)
	        {
	            if((int)$v['listing_id'] > 0)
	            {
	                $v['params'] = '&listing_id=' . $v['listing_id'] . '&format=' . $v['format'] . '&type=' . $v['type'] . '&period=' . $v['period'] . ((int) $v['owner_id'] > 0 ? '&oid=' . $v['owner_id'] : '') . '&p=' . $v['password'];
	            }else{
	                $v['params'] = '&format=' . $v['format'] . '&type=' . $v['type'] . '&period=' . $v['period'] . ((int) $v['owner_id'] > 0 ? '&oid=' . $v['owner_id'] : '') . '&p=' . $v['password'];
	            }
	            if($v['type'] == 'next')
	            {
	                $v['period'] = $coming_arr[$v['period']];
	            }else{
	                $v['period'] = $made_arr[$v['period']];
	            }
	            $v['type'] = $export_periods[$v['type']];
	            $v['format'] = $export_formats[$v['format']];
	            $data[$k] = $v;
	        }
	        
	        pjAppController::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
	    }
	    exit;
	}
	public function pjActionDeletePassword()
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
	    if (!($this->_get->toInt('id')))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    $id = $this->_get->toInt('id');
	    if (pjPasswordModel::factory()->setAttributes(array('id' => $id))->erase()->getAffectedRows() == 1)
	    {
	        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'The password has been deleted.'));
	    } else {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'The password has not been deleted.'));
	    }
	    exit;
	}
	
	public function pjActionDeletePasswordBulk()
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
	    if (!$this->_post->has('record'))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    $record = $this->_post->toArray('record');
	    if (empty($record))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    pjPasswordModel::factory()->whereIn('id', $record)->eraseAll();
	    self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Passwords has been deleted.'));
	    exit;
	}
}
?>