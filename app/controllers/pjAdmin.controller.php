<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdmin extends pjAppController
{
	public $requireLogin = true;
	
	public function __construct($requireLogin=null)
	{
	    $this->setLayout('pjActionAdmin');
	    
	    if (!is_null($requireLogin) && is_bool($requireLogin))
	    {
	        $this->requireLogin = $requireLogin;
	    }
	    
	    if ($this->requireLogin)
	    {
	        if (!$this->isLoged() && $this->_get !=  null && !in_array(@$this->_get->toString('action'), array('pjActionLogin', 'pjActionForgot', 'pjActionValidate', 'pjActionExportFeed')))
	        {
	            if (!$this->isXHR())
	            {
	                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjBase&action=pjActionLogin");
	            } else {
	                header('HTTP/1.1 401 Unauthorized');
	                exit;
	            }
	        }
	    }
	    
	    $ref_inherits_arr = array();
	    if ($this->isXHR() && isset($_SERVER['HTTP_REFERER'])) {
	        $http_refer_arr = parse_url($_SERVER['HTTP_REFERER']);
	        parse_str($http_refer_arr['query'], $arr);
	        if (isset($arr['controller']) && isset($arr['action'])) {
	            parse_str($_SERVER['QUERY_STRING'], $query_string_arr);
	            $key = $query_string_arr['controller'].'_'.$query_string_arr['action'];
	            $cnt = pjAuthPermissionModel::factory()->where('`key`', $key)->findCount()->getData();
	            if ($cnt <= 0) {
	                $ref_inherits_arr[$query_string_arr['controller'].'::'.$query_string_arr['action']] = $arr['controller'].'::'.$arr['action'];
	            }
	        }
	    }
	    
	    $inherits_arr = array(
	        'pjAdminTypes::pjActionCreateForm' => 'pjAdminTypes::pjActionCreate',
	        'pjAdminTypes::pjActionUpdateForm' => 'pjAdminTypes::pjActionUpdate',
	        'pjAdminTypes::pjActionSaveType' => 'pjAdminTypes::pjActionUpdate',
	        'pjAdminTypes::pjActionGetType' => 'pjAdminTypes::pjActionIndex',
	        
	        'pjAdminExtras::pjActionCreateForm' => 'pjAdminExtras::pjActionCreate',
	        'pjAdminExtras::pjActionUpdateForm' => 'pjAdminExtras::pjActionUpdate',
	        'pjAdminExtras::pjActionSaveExtra' => 'pjAdminExtras::pjActionUpdate',
	        'pjAdminExtras::pjActionGetExtra' => 'pjAdminExtras::pjActionIndex',
	        
	        'pjAdminRatingTypes::pjActionCreateForm' => 'pjAdminRatingTypes::pjActionCreate',
	        'pjAdminRatingTypes::pjActionUpdateForm' => 'pjAdminRatingTypes::pjActionUpdate',
	        'pjAdminRatingTypes::pjActionSaveRatingType' => 'pjAdminRatingTypes::pjActionUpdate',
	        'pjAdminRatingTypes::pjActionGetRatingType' => 'pjAdminRatingTypes::pjActionIndex',
	        
	        'pjAdminUserTypes::pjActionCreateForm' => 'pjAdminUserTypes::pjActionCreate',
	        'pjAdminUserTypes::pjActionUpdateForm' => 'pjAdminUserTypes::pjActionUpdate',
	        'pjAdminUserTypes::pjActionSaveUserType' => 'pjAdminUserTypes::pjActionUpdate',
	        'pjAdminUserTypes::pjActionGetUserType' => 'pjAdminUserTypes::pjActionIndex',
	        
	        'pjAdminVouchers::pjActionGetVoucher' => 'pjAdminVouchers::pjActionIndex',
	        'pjAdminVouchers::pjActionCheckCode' => 'pjAdminVouchers::pjActionCreate',
	        'pjAdminVouchers::pjActionSaveVoucher' => 'pjAdminVouchers::pjActionUpdate',
	        'pjAdminVouchers::pjActionStatusVoucher' => 'pjAdminVouchers::pjActionUpdate',
	        
	        'pjAdminOwners::pjActionGetOwner' => 'pjAdminOwners::pjActionIndex',
	        'pjAdminOwners::pjActionCheckEmail' => 'pjAdminOwners::pjActionCreate',
	        'pjAdminOwners::pjActionCheckEmail' => 'pjAdminOwners::pjActionUpdate',
	        'pjAdminOwners::pjActionSaveOwner' => 'pjAdminOwners::pjActionUpdate',
	        
	        'pjAdminOptions::pjActionUpdate' => 'pjAdminOptions::pjActionIndex',
	        'pjAdminOptions::pjActionUpdate' => 'pjAdminOptions::pjActionSubmissions',
	        'pjAdminOptions::pjActionUpdate' => 'pjAdminOptions::pjActionMapSettings',
	        'pjAdminOptions::pjActionDeletePeriod' => 'pjAdminOptions::pjActionSubmissions',
	        'pjAdminOptions::pjActionNotificationsSetContent' => 'pjAdminOptions::pjActionNotifications',
	        'pjAdminOptions::pjActionNotificationsGetContent' => 'pjAdminOptions::pjActionNotifications',
	        'pjAdminOptions::pjActionNotificationsGetMetaData' => 'pjAdminOptions::pjActionNotifications',
	        'pjAdminOptions::pjActionInstallJS' => 'pjAdminOptions::pjActionInstall',
	        'pjAdminOptions::pjActionInstallPHP' => 'pjAdminOptions::pjActionInstall',
	        'pjAdminOptions::pjActionUpdate' => 'pjAdminOptions::pjActionInstall',
	        'pjAdminOptions::pjActionGetPaymentsReceived' => 'pjAdminOptions::pjActionPaymentsReceived',
	        
	        'pjAdminListings::pjActionCheckRefId' => 'pjAdminListings::pjActionCreate',
	        'pjAdminListings::pjActionCheckRefId' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionExpireListing' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionStatusListing' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionStatusListing' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionPaymentOptions' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionGetAvailability' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionCopyTerms' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionCopyNotifications' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionCopyPrices' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionCopyBookingOptions' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionCopyContact' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionNotificationsGetMetaData' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionNotificationsGetContent' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionNotificationsSetContent' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionExtend' => 'pjAdminListings::pjActionPayment',
	        'pjAdminListings::pjActionGetPaymentForm' => 'pjAdminListings::pjActionPayment',
	        
	        'pjAdminListings::pjActionGetFeed' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionViewFeed' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionRefreshFeed' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionUpdateFeed' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionDeleteFeed' => 'pjAdminListings::pjActionUpdate',
	        
	        'pjAdminListings::pjActionGetRating' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionSaveRating' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionUpdateRating' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionDeleteRating' => 'pjAdminListings::pjActionUpdate',
	        'pjAdminListings::pjActionDeleteRatingBulk' => 'pjAdminListings::pjActionUpdate',
	        
	        'pjAdminReservations::pjActionCheckDays' => 'pjAdminReservations::pjActionCreate',
	        'pjAdminReservations::pjActionCheckDays' => 'pjAdminReservations::pjActionUpdate',
	        'pjAdminReservations::pjActionCheckAvailability' => 'pjAdminReservations::pjActionCreate',
	        'pjAdminReservations::pjActionCheckAvailability' => 'pjAdminReservations::pjActionUpdate',
	        'pjAdminReservations::pjActionCheckUuid' => 'pjAdminReservations::pjActionCreate',
	        'pjAdminReservations::pjActionCheckUuid' => 'pjAdminReservations::pjActionUpdate',
	        'pjAdminReservations::pjActionGetPMs' => 'pjAdminReservations::pjActionCreate',
	        'pjAdminReservations::pjActionGetPMs' => 'pjAdminReservations::pjActionUpdate',
	        'pjAdminReservations::pjActionCalcPrices' => 'pjAdminReservations::pjActionCreate',
	        'pjAdminReservations::pjActionCalcPrices' => 'pjAdminReservations::pjActionUpdate',
	        'pjAdminReservations::pjActionGetScheduler' => 'pjAdminReservations::pjActionScheduler',
	        'pjAdminReservations::pjActionEmailConfirmation' => 'pjAdminReservations::pjActionUpdate',
	        'pjAdminReservations::pjActionSmsConfirmation' => 'pjAdminReservations::pjActionUpdate',
	        'pjAdminReservations::pjActionGetPassword' => 'pjAdminReservations::pjActionExport',
	        'pjAdminReservations::pjActionDeletePassword' => 'pjAdminReservations::pjActionExport',
	        'pjAdminReservations::pjActionDeletePasswordBulk' => 'pjAdminReservations::pjActionExport',
	        
	    );
	    if ($_REQUEST['controller'] == 'pjAdminOptions' && isset($_REQUEST['next_action'])) {
	        if(!in_array($_REQUEST['next_action'], array('pjActionInstallJS', 'pjActionInstallPHP')))
	        {
	            $inherits_arr['pjAdminOptions::pjActionUpdate'] = 'pjAdminOptions::'.$_REQUEST['next_action'];
	        }
	    }
	    $inherits_arr = array_merge($inherits_arr, $ref_inherits_arr);
	    pjRegistry::getInstance()->set('inherits', $inherits_arr);
	}
	
	public function beforeFilter()
	{
	    parent::beforeFilter();
	    
	    if (!pjAuth::factory()->hasAccess())
	    {
	        if (!$this->isXHR())
	        {
	            $this->sendForbidden();
	            return false;
	        } else {
	            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Access denied.'));
	        }
	    }
	    
	    if (self::isPost())
	    {
	    	pjAppController::validateCsrfToken();
	    }
	
	    return true;
	}
	
	public function afterFilter()
	{
	    parent::afterFilter();
	    
	    $this->appendJs('index.php?controller=pjBase&action=pjActionMessages', PJ_INSTALL_URL, true);
	    $this->appendJs('index.php?controller=pjAdmin&action=pjActionGalleryMessages', PJ_INSTALL_URL, true);
	}
	
	public function beforeRender()
	{
	    
	}
	
	public function setLocalesData()
	{
	    $locale_arr = pjLocaleModel::factory()
	    ->select('t1.*, t2.file')
	    ->join('pjBaseLocaleLanguage', 't2.iso=t1.language_iso', 'left')
	    ->where('t2.file IS NOT NULL')
	    ->orderBy('t1.sort ASC')->findAll()->getData();
	    
	    $lp_arr = array();
	    foreach ($locale_arr as $item)
	    {
	        $lp_arr[$item['id']."_"] = $item['file'];
	    }
	    $this->set('lp_arr', $locale_arr);
	    $this->set('locale_str', pjAppController::jsonEncode($lp_arr));
	    $this->set('is_flag_ready', $this->requestAction(array('controller' => 'pjBaseLocale', 'action' => 'pjActionIsFlagReady'), array('return')));
	}
	
	public function pjActionGalleryMessages()
	{
	    $this->setAjax(true);
	    header("Content-Type: text/javascript; charset=utf-8");
	}
	
	public function pjActionVerifyAPIKey()
	{
	    $this->setAjax(true);
	    
	    if ($this->isXHR())
	    {
	        if (!self::isPost())
	        {
	            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'HTTP method is not allowed.'));
	        }
	        
	        $option_key = $this->_post->toString('key');
	        if (!array_key_exists($option_key, $this->option_arr))
	        {
	            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Option cannot be found.'));
	        }
	        
	        $option_value = $this->_post->toString('value');
	        if(empty($option_value))
	        {
	            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'API key is empty.'));
	        }
	        
	        $html = '';
	        $isValid = false;
	        switch ($option_key)
	        {
	            case 'o_google_maps_api_key':
	            case 'o_google_geocoding_api_key':
	                $address = preg_replace('/\s+/', '+', $this->option_arr['o_timezone']);
	                $api_key_str = $option_value;
	                $gfile = "https://maps.googleapis.com/maps/api/geocode/json?key=".$api_key_str."&address=".$address;
	                $Http = new pjHttp();
	                $response = $Http->request($gfile)->getResponse();
	                $geoObj = pjAppController::jsonDecode($response);
	                $geoArr = (array) $geoObj;
	                if ($geoArr['status'] == 'OK')
	                {
	                    $isValid = true;
	                }
	                break;
	            default:
	                // API key for an unknown service. We can't verify it so we assume it's correct.
	                $isValid = true;
	        }
	        
	        if ($isValid)
	        {
	            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Key is correct!', 'html' => $html));
	        }
	        else
	        {
	            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Key is not correct!', 'html' => $html));
	        }
	    }
	    exit;
	}
	
	public function pjActionIndex()
	{
		$this->checkLogin();
		
		$this->checkLogin();
		if (!pjAuth::factory()->hasAccess())
		{
		    $this->sendForbidden();
		    return;
		}
		
		$pjAuthUserModel = pjAuthUserModel::factory();
		$pjListingModel = pjListingModel::factory();
		$pjReservationModel = pjReservationModel::factory();
		
		$pjListingModel = pjListingModel::factory();
		$pjReservationModel = pjReservationModel::factory();
		
		$pjListingModel
		->select(sprintf("t1.id, t1.views, t1.address_city, t2.content AS title, t3.content AS type, t1.listing_bedrooms, t1.listing_refid,
					(SELECT `small_path` FROM `%s` WHERE `foreign_id` = `t1`.`id` ORDER BY `sort` ASC LIMIT 1) AS `pic`,
					(SELECT COUNT(*) FROM `%s` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `reservations`",
	    pjGalleryModel::factory()->getTable(), $pjReservationModel->getTable()))
	    ->join('pjMultiLang', "t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
	    ->join('pjMultiLang', "t3.model='pjType' AND t3.foreign_id=t1.type_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
	    ->limit(3)
	    ->orderBy('t1.views DESC');
	    if ($this->isOwner())
	    {
	        $pjListingModel->where('t1.owner_id', $this->getUserId());
	    }
	    $listing_arr = $pjListingModel->findAll()->getData();
	    $this->set('listing_arr', $listing_arr);
	    
	    if ($this->isOwner())
	    {
	        $pjListingModel->where('t1.is_featured', 'T');
	        $this->set('featured_arr', $pjListingModel->findAll()->getData());
	    }
	    
	    $pjReservationModel
	    ->select("t1.id, t1.name, t1.created, t1.date_from, t1.date_to, t1.status, t2.owner_id, t3.content AS title, t1.amount, t2.o_price_based_on, t1.uuid")
	    ->join('pjListing', 't2.id=t1.listing_id', 'inner')
	    ->join('pjMultiLang', "t3.model='pjListing' AND t3.foreign_id=t1.listing_id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
	    ->limit(5)
	    ->orderBy('t1.created DESC');
	    if ($this->isOwner())
	    {
	        $pjReservationModel->where('owner_id', $this->getUserId());
	    }
	    
	    $latest_arr = $pjReservationModel->findAll()->getData();
	    $this->set('latest_arr', $latest_arr);
	    
	    $pjReservationModel
	    ->reset()
	    ->select("t1.id, t1.name, t1.created, t1.date_from, t1.date_to, t1.status, t2.owner_id, t3.content AS title, t1.amount, t2.o_price_based_on, t1.uuid")
	    ->join('pjListing', 't2.id=t1.listing_id', 'inner')
	    ->join('pjMultiLang', "t3.model='pjListing' AND t3.foreign_id=t1.listing_id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
	    ->orderBy('t1.created DESC');
	    if ($this->isOwner())
	    {
	        $pjReservationModel->where('owner_id', $this->getUserId());
	    }
	    $pjReservationModel->where("(t1.date_from = CURDATE())");
	    $reservation_from_cnt = $pjReservationModel->findCount()->getData();
	    $reservation_from_arr = $pjReservationModel->limit(5)->findAll()->getData();
	    $this->set('reservation_from_arr', $reservation_from_arr);
	    $this->set('reservation_from_cnt', $reservation_from_cnt);
	    
	    $pjReservationModel
	    ->reset()
	    ->select("t1.id, t1.name, t1.created, t1.date_from, t1.date_to, t1.status, t2.owner_id, t3.content AS title, t1.amount, t2.o_price_based_on, t1.uuid")
	    ->join('pjListing', 't2.id=t1.listing_id', 'inner')
	    ->join('pjMultiLang', "t3.model='pjListing' AND t3.foreign_id=t1.listing_id AND t3.field='title' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
	    
	    ->orderBy('t1.created DESC');
	    if ($this->isOwner())
	    {
	        $pjReservationModel->where('owner_id', $this->getUserId());
	    }
	    $pjReservationModel->where("(t1.date_to = CURDATE())");
	    $reservation_to_cnt = $pjReservationModel->findCount()->getData();
	    $reservation_to_arr = $pjReservationModel->limit(5)->findAll()->getData();
	    $this->set('reservation_to_arr', $reservation_to_arr);
	    $this->set('reservation_to_cnt', $reservation_to_cnt);
	    
	    if (!$this->isOwner())
	    {
	        $user_arr = $pjAuthUserModel
	        ->select(sprintf("t1.id, t1.name, t1.email, t1.last_login,
					(SELECT COUNT(*) FROM `%s` WHERE `owner_id` = `t1`.`id` LIMIT 1) AS `listings`",
            $pjListingModel->getTable()))
            ->orderBy('listings DESC')
            ->limit(4)->findAll()->getData();
            $this->set('user_arr', $user_arr);
	    }
	    
	    $condition = NULL;
	    if ($this->isOwner())
	    {
	        $condition = " AND `owner_id` = :owner_id";
	    }
	    $first_date_of_month = date('Y-m-01');
	    $last_date_of_month = date('Y-m-t');
	    $sth = sprintf("SELECT 1,
			(SELECT COUNT(*) FROM `%1\$s` WHERE 1 %4\$s LIMIT 1) AS `listings`,
			(SELECT COUNT(*) FROM `%2\$s` AS `t1` INNER JOIN `%1\$s` AS t2 ON t2.id = `listing_id` WHERE DATE(t1.created) = CURDATE() %4\$s LIMIT 1) AS `today_reservations`,
            (SELECT SUM(amount) FROM `%2\$s` AS `t1` INNER JOIN `%1\$s` AS t2 ON t2.id = `listing_id` WHERE DATE(t1.created) = CURDATE() %4\$s LIMIT 1) AS `today_total`,
            (SELECT COUNT(*) FROM `%2\$s` AS `t1` INNER JOIN `%1\$s` AS t2 ON t2.id = `listing_id` WHERE (DATE(t1.created) BETWEEN :first_date_of_month AND :last_date_of_month) %4\$s LIMIT 1) AS `this_month_reservations`,
            (SELECT SUM(amount) FROM `%2\$s` AS `t1` INNER JOIN `%1\$s` AS t2 ON t2.id = `listing_id` WHERE (DATE(t1.created) BETWEEN :first_date_of_month AND :last_date_of_month) %4\$s LIMIT 1) AS `this_month_total`,
            (SELECT COUNT(*) FROM `%3\$s` WHERE role_id=1 OR role_id=2 LIMIT 1) AS `users`",
	        $pjListingModel->getTable(), $pjReservationModel->getTable(), $pjAuthUserModel->getTable(), $condition
        );
	    
	    $info_arr = $pjListingModel->reset()->prepare($sth)->exec(array(
	        'owner_id' => $this->getUserId(),
	        'is_featured' => 'T',
	        'first_date_of_month' => $first_date_of_month,
	        'last_date_of_month' => $last_date_of_month,
	    ))->getData();
	    $this->set('info_arr', $info_arr);
	}
	
	public function pjActionSetPermissions()
	{
	    $pjAuthRolePermissionModel = pjAuthRolePermissionModel::factory();
	    $pjAuthUserPermissionModel = pjAuthUserPermissionModel::factory();
	    
	    $permissions = pjAuthPermissionModel::factory()->findAll()->getDataPair('key', 'id');
	    
	    $roles = array(1 => 'admin', 2 => 'editor', 3 => 'owner');
	    foreach ($roles as $role_id => $role)
	    {
	        if (isset($GLOBALS['CONFIG'], $GLOBALS['CONFIG']["role_permissions_{$role}"])
	        && is_array($GLOBALS['CONFIG']["role_permissions_{$role}"])
	        && !empty($GLOBALS['CONFIG']["role_permissions_{$role}"]))
	        {
	            $pjAuthRolePermissionModel->reset()->where('role_id', $role_id)->eraseAll();
	            
	            foreach ($GLOBALS['CONFIG']["role_permissions_{$role}"] as $role_permission)
	            {
	                if($role_permission == '*')
	                {
	                    // Grant full permissions for the role
	                    foreach($permissions as $key => $permission_id)
	                    {
	                        $pjAuthRolePermissionModel->setAttributes(compact('role_id', 'permission_id'))->insert();
	                    }
	                    break;
	                }
	                else
	                {
	                    $hasAsterix = strpos($role_permission, '*') !== false;
	                    if($hasAsterix)
	                    {
	                        $role_permission = str_replace('*', '', $role_permission);
	                    }
	                    
	                    foreach($permissions as $key => $permission_id)
	                    {
	                        if($role_permission == $key || ($hasAsterix && strpos($key, $role_permission) !== false))
	                        {
	                            $pjAuthRolePermissionModel->setAttributes(compact('role_id', 'permission_id'))->insert();
	                        }
	                    }
	                }
	            }
	        }
	    }
	    exit;
	}
}
?>