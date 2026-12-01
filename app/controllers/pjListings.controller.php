<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjListings extends pjFront
{
	private $isoDatePattern = '/\d{4}-\d{2}-\d{2}/';
	
	public function pjActionIndex()
	{
	    pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=".$this->_get->toString('controller')."&action=pjActionListings");
	}
	
	public function pjActionListings()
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
		
		$meta_arr = pjMultiLangModel::factory()->getMultiLang($this->getForeignId(), 'pjOption');
		
		$this->set('meta_arr', array(
		    'title' => isset($meta_arr[$this->getLocaleId()]['home_meta_title']) ? $meta_arr[$this->getLocaleId()]['home_meta_title'] : null,
		    'keywords' => isset($meta_arr[$this->getLocaleId()]['home_meta_keywords']) ? $meta_arr[$this->getLocaleId()]['home_meta_keywords'] : null,
		    'description' => isset($meta_arr[$this->getLocaleId()]['home_meta_description']) ? $meta_arr[$this->getLocaleId()]['home_meta_description'] : null
		));
	}
	
	public function pjActionSearch()
	{
	    if (!$this->_get->check('listing_search') && !$this->isXHR())
	    {
	        # Map view opened without a search: show every property that can be shown on the map
	        # (active, not expired, "Show on map" = Yes). The saved search is left untouched.
	        $savedSearch = isset($_SESSION[$this->defaultSearch]) ? $_SESSION[$this->defaultSearch] : NULL;
	        $pjListingModel = $this->pjActionCriteria(array('listing_search' => 1, 'previous_action' => 'pjActionSearch'));
	        if ($savedSearch === NULL)
	        {
	            unset($_SESSION[$this->defaultSearch]);
	        } else {
	            $_SESSION[$this->defaultSearch] = $savedSearch;
	        }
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
	    if ($this->_get->check('listing_search'))
	    {
	        $pjListingModel = $this->pjActionCriteria($this->_get->raw());
	        
	        if($this->isXHR())
	        {
	            $this->setAjax(true);
	            if($pjListingModel->findCount()->getData() > 0)
	            {
	                echo '200';
	            }else{
	                echo '100';
	            }
	            exit;
	        }else{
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
	    }
	    
	    $this->set('type_arr', pjTypeModel::factory()
	        ->select('t1.*, t2.content AS type_title')
	        ->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	        ->where('t1.status', 'T')->orderBy('type_title ASC')->findAll()->getData()
	        );
	    
	    $meta_arr = pjMultiLangModel::factory()->getMultiLang($this->getForeignId(), 'pjOption');
	    
	    $this->set('meta_arr', array(
	        'title' => isset($meta_arr[$this->getLocaleId()]['map_meta_title']) ? $meta_arr[$this->getLocaleId()]['map_meta_title'] : null,
	        'keywords' => isset($meta_arr[$this->getLocaleId()]['map_meta_keywords']) ? $meta_arr[$this->getLocaleId()]['map_meta_keywords'] : null,
	        'description' => isset($meta_arr[$this->getLocaleId()]['map_meta_description']) ? $meta_arr[$this->getLocaleId()]['map_meta_description'] : null
	    ));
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
	
	public function pjActionView()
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
		    $this->set('meta_arr', array(
		        'title' => !empty($arr['meta_title']) ? $arr['meta_title'] :  $arr['listing_title'],
		        'keywords' => !empty($arr['meta_keywords']) ? $arr['meta_keywords'] : __('ws_details_meta_keywords', true),
		        'description' => !empty($arr['meta_description']) ? $arr['meta_description'] : __('ws_details_meta_description', true)
		    ));
		    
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
		    
		    $dm = new pjDependencyManager(PJ_INSTALL_PATH, PJ_THIRD_PARTY_PATH);
		    $dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
		    
		    $this->appendCss('calendar.css');
		    $this->appendCss('pjQuery.fancybox.css', PJ_INSTALL_URL . preg_replace('|^' . PJ_INSTALL_PATH . '|', '', $dm->getPath('pj_fancybox')) , true);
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
	public function pjActionGetAvailability()
	{
	    $this->setAjax(true);
	    
	    $listing_id = $this->_get->toInt('listing_id');
	    $arr = pjListingModel::factory()->find($listing_id)->getData();
	    
	    $this->set('calendar', $this->pjActionGetCalendar($arr['o_price_based_on']));
	    $this->set('reservation_arr', $this->pjActionGetReservations($listing_id));
	    $this->set('price_raw_arr', $this->pjActionGetRawPrices($listing_id));
	}
	public function pjActionImage()
	{
	    $this->setAjax(true);
	    $this->setLayout('pjActionEmpty');
	    
	    $get = $this->_get->raw();
	    
	    $width = isset($get['width']) && (int) $get['width'] > 0 ? intval($get['width']) : 100;
	    $height = isset($get['height']) && (int) $get['height'] > 0 ? intval($get['height']) : 100;
	    
	    $image = imagecreate($width, $height);
	    $backgroundColor = pjUtil::html2rgb($get['color1']);
	    $color = imagecolorallocate($image, $backgroundColor[0], $backgroundColor[1], $backgroundColor[2]);
	    imagefill($image, 0, 0, $color);
	    
	    if (isset($get['color2']) && !empty($get['color2']))
	    {
	        if ($get['color1'] == $get['color2'])
	        {
	            $backgroundColor = pjUtil::html2rgb('ffffff');
	            $color = imagecolorallocate($image, $backgroundColor[0], $backgroundColor[1], $backgroundColor[2]);
	            
	            $values = array(
	                0, $height-2,
	                $width-2, 0,
	                $width, 0,
	                $width, 1,
	                1, $height,
	                0, $height,
	                0, $height-1
	            );
	            imagefilledpolygon($image, $values, 7, $color);
	        } else {
	            $backgroundColor = pjUtil::html2rgb($get['color2']);
	            $color = imagecolorallocate($image, $backgroundColor[0], $backgroundColor[1], $backgroundColor[2]);
	            $values = array(
	                $width,  0,
	                $width,  $height,
	                0, $height,
	                $width,  0
	            );
	            imagefilledpolygon($image, $values, 4, $color);
	        }
	    }
	    
	    header('Content-Type: image/jpeg');
	    imagejpeg($image);
	    imagedestroy($image);
	    exit;
	}
	
	public function pjActionSendRequest()
	{
	    $this->setLayout('pjActionEmpty');
	    
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $passCheck = true;
	        
	        list($post, $customer_ok) = pjAppController::cleanBookingPost($this->_post->raw());
	        if (!$customer_ok)
	        {
	            $this->set('status', 2);
	            $passCheck = false;
	        }
	        
	        $post['date_from'] = pjDateTime::formatDate($post['date_from'], $this->option_arr['o_date_format']);
	        $post['date_to'] = pjDateTime::formatDate($post['date_to'], $this->option_arr['o_date_format']);
	        
	        if (!preg_match($this->isoDatePattern, $post['date_from']) || !preg_match($this->isoDatePattern, $post['date_to']))
	        {
	            $this->set('status', 5);
	            $passCheck = false;
	        }
	        
	        $p_from = strtotime($post['date_from']);
	        $p_to = strtotime($post['date_to']);
	        
	        if ($p_from > $p_to)
	        {
	            $this->set('status', 6);
	            $passCheck = false;
	        }
	        
	        $today = strtotime(date("Y-m-d"));
	        if ($p_from < $today || $p_to < $today)
	        {
	            $this->set('status', 8);
	            $passCheck = false;
	        }
	        
	        $numOfDays = ($p_to - $p_from) / 86400;
	        $listing_arr = pjListingModel::factory()
			->where('t1.id', $post['listing_id'])
			->limit(1)
			->findAll()->getData();
			
			if (count($listing_arr) === 1)
			{
			    $listing_arr = $listing_arr[0];
			}
			
			if ((int) $listing_arr['o_price_based_on'] === 1)
			{
			    $numOfDays += 1;
			}
			
			if ($numOfDays < (int) $listing_arr['o_min_booking_lenght'])
			{
			    $this->set('status', 9);
			    $passCheck = false;
			}
			if ($listing_arr['o_max_booking_lenght'] != '' && $numOfDays > (int) $listing_arr['o_max_booking_lenght'])
			{
			    $this->set('status', 10);
			    $passCheck = false;
			}
			
			if ($this->option_arr['o_captcha_type_front'] == 'system' && (!$this->_post->check('verification')  || ($this->_post->check('verification') && $this->_post->isEmpty('verification')) || ($this->_post->check('verification') && !pjCaptcha::validate(strtoupper($this->_post->toString('verification')), $_SESSION[$this->defaultCaptcha])) ))
			{
			    $this->set('status', 4);
			    $passCheck = false;
			}
			$_SESSION[$this->defaultCaptcha] = NULL;
			unset($_SESSION[$this->defaultCaptcha]);
			
			
			if ($passCheck)
			{
			    $ReservationModel = pjReservationModel::factory();
			    
			    $where_str = "(t1.status='Confirmed')";
			    if($listing_arr['o_book_pending'] == 0)
			    {
			        $where_str = "(t1.status='Confirmed' OR t1.status='Pending')";
			    }
			    $reservation_arr = $ReservationModel
			    ->where('t1.listing_id', $post['listing_id'])
			    ->where($where_str)
			    ->findAll()
			    ->getData();
			    
			    $overlap = false;
			    foreach ($reservation_arr as $booking)
			    {
			        $b_from = strtotime($booking['date_from']);
			        $b_to   = strtotime($booking['date_to']);
			        if ($listing_arr['o_price_based_on'] == 1)
			        {
			            if (
			                ($b_from <= $p_from && $b_to >= $p_to) ||
			                ($b_from >= $p_from && $b_to >= $p_to && $b_from <= $p_to) ||
			                ($b_from <= $p_from && $b_to <= $p_to && $b_to >= $p_from) ||
			                ($b_from >= $p_from && $b_to <= $p_to)
			                )
			            {
			                $overlap = true;
			                break;
			            }
			        } elseif ($listing_arr['o_price_based_on'] == 2) {
			            if (
			                ($b_from <= $p_from && $b_to >= $p_to) ||
			                ($b_from >= $p_from && $b_to >= $p_to && $b_from < $p_to) ||
			                ($b_from <= $p_from && $b_to <= $p_to && $b_to > $p_from) ||
			                ($b_from >= $p_from && $b_to <= $p_to)
			                )
			            {
			                $overlap = true;
			                break;
			            }
			        }
			    }
			    
			    if (!$overlap)
			    {
			        $status = $listing_arr['o_default_status_if_not_paid'];
			        
			        $amount = $deposit = $security = $tax = $discount = 0;
			        $voucher_id = $voucher_code = NULL;
			        $voucher_bad = false;
			        $tmp = pjAppController::pjActionGetPrices($post);
			        
			        if ($tmp['amount_orig'] > 0)
			        {
			            $amount = $tmp['amount'];
			            $security = $tmp['security'];
			            $tax = $tmp['tax'];
			            $deposit= $tmp['deposit'];
			            $discount = $tmp['discount'];
			            $voucher_id = $tmp['voucher_id'];
			            $voucher_code = $tmp['voucher_code'];
			        }
			        if (isset($post['voucher_code']) && pjVoucherModel::normalize($post['voucher_code']) !== '' && $tmp['voucher_status'] != 'OK')
			        {
			            # a voucher was entered but is not valid (any more): do not create the reservation with a wrong price
			            $this->set('status', 12);
			            $this->set('voucher_status', $tmp['voucher_status']);
			            $voucher_bad = true;
			        }
			        unset($tmp);
			        
			        if (!$voucher_bad)
			        {
			        $data = array();
			        $data['ip'] = pjUtil::getClientIp();
			        $data['uuid'] = pjUtil::uuid();
			        $data['locale_id'] = $this->getLocaleId();
			        $reservation_id = $ReservationModel
			        ->reset()
			        ->setAttributes(array_merge($post, $data, compact('status', 'amount', 'deposit', 'tax', 'security', 'discount', 'voucher_id', 'voucher_code')))
			        ->insert()
			        ->getInsertId();
			        if ($reservation_id !== false && (int) $reservation_id > 0)
			        {
			            $booking_arr = $ReservationModel->reset()->find($reservation_id)->getData();
			            
			            if ((int) $listing_arr['o_disable_payments'] == 1)
			            {
			                $this->set('status', 1);
			            } else {
			                $this->set('status', 11);
			            }
			            $this->sendReservationNotification($reservation_id, $this->option_arr, $this->getLocaleId(), 'new_reservation');
			        } else {
			            $this->set('status', 2);
			        }
			        }
			    } else {
			        $this->set('status', 3);
			    }
			}
			self::jsonResponse(array('code' => $this->get('status'), 'payment_method' => @$post['payment_method'], 'booking_id' => @$reservation_id, 'voucher_status' => $this->get('voucher_status')));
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
	    }
	}
	
	
	public function pjActionAdd()
	{
	    if ($this->option_arr['o_allow_add_property'] == 'No')
	    {
	        $meta_arr = pjMultiLangModel::factory()->getMultiLang($this->getForeignId(), 'pjOption');
	        
	        $this->set('meta_arr', array(
	            'title' => isset($meta_arr[$this->getLocaleId()]['login_meta_title']) ? $meta_arr[$this->getLocaleId()]['login_meta_title'] : null,
	            'keywords' => isset($meta_arr[$this->getLocaleId()]['login_meta_keywords']) ? $meta_arr[$this->getLocaleId()]['login_meta_keywords'] : null,
	            'description' => isset($meta_arr[$this->getLocaleId()]['login_meta_description']) ? $meta_arr[$this->getLocaleId()]['login_meta_description'] : null
	        ));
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
	            # trim / normalise before validating: whitespace-only values must not pass
	            foreach (array('name', 'register_email') as $wk)
	            {
	                if (isset($get[$wk]))
	                {
	                    $get[$wk] = pjAppController::cleanText($get[$wk]);
	                }
	            }
	            if (isset($get['register_email']) && pjAppController::isBlank($get['register_email']))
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
	            if (isset($get['name']) && (pjAppController::isBlank($get['name']) || mb_strlen($get['name']) > 255))
	            {
	                $err = 9909;
	            }
	            if (isset($get['register_password']) && pjAppController::isBlank($get['register_password']))
	            {
	                $err = 9907;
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
	            if (isset($err))
	            {
	                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=".$get['controller']."&action=pjActionAdd&err=$err");
	            }
	            
	            if (isset($_SESSION[$this->defaultCaptcha]))
	            {
	                $_SESSION[$this->defaultCaptcha] = NULL;
	                unset($_SESSION[$this->defaultCaptcha]);
	            }
	            
	            $pjOwnerModel = pjOwnerModel::factory();
	            $arr = pjAuthUserModel::factory()->where('t1.email', $get['register_email'])->findAll()->getData();
	            
	            if (!empty($arr) && count($arr) > 0)
	            {
	                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=".$get['controller']."&action=pjActionAdd&err=9997");
	            } else {
	                $data['password'] = $get['register_password'];
	                $data['email'] = $get['register_email'];
	                $data['role_id'] = 3;
	                $data['is_active'] = 'T';
	                $data['status'] = $this->option_arr['o_is_active_owner'] == 'Yes' ? 'T' : 'F';
	                $data['ip'] = $_SERVER['REMOTE_ADDR'];
	                $data['name'] = $get['name'];
	                if (isset($get['phone']))
	                {
	                    $data['phone'] = pjAppController::cleanText($get['phone']);
	                }
	                
	                $id = $pjOwnerModel->reset()->setAttributes($data)->insert()->getInsertId();
	                if ($id !== false && (int) $id > 0)
	                {
	                    $this->sendRegistrationNotification($id, $this->option_arr, $this->getLocaleId());
	                    if ($this->option_arr['o_is_active_owner'] == 'Yes')
	                    {
	                        pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=".$get['controller']."&action=pjActionAdd&err=9999");
	                    } else {
	                        pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=".$get['controller']."&action=pjActionAdd&err=9998");
	                    }
	                }
	            }
	        }
	    } else {
	        pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=".$get['controller']."&action=pjActionListings");
	    }
	}
	
	public function pjActionForgot()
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
	            if (isset($err))
	            {
	                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjListings&action=pjActionForgot&err=$err");
	            }
	            $pjOwnerModel = pjOwnerModel::factory();
	            $arr = $pjOwnerModel->where('t1.email', $get['email'])->findAll()->getData();
	            
	            if (empty($arr) || count($arr) == 0)
	            {
	                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjListings&action=pjActionForgot&err=9903");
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
	                
	                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjListings&action=pjActionForgot&err=9999");
	            }
	        }
	    } else {
	        pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=".$get['controller']."&action=pjActionListings");
	    }
	}
	
	public function pjActionFeatured()
	{
	    $country_arr = pjBaseCountryModel::factory()
	    ->select('t1.*, t2.content AS name')
	    ->join('pjMultiLang', sprintf("t2.model='pjBaseCountry' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
	    ->where('status', 'T')
	    ->orderBy('name ASC')
	    ->findAll()->getData();
	    $this->set('country_arr', $country_arr);
	    
	    $this->set('type_arr', pjTypeModel::factory()
	        ->select('t1.*, t2.content AS type_title')
	        ->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	        ->where('t1.status', 'T')->orderBy('type_title ASC')->findAll()->getData()
	        );
	    
	    $params = $this->getParams();
	    if (isset($params['search']) && $params['search'] === true)
	    {
	        $this->set('extra_arr', pjExtraModel::factory()
	            ->select('t1.*, t2.content AS extra_title')
	            ->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	            ->where('t1.status', 'T')->orderBy('extra_title ASC')->findAll()->getData()
            );
	    }
	    
	    $this->set('arr', $this->getFeaturedListings($this->option_arr, $this->getLocaleId(), false));
	}
	
	public function pjActionConfirm()
	{
	    $this->setAjax(true);
	    
	    $pjPayments = new pjPayments();
	    if (($pjPlugin = $pjPayments->getPaymentPlugin($_REQUEST)) === false)
	    {
	        $this->log("Payments<br>Payment plugin not found.");
	        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Payment plugin not found.'));
	    }
	    $uuid = $this->requestAction(array('controller' => $pjPlugin, 'action' => 'pjActionGetCustom', 'params' => $_REQUEST), array('return'));
	    if (!$uuid)
	    {
	        $this->log("Payments | {$pjPlugin} plugin<br>Custom parameter not found.");
	        self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'Custom parameter not found.'));
	    }
	    
	    $variant = 'reservation';
	    
	    if (preg_match('|^[A-Z]{2}\d{10}$|', $uuid)) {
	        
	        # Reservation
	        $data = pjReservationModel::factory()->where('t1.uuid', $uuid)->limit(1)->findAll()->getDataIndex(0);
	        
	    } else {
	        # Payment
	        $data = pjPaymentModel::factory()->find($uuid)->getData();
	        $variant = 'payment';
	    }
	    if (!$data)
	    {
	        if ($variant == 'reservation')
	        {
	            $this->log("Payments | {$pjPlugin} plugin<br>Reservation with UUID {$uuid} not found.");
	            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Reservation not found.'));
	        } else {
	            $this->log("Payments | {$pjPlugin} plugin<br>Payment with ID {$uuid} not found.");
	            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Payment not found.'));
	        }
	    }
	    if ($variant == 'reservation')
	    {
	        $pjReservationModel = pjReservationModel::factory();
	        $reservation = $data;
	        $listing = pjListingModel::factory()->find($reservation['listing_id'])->getData();
	        $params = array(
	            'request'		=> $_REQUEST,
	            'payment_method' => $_REQUEST['payment_method'],
	            'foreign_id'	 => $reservation['listing_id'],
	            'amount'		 => $reservation['deposit'],
	            'txn_id'		 => $reservation['txn_id'],
	            'order_id'	   => $reservation['id'],
	            'cancel_hash'	=> sha1($reservation['uuid'].strtotime($reservation['created']).PJ_SALT),
	            'key'			=> md5($this->option_arr['private_key'] . PJ_SALT)
	        );
	        $response = $this->requestAction(array('controller' => $pjPlugin, 'action' => 'pjActionConfirm', 'params' => $params), array('return'));
	        
	        if($response['status'] == 'OK')
	        {
	            $map = array(1 => 'Confirmed', 2 => 'Pending', 3 => 'Cancelled');
	            $this->log("Payments | {$pjPlugin} plugin<br>Reservation was confirmed. UUID: {$uuid}");
	            if($reservation['status'] != $map[$listing['o_default_status_if_paid']])
	            {
	                $pjReservationModel
	                ->reset()
	                ->set('id', $reservation['id'])
	                ->modify(array('status' => $map[$listing['o_default_status_if_paid']]));
	            }
	            $locale_id = $this->getLocaleId();
	            if((int) $reservation['locale_id'] > 0)
	            {
	                $locale_id = (int) $reservation['locale_id'];
	            }
	            $this->sendReservationNotification($reservation['id'], $this->option_arr, $locale_id, 'reservation_payment');
	            
	            $this->log("Bookings | {$pjPlugin} plugin<br>Booking was confirmed. ID: {$uuid}");
	            $redirect_to = $listing['o_thankyou_page'];
	            if(empty($redirect_to))
	            {
	                $redirect_to = $this->option_arr['o_general_thankyou_page'];
	            }
	            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Reservation has been confirmed.',
	                'redirect_to' => $redirect_to,
	                'payment_response' => $response));
	            
	        }elseif($response['status'] == 'CANCEL'){
	            
	            $pjReservationModel
	            ->reset()
	            ->set('id', $reservation['id'])
	            ->modify(array('booking_status' => 'Cancelled', 'processed_on' => ':NOW()'));
	            
	            $this->log("Payments | {$pjPlugin} plugin<br>Payment process has been cancelled. UUID: {$uuid}");
	            $redirect_to = $listing['o_cancel_page'];
	            if(empty($redirect_to))
	            {
	                $redirect_to = $this->option_arr['o_general_cancel_page'];
	            }
	            self::jsonResponse(array('status' => 'OK', 'code' => 201, 'text' => 'Payment process has been cancelled.', 'redirect_to' => $redirect_to));
	            
	        }else{
	            
	            $this->log("Bookings | {$pjPlugin} plugin<br>Booking confirmation was failed. ID: {$uuid}");
	            self::jsonResponse(array('status' => 'ERR', 'code' => 199, 'text' => 'Reservation confirmation was failed.', 'redirect_to' => PJ_INSTALL_URL));
	        }
	    }elseif ($variant == 'payment') {
	        $payment = $data;
	        $params = array(
	            'request'		 => $_REQUEST,
	            'payment_method' => $_REQUEST['payment_method'],
	            'foreign_id'	 => $this->getForeignId(),
	            'amount'		 => $payment['price'],
	            'txn_id'		 => $payment['txn_id'],
	            'order_id'	     => $payment['id'],
	            'cancel_hash'	 => sha1($payment['id'].PJ_SALT),
	            'key'			 => md5($this->option_arr['private_key'] . PJ_SALT)
	        );
	        $response = $this->requestAction(array('controller' => $pjPlugin, 'action' => 'pjActionConfirm', 'params' => $params), array('return'));
	        if ($response['status'] == 'OK')
	        {
	            pjPaymentModel::factory()
	            ->reset()
	            ->set('id', $payment['id'])
	            ->modify(array(
	                'status' => 'paid',
	                'txn_id' => $response['txn_id'],
	                'processed_on' => ':NOW()'
	            ));
	            
	            $listing = pjListingModel::factory()->find($payment['listing_id'])->getData();
	            
	            pjListingModel::factory()
	            ->set('id', $listing['id'])
	            ->modify(array(
	                'last_extend' => 'paid',
	                'expire' => $payment['date_to']
	            ));
	            $this->sendExtendPaymentNotification($listing['id'], $this->option_arr, $this->getLocaleId());
	            
	            $this->log("Payments | {$pjPlugin} plugin<br>Payment was confirmed. ID: {$uuid}");
	            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Payment has been confirmed.',
	                'redirect_to' => PJ_INSTALL_URL . 'index.php?controller=pjAdminListings&action=pjActionIndex',
	                'payment_response' => $response));
	            
	        } elseif ($response['status'] == 'CANCEL') {
	            
	            $this->log("Payments | {$pjPlugin} plugin<br>Payment process has been cancelled. UUID: {$uuid}");
	            self::jsonResponse(array('status' => 'OK', 'code' => 201, 'text' => 'Payment process has been cancelled.',
	                'redirect_to' => PJ_INSTALL_URL . 'index.php?controller=pjAdminListings&action=pjActionIndex'
	            ));
	            
	        } else {
	            
	            $this->log("Payments | {$pjPlugin} plugin<br>Payment confirmation was failed. ID: {$uuid}");
	            self::jsonResponse(array('status' => 'ERR', 'code' => 199, 'text' => 'Payment confirmation was failed.',
	                'redirect_to' => PJ_INSTALL_URL . 'index.php?controller=pjAdminListings&action=pjActionIndex'
	            ));
	        }
	    }
	}
	
	public function pjActionCancel()
	{
	    $this->setLayout('pjActionCancel');
	    
	    $pjReservationModel = pjReservationModel::factory();
	    if ($this->_post->check('reservation_cancel'))
	    {
	        $reservation = $pjReservationModel->find($this->_post->toInt('id'))->getData();
	        if (!empty($reservation))
	        {
	            $result = $pjReservationModel
	            ->reset()
	            ->set('id', $reservation['id'])
	            ->modify(array('status' => 'Cancelled'))
	            ->getAffectedRows();
	            if ($result == 1)
	            {
    	            $this->sendReservationNotification($reservation['id'], $this->option_arr, $reservation['locale_id'], 'reservation_cancelled');
    	            pjUtil::redirect($_SERVER['PHP_SELF'] . '?controller=pjListings&action=pjActionCancel&err=200');
	            }
	        }
	    }else{
	        if ($this->_get->check('hash') && $this->_get->check('id'))
	        {
	            $reservation_id = $this->_get->toInt('id');
	            $arr = $pjReservationModel
	            ->select("t1.*, t2.content as listing_title")
				->join('pjMultiLang', "t2.model='pjListing' AND t2.foreign_id=t1.listing_id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
				->find($reservation_id)
				->getData();
				if (count($arr) == 0)
				{
				    $this->set('status', 2);
				}else{
				    if((int) $arr['locale_id'] > 0)
				    {
				        $locale = pjLocaleModel::factory()->find($arr['locale_id'])->getData();
				        if(!empty($locale))
				        {
				            $this->setLocaleId($locale['id']);
				            $this->loadSetFields(true);
				        }
				    }
				    if ($arr['status'] == 'Cancelled')
				    {
				        $this->set('status', 4);
				    }else{
				        $hash = sha1($arr['id'] . $arr['created'] . PJ_SALT);
				        if ($this->_get->toString('hash') != $hash)
				        {
				            $this->set('status', 3);
				        }else{
				            $this->set('arr', $arr);
				            if(pjObject::getPlugin('pjPayments') !== NULL)
				            {
				                $this->set('payment_titles', pjPayments::getPaymentTitles($arr['listing_id'], $this->getLocaleId()));
				            }else{
				                $this->set('payment_titles', __('payment_methods', true));
				            }
				        }
				    }
				}
	        }elseif (!$this->_get->check('err')) {
	            $this->set('status', 1);
	        }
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