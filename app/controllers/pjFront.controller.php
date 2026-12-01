<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjFront extends pjAppController
{
	public $defaultCaptcha = 'PHPJabbersCaptcha';
	
	public $defaultCaptchaReviews = 'PHPJabbersCaptchaReviews';
	
	public $defaultBackUrl = 'front_back_url';
	
	public $defaultFrontLocale = 'front_php_locale_id';
	
	public $defaultVote = 'front_vote_cookie_id';
	
	public $defaultSearch = 'front_search';
	
	protected $locales = array();
	
	public function __construct()
	{
		$this->setLayout('pjActionFront');
		
		self::allowCORS();
	}
	
	public function afterFilter()
	{
		$theme = $this->getTheme();
		if($theme == false)
		{
			$theme = $this->option_arr['o_theme'];
		}
		
		$dm = new pjDependencyManager(PJ_INSTALL_PATH, PJ_THIRD_PARTY_PATH);
		$dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
		
		$this->set('pjVrSessionID', session_id());
		
		$install_page = pjMultiLangModel::factory()
		->select('t1.*')
		->where('t1.model','pjOption')
		->where('t1.locale', $this->getLocaleId())
		->where('t1.field', 'o_listing_page')
		->limit(0, 1)
		->findAll()->getData();
		$this->set('install_page', count($install_page) == 1 ? $install_page[0]['content'] : PJ_INSTALL_URL . 'preview.php');
		
		$language_iso = null;
		$locale = pjLocaleModel::factory()->find($this->getLocaleId())->getData();
		if(isset($locale['language_iso']))
		{
		    $language_iso = substr($locale['language_iso'], 0, 2);
		}
		$this->set('language_iso', $language_iso);
		
		$this->appendCss('pj.bootstrap.min.css', PJ_FRAMEWORK_LIBS_PATH . 'pj/css/');
		$this->appendCss('font-awesome.min.css', PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/');
		$this->appendCss('jquery-ui.custom.min.css', PJ_INSTALL_URL . preg_replace('|^' . PJ_INSTALL_PATH . '|', '', $dm->getPath('pj_jquery_ui')) . 'css/smoothness/', true);
		$this->appendCss('style.css', PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/');
		$this->appendCss($theme . '.css', PJ_TEMPLATE_PATH . PJ_TEMPLATE_SCRIPT_PATH . 'css/');

	}
	
	public function beforeFilter()
	{
	    $base_option_arr = pjBaseOptionModel::factory()->getPairs($this->getForeignId());
	    $script_option_arr = pjOptionModel::factory()->getPairs($this->getForeignId());
	    $this->option_arr = array_merge($base_option_arr, $script_option_arr);
	    $this->set('option_arr', $this->option_arr);
	    
	    pjRegistry::getInstance()->set('options', $this->option_arr);
	    if (isset($this->option_arr['o_timezone']))
	    {
	        pjTimezone::factory()->setAllTimezones($this->option_arr['o_timezone']);
	    }
	    pjCurrency::factory()->setCurrencyData();
	    
		$force_load = false;
		$locale_arr = pjLocaleModel::factory()
		->select('t1.*, t2.file, t2.title')
		->join('pjLocaleLanguage', 't2.iso=t1.language_iso', 'left outer')
		->where('t2.file IS NOT NULL')
		->orderBy('t1.sort ASC')->findAll()->getDataPair('id');
		
		$this->set('locale_arr', $locale_arr);
		
		foreach ($locale_arr as $locale)
		{
			$this->locales[$locale['language_iso']] = $locale['id'];
		}
		if($this->_get->check('params'))
		{
		    $params = $this->_get->toArray('params');
		    if(($this->getLocaleId() === FALSE || (int) $this->option_arr['o_hide_language_selector'] == 1) && isset($params['default_locale']) && (int) $params['default_locale'] > 0)
    		{
    		    if(in_array($params['default_locale'], $this->locales))
    		    {
    		        $force_load = true;
    		    }
    		    $this->setLocaleId($params['default_locale']);
		    }
		}
		if($this->_get->check('language'))
		{
		    if(array_key_exists($this->_get->toString('language'), $this->locales))
		    {
		        $this->setLocaleId($this->locales[$this->_get->toString('language')]);
		    }
		}
		
		if($this->_get->check('theme'))
		{
		    $this->setTheme($this->_get->toString('theme'));
		}
		
		if (!isset($_SESSION[$this->defaultFrontLocale]) || (isset($_SESSION[$this->defaultFrontLocale]) && (int) $_SESSION[$this->defaultFrontLocale] == 0))
		{
			$locale_arr = pjLocaleModel::factory()->where('is_default', 1)->limit(1)->findAll()->getData();
			if (count($locale_arr) === 1)
			{
				$this->setLocaleId($locale_arr[0]['id']);
			}
		}
		
		if (!in_array($this->_get->toString('action'), array('pjActionLoadCss')))
		{
			if($force_load == true)
			{
				$this->loadSetFields(true);
			}else{
				$this->loadSetFields();
			}
		}
		return true;
	}
	
	public function beforeRender()
	{
	    if($this->_get->check('iframe'))
	    {
			$this->setLayout('pjActionIframe');
		}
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
	
	public function pjActionCaptchaReviews()
	{
	    $this->setAjax(true);
	    
	    header("Cache-Control: max-age=3600, private");
	    
	    $rand = $this->_get->toInt('rand') ?: rand(1, 9999);
	    $patterns = 'app/web/img/button.png';
	    if(!empty($this->option_arr['o_captcha_background_front']) && $this->option_arr['o_captcha_background_front'] != 'plain')
	    {
	        $patterns = PJ_INSTALL_PATH . $this->getConstant('pjBase', 'PLUGIN_IMG_PATH') . 'captcha_patterns/' . $this->option_arr['o_captcha_background_front'];
	    }
	    $Captcha = new pjCaptcha(PJ_INSTALL_PATH . $this->getConstant('pjBase', 'PLUGIN_WEB_PATH') . 'obj/arialbd.ttf', $this->defaultCaptchaReviews, (int) $this->option_arr['o_captcha_length_front']);
	    $Captcha->setImage($patterns)->setMode($this->option_arr['o_captcha_mode_front'])->init($rand);
	    
	    exit;
	}
	
	public function pjActionCheckCaptcha()
	{
	    if ($this->isXHR())
	    {
	        echo isset($_SESSION[$this->defaultCaptcha]) && $this->_get->check('verification') && $_SESSION[$this->defaultCaptcha] == strtoupper($this->_get->toString('verification')) ? 'true' : 'false';
	    }
	    exit;
	}
	
	public function pjActionCheckCaptchaReviews()
	{
	    if ($this->isXHR())
	    {
	        echo isset($_SESSION[$this->defaultCaptchaReviews]) && $this->_get->check('captcha') && $_SESSION[$this->defaultCaptchaReviews] == strtoupper($this->_get->toString('captcha')) ? 'true' : 'false';
	    }
	    exit;
	}
	
	public function pjActionCheckReCaptcha()
	{
	    $this->setAjax(true);
	    $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$this->option_arr['o_captcha_secret_key_front'].'&response='.$this->_get->toString('recaptcha'));
	    $responseData = json_decode($verifyResponse);
	    echo $responseData->success ? 'true': 'false';
	    exit;
	}
	
	public function pjActionCheckReCaptchaReviews()
	{
	    $this->setAjax(true);
	    $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$this->option_arr['o_captcha_secret_key_front'].'&response='.$this->_get->toString('recaptcha_reviews'));
	    $responseData = json_decode($verifyResponse);
	    echo $responseData->success ? 'true': 'false';
	    exit;
	}
	
	public function getLocaleId()
	{
	    return isset($_SESSION[$this->defaultFrontLocale]) && (int) $_SESSION[$this->defaultFrontLocale] > 0 ? (int) $_SESSION[$this->defaultFrontLocale] : FALSE;
	}
	public function setLocaleId($locale)
	{
	    if ((int) $locale > 0)
	    {
	        $_SESSION[$this->defaultFrontLocale] = (int) $locale;
	    }
	}
	public function pjActionSetLocale()
	{
		$this->setLocaleId($this->_get->toInt('locale'));
		$this->loadSetFields(true);
		$referer = $_SERVER['HTTP_REFERER'];
		if ($this->option_arr['o_lang_store'] == 'url')
		{
			$referer = preg_replace('/(&language=)([A-Za-z]{2}(?:-[A-Za-z]{2,4})?)/', '${1}' . $this->getLanguage(), $referer);
		}
		pjUtil::redirect($referer);
	}
	
	public function getLanguage()
    {
    	$language = array_search($this->getLocaleId(), $this->locales);
    	
    	return $language !== FALSE ? $language : 'gb';
    }
    
    protected static function allowCORS()
    {
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
        header('P3P: CP="ALL DSP COR CUR ADM TAI OUR IND COM NAV INT"');
        header("Access-Control-Allow-Origin: $origin");
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With");
    }
    
    public function pjActionExportFeed()
    {
        $this->setLayout('pjActionEmpty');
        $access = true;
        if($this->_get->check('p') && !$this->_get->isEmpty('p'))
        {
            $pjPasswordModel = pjPasswordModel::factory();
            if($this->_get->check('oid') && $this->_get->toInt('oid') > 0)
            {
                $pjPasswordModel->where('t1.owner_id', $this->_get->toInt('oid'));
            }
            $arr = $pjPasswordModel
            ->where('t1.password', $this->_get->toString('p'))
            ->limit(1)
            ->findAll()
            ->getData();
            if (count($arr) != 1)
            {
                $access = false;
            }
        }else{
            $access = false;
        }
        if($access == true)
        {
            $get = $this->_get->raw();
            $arr = $this->pjGetFeedData($get);
            if(!empty($arr))
            {
                if($get['format'] == 'xml')
                {
                    $xml = new pjXML();
                    echo $xml
                    ->setEncoding('UTF-8')
                    ->process($arr)
                    ->getData();
                    
                }
                if($get['format'] == 'csv')
                {
                    $csv = new pjCSV();
                    echo $csv->setHeader(true)->process($arr)->getData();
                }
                if($get['format'] == 'ical')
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
                    echo $ical
                    ->setProdID('Vacation Rental Listing')
                    ->setSummary('summary')
                    ->setCName('desc')
                    ->setLocation('location')
                    ->setVersion("VERSION:2.0")
                    ->setTimezone("UTC/GMT")
                    ->process($arr)
                    ->getData();
                    
                }
            }
        }else{
            __('lblNoAccessToFeed');
        }
        exit;
    }
    
    public function pjGetFeedData($get)
    {
        $arr = array();
        $status = true;
        $type = '';
        $period = '';
        if(isset($get['period']))
        {
            if(!ctype_digit($get['period']))
            {
                $status = false;
            }else{
                $period = $get['period'];
            }
        }else{
            $status = false;
        }
        if(isset($get['type']))
        {
            if(!in_array($get['type'], array('next', 'last')))
            {
                $status = false;
            }else{
                $type = $get['type'];
            }
        }else{
            $status = false;
        }
        
        if($status == true && $type != '' && $period != '')
        {
            $pjReservationModel = pjReservationModel::factory();
            $pjReservationModel->join('pjMultiLang', "t2.model='pjListing' AND t2.foreign_id=t1.listing_id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
            ->join('pjListing', 't1.listing_id=t3.id', 'left');
            if((int) $get['listing_id'] > 0)
            {
                $pjReservationModel->where('t1.listing_id', $get['listing_id']);
            }
            if(isset($get['oid']) && (int) $get['oid'] > 0)
            {
                $pjReservationModel->where(sprintf("(t1.listing_id IN(SELECT `TL`.id FROM `%s` AS `TL` WHERE `TL`.owner_id=%u))", pjListingModel::factory()->getTable(), (int) $get['oid']));
            }
            if($type == 'next')
            {
                $column = 't1.date_from';
                $direction = 'ASC';
                
                $where_str = pjUtil::getComingWhere($period, $this->option_arr['o_week_start']);
                if($where_str != '')
                {
                    $pjReservationModel->where($where_str);
                }
            }else{
                $column = 't1.created';
                $direction = 'DESC';
                $where_str = pjUtil::getMadeWhere($period, $this->option_arr['o_week_start']);
                if($where_str != '')
                {
                    $pjReservationModel->where($where_str);
                }
            }
            $arr= $pjReservationModel
            ->select('t1.*, t2.content as title')
            ->orderBy("$column $direction")
            ->findAll()
            ->getData();
        }
        return $arr;
    }
}
?>