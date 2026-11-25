<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjFrontPublic extends pjFrontJs
{
	public function __construct()
	{
		parent::__construct();
		
		$this->setAjax(true);
		
		$this->setLayout('pjActionEmpty');
	}
	
	public function pjActionRouter()
	{
	    $this->setAjax(false);
	    
	    if ($this->_get->check('_escaped_fragment_'))
	    {
	        $templates = array('Property', 'Properties');
	        preg_match('/^\/(\w+).*/', $this->_get->toString('_escaped_fragment_'), $m);
	        if (isset($m[1]) && in_array($m[1], $templates))
	        {
	            $template = 'pjAction'.$m[1];
	            
	            if (method_exists($this, $template))
	            {
	                $this->$template();
	            }
	            $this->setTemplate('pjFrontPublic', $template);
	        }
	    }
	}
	
	public function pjActionProperties()
	{
	    if ($this->isXHR() || $this->_get->check('_escaped_fragment_'))
	    {
    	    $pjListingModel = $this->pjActionCriteria($this->_get->raw());
    	    
    	    $page = $this->_get->toInt('pjPage') > 0 ? $this->_get->toInt('pjPage') : 1;
    	    $count = $pjListingModel->findCount()->getData();
    	    $row_count = (int) $this->option_arr['o_per_page'] > 0 ? intval($this->option_arr['o_per_page']) : 10;
    	    $pages = ceil($count / $row_count);
    	    $offset = ((int) $page - 1) * $row_count;
    	    
    	    $arr = $pjListingModel
    	    ->select(sprintf("t1.*, t2.content AS type_title, t3.content AS country_title, t4.content AS listing_title, t5.content AS listing_description,
    					(SELECT `medium_path` FROM `%1\$s` WHERE `foreign_id` = `t1`.`id` ORDER BY `sort` ASC LIMIT 1) AS `pic`,
    					(SELECT MIN(`price`) FROM `%2\$s` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `price`,
    					(SELECT MAX(`price`) FROM `%2\$s` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `max_price`
    				", pjGalleryModel::factory()->getTable(), pjPriceModel::factory()->getTable()))
    		->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.type_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t3.model='pjCountry' AND t3.foreign_id=t1.country_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t4.model='pjListing' AND t4.foreign_id=t1.id AND t4.field='title' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t5.model='pjListing' AND t5.foreign_id=t1.id AND t5.field='description' AND t5.locale='".$this->getLocaleId()."'", 'left outer')
    		->limit($row_count, $offset)->findAll()->getData();
    		
    		$this->set('extra_arr', pjExtraModel::factory()->where('t1.status', 'T')->findAll()->getData());
    		$this->set('paginator', array('pages' => $pages, 'row_count' => $row_count, 'count' => $count));
    		
    		$this->set('type_arr', pjTypeModel::factory()
    		    ->select('t1.*, t2.content AS type_title')
    		    ->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
    		    ->where('t1.status', 'T')->orderBy('type_title ASC')->findAll()->getData()
    		    );
    		
    		$this->set('arr', $arr);
	    }
	}
	
	public function pjActionProperty()
	{
	    if ($this->isXHR() || $this->_get->check('_escaped_fragment_'))
	    {
    	    $id = $this->_get->toInt('id');
    	    $pjListingModel = pjListingModel::factory();
    	    $arr = $pjListingModel
    	    ->select("t1.*, t2.content AS type_title, t3.content AS country_title, t4.content AS listing_title,
    				t5.content AS listing_description, t6.content AS listing_terms, t7.content AS meta_title,
    				t8.content AS meta_keywords, t9.content AS meta_description,
    				(SELECT MIN(`price`) FROM `".pjPriceModel::factory()->getTable()."` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `price`,
    				(SELECT MAX(`price`) FROM `".pjPriceModel::factory()->getTable()."` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `max_price`")
    		->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.type_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t3.model='pjCountry' AND t3.foreign_id=t1.country_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t4.model='pjListing' AND t4.foreign_id=t1.id AND t4.field='title' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t5.model='pjListing' AND t5.foreign_id=t1.id AND t5.field='description' AND t5.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t6.model='pjListing' AND t6.foreign_id=t1.id AND t6.field='terms' AND t6.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t7.model='pjListing' AND t7.foreign_id=t1.id AND t7.field='meta_title' AND t7.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t8.model='pjListing' AND t8.foreign_id=t1.id AND t8.field='meta_keywords' AND t8.locale='".$this->getLocaleId()."'", 'left outer')
    		->join('pjMultiLang', "t9.model='pjListing' AND t9.foreign_id=t1.id AND t9.field='meta_description' AND t9.locale='".$this->getLocaleId()."'", 'left outer')
    		->where('t1.id', $id)
    		->where("(t1.status = 'T' AND (t1.active_until = 'unlimited' OR (t1.active_until = 'set_date' AND t1.expire >= CURDATE())))")
    		->limit(1)
    		->findAll()
    		->getData();
    	    
    		if (count($arr) === 1)
    		{
    		    $arr = $arr[0];
    		    
    		    $pjListingModel->reset()->setAttributes(array('id' => $arr['id']))->modify(array('views' => $arr['views'] + 1));
    		    
    		    $this->set('extra_arr', pjExtraModel::factory()
    		        ->select('t1.*, t2.content AS extra_title')
    		        ->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
    		        ->where('t1.status', 'T')
    		        ->orderBy('extra_title ASC')
    		        ->findAll()
    		        ->getData()
    	        );
    		    
    		    $this->set('gallery_arr', pjGalleryModel::factory()->where('t1.foreign_id', $id)->orderBy('t1.sort ASC')->findAll()->getData());
    		    $arr['extras'] = pjListingExtraModel::factory()->where('t1.listing_id', $id)->findAll()->getDataPair(NULL, 'extra_id');
    		    
    		    $this->set('price_arr', pjPriceModel::factory()
    		        ->where('listing_id', $id)
    		        ->orderBy('date_from ASC, date_to ASC')
    		        ->findAll()
    		        ->getData()
    		        );
    		    
    		    $this->set('reservation_arr', $this->pjActionGetReservations($id));
    		    $this->set('calendar', $this->pjActionGetCalendar($arr['o_price_based_on']));
    		    $this->set('listing_id', $id);
    		    
    		    $this->set('arr', $arr);
    		    $this->set('price_raw_arr', $this->pjActionGetRawPrices($id));
    		    
    		    $post = $this->_post->raw();
    		    if (isset($_SESSION[$this->defaultSearch]))
    		    {
    		        if (!isset($post['date_from']) && isset($_SESSION[$this->defaultSearch]['date_from']))
    		        {
    		            $post['date_from'] = pjDateTime::formatDate($_SESSION[$this->defaultSearch]['date_from'], "Y-m-d", $this->option_arr['o_date_format']);
    		        }
    		        if (!isset($post['date_to']) && isset($_SESSION[$this->defaultSearch]['date_to']))
    		        {
    		            $post['date_to'] = pjDateTime::formatDate($_SESSION[$this->defaultSearch]['date_to'], "Y-m-d", $this->option_arr['o_date_format']);
    		        }
    		    }
    		    if (isset($post['date_from']) && !empty($post['date_from']) && isset($post['date_to']) && !empty($post['date_to']))
    		    {
    		        $this->set('p_arr', pjAppController::pjActionGetPrices(array(
    		            'listing_id' => $id,
    		            'date_from' => pjDateTime::formatDate($post['date_from'], $this->option_arr['o_date_format']),
    		            'date_to' => pjDateTime::formatDate($post['date_to'], $this->option_arr['o_date_format'])
    		        )));
    		    }
    		    
    		    $bank_account = pjMultiLangModel::factory()
    		    ->select('t1.content')
    		    ->where('t1.model','pjOption')
    		    ->where('t1.locale', $this->getLocaleId())
    		    ->where('t1.foreign_id', $id)
    		    ->where('t1.field', 'o_bank_account')
    		    ->limit(1)
    		    ->findAll()
    		    ->getDataIndex(0);
    		    $this->set('bank_account', $bank_account ? $bank_account['content'] : '');
    		    
    		    if(pjObject::getPlugin('pjPayments') !== NULL)
    		    {
    		        $this->set('payment_option_arr', pjPaymentOptionModel::factory()->getOptions($id));
    		        $this->set('payment_titles', pjPayments::getPaymentTitles($id, $this->getLocaleId()));
    		    }else{
    		        $this->set('payment_titles', __('payment_methods', true));
    		    }
    		}
	    }
	}
	public function pjActionAdd()
	{
	    if ($this->isXHR() || $this->_get->check('_escaped_fragment_'))
	    {
	        if ($this->option_arr['o_allow_add_property'] == 'No')
	        {
	            $get = $this->_get->raw();
	            if (isset($get['listing_register']))
	            {
	                set_time_limit(0);
	                
	                if (!isset($get['register_email']))
	                {
	                    $err = 9901;
	                }
	                if (!isset($get['register_password']))
	                {
	                    $err = 9902;
	                }
	                if (!isset($get['register_password_repeat']))
	                {
	                    $err = 9903;
	                }
	                if (!isset($get['name']))
	                {
	                    $err = 9904;
	                }
	                if($this->option_arr['o_captcha_type_front'] == 'system')
	                {
    	                if (!isset($get['verification']))
    	                {
    	                    $err = 9905;
    	                }
    	                if (isset($get['verification']) && !pjValidation::pjActionNotEmpty($get['verification']))
    	                {
    	                    $err = 9910;
    	                }
    	                if (isset($get['verification']) && isset($_SESSION[$this->defaultCaptcha]) && !pjCaptcha::validate($get['verification'], $_SESSION[$this->defaultCaptcha]))
    	                {
    	                    $err = 9911;
    	                }
	                }else if($this->option_arr['o_captcha_type_front'] == 'google'){
	                    if (!isset($get['recaptcha']))
	                    {
	                        $err = 9905;
	                    }
	                    if (isset($get['recaptcha']) && !pjValidation::pjActionNotEmpty($get['recaptcha']))
	                    {
	                        $err = 9910;
	                    }
	                }
	                if (isset($get['register_email']) && !pjValidation::pjActionNotEmpty($get['register_email']))
	                {
	                    $err = 9906;
	                }
	                if (isset($get['register_password']) && !pjValidation::pjActionNotEmpty($get['register_password']))
	                {
	                    $err = 9907;
	                }
	                if (isset($get['register_password_repeat']) && !pjValidation::pjActionNotEmpty($get['register_password_repeat']))
	                {
	                    $err = 9908;
	                }
	                if (isset($get['name']) && !pjValidation::pjActionNotEmpty($get['name']))
	                {
	                    $err = 9909;
	                }
	                if (isset($get['register_email']) && !pjValidation::pjActionEmail($get['register_email']))
	                {
	                    $err = 9912;
	                }
	                if (isset($get['register_password']) && isset($get['register_password_repeat']) && $get['register_password'] != $get['register_password_repeat'])
	                {
	                    $err = 9913;
	                }
	                if (isset($_SESSION[$this->defaultCaptcha]))
	                {
	                    $_SESSION[$this->defaultCaptcha] = NULL;
	                    unset($_SESSION[$this->defaultCaptcha]);
	                }
	                $status = __('status', true);
	                if (isset($err))
	                {
	                    self::jsonResponse(array('status' => 'ERR', 'code' => $err, 'text' => $status[$err]));
	                }
	                
	                if (isset($_SESSION[$this->defaultCaptcha]))
	                {
	                    $_SESSION[$this->defaultCaptcha] = NULL;
	                    unset($_SESSION[$this->defaultCaptcha]);
	                }
	                
	                $pjOwnerModel = pjOwnerModel::factory();
	                $arr = $pjOwnerModel->where('t1.email', $get['register_email'])->findAll()->getData();
	                
	                if (!empty($arr) && count($arr) > 0)
	                {
	                    self::jsonResponse(array('status' => 'ERR', 'code' => 9997, 'text' => $status[9997]));
	                } else {
	                    $data['password'] = $get['register_password'];
	                    $data['email'] = $get['register_email'];
	                    $data['role_id'] = 3;
	                    $data['is_active'] = 'T';
	                    $data['status'] = $this->option_arr['o_is_active_owner'] == 'Yes' ? 'T' : 'F';
	                    $data['ip'] = pjUtil::getClientIp();
	                    $data = array_merge($get, $data);
	                    
	                    $id = $pjOwnerModel->reset()->setAttributes($data)->insert()->getInsertId();
	                    if ($id !== false && (int) $id > 0)
	                    {
	                        $this->sendRegistrationNotification($id, $this->option_arr, $this->getLocaleId());
	                        if ($this->option_arr['o_is_active_owner'] == 'Yes')
	                        {
	                            self::jsonResponse(array('status' => 'OK', 'code' => 9999, 'text' => $status[9999]));
	                        } else {
	                            self::jsonResponse(array('status' => 'OK', 'code' => 9998, 'text' => $status[9998]));
	                        }
	                    }
	                }
	            }
	        }else{
	            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Adding properties is not allowed.'));
	        }
	    }
	}
	
	public function pjActionForgot()
	{
	    if ($this->isXHR() || $this->_get->check('_escaped_fragment_'))
	    {
	        if ($this->option_arr['o_allow_add_property'] == 'No')
	        {
	            if ($this->_get->check('forgot_password'))
	            {
	                set_time_limit(0);
	                $get = $this->_get->raw();
	                if (!$this->_get->check('email'))
	                {
	                    $err = 9901;
	                }
	                if (isset($get['email']) && !pjValidation::pjActionNotEmpty($get['email']))
	                {
	                    $err = 9902;
	                }
	                $forgot_error = __('forgot_error', true);
	                if (isset($err))
	                {
	                    self::jsonResponse(array('status' => 'ERR', 'code' => $err, 'text' => $forgot_error[$err]));
	                }
	                $pjOwnerModel = pjOwnerModel::factory();
	                $arr = $pjOwnerModel->where('t1.email', $get['email'])->findAll()->getData();
	                
	                if (empty($arr) || count($arr) == 0)
	                {
	                    self::jsonResponse(array('status' => 'ERR', 'code' => 9903, 'text' => $forgot_error[9903]));
	                }else{
	                    $owner = $pjOwnerModel->reset()->find($arr[0]['id'])->getData();
	                    
	                    $Email = self::getMailer($this->option_arr);
	                    
	                    $search = array('{Name}', '{Email}', '{Phone}', '{Password}');
	                    $replace = array(@$owner['name'], @$owner['email'], @$owner['phone'], @$owner['password']);
	                    $tokens = compact('search', 'replace');
	                    
	                    $pjNotificationModel = pjNotificationModel::factory();
	                    $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'owner')->where('transport', 'email')->where('variant', 'password_reminder')->findAll()->getDataIndex(0);
	                    if((int) $notification['id'] > 0 && $notification['is_active'] == 1 && !empty($owner['email']))
	                    {
	                        $resp = pjAppController::getSubjectMessage($notification, $this->getLocaleId());
	                        
	                        $lang_message = $resp['lang_message'];
	                        $lang_subject = $resp['lang_subject'];
	                        
	                        if(!empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
	                        {
	                            $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
	                            $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	                            $message = stripcslashes($message);
	                            
	                            $Email
	                            ->setTo($owner['email'])
	                            ->setSubject($subject)
	                            ->send($message);
	                        }
	                    }
	                    self::jsonResponse(array('status' => 'OK', 'code' => 9999, 'text' => $forgot_error[9999]));
	                }
	            }
	        }else{
	            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Adding properties is not allowed.'));
	        }
	    }
	}
	public function pjActionSearch()
	{
	    if ($this->isXHR() || $this->_get->check('_escaped_fragment_'))
	    {
	        if ($this->_get->check('listing_search'))
	        {
	            $pjListingModel = $this->pjActionCriteria($this->_get->raw());
	            
	            $arr = $pjListingModel
	            ->select(sprintf("t1.*, t2.content AS type_title, t3.content AS listing_title, t4.content AS listing_description,
						(SELECT `small_path` FROM `%1\$s` WHERE `foreign_id` = `t1`.`id` ORDER BY `sort` ASC LIMIT 1) AS `pic`,
						(SELECT MIN(`price`) FROM `%2\$s` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `price`
					", pjGalleryModel::factory()->getTable(), pjPriceModel::factory()->getTable()))
				->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.type_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t3.model='pjListing' AND t3.foreign_id=t1.id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t4.model='pjListing' AND t4.foreign_id=t1.id AND t4.field='description' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
				->findAll()
				->getData();
				$this->set('arr', $arr);
	        }
	        $this->set('type_arr', pjTypeModel::factory()
	            ->select('t1.*, t2.content AS type_title')
	            ->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	            ->where('t1.status', 'T')->orderBy('type_title ASC')->findAll()->getData()
            );
	    }
	}
	
	public function pjActionSearchMap()
	{
	    $this->setAjax(true);
	    $this->setLayout('pjActionEmpty');
	    $params = $this->getParams();
	    if (!isset($params['lat']) || !isset($params['lng']) || !isset($params['zoom']))
	    {
	        if (!empty($arr))
	        {
	            $params['lat'] = 37.758041;
	            $params['lng'] = -122.404846;
	            $params['zoom'] = 8;
	        }
	    }
	    $option_arr = pjBaseOptionModel::factory()->getPairs($this->getForeignId());
	    $api_key_str = isset($option_arr['o_google_maps_api_key']) && !empty($option_arr['o_google_maps_api_key']) ? 'key=' . $option_arr['o_google_maps_api_key'] . '&' : '';
	    $this->set('arr', $params);
	    $this->set('api_key_str', $api_key_str);
	}
	
	public function pjActionFeatured()
	{
	    if ($this->isXHR() || $this->_get->check('_escaped_fragment_'))
	    {
	        $this->set('type_arr', pjTypeModel::factory()
	            ->select('t1.*, t2.content AS type_title')
	            ->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	            ->where('t1.status', 'T')->orderBy('type_title ASC')->findAll()->getData()
            );
	        
	        if ($this->_get->toInt('search_form') == 1)
	        {
	            $this->set('extra_arr', pjExtraModel::factory()
	                ->select('t1.*, t2.content AS extra_title')
	                ->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	                ->where('t1.status', 'T')->orderBy('extra_title ASC')->findAll()->getData()
                );
	        }
	        
	        $this->set('arr', $this->getFeaturedListings($this->option_arr, $this->getLocaleId(), false));
	    }
	}
	
	
	public function pjActionGetPrice()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $post = $this->_post->raw();
	        $date_from = pjDateTime::formatDate($post['date_from'], $this->option_arr['o_date_format']);
	        $date_to = pjDateTime::formatDate($post['date_to'], $this->option_arr['o_date_format']);
	        
	        $is_reserved = false;
	        $passCheck = true;
	        if(!empty($post['date_from']) && !empty($post['date_to']))
	        {
	            $listing_arr = pjListingModel::factory()->find($post['listing_id'])->getData();
	            
	            $numOfDays = (strtotime($date_to) - strtotime($date_from)) / 86400;
	            if ((int) $listing_arr['o_price_based_on'] === 1)
	            {
	                $numOfDays += 1;
	            }
	            if ($listing_arr['o_min_booking_lenght'] != '' && $numOfDays < (int) $listing_arr['o_min_booking_lenght'])
	            {
	                $this->set('status', 9);
	                $passCheck = false;
	            }
	            if ($listing_arr['o_max_booking_lenght'] != '' && $numOfDays > (int) $listing_arr['o_max_booking_lenght'])
	            {
	                $this->set('status', 10);
	                $passCheck = false;
	            }
	            if($passCheck == true)
	            {
	                $where_str = "(t1.status='Confirmed')";
	                if($listing_arr['o_book_pending'] == 0)
	                {
	                    $where_str = "(t1.status='Confirmed' OR t1.status='Pending')";
	                }
	                if($listing_arr['o_price_based_on'] == 1)
	                {
	                    $cnt_reservations = pjReservationModel::factory()
	                    ->where('t1.listing_id', $post['listing_id'])
	                    ->where($where_str)
	                    ->where("((`date_from` BETWEEN '$date_from' AND '$date_to') OR (`date_to` BETWEEN '$date_from' AND '$date_to') OR ('$date_from' BETWEEN `date_from` AND `date_to`) OR ('$date_to' BETWEEN `date_from` AND `date_to`))")
	                    ->findCount()
	                    ->getData();
	                    if($cnt_reservations > 0)
	                    {
	                        $is_reserved = true;
	                    }
	                }else{
	                    if($date_from < $date_to)
	                    {
	                        $cnt_reservations = pjReservationModel::factory()
	                        ->where('t1.listing_id', $post['listing_id'])
	                        ->where($where_str)
	                        ->where("((`date_from` > '$date_from' AND `date_from` < '$date_to') OR (`date_to` > '$date_from' AND `date_to` < '$date_to') OR ('$date_from' > `date_from` AND '$date_from' < `date_to`) OR ('$date_to' > `date_from` AND '$date_to' < `date_to`) OR ('$date_from' = `date_from` AND '$date_to' = `date_to`))")
	                        ->findCount()
	                        ->getData();
	                        
	                        if($cnt_reservations > 0)
	                        {
	                            $is_reserved = true;
	                        }
	                    }else{
	                        $is_reserved = true;
	                    }
	                }
	            }
	            $this->set('arr', $listing_arr);
	        }
	        if($is_reserved == false && $passCheck == true)
	        {
	            $arr = pjAppController::pjActionGetPrices(array_merge($post, array('date_from' => $date_from,'date_to' => $date_to)));
	            $this->set('p_arr', $arr);
	        }
	    }
	}
	
	public function pjActionGetPaymentForm()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $reservation_id = $this->_get->toInt('booking_id');
	        $booking_arr = pjReservationModel::factory()
	        ->select('t1.*, t2.o_thankyou_page')
	        ->join('pjListing', "t2.id=t1.listing_id", 'left outer')
	        ->find($reservation_id)->getData();
	        
	        $pjPlugin = pjPayments::getPluginName($booking_arr['payment_method']);
	        if(pjObject::getPlugin($pjPlugin) !== NULL)
	        {
	            $return_url = $booking_arr['o_thankyou_page'];
	            if(empty($return_url))
	            {
	                $return_url = $this->option_arr['o_general_thankyou_page'];
	            }
	            $this->set('params', $pjPlugin::getFormParams(array('payment_method' => $booking_arr['payment_method']), array(
	                'locale_id'	 => $this->getLocaleId(),
	                'return_url'	=> $return_url,
	                'id'			=> $booking_arr['id'],
	                'foreign_id'	=> $booking_arr['listing_id'],
	                'uuid'		  => $booking_arr['uuid'],
	                'name'		  => $booking_arr['name'],
	                'email'		 => $booking_arr['email'],
	                'phone'		 => $booking_arr['phone'],
	                'amount'		=> $booking_arr['deposit'],
	                'cancel_hash'   => sha1($booking_arr['uuid'].strtotime($booking_arr['created']).PJ_SALT),
	                'currency_code' => $this->option_arr['o_currency'],
	            )));
	        }
	        if ($booking_arr['payment_method'] == 'bank')
	        {
	            $bank_account = pjMultiLangModel::factory()
	            ->select('t1.content')
	            ->where('t1.model','pjOption')
	            ->where('t1.locale', $this->getLocaleId())
	            ->where('t1.foreign_id', $booking_arr['listing_id'])
	            ->where('t1.field', 'o_bank_account')
	            ->limit(1)
	            ->findAll()
	            ->getDataIndex(0);
	            $this->set('bank_account', $bank_account ? $bank_account['content'] : '');
	        }
	        $this->set('booking_arr', $booking_arr);
	        $this->set('post', $this->_post->raw());
	        
	        $this->setTemplate('pjListings', 'pjActionGetPaymentForm');
	    }
	}
	
	public function pjActionGetRequest()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $listing_id = $this->_post->toInt('listing_id');
	        $arr = pjListingModel::factory()
	        ->select("t1.*, t2.content AS listing_terms")
	        ->join('pjMultiLang', "t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='terms' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	        ->find($listing_id)->getData();
	        
	        $bank_account = pjMultiLangModel::factory()
	        ->select('t1.content')
	        ->where('t1.model','pjOption')
	        ->where('t1.locale', $this->getLocaleId())
	        ->where('t1.foreign_id', $listing_id)
	        ->where('t1.field', 'o_bank_account')
	        ->limit(1)
	        ->findAll()
	        ->getDataIndex(0);
	        $this->set('bank_account', $bank_account ? $bank_account['content'] : '');
	        
	        if(pjObject::getPlugin('pjPayments') !== NULL)
	        {
	            $this->set('payment_option_arr', pjPaymentOptionModel::factory()->getOptions($listing_id));
	            $this->set('payment_titles', pjPayments::getPaymentTitles($listing_id, $this->getLocaleId()));
	        }else{
	            $this->set('payment_titles', __('payment_methods', true));
	        }
	        
	        $this->set('reservation_arr', $this->pjActionGetReservations($listing_id));
	        $this->set('calendar', $this->pjActionGetCalendar($arr['o_price_based_on']));
	        $this->set('price_raw_arr', $this->pjActionGetRawPrices($listing_id));
	        $this->set('listing_id', $listing_id);
	        $this->set('arr', $arr);
	        $this->set('status', $this->_get->toString('status'));
	        
	        $this->setTemplate('pjListings', 'pjActionGetRequest');
	    }
	}
	
	public function pjActionReviews()
	{
	    $this->setAjax(true);
	    if ($this->isXHR() && $this->_get->check('id'))
	    {
	        $thread_id = $this->_get->toInt('id');
	        $user_type_id = $this->_get->check('user_type_id') && $this->_get->toInt('user_type_id') > 0 ? $this->_get->toInt('user_type_id') : 0;
	        $pjPage = $this->_get->check('pjPage') && $this->_get->toInt('pjPage') > 0 ? $this->_get->toInt('pjPage') : 1;
	        
	        $result_arr = pjAppController::getReviews($thread_id, $user_type_id, $pjPage, $this->getLocaleId());
	        if($result_arr['status'] == 'OK')
	        {
	            $this->set('arr', $result_arr['arr']);
	            $this->set('paginator', $result_arr['paginator']);
	            
	            $this->set('thread_arr', $result_arr['thread_arr']);
	            $this->set('total_ratings', $result_arr['total_ratings']);
	            $this->set('rating_type_arr', $result_arr['rating_type_arr']);
	            $this->set('user_type_arr', $result_arr['user_type_arr']);
	        }else{
	            $this->set('code', $result_arr['code']);
	        }
	        $this->set('status', $result_arr['status']);
	        $this->setTemplate('pjListings', 'pjActionReviews');
	    }
	}
	
	public function pjActionPost()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        if($this->_post->check('post_rating'))
	        {
	            $result_arr = pjAppController::saveRating($this->_post->raw(), $_SESSION[$this->defaultCaptchaReviews], $this->option_arr);
	            if($result_arr['status'] == 'OK')
	            {
	                pjAppController::jsonResponse($result_arr);
	            }else{
	                if($result_arr['clear'] == 'true')
	                {
	                    $_SESSION[$this->defaultCaptcha] = NULL;
	                    unset($_SESSION[$this->defaultCaptcha]);
	                }
	                $front_err = __('front_err', true);
	                pjAppController::jsonResponse(array('status' => 'ERR', 'text' => $front_err[$result_arr['code']]));
	            }
	        }else{
	            $locale_id = $this->getLocaleId();
	            $listing_id = $this->_get->toInt('id');
	            $rating_type_arr = pjRatingTypeModel::factory()
	            ->select("t1.*, t2.content AS title")
	            ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjRatingType' AND t2.locale = %u AND t2.field = 'title'", $locale_id), 'left')
	            ->where('t1.listing_id', $listing_id)
	            ->where('t1.status', 'T')
	            ->orderBy("t2.content ASC")
	            ->findAll()
	            ->getData();
	            $user_type_arr = pjUserTypeModel::factory()
	            ->select("t1.*, t2.content AS title")
	            ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjUserType' AND t2.locale = %u AND t2.field = 'title'", $locale_id), 'left')
	            ->where('t1.listing_id', $listing_id)
	            ->where('t1.status', 'T')
	            ->orderBy("title ASC")
	            ->findAll()
	            ->getData();
	            
	            $this->set('rating_type_arr', $rating_type_arr);
	            $this->set('user_type_arr', $user_type_arr);
	        }
	        
	        $this->setTemplate('pjListings', 'pjActionPost');
	    }
	}
	public function pjActionRating()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        if($this->_get->toInt('rating_id') > 0)
	        {
	            $arr = pjRatingModel::factory()
	            ->select("t1.*,
					  (SELECT (AVG(rate) * 10) / 5 FROM `".pjRatingRatingTypeModel::factory()->getTable()."` AS `TRRT` WHERE TRRT.rating_id=t1.id) AS avg,
					  (SELECT GROUP_CONCAT(TL.content SEPARATOR '~:~') FROM `".pjUserTypeModel::factory()->getTable()."` AS `TUT` LEFT JOIN `".pjMultiLangModel::factory()->getTable()."` AS `TL` ON `TL`.foreign_id=`TUT`.id AND `TL`.model='pjUserType' AND `TL`.locale=".$this->getLocaleId()." AND `TL`.field='title'  WHERE `TUT`.id IN(SELECT `TRUT`.user_type_id FROM `".pjRatingUserTypeModel::factory()->getTable()."` AS `TRUT` WHERE `TRUT`.rating_id=t1.id) ) AS user_types")
    			  ->find($this->_get->toInt('rating_id'))
    			  ->toArray("user_types", "~:~")
    			  ->getData();
    			  
    			  if(!empty($arr))
    			  {
    			      $this->set('arr', $arr);
    			      $this->set('status', 'OK');
    			  }else{
    			      $this->set('status', 'ERR');
    			  }
			  $this->setTemplate('pjListings', 'pjActionRating');
	        }
	    }
	}
	
	public function pjActionVote()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $rating_id = $this->_get->toInt('id');
	        $direction =  $this->_get->toString('direction');
	        
	        $is_can_vote = true;
	        $is_update = 0;
	        if(isset($_COOKIE[$this->defaultVote . $rating_id])){
	            if($_COOKIE[$this->defaultVote . $rating_id] == $direction){
	                $is_can_vote = false;
	            }else{
	                $is_update = 1;
	            }
	        }
	        $pjRatingModel = pjRatingModel::factory();
	        if($is_can_vote == true){
	            $arr = $pjRatingModel->find($rating_id)->getData();
	            
	            $expire = time() + 60*60*24;
	            setcookie($this->defaultVote . $rating_id, $direction, $expire);
	            if(!empty($arr)){
	                $data = array();
	                if($is_update == 1){
	                    if($direction == 'up'){
	                        $data['likes'] = intval($arr['likes']) + 1;
	                        $data['dislikes'] = intval($arr['dislikes']) - 1;
	                    }else{
	                        $data['likes'] = intval($arr['likes']) - 1;
	                        $data['dislikes'] = intval($arr['dislikes']) + 1;
	                    }
	                    $pjRatingModel->reset()->where('id', $rating_id)->limit(1)->modifyAll($data);
	                }else{
	                    if($direction == 'up'){
	                        $data['likes'] = intval($arr['likes']) + 1;
	                    }else{
	                        $data['dislikes'] = intval($arr['dislikes']) + 1;
	                    }
	                    $pjRatingModel->reset()->where('id', $rating_id)->limit(1)->modifyAll($data);
	                }
	                
	            }
	        }
	        $arr = $pjRatingModel->reset()->find($rating_id)->getData();
	        $arr['likes'] = '+' . intval($arr['likes']);
	        $arr['dislikes'] = '-' . intval($arr['dislikes']);
	        self::jsonResponse($arr);
	    }
	    exit;
	}
}
?>