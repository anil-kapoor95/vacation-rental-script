<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminOptions extends pjAdmin
{
    public function pjActionUpdate()
    {
        $this->checkLogin();
        
        if (!pjAuth::factory()->hasAccess())
        {
            $this->sendForbidden();
            return;
        }
        
        if (self::isPost() && $this->_post->toInt('options_update'))
        {
            $pjOptionModel = new pjOptionModel();
            $pjOptionModel
            ->where('foreign_id', $this->getForeignId())
            ->where('type', 'bool')
            ->where('tab_id', $this->_post->toInt('tab'))
            ->modifyAll(array('value' => '1|0::0'));
            
            foreach ($this->_post->raw() as $key => $value)
            {
                if (preg_match('/value-(string|text|int|float|enum|bool|color)-(.*)/', $key) === 1)
                {
                    list(, $type, $k) = explode("-", $key);
                    if (!empty($k))
                    {
                        $_value = ':NULL';
                        if ($value)
                        {
                            switch ($type)
                            {
                                case 'string':
                                case 'text':
                                case 'enum':
                                case 'color':
                                    $_value = $this->_post->toString($key);
                                    break;
                                case 'int':
                                case 'bool':
                                    $_value = $this->_post->toInt($key);
                                    break;
                                case 'float':
                                    $_value = $this->_post->toFloat($key);
                                    break;
                            }
                        }
                        
                        $pjOptionModel
                        ->reset()
                        ->where('foreign_id', $this->getForeignId())
                        ->where('`key`', $k)
                        ->limit(1)
                        ->modifyAll(array('value' => $_value));
                    }
                }
            }
            
            $i18n_arr = $this->_post->toI18n('i18n');
            if (!empty($i18n_arr))
            {
                pjMultiLangModel::factory()->updateMultiLang($i18n_arr, $this->getForeignId(), 'pjOption', 'data');
            }
            
            if ($this->_post->check('price') && $this->_post->check('days'))
            {
                $price =  $this->_post->toArray('price');
                $days =  $this->_post->toArray('days');
                if (count($price) > 0 && count($days) > 0)
                {
                    $pjPeriodModel = pjPeriodModel::factory();
                    foreach ($price as $key => $value)
                    {
                        if (strpos($key, 'new_') === 0)
                        {
                            $pjPeriodModel->reset()->setAttributes(array('days' => $days[$key], 'price' => $price[$key]))->insert();
                        } else {
                            $pjPeriodModel->reset()->setAttributes(array('id' => $key))->modify(array('days' => $days[$key], 'price' => $price[$key]));
                        }
                    }
                }
            }
            if($this->_post->toString('next_action') == 'pjActionSubmissions')
            {
                $pjPaymentOptionModel = pjPaymentOptionModel::factory();
                if($pjPaymentOptionModel->where("foreign_id IS NULL")->where('payment_method', 'paypal')->findCount()->getData() > 0)
                {
                    $pjPaymentOptionModel
                    ->reset()
                    ->where("foreign_id IS NULL")
                    ->where('payment_method', 'paypal')
                    ->modifyAll(array('merchant_email' => $this->_post->toString('merchant_email'), 'test_merchant_email' => $this->_post->toString('merchant_email'), 'is_test_mode' => PJ_TEST_MODE ? 1 : 0, 'is_active' => 1));
                }else{
                    $pm_data = array();
                    $pm_data['foreign_id'] = ":NULL";
                    $pm_data['payment_method'] = 'paypal';
                    $pm_data['merchant_email'] = $this->_post->toString('merchant_email');
                    $pm_data['test_merchant_email'] = $this->_post->toString('merchant_email');
                    $pm_data['is_test_mode'] = PJ_TEST_MODE ? 1 : 0;
                    $pm_data['is_active'] = 1;
                    $pjPaymentOptionModel->reset()->setAttributes($pm_data)->insert();
                }
            }
            $err = NULL;
            if ($this->_post->check('next_action'))
            {
                switch ($this->_post->toString('next_action'))
                {
                    case 'pjActionIndex':
                        $err = 'AO01';
                        break;
                    case 'pjActionSubmissions':
                        $err = 'AO02';
                        break;
                    case 'pjActionMapSettings':
                        $err = 'AO05';
                        break;
                    case 'pjActionInstallJS':
                    case 'pjActionInstallPHP':
                        $err = 'AO03';
                        break;
                }
            }
            $tab = NULL;
            $seo_tab = NULL;
            if ($this->_post->check('tab'))
            {
                $tab = "&tab=" . $this->_post->toString('tab');
            }
            if ($this->_post->check('seo_tab_id'))
            {
                $seo_tab = '&seo_tab_id=' . $this->_post->toString('tab');
            }
            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOptions&action=" . $this->_post->toString('next_action') . "&err=$err" . $tab . $seo_tab);
        }
    }
    
	public function pjActionIndex()
	{
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    $pjOptionModel = pjOptionModel::factory();
	    
	    $arr = $pjOptionModel
	    ->where('t1.foreign_id', $this->getForeignId())
	    ->where('t1.tab_id', 1)
	    ->orderBy('t1.order ASC')
	    ->findAll()
	    ->getData();
	    
	    $this->set('arr', $arr);
	    
	    $tmp = $pjOptionModel->reset()->where('foreign_id', $this->getForeignId())->findAll()->getData();
	    $o_arr = array();
	    foreach ($tmp as $item)
	    {
	        $o_arr[$item['key']] = $item;
	    }
	    $this->set('o_arr', $o_arr);
	    
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionSubmissions()
	{
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    
	    $OptionModel = new pjOptionModel();
	    $this->set('arr', $OptionModel->where('t1.foreign_id', $this->getForeignId())->orderBy('t1.order ASC')->findAll()->getData());
	    $this->set('o_arr', $OptionModel->getPairs($this->getForeignId()));
	    $this->set('period_arr', pjPeriodModel::factory()->orderBy('t1.days ASC')->findAll()->getData());
	    $payment_option = pjPaymentOptionModel::factory()->where("foreign_id IS NULL")->where('payment_method', 'paypal')->limit(1)->findAll()->getDataIndex(0);
	    $this->set('payment_option', $payment_option);
	    
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionMapSettings()
	{
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    $pjOptionModel = pjOptionModel::factory();
	    
	    $arr = $pjOptionModel
	    ->where('t1.foreign_id', $this->getForeignId())
	    ->where('t1.tab_id', 5)
	    ->orderBy('t1.order ASC')
	    ->findAll()
	    ->getData();
	    
	    $this->set('arr', $arr);
	    
	    $tmp = $pjOptionModel->reset()->where('foreign_id', $this->getForeignId())->findAll()->getData();
	    $o_arr = array();
	    foreach ($tmp as $item)
	    {
	        $o_arr[$item['key']] = $item;
	    }
	    $this->set('o_arr', $o_arr);
	    
	    $api_key_str = isset($this->option_arr['o_google_maps_api_key']) && !empty($this->option_arr['o_google_maps_api_key']) ? 'key=' . $this->option_arr['o_google_maps_api_key'] . '&' : '';
	    $this->appendJs('', 'https://maps.googleapis.com/maps/api/js?'.$api_key_str . 'libraries=places&region=uk&language=en', TRUE);
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionPaymentsReceived()
	{
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    
	    $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionNotifications()
	{
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    
	    $arr = pjOptionModel::factory()
	    ->where('t1.foreign_id', $this->getForeignId())
	    ->where('t1.tab_id', 3)
	    ->orderBy('t1.order ASC')
	    ->findAll()
	    ->getData();
	    
	    $arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($this->getForeignId(), 'pjOption');
	    
	    $this->set('arr', $arr);
	    
	    $this->setLocalesData();
	    
	    $this->appendCss('awesome-bootstrap-checkbox.css', PJ_THIRD_PARTY_PATH . 'awesome_bootstrap_checkbox/');
	    $this->appendJs('jquery.multilang.js', $this->getConstant('pjBase', 'PLUGIN_JS_PATH'), false, false);
	    $this->appendJs('tinymce.min.js', PJ_THIRD_PARTY_PATH . 'tinymce/');
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionNotificationsGetMetaData()
	{
	    $this->setAjax(true);
	    
	    if (!$this->isXHR())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
	    }
	    
	    if (!self::isGet())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'Invalid request.'));
	    }
	    
	    if (!(isset($this->query['recipient']) && pjValidation::pjActionNotEmpty($this->query['recipient'])))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    $notify_keys = array('new_user', 'new_property', 'new_reservation', 'reservation_cancelled', 'payment', 'new_reservation', 'reservation_cancelled', 'payment', 'password_reminder', 'welcome_msg');
	    $arr = pjNotificationModel::factory()
	    ->where('t1.recipient', $this->query['recipient'])
	    ->where('t1.is_general', 1)
	    ->where('t1.foreign_id', 0)
	    ->orderBy('t1.id ASC')
	    ->findAll()
	    ->getData();
	    $this->set('arr', $arr);
	}
	
	public function pjActionNotificationsGetContent()
	{
	    $this->setAjax(true);
	    
	    if (!$this->isXHR())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
	    }
	    
	    if (!self::isGet())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'Invalid request.'));
	    }
	    
	    if (!($this->_get->check('recipient') && $this->_get->check('variant') && $this->_get->check('transport'))
	        && pjValidation::pjActionNotEmpty($this->_get->toString('recipient'))
	        && pjValidation::pjActionNotEmpty($this->_get->toString('variant'))
	        && pjValidation::pjActionNotEmpty($this->_get->toString('transport'))
	        && in_array($this->_get->toString('transport'), array('email', 'sms'))
	        )
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    
	    $arr = pjNotificationModel::factory()
	    ->where('t1.recipient', $this->_get->toString('recipient'))
	    ->where('t1.variant', $this->_get->toString('variant'))
	    ->where('t1.transport', $this->_get->toString('transport'))
	    ->where('t1.is_general', 1)
	    ->where('t1.foreign_id', 0)
	    ->limit(1)
	    ->findAll()
	    ->getDataIndex(0);
	    
	    if (!$arr)
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Message not found.'));
	    }
	    
	    $arr['i18n'] = pjBaseMultiLangModel::factory()->getMultiLang($arr['id'], 'pjNotification');
	    $this->set('arr', $arr);
	    
	    # Check SMS
	    $this->set('is_sms_ready', (isset($this->option_arr['plugin_sms_api_key']) && !empty($this->option_arr['plugin_sms_api_key']) ? 1 : 0));
	    
	    # Get locales
	    $locale_arr = pjBaseLocaleModel::factory()
	    ->select('t1.*, t2.file, t2.title')
	    ->join('pjBaseLocaleLanguage', 't2.iso=t1.language_iso', 'left')
	    ->where('t2.file IS NOT NULL')
	    ->orderBy('t1.sort ASC')
	    ->findAll()
	    ->getData();
	    
	    $lp_arr = array();
	    foreach ($locale_arr as $item)
	    {
	        $lp_arr[$item['id']."_"] = array($item['file'], $item['title']);
	    }
	    $this->set('lp_arr', $locale_arr);
	    $this->set('locale_str', self::jsonEncode($lp_arr));
	    $this->set('is_flag_ready', $this->requestAction(array('controller' => 'pjBaseLocale', 'action' => 'pjActionIsFlagReady'), array('return')));
	}
	
	public function pjActionNotificationsSetContent()
	{
	    $this->setAjax(true);
	    
	    if (!$this->isXHR())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
	    }
	    
	    if (!self::isPost())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'Invalid request.'));
	    }
	    
	    if (!(isset($this->body['id']) && pjValidation::pjActionNumeric($this->body['id'])))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    
	    $isToggle = $this->_post->check('is_active') && in_array($this->_post->toInt('is_active'), array(1,0));
	    $isFormSubmit = $this->_post->check('i18n') && !$this->_post->isEmpty('i18n');
	    
	    if (!($isToggle xor $isFormSubmit))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Data mismatch.'));
	    }
	    
	    if ($isToggle)
	    {
	        pjNotificationModel::factory()
	        ->set('id', $this->_post->toInt('id'))
	        ->modify(array('is_active' => $this->_post->toInt('is_active')));
	    } elseif ($isFormSubmit) {
	        pjBaseMultiLangModel::factory()->updateMultiLang($this->_post->toArray('i18n'), $this->_post->toInt('id'), 'pjNotification');
	    }
	    
	    self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Notification has been updated.'));
	}
	
	public function pjActionDeletePeriod()
	{
	    if (!pjAuth::factory()->hasAccess())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'No permissions.'));
	    }
	    
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        if ($this->_post->toInt('id') > 0)
	        {
	            if (pjPeriodModel::factory()->set('id', $this->_post->toInt('id'))->erase()->getAffectedRows() == 1)
	            {
	                self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
	            }
	            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => ''));
	        }
	        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => ''));
	    }
	    exit;
	}
	
	public function pjActionInstallJS()
	{
	    $this->checkLogin();
	    
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    $pjOptionModel = pjOptionModel::factory();
	    
	    $this->set('o_arr', $pjOptionModel
	        ->where('t1.foreign_id', $this->getForeignId())
	        ->orderBy('t1.key ASC')
	        ->findAll()
	        ->getData()
	        );
	    
	    $arr = $pjOptionModel
	    ->reset()
	    ->where('t1.foreign_id', $this->getForeignId())
	    ->orderBy('t1.order ASC')
	    ->findAll()
	    ->getData();
	    $arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($this->getForeignId(), 'pjOption');
	    $this->set('arr', $arr);
	    
	    $this->setLocalesData();
	    
	    $this->appendJs('jquery.multilang.js', $this->getConstant('pjBase', 'PLUGIN_JS_PATH'), false, false);
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionInstallPHP()
	{
	    $this->checkLogin();
	    
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    $pjOptionModel = pjOptionModel::factory();
	    
	    $this->set('o_arr', $pjOptionModel
	        ->where('t1.foreign_id', $this->getForeignId())
	        ->orderBy('t1.key ASC')
	        ->findAll()
	        ->getData()
	        );
	    
	    $arr = $pjOptionModel
	    ->reset()
	    ->where('t1.foreign_id', $this->getForeignId())
	    ->orderBy('t1.order ASC')
	    ->findAll()
	    ->getData();
	    $arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($this->getForeignId(), 'pjOption');
	    $this->set('arr', $arr);
	    
	    $this->setLocalesData();
	    
	    $this->appendJs('jquery.multilang.js', $this->getConstant('pjBase', 'PLUGIN_JS_PATH'), false, false);
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionPreview()
	{
	    $this->checkLogin();
	    
	    if (!pjAuth::factory()->hasAccess())
	    {
	        $this->sendForbidden();
	        return;
	    }
	    $this->appendJs('pjAdminOptions.js');
	}
	
	public function pjActionUpdateTheme()
	{
	    $this->setAjax(true);
	    
	    if (!$this->isXHR())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
	    }
	    
	    if(!self::isPost())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
	    }
	    
	    if (!$this->_post->has('theme'))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    
	    pjOptionModel::factory()
	    ->where('foreign_id', $this->getForeignId())
	    ->where('`key`', 'o_theme')
	    ->limit(1)
	    ->modifyAll(array('value' => 'theme1|theme2|theme3|theme4|theme5|theme6|theme7|theme8|theme9|theme10|theme11::' . $this->_post->toString('theme')));
	    
	    self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Theme has been changed.'));
	}
	
	public function pjActionSaveTheme11()
	{
	    $this->setAjax(true);
	    
	    if (!$this->isXHR())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
	    }
	    if (!self::isPost() || !$this->isAdmin())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
	    }
	    if (!$this->_post->has('design'))
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing, empty or invalid parameters.'));
	    }
	    
	    require_once PJ_CONFIG_PATH . 'theme11.inc.php';
	    $design = t11_sanitize($this->_post->toString('design'));
	    
	    pjOptionModel::factory()
	    ->where('foreign_id', $this->getForeignId())
	    ->where('`key`', 'o_theme11_design')
	    ->limit(1)
	    ->modifyAll(array('value' => json_encode($design)));
	    
	    self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => t11_label('t11_saved')));
	}
	
	public function pjActionGetPaymentReceived()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        $pjPaymentModel = pjPaymentModel::factory()
	        ->join('pjMultiLang', sprintf("t2.foreign_id = t1.listing_id AND t2.model = 'pjListing' AND t2.locale = %u AND t2.field = 'title'", $this->getLocaleId()), 'left');
	        if ($q = $this->_get->toString('q'))
	        {
	            $pjPaymentModel->where("(t2.content LIKE '%$q%')");
	        }
	        if ($this->_get->toString('status'))
	        {
	            $status = $this->_get->toString('status');
	            if(in_array($status, array('paid', 'not_paid')))
	            {
	                $pjPaymentModel->where('t1.status', $status);
	            }
	        }
	        $column = 'created';
	        $direction = 'DESC';
	        $allowed_columns = array('created', 'property', 'days', 'price', 'payment_method', 'status');
	        if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
	        {
	            $column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
	            $direction = strtoupper($this->_get->toString('direction'));
	        }
	        
	        $total = $pjPaymentModel->findCount()->getData();
	        $rowCount = $this->_get->toInt('rowCount') ?: 10;
	        $pages = ceil($total / $rowCount);
	        $page = $this->_get->toInt('page') ?: 1;
	        $offset = ((int) $page - 1) * $rowCount;
	        if ($page > $pages)
	        {
	            $page = $pages;
	        }
	        
	        $data = $pjPaymentModel
	        ->select("t1.*, t2.content AS property")
	        ->orderBy("$column $direction")
	        ->limit($rowCount, $offset)
	        ->findAll()
	        ->getData();
	        
	        if(pjObject::getPlugin('pjPayments') !== NULL)
	        {
	            $payment_titles = pjPayments::getPaymentTitles($this->getForeignId(), $this->getLocaleId());
	        }
	        else
	        {
	            $payment_titles = __('payment_methods', true);
	        }
	        
	        foreach($data as $k => $v)
	        {
	            $v['created'] = date($this->option_arr['o_date_format'] . ', ' . $this->option_arr['o_time_format'], strtotime($v['created']));
	            $v['property'] = pjSanitize::html($v['property']);
	            $v['days'] = pjSanitize::html($v['days']) . ' ' . __('lblDays', true);
	            $v['price'] = pjCurrency::formatPrice($v['price']);
	            $v['payment_method'] = $payment_titles[$v['payment_method']];
	            $data[$k] = $v;
	        }
	        pjAppController::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
	    }
	    exit;
	}
	
	public function pjActionDeletePaymentReceived()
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
	    if (!pjPaymentModel::factory()->set('id', $this->_get->toInt('id'))->erase()->getAffectedRows())
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => 'Payment has not been deleted.'));
	    }
	    self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Payment has been deleted'));
	    exit;
	}
	
	public function pjActionDeletePaymentReceivedBulk()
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
	    pjPaymentModel::factory()->whereIn('id', $record)->eraseAll();
	    self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Extra(s) has been deleted.'));
	    exit;
	}
	
	public function pjActionUpdatePaymentsReceived()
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
	    
	    $pjPaymentModel = pjPaymentModel::factory();
	    $arr = $pjPaymentModel->find($this->_get->toInt('id'))->getData();
	    if (!$arr)
	    {
	        self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Payment is not found.'));
	    }
	    $pjPaymentModel->reset()->where('id', $this->_get->toInt('id'))->limit(1)->modifyAll(array($this->_post->toString('column') => $this->_post->toString('value')));
	    self::jsonResponse(array('status' => 'OK', 'code' => 201, 'text' => 'Payment has been updated.'));
	    
	    exit;
	}
}
?>