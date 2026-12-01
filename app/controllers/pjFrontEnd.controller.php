<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjFrontEnd extends pjFrontJs
{
    private $isoDatePattern = '/\d{4}-\d{2}-\d{2}/';
    
	public function __construct()
	{
		parent::__construct();
		
		$this->setAjax(true);
		
		$this->setLayout('pjActionEmpty');
	}
	
	public function pjActionLoadCss()
	{
	    $dm = new pjDependencyManager(PJ_INSTALL_PATH, PJ_THIRD_PARTY_PATH);
	    $dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
	    
	    $theme = $this->option_arr['o_theme'];
	    
	    $arr = array(
	        array('file' => 'jquery-ui.custom.min.css', 'path' => $dm->getPath('pj_jquery_ui') . 'css/smoothness/'),
	        array('file' => 'font-awesome.min.css', 'path' => $dm->getPath('font_awesome') . 'css/'),
	        array('file' => 'calendar.css', 'path' => PJ_CSS_PATH),
	        array('file' => 'pjQuery.fancybox.css', 'path' => $dm->getPath('pj_fancybox')),
	        array('file' => 'style.css', 'path' => PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/'),
	        array('file' => "$theme.css", 'path' => PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/')
	    );
	    
	    header("Content-Type: text/css; charset=utf-8");
	    foreach ($arr as $item)
	    {
	        ob_start();
	        @readfile($item['path'] . $item['file']);
	        $string = ob_get_contents();
	        ob_end_clean();
	        
	        if ($string !== FALSE)
	        {
	            echo str_replace(
	                array('../images/', '../fonts/fontawesome', 'images/ui-', '../../../index.php', 'fancybox_', 'blank.gif', "pjWrapperVacationRental"),
	                array(
	                    PJ_INSTALL_URL . PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'images/',
	                    PJ_INSTALL_URL . $dm->getPath('font_awesome') . 'fonts/fontawesome',
	                    PJ_INSTALL_URL . $dm->getPath('pj_jquery_ui') . 'css/smoothness/images/ui-',
	                    PJ_INSTALL_URL . 'index.php',
	                    PJ_INSTALL_URL . $dm->getPath('pj_fancybox') . 'fancybox_',
	                    PJ_INSTALL_URL . $dm->getPath('pj_fancybox') . 'blank.gif',
	                    "pjWrapperVacationRental_" . $this->getForeignId()
	                ),
	                $string
	                ) . "\n";
	        }
	    }
	    exit;
	}
	
	public function pjActionLoad()
	{
	    $this->setAjax(false);
	    $this->setLayout('pjActionFrontJs');
	    
	    ob_start();
	    header("Content-Type: text/javascript; charset=utf-8");
	}
	
	public function pjActionLoadFeaturedCss()
	{
	    $dm = new pjDependencyManager(PJ_INSTALL_PATH, PJ_THIRD_PARTY_PATH);
	    $dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
	    
	    $theme = $this->option_arr['o_theme'];
	    
	    $arr = array(
	        array('file' => 'jquery-ui.custom.min.css', 'path' => $dm->getPath('pj_jquery_ui') . 'css/smoothness/'),
	        array('file' => 'font-awesome.min.css', 'path' => $dm->getPath('font_awesome') . 'css/'),
	        array('file' => 'style.css', 'path' => PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/'),
	        array('file' => "$theme.css", 'path' => PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/')
	    );
	    
	    header("Content-Type: text/css; charset=utf-8");
	    foreach ($arr as $item)
	    {
	        ob_start();
	        @readfile($item['path'] . $item['file']);
	        $string = ob_get_contents();
	        ob_end_clean();
	        
	        if ($string !== FALSE)
	        {
	            echo str_replace(
	                array('../images/', '../fonts/glyphicons', '../fonts/fontawesome', 'images/ui-', "pjWrapperVacationRental"),
	                array(
	                    PJ_INSTALL_URL . PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'images/',
	                    PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/fonts/glyphicons',
	                    PJ_INSTALL_URL . $dm->getPath('font_awesome') . 'fonts/fontawesome',
	                    PJ_INSTALL_URL . $dm->getPath('pj_jquery_ui') . 'css/smoothness/images/ui-',
	                    "pjWrapperVacationRental_" . $this->getForeignId()
	                ),
	                $string
	                ) . "\n";
	        }
	    }
	    exit;
	}
	
	public function pjActionLoadFeatured()
	{
	    $this->setAjax(false);
	    $this->setLayout('pjActionFrontJs');
	    
	    ob_start();
	    header("Content-Type: text/javascript; charset=utf-8");
	}
	
	public function pjActionLoadSearchCss()
	{
	    $dm = new pjDependencyManager(PJ_INSTALL_PATH, PJ_THIRD_PARTY_PATH);
	    $dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
	    
	    $theme = $this->option_arr['o_theme'];
	    
	    $arr = array(
	        array('file' => 'jquery-ui.custom.min.css', 'path' => $dm->getPath('pj_jquery_ui') . 'css/smoothness/'),
	        array('file' => 'font-awesome.min.css', 'path' => $dm->getPath('font_awesome') . 'css/'),
	        array('file' => 'style.css', 'path' => PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/'),
	        array('file' => "$theme.css", 'path' => PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/')
	    );
	    
	    header("Content-Type: text/css; charset=utf-8");
	    foreach ($arr as $item)
	    {
	        ob_start();
	        @readfile($item['path'] . $item['file']);
	        $string = ob_get_contents();
	        ob_end_clean();
	        
	        if ($string !== FALSE)
	        {
	            echo str_replace(
	                array('../images/', '../fonts/glyphicons', '../fonts/fontawesome', 'images/ui-', "pjWrapperVacationRental"),
	                array(
	                    PJ_INSTALL_URL . PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'images/',
	                    PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/fonts/glyphicons',
	                    PJ_INSTALL_URL . $dm->getPath('font_awesome') . 'fonts/fontawesome',
	                    PJ_INSTALL_URL . $dm->getPath('pj_jquery_ui') . 'css/smoothness/images/ui-',
	                    "pjWrapperVacationRental_" . $this->getForeignId()
	                ),
	                $string
	                ) . "\n";
	        }
	    }
	    exit;
	}
	
	public function pjActionLoadSearch()
	{
	    $this->setAjax(false);
	    $this->setLayout('pjActionFrontJs');
	    
	    ob_start();
	    header("Content-Type: text/javascript; charset=utf-8");
	}
	
	public function pjActionCaptcha()
	{
	    $this->setAjax(true);
	    
	    header("Cache-Control: max-age=3600, private");
	    $rand = $this->_get->toInt('rand') ?: rand(1, 9999);
	    $patterns = 'app/web/img/button.png';
	    if(!empty($this->option_arr['o_captcha_background_front']) && $this->option_arr['o_captcha_background_front'] != 'plain')
	    {
	        $patterns = PJ_INSTALL_PATH . $this->getConstant('pjBase', 'PLUGIN_IMG_PATH') . 'captcha_patterns/' . $this->option_arr['o_captcha_background_front'];
	    }
	    $Captcha = new pjCaptcha(PJ_INSTALL_PATH . $this->getConstant('pjBase', 'PLUGIN_WEB_PATH') . 'obj/arialbd.ttf', $this->defaultCaptcha, (int) $this->option_arr['o_captcha_length_front']);
	    $Captcha->setImage($patterns)->setMode($this->option_arr['o_captcha_mode_front'])->init($rand);
	    exit;
	}
	
	public function pjActionCheckCaptcha()
	{
	    $this->setAjax(true);
	    if (!$this->_get->check('captcha') || !$this->_get->toString('captcha') || strtoupper($this->_get->toString('captcha')) != $_SESSION[$this->defaultCaptcha]){
	        echo 'false';
	    }else{
	        echo 'true';
	    }
	    exit;
	}
	
	public function pjActionCheckReCaptcha()
	{
	    $this->setAjax(true);
	    $pjHttp = new pjHttp();
	    $pjHttp->curlRequest('https://www.google.com/recaptcha/api/siteverify?secret='.$this->option_arr['o_captcha_secret_key_front'].'&response='.$this->_get->toString('recaptcha'));
	    $verifyResponse = $pjHttp->getResponse();
	    $responseData = json_decode($verifyResponse);
	    echo $responseData->success ? 'true': 'false';
	    exit;
	}
	
	public function pjActionLocale()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        if ($this->_get->check('locale_id'))
	        {
	            $this->pjActionSetLocale($this->_get->toInt('locale_id'));
	            
	            $this->loadSetFields(true);
	        }
	    }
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
	                
	                $amount = $deposit = $security = $tax = 0;
	                $tmp = pjAppController::pjActionGetPrices($post);
	                
	                if ($tmp['amount'] > 0)
	                {
	                    $amount = $tmp['amount'];
	                    $security = $tmp['security'];
	                    $tax = $tmp['tax'];
	                    $deposit= $tmp['deposit'];
	                }
	                unset($tmp);
	                
	                $data = array();
	                $data['ip'] = pjUtil::getClientIp();
	                $data['uuid'] = pjUtil::uuid();
	                $data['locale_id'] = $this->getLocaleId();
	                $reservation_id = $ReservationModel
	                ->reset()
	                ->setAttributes(array_merge($post, $data, compact('status', 'amount', 'deposit', 'tax', 'security')))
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
	            } else {
	                $this->set('status', 3);
	            }
	        }
	        self::jsonResponse(array('code' => $this->get('status'), 'payment_method' => @$post['payment_method'], 'booking_id' => @$reservation_id));
	    }
	}
	
}
?>