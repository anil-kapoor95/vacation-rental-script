<?php
if (!defined("ROOT_PATH"))
{
    header("HTTP/1.1 403 Forbidden");
    exit;
}
class pjFrontJs extends pjAppController
{
    public $defaultCaptcha = 'PHPJabbersCaptcha';
    
    public $defaultCaptchaReviews = 'PHPJabbersCaptchaReviews';
    
    public $defaultSearch = 'front_search';
    
    public $defaultFrontLocale = 'front_locale_id';
    
    public $defaultVote = 'front_vote_cookie_id';
    
    public function __construct()
    {
        $this->setLayout('pjActionFrontJs');
        
        self::allowCORS();
    }
    
    public function afterFilter()
    {
        if (($this->getLocaleId() === FALSE || (int) $this->option_arr['o_hide_language_selector'] == 1) && $this->_get->check('locale') && $this->_get->toInt('locale') > 0)
        {
            $this->pjActionSetLocale($this->_get->toInt('locale'));
        }
        if ($this->getLocaleId() === FALSE)
        {
            $locale_arr = pjLocaleModel::factory()->where('is_default', 1)->limit(1)->findAll()->getData();
            if (count($locale_arr) === 1)
            {
                $this->pjActionSetLocale($locale_arr[0]['id']);
            }
        }
        if ($this->_get->check('action') && !in_array($this->_get->toArray('action'), array('pjActionLoadCss')))
        {
            $this->loadSetFields(true);
        }
        
        $locale_arr = pjLocaleModel::factory()
        ->select('t1.*, t2.file, t2.title')
        ->join('pjBaseLocaleLanguage', 't2.iso=t1.language_iso', 'left')
        ->where('t2.file IS NOT NULL')
        ->orderBy('t1.sort ASC')->findAll()->getData();
        
        $this->set('locale_arr', $locale_arr);
        
        $js_install_page = pjMultiLangModel::factory()
        ->select('t1.*')
        ->where('t1.model','pjOption')
        ->where('t1.locale', $this->getLocaleId())
        ->where('t1.field', 'o_js_listing_page')
        ->limit(0, 1)
        ->findAll()->getData();
        $this->set('js_install_page', count($js_install_page) == 1 ? $js_install_page[0]['content'] : '');
    }
    
    public function beforeFilter()
    {
        return parent::beforeFilter();
    }
    
    public function beforeRender()
    {
        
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
        $pjHttp = new pjHttp();
        $pjHttp->curlRequest('https://www.google.com/recaptcha/api/siteverify?secret='.$this->option_arr['o_captcha_secret_key_front'].'&response='.$this->_get->toString('recaptcha'));
        $verifyResponse = $pjHttp->getResponse();
        $responseData = json_decode($verifyResponse);
        echo $responseData->success ? 'true': 'false';
        exit;
    }
    
    public function pjActionCheckReCaptchaReviews()
    {
        $this->setAjax(true);
        $pjHttp = new pjHttp();
        $pjHttp->curlRequest('https://www.google.com/recaptcha/api/siteverify?secret='.$this->option_arr['o_captcha_secret_key_front'].'&response='.$this->_get->toString('recaptcha_reviews'));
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
            if ($this->_get->toInt('locale_id'))
            {
                $this->pjActionSetLocale($this->_get->toInt('locale_id'));
                $this->loadSetFields(true);
            }
        }
        exit;
    }
    
    public function pjActionSetLocale($locale)
    {
        if ((int) $locale > 0)
        {
            $_SESSION[$this->defaultFrontLocale] = (int) $locale;
        }
        return $this;
    }
    
    public function getLocaleId()
    {
        return isset($_SESSION[$this->defaultFrontLocale]) && (int) $_SESSION[$this->defaultFrontLocale] > 0 ? (int) $_SESSION[$this->defaultFrontLocale] : FALSE;
    }
    public function isXHR()
    {
        // CORS
        return parent::isXHR() || isset($_SERVER['HTTP_ORIGIN']);
    }
    
    static protected function allowCORS()
    {
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
        header('P3P: CP="ALL DSP COR CUR ADM TAI OUR IND COM NAV INT"');
        header("Access-Control-Allow-Origin: $origin");
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With");
        $install_url = parse_url(PJ_INSTALL_URL);
        if($install_url['scheme'] == 'https'){
            header('Set-Cookie: '.session_name().'='.session_id().'; SameSite=None; Secure');
        }
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS')
        {
            exit;
        }
    }
    
    
    public static function pjActionFriendlyURL($str, $divider='-')
    {
        $str = mb_strtolower($str, mb_detect_encoding($str));
        $str = trim($str);
        $str = preg_replace('/[_|\s]+/', $divider, $str);
        $str = preg_replace('/\x{00C5}/u', 'AA', $str);
        $str = preg_replace('/\x{00C6}/u', 'AE', $str);
        $str = preg_replace('/\x{00D8}/u', 'OE', $str);
        $str = preg_replace('/\x{00E5}/u', 'aa', $str);
        $str = preg_replace('/\x{00E6}/u', 'ae', $str);
        $str = preg_replace('/\x{00F8}/u', 'oe', $str);
        $str = preg_replace('/[^a-z\x{0400}-\x{04FF}0-9-]+/u', '', $str);
        $str = preg_replace('/[-]+/', $divider, $str);
        $str = preg_replace('/^-+|-+$/', '', $str);
        return $str;
    }
    
}
?>