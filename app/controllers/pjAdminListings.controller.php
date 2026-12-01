<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminListings extends pjAdmin
{
    /**
     * Owners may only touch their own properties (and the feeds / reviews that belong to them).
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
            pjUtil::redirect(PJ_INSTALL_URL . "index.php?controller=pjAdminListings&action=pjActionIndex&err=AL08");
        }
        return true;
    }
    
    private function ownerScopeAllowed()
    {
        $action = $this->_get->toString('action');
        $listing_ids = array();
        $take = function ($v) use (&$listing_ids) { $v = (int) $v; if ($v > 0) { $listing_ids[] = $v; } };
        foreach (array('listing_id', 'src_listing_id', 'dst_listing_id', 'foreign_id') as $k)
        {
            if ($this->_get->check($k)) { $take($this->_get->toInt($k)); }
            if ($this->_post->check($k)) { $take($this->_post->toInt($k)); }
        }
        if (in_array($action, array('pjActionUpdate', 'pjActionDeleteListing', 'pjActionExpireListing', 'pjActionExtend', 'pjActionPayment', 'pjActionGetPaymentForm', 'pjActionSaveListing'), true))
        {
            if ($this->_get->check('id')) { $take($this->_get->toInt('id')); }
            if ($this->_post->check('id')) { $take($this->_post->toInt('id')); }
        }
        if (in_array($action, array('pjActionDeleteListingBulk', 'pjActionStatusListing', 'pjActionExpireListing'), true) && $this->_post->check('record'))
        {
            foreach ($this->_post->toArray('record') as $rid) { $take($rid); }
        }
        $feed_ids = array(); $rating_ids = array();
        if (in_array($action, array('pjActionUpdateFeed', 'pjActionDeleteFeed', 'pjActionRefreshFeed', 'pjActionViewFeed'), true) && $this->_get->check('id')) { $feed_ids[] = $this->_get->toInt('id'); }
        if ($action === 'pjActionDeleteFeedBulk' && $this->_post->check('record')) { $feed_ids = array_merge($feed_ids, array_map('intval', $this->_post->toArray('record'))); }
        if (in_array($action, array('pjActionUpdateRating', 'pjActionDeleteRating', 'pjActionSaveRating'), true) && $this->_get->check('id')) { $rating_ids[] = $this->_get->toInt('id'); }
        if ($action === 'pjActionUpdateRating' && $this->_post->check('id')) { $rating_ids[] = $this->_post->toInt('id'); }
        if ($action === 'pjActionDeleteRatingBulk' && $this->_post->check('record')) { $rating_ids = array_merge($rating_ids, array_map('intval', $this->_post->toArray('record'))); }
        foreach ($feed_ids as $fid)
        {
            if ($fid > 0) { $f = pjFeedModel::factory()->find($fid)->getData(); if (!empty($f)) { $take($f['listing_id']); } }
        }
        foreach ($rating_ids as $rid)
        {
            if ($rid > 0) { $r = pjRatingModel::factory()->find($rid)->getData(); if (!empty($r)) { $take($r['listing_id']); } }
        }
        foreach (array_unique($listing_ids) as $lid)
        {
            if (!$this->canAccessListing($lid)) { return false; }
        }
        return true;
    }

    private $imageFiles = array('small_path', 'medium_path', 'large_path', 'source_path');
    
    private function pjActionTurnI18n($data, $key, $id, $index=NULL, $new_key=NULL)
    {
        $arr = array();
        $arr_index = is_null($new_key) ? $key : $new_key;
        foreach ($data as $locale => $locale_arr)
        {
            $arr[$locale] = array(
                $arr_index => is_null($index) ?
                (isset($locale_arr[$key]) && isset($locale_arr[$key][$id]) ? $locale_arr[$key][$id] : NULL) :
                (isset($locale_arr[$key]) && isset($locale_arr[$key][$id]) && isset($locale_arr[$key][$id][$index]) ? $locale_arr[$key][$id][$index] : NULL)
            );
        }
        
        return $arr;
    }
    
    public function pjActionCheckRefId()
    {
        $this->setAjax(true);
        
        if ($this->isXHR() && $this->_get->check('listing_refid'))
        {
            $pjListingModel = pjListingModel::factory();
            if ($this->_get->toInt('id') > 0)
            {
                $pjListingModel->where('t1.id !=', $this->_get->toInt('id'));
            }
            echo $pjListingModel->where('t1.listing_refid', $this->_get->toString('listing_refid'))->findCount()->getData() == 0 ? 'true' : 'false';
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
        if ($this->_post->check('property_create'))
        {
            $data = array();
            
            $data['active_until'] = ':NULL';
            $data['featured_until'] = ':NULL';
            $data['expire'] = ':NULL';
            $data['featured_expire'] = ':NULL';
            $data['last_extend'] = 'free';
            
            if($this->_post->check('status'))
            {
                $data['status'] = 'T';
                if($this->_post->check('active_until'))
                {
                    $data['active_until'] = 'unlimited';
                    $data['expire'] = ':NULL';
                }else{
                    $data['active_until'] = 'set_date';
                    $data['expire'] = pjDateTime::formatDate($this->_post->toString('expire'), $this->option_arr['o_date_format']);
                }
            }else{
                $data['status'] = 'F';
                $data['active_until'] = 'unlimited';
                $data['expire'] = ':NULL';
            }
            if($this->_post->check('is_featured'))
            {
                $data['is_featured'] = 'T';
                if($this->_post->check('featured_until'))
                {
                    $data['featured_until'] = 'unlimited';
                    $data['featured_expire'] = ':NULL';
                }else{
                    $data['featured_until'] = 'set_date';
                    $data['featured_expire'] = pjDateTime::formatDate($this->_post->toString('featured_expire'), $this->option_arr['o_date_format']);
                }
            }else{
                $data['is_featured'] = 'F';
                $data['featured_until'] = 'unlimited';
                $data['featured_expire'] = ':NULL';
            }
            if ($this->isOwner())
            {
                $data['owner_id'] = $this->getUserId();
                $data['status'] = 'T';
                $data['is_featured'] = 'F';
                $data['active_until'] = 'set_date';
                $data['expire'] = date("Y-m-d", strtotime("-1 day"));
                $data['featured_expire'] = ':NULL';
            }
            $raw = pjAppController::cleanArray($this->_post->raw());
            $raw['listing_refid'] = pjAppController::cleanText(isset($raw['listing_refid']) ? $raw['listing_refid'] : '');
            if (pjAppController::isBlank($raw['listing_refid']) || mb_strlen($raw['listing_refid']) > 50)
            {
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionCreate&err=VAL01");
            }
            if (pjListingModel::factory()->where('t1.listing_refid', $raw['listing_refid'])->findCount()->getData() > 0)
            {
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionCreate&err=VAL03");
            }
            if (!$this->isOwner())
            {
                $own = pjAuthUserModel::factory()->find((int) (isset($raw['owner_id']) ? $raw['owner_id'] : 0))->getData();
                if (empty($own))
                {
                    pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionCreate&err=VAL01");
                }
            }
            $data = array_merge($raw, $data);
            
            $pjListingModel = pjListingModel::factory();
            $id = $pjListingModel->reset()->setAttributes($data)->insert()->getInsertId();
            if ($id !== false && (int) $id > 0)
            {
                $i18n_arr = $this->_post->toI18n('i18n');
                if (!empty($i18n_arr))
                {
                    pjMultiLangModel::factory()->saveMultiLang($i18n_arr, $id, 'pjListing');
                }
                
                $pjPaymentOptionModel = pjPaymentOptionModel::factory();
                $payment_arr = array('paypal', 'authorize', '2checkout', 'braintree', 'mollie', 'paypal_express', 'skrill', 'stripe');
                foreach($payment_arr as $pm)
                {
                    $payment_data = array();
                    $payment_data['foreign_id'] = $id;
                    $payment_data['payment_method'] = $pm;
                    $pjPaymentOptionModel->reset()->setAttributes($payment_data)->insert();
                }
                $pjPaymentOptionModel->reset()->setAttributes(array('foreign_id' => $id, 'payment_method' => 'bank', 'is_active' => 0, 'type' => 'offline'))->insert();
                $po_id = $pjPaymentOptionModel->reset()->setAttributes(array('foreign_id' => $id, 'payment_method' => 'cash', 'is_active' => 1, 'type' => 'offline'))->insert()->getInsertId();
                if ($po_id !== false && (int) $po_id > 0)
                {
                    $locale_arr = pjLocaleModel::factory()->findAll()->getData();
                    $i18n_arr = array();
                    foreach($locale_arr as $locale)
                    {
                        $i18n_arr[$locale['id']]['cash'] = 'Cash';
                    }
                    pjMultiLangModel::factory()->saveMultiLang($i18n_arr, $id, 'pjPayment');
                }
                
                $pjNotificationModel = pjNotificationModel::factory();
                $notify_arr = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 0)->findAll()->getData();
                foreach($notify_arr as $notify)
                {
                    unset($notify['id']);
                    $notify['foreign_id'] = $id;
                    $pjNotificationModel->reset()->setAttributes($notify)->insert();
                }
                $this->sendPropertyNotification($id, $this->option_arr, $this->getLocaleId());
            }
            if ($id !== false && (int) $id > 0)
            {
                if(pjAuth::factory('pjAdminListings', 'pjActionUpdate')->hasAccess())
                {
                    pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionUpdate&id=" . $id);
                }else{
                    pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex");
                }
            } else {
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionCreate&err=1");
            }
        }else{
            $type_arr = pjTypeModel::factory()
            ->select('t1.*, t2.content AS name')
            ->join('pjMultiLang', sprintf("t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
            ->where('status', 'T')
            ->orderBy('name ASC')
            ->findAll()->getData();
            $this->set('type_arr', $type_arr);
            
            $user_arr = pjAuthUserModel::factory()
            ->orderBy('t1.name ASC')
            ->findAll()->getData();
            $this->set('user_arr', $user_arr);
            
            $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
            $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
            $this->appendCss('datepicker3.css', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
            $this->appendJs('bootstrap-datepicker.js', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
            $this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
            $this->appendJs('pjAdminListings.js');
        }
    }
    
    public function pjActionIndex()
    {
        $this->checkLogin();
        if (!pjAuth::factory()->hasAccess())
        {
            $this->sendForbidden();
            return;
        }
        
        $type_arr = pjTypeModel::factory()
        ->select('t1.*, t2.content AS name')
        ->join('pjMultiLang', sprintf("t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
        ->where('status', 'T')
        ->orderBy('name ASC')
        ->findAll()->getData();
        $this->set('type_arr', $type_arr);
        
        $user_arr = pjAuthUserModel::factory()
        ->orderBy('t1.name ASC')
        ->findAll()->getData();
        $this->set('user_arr', $user_arr);
        
        $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
        $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
        $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
        $this->appendJs('pjAdminListings.js');
    }
    
    public function pjActionGetListing()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            $pjListingModel = pjListingModel::factory()
            ->join('pjAuthUser', 't2.id=t1.owner_id', 'left outer')
            ->join('pjMultiLang', sprintf("t3.model='pjListing' AND t3.foreign_id=t1.id AND t3.field='title' AND t3.locale='%s'", $this->getLocaleId()), 'left outer')
            ->join('pjMultiLang', sprintf("t4.model='pjListing' AND t4.foreign_id=t1.id AND t4.field='description' AND t4.locale='%s'", $this->getLocaleId()), 'left outer');
            
            if ($this->_get->check('status') && !$this->_get->isEmpty('status'))
            {
                if($this->_get->toString('status') == 'FE')
                {
                    $pjListingModel->where('t1.is_featured', "T");
                }else{
                    $pjListingModel->where('t1.status', $this->_get->toString('status'));
                }
                if($this->_get->toString('status') == 'E')
                {
                    $pjListingModel->where("t1.expire >= CURDATE()");
                }
            }
            if ($this->_get->check('is_featured') && !$this->_get->isEmpty('is_featured'))
            {
                $pjListingModel->where('t1.is_featured', $this->_get->toString('is_featured'));
            }
            
            if ($this->isOwner())
            {
                $pjListingModel->where('t1.owner_id', $this->getUserId());
            } else {
                if ($this->_get->check('owner_id') && $this->_get->toInt('owner_id') > 0)
                {
                    $pjListingModel->where('t1.owner_id', $this->_get->toInt('owner_id'));
                }
            }
            if ($this->_get->check('type_id') && $this->_get->toInt('type_id') > 0)
            {
                $pjListingModel->where('t1.type_id', $this->_get->toInt('type_id'));
            }
            if ($this->_get->check('listing_refid') && !$this->_get->isEmpty('listing_refid'))
            {
                $listing_refid = $this->_get->toString('listing_refid');
                $q = $pjListingModel->escapeStr($listing_refid);
                $q = str_replace(array('%', '_'), array('\%', '\_'), trim($q));
                $pjListingModel->where('t1.listing_refid LIKE', "%$q%");
            }
            if ($this->_get->check('bedrooms_from') && $this->_get->toInt('bedrooms_from') > 0)
            {
                $pjListingModel->where('t1.listing_bedrooms >=', $this->_get->toInt('bedrooms_from'));
            }
            if ($this->_get->check('bedrooms_to') && $this->_get->toInt('bedrooms_to') > 0)
            {
                $pjListingModel->where('t1.listing_bedrooms <=', $this->_get->toInt('bedrooms_to'));
            }
            if ($this->_get->check('bathrooms_from') && $this->_get->toInt('bathrooms_from') > 0)
            {
                $pjListingModel->where('t1.listing_bathrooms >=', $this->_get->toInt('bathrooms_from'));
            }
            if ($this->_get->check('bathrooms_to') && $this->_get->toInt('bathrooms_to') > 0)
            {
                $pjListingModel->where('t1.listing_bathrooms <=', $this->_get->toInt('bathrooms_to'));
            }
            if ($this->_get->check('guests_from') && $this->_get->toInt('guests_from') > 0)
            {
                $pjListingModel->where('t1.listing_adults + t1.listing_children >=', $this->_get->toInt('guests_from'));
            }
            if ($this->_get->check('guests_to') && $this->_get->toInt('guests_to') > 0)
            {
                $pjListingModel->where('t1.listing_adults + t1.listing_children <=', $this->_get->toInt('guests_to'));
            }
            if ($this->_get->check('floor_area_from') && $this->_get->toInt('floor_area_from') > 0)
            {
                $pjListingModel->where('t1.listing_floor_area >=', $this->_get->toInt('floor_area_from'));
            }
            if ($this->_get->check('floor_area_to') && $this->_get->toInt('floor_area_to') > 0)
            {
                $pjListingModel->where('t1.listing_floor_area <=', $this->_get->toInt('floor_area_to'));
            }
            if ($q = $this->_get->toString('q'))
            {
                $q = $pjListingModel->escapeStr($q);
                $q = str_replace(array('%', '_'), array('\%', '\_'), trim($q));
                $pjListingModel->where(sprintf("(t1.listing_refid LIKE '%1\$s' OR t3.content LIKE '%1\$s' OR t4.content LIKE '%1\$s' OR t2.name LIKE '%1\$s')", "%$q%"));
            }
            
            $column = 'id';
            $direction = 'DESC';
            if ($this->_get->check('status') && !$this->_get->isEmpty('status'))
            {
                if($this->_get->toString('status') == 'E')
                {
                    $column = 'expire';
                    $direction = 'ASC';
                }
                if($this->_get->toString('status') == 'ED')
                {
                    $column = 'expire';
                    $direction = 'DESC';
                }
            }
            $allowed_columns = array('image', 'title', 'listing_refid', 'latest', 'is_featured', 'status');
            if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
            {
                $column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
                $direction = strtoupper($this->_get->toString('direction'));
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
            
            $data = $pjListingModel
            ->select(sprintf('t1.*, t2.name AS owner_name, t3.content AS title,
				(SELECT CONCAT(TR.id, "~:~", CONCAT(TR.name, "~:~", TR.created)) FROM `%s` AS TR WHERE TR.listing_id=t1.id ORDER BY TR.created DESC LIMIT 1) as latest,
				(SELECT `small_path` FROM `%s` WHERE foreign_id = t1.id ORDER BY `sort` ASC LIMIT 1) AS `image`', pjReservationModel::factory()->getTable(), pjGalleryModel::factory()->getTable()))
			->orderBy("$column $direction")
            ->limit($rowCount, $offset)
            ->findAll()->getData();
			
			foreach($data as $k => $v)
			{
			    $v['is_expired'] = 0;
			    if($v['expire'] < date('Y-m-d'))
			    {
			        $v['is_expired'] = 1;
			    }
			    $v['expire'] = !empty($v['expire']) ? date($this->option_arr['o_date_format'], strtotime($v['expire'])) : '';
			    $v['is_featured_expired'] = 0;
			    if($v['featured_expire'] < date('Y-m-d'))
			    {
			        $v['is_featured_expired'] = 1;
			    }
			    $v['featured_expire'] = !empty($v['featured_expire']) ? date($this->option_arr['o_date_format'], strtotime($v['featured_expire'])) : '';
			    if(!empty($v['latest']))
			    {
			        list($id, $name, $created) = explode("~:~", $v['latest']);
			        if(pjAuth::factory('pjAdminListings', 'pjActionUpdate')->hasAccess())
			        {
			            $v['latest'] = '<a href="'.$_SERVER['PHP_SELF'].'?controller=pjAdminReservations&action=pjActionUpdate&id='.$id.'">' . pjSanitize::clean($name) . '</a>' . '<br/>' . __('lblOn', true) . ' ' . date($this->option_arr['o_date_format'], strtotime($created)) . ', ' . date($this->option_arr['o_time_format'], strtotime($created));
			        }else{
			            $v['latest'] = pjSanitize::clean($name) . '<br/>' . __('lblOn', true) . ' ' . date($this->option_arr['o_date_format'], strtotime($created)) . ', ' . date($this->option_arr['o_time_format'], strtotime($created));
			        }
			    }else{
			        $v['latest'] = '0 ' . __('lblReservations', true);
			    }
			    $data[$k] = $v;
			}
			
			self::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
        }
        exit;
    }
    
    public function pjActionExpireListing()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            if ($this->_post->has('record'))
            {
                $record = $this->_post->toArray('record');
                if(count($record) > 0)
                {
                    pjListingModel::factory()->whereIn('id', $record)->modifyAll(array('expire' => ':DATE_ADD(`expire`, INTERVAL 30 DAY)'));
                }
            }else if($this->_get->has('id')){
                if($this->_get->toInt('id') > 0)
                {
                    pjListingModel::factory()->where('id', $this->_get->toInt('id'))->limit(1)->modifyAll(array('expire' => ':DATE_ADD(`expire`, INTERVAL 30 DAY)'));
                }
            }
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
        }
    }
    
    public function pjActionStatusListing()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            if ($this->_post->check('record') && $this->_get->check('status'))
            {
                $record = $this->_post->toArray('record');
                $status = $this->_get->toString('status');
                if(count($record) > 0 && in_array($status, array('T', 'F', 'E')))
                {
                    pjListingModel::factory()->whereIn('id', $record)->modifyAll(array('status' => $status));
                }
            }
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
        }
        exit;
    }
    
    public function pjActionDeleteListing()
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
            
            if (pjListingModel::factory()->setAttributes(array('id' => $id))->erase()->getAffectedRows() == 1)
            {
                pjMultiLangModel::factory()->where('model', 'pjListing')->where('foreign_id', $id)->eraseAll();
                
                pjListingExtraModel::factory()->where('listing_id', $id)->eraseAll();
                pjReservationModel::factory()->where('listing_id', $id)->eraseAll();
                pjPriceModel::factory()->where('listing_id', $id)->eraseAll();
                pjPaymentOptionModel::factory()->where('foreign_id', $id)->eraseAll();
                pjNotificationModel::factory()->where('foreign_id', $id)->eraseAll();
                
                $pjGalleryModel = pjGalleryModel::factory();
                $arr = $pjGalleryModel->where('foreign_id', $id)->findAll()->getData();
                if (count($arr) > 0)
                {
                    foreach ($arr as $item)
                    {
                        foreach ($this->imageFiles as $file)
                        {
                            @clearstatcache();
                            if (!empty($item[$file]) && is_file($item[$file]))
                            {
                                @unlink($item[$file]);
                            }
                        }
                    }
                    $pjGalleryModel->eraseAll();
                }
                self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'The property has been deleted.'));
            } else {
                self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'The property has not been deleted.'));
            }
        }
        exit;
    }
    
    public function pjActionDeleteListingBulk()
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
        
        pjListingModel::factory()->whereIn('id', $record)->limit(count($record))->eraseAll();
        pjMultiLangModel::factory()->where('model', 'pjListing')->whereIn('foreign_id', $record)->eraseAll();
        pjReservationModel::factory()->whereIn('listing_id', $record)->eraseAll();
        pjPriceModel::factory()->whereIn('listing_id', $record)->eraseAll();
        pjListingExtraModel::factory()->whereIn('listing_id', $record)->eraseAll();
        pjPaymentOptionModel::factory()->whereIn('foreign_id', $record)->eraseAll();
        pjNotificationModel::factory()->whereIn('foreign_id', $record)->eraseAll();
        $arr = pjGalleryModel::factory()->whereIn('foreign_id', $record)->findAll()->getData();
        if (!empty($arr))
        {
            pjGalleryModel::factory()->whereIn('foreign_id', $record)->eraseAll();
            foreach ($arr as $item)
            {
                foreach ($this->imageFiles as $file)
                {
                    @clearstatcache();
                    if (!empty($item[$file]) && is_file($item[$file]))
                    {
                        @unlink($item[$file]);
                    }
                }
            }
        }
       
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Properties has been deleted.'));
        exit;
    }
    
    public function pjActionUpdate()
    {
        $this->checkLogin();
        if (!pjAuth::factory()->hasAccess())
        {
            $this->sendForbidden();
            return;
        }
        
        if ($this->_post->check('property_update'))
        {
            $data = array();
            
            if(!$this->isOwner())
            {
                if($this->_post->check('status'))
                {
                    $data['status'] = 'T';
                    if($this->_post->check('active_until'))
                    {
                        $data['active_until'] = 'unlimited';
                        $data['expire'] = ':NULL';
                    }else{
                        $data['active_until'] = 'set_date';
                        $data['expire'] = pjDateTime::formatDate($this->_post->toString('expire'), $this->option_arr['o_date_format']);
                    }
                }else{
                    $data['status'] = 'F';
                    $data['active_until'] = 'unlimited';
                    $data['expire'] = ':NULL';
                }
                if($this->_post->check('is_featured'))
                {
                    $data['is_featured'] = 'T';
                    if($this->_post->check('featured_until'))
                    {
                        $data['featured_until'] = 'unlimited';
                        $data['featured_expire'] = ':NULL';
                    }else{
                        $data['featured_until'] = 'set_date';
                        $data['featured_expire'] = pjDateTime::formatDate($this->_post->toString('featured_expire'), $this->option_arr['o_date_format']);
                    }
                }else{
                    $data['is_featured'] = 'F';
                    $data['featured_until'] = 'unlimited';
                    $data['featured_expire'] = ':NULL';
                }
            }
           
            $data['address_map'] = $this->_post->check('address_map') ? 1 : 0;
            $data['contact_show'] = $this->_post->check('contact_show') ? 1 : 0;
            
            $data['o_accept_bookings'] = $this->_post->check('o_accept_bookings') ? 1 : 0;
            $data['o_disable_payments'] = $this->_post->check('o_disable_payments') ? 1 : 0;
            $data['o_book_pending'] = $this->_post->check('o_book_pending') ? 1 : 0;
            
            $data['modified'] = date('Y-m-d H:i:s');
            
            $orig_raw = $this->_post->raw();
            $raw = pjAppController::cleanArray($orig_raw);
            if ($this->isOwner())
            {
                # owners can never change ownership, publication, featuring or expiry
                foreach (array('owner_id', 'status', 'is_featured', 'featured_until', 'featured_expire', 'active_until', 'expire', 'last_extend', 'created', 'id') as $k)
                {
                    unset($raw[$k]);
                }
            }
            $upd_id = $this->_post->toInt('id');
            $cur = pjListingModel::factory()->find($upd_id)->getData();
            if (empty($cur))
            {
                pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminListings&action=pjActionIndex&err=AL08");
            }
            $back = $_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionUpdate&id=" . $upd_id . "&tab=" . $this->_post->toString('tab') . "&err=";
            # required refid (unique), property name in the default language, spaces-only address parts
            $raw['listing_refid'] = pjAppController::cleanText(isset($raw['listing_refid']) ? $raw['listing_refid'] : $cur['listing_refid']);
            if (pjAppController::isBlank($raw['listing_refid']) || mb_strlen($raw['listing_refid']) > 50)
            {
                pjUtil::redirect($back . 'VAL01');
            }
            if (pjListingModel::factory()->where('t1.listing_refid', $raw['listing_refid'])->where('t1.id !=', $upd_id)->findCount()->getData() > 0)
            {
                pjUtil::redirect($back . 'VAL03');
            }
            foreach (array('address_content', 'address_state', 'address_city', 'address_postcode') as $k)
            {
                if (isset($raw[$k]))
                {
                    if (isset($orig_raw[$k]) && is_string($orig_raw[$k]) && $orig_raw[$k] !== '' && pjAppController::isBlank($orig_raw[$k]))
                    {
                        pjUtil::redirect($back . 'VAL01');
                    }
                    $raw[$k] = pjAppController::cleanText($raw[$k]);
                    if (mb_strlen($raw[$k]) > 255) { pjUtil::redirect($back . 'VAL05'); }
                }
            }
            if (isset($raw['i18n']) && is_array($raw['i18n']))
            {
                $def = pjLocaleModel::factory()->where('t1.is_default', 1)->limit(1)->findAll()->getData();
                foreach ($raw['i18n'] as $lid => $fields)
                {
                    if (!is_array($fields)) { continue; }
                    foreach (array('name', 'meta_title', 'meta_keywords', 'meta_description') as $k)
                    {
                        if (isset($fields[$k]))
                        {
                            $raw['i18n'][$lid][$k] = pjAppController::cleanText($fields[$k]);
                            if (mb_strlen($raw['i18n'][$lid][$k]) > 245) { pjUtil::redirect($back . 'VAL05'); }
                        }
                    }
                    if (!empty($def) && (int) $def[0]['id'] === (int) $lid && array_key_exists('name', $fields) && pjAppController::isBlank($raw['i18n'][$lid]['name']))
                    {
                        pjUtil::redirect($back . 'VAL01');
                    }
                }
                $_post_i18n = $raw['i18n'];
            }
            $data = array_merge($raw, $data);
            
            # map coordinates: only a real latitude (-90..90) and longitude (-180..180) pair is stored
            if (array_key_exists('lat', $data) || array_key_exists('lng', $data))
            {
                $lat = isset($data['lat']) ? trim(str_replace(',', '.', (string) $data['lat'])) : '';
                $lng = isset($data['lng']) ? trim(str_replace(',', '.', (string) $data['lng'])) : '';
                if (is_numeric($lat) && is_numeric($lng) && abs((float) $lat) <= 90 && abs((float) $lng) <= 180)
                {
                    $data['lat'] = (string) (float) $lat;
                    $data['lng'] = (string) (float) $lng;
                } else {
                    $data['lat'] = ':NULL';
                    $data['lng'] = ':NULL';
                }
            }
            
            $id = $this->_post->toInt('id');
            
            $pjListingModel = pjListingModel::factory();
            $pjMultiLangModel = pjMultiLangModel::factory();
            $pjPriceModel = pjPriceModel::factory();
            $pjListingModel->reset()->where('id', $id)->limit(1)->modifyAll($data);
            
            $i18n_arr = isset($_post_i18n) ? $_post_i18n : $this->_post->toI18n('i18n');
            
            $price_id_arr = $pjPriceModel->where('listing_id', $id)->findAll()->getDataPair(null, 'id');
            $pjPriceModel->reset()->where('listing_id', $id)->eraseAll();
            if(!empty($price_id_arr))
            {
                $pjMultiLangModel->reset()->where('model', 'pjPrice')->whereIn('foreign_id', $price_id_arr)->eraseAll();
            }
            if (isset($data['price']))
            {
                foreach ($data['price'] as $idx => $price)
                {
                    if (!empty($data['date_from'][$idx]) && !empty($data['date_to'][$idx]) && ( (float) $data['price'][$idx] > 0 || (float) $data['weekend_price'][$idx] > 0 || (float) $data['weekly_price'][$idx] > 0))
                    {
                        $p_data = array();
                        $p_data['listing_id'] = $id;
                        $p_data['date_from'] = pjDateTime::formatDate($data['date_from'][$idx], $this->option_arr['o_date_format']);
                        $p_data['date_to'] = pjDateTime::formatDate($data['date_to'][$idx], $this->option_arr['o_date_format']);
                        $p_data['price'] = $data['price'][$idx];
                        $p_data['weekend_price'] = $data['weekend_price'][$idx];
                        $p_data['weekly_price'] = $data['weekly_price'][$idx];
                        $price_id = $pjPriceModel->reset()->setAttributes($p_data)->insert()->getInsertId();
                        if ($price_id !== false && (int) $price_id > 0)
                        {
                            $tmp = $this->pjActionTurnI18n($i18n_arr, 'price_notes', $idx);
                            $pjMultiLangModel->reset()->saveMultiLang($tmp, $price_id, 'pjPrice');
                        }
                    }
                }
            }
            
            $ListingExtraModel = pjListingExtraModel::factory();
            $ListingExtraModel->where('listing_id', $id)->eraseAll();
            if ($this->_post->check('extra'))
            {
                $extras = $this->_post->toArray('extra');
                if(!empty($extras))
                {
                    $ListingExtraModel->reset()->begin();
                    foreach ($extras as $extra_id)
                    {
                        $ListingExtraModel->setAttributes(array(
                            'listing_id' => $id,
                            'extra_id' => $extra_id
                        ))->insert();
                    }
                    $ListingExtraModel->commit();
                }
            }
            if (!empty($i18n_arr))
            {
                foreach ($i18n_arr as $locale_id => $locale_arr)
                {
                    unset($i18n_arr[$locale_id]['price_notes']);
                }
                $pjMultiLangModel->reset()->updateMultiLang($i18n_arr, $id, 'pjListing', 'data');
            }
            
            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionUpdate&id=" . $id . "&err=AL01" . "&tab=" . $this->_post->toString('tab'));
        }else{
            $arr = pjListingModel::factory()
            ->select(sprintf("t1.*, (SELECT COUNT(*) FROM `%s` WHERE `listing_id` = t1.id LIMIT 1) AS `reservations`", pjReservationModel::factory()->getTable()))
            ->find($this->_get->toInt('id'))
            ->getData();
            if (count($arr) === 0)
            {
                pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminListings&action=pjActionIndex&err=AL08");
            }
            if($this->isOwner())
            {
                if($arr['owner_id'] != $this->getUserId())
                {
                    pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminListings&action=pjActionIndex&err=AL08");
                }
            }
            $arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($arr['id'], 'pjListing');
            
            $this->set('arr', $arr);
            
            $this->setLocalesData();
            
            $type_arr = pjTypeModel::factory()
            ->select('t1.*, t2.content AS name')
            ->join('pjMultiLang', sprintf("t2.model='pjType' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
            ->where('status', 'T')
            ->orderBy('name ASC')
            ->findAll()->getData();
            $this->set('type_arr', $type_arr);
            
            $user_arr = pjAuthUserModel::factory()
            ->orderBy('t1.name ASC')
            ->findAll()->getData();
            $this->set('user_arr', $user_arr);
                        
            $extra_arr = pjExtraModel::factory()
            ->select('t1.*, t2.content AS name')
            ->join('pjMultiLang', sprintf("t2.model='pjExtra' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
            ->where('status', 'T')
            ->orderBy('name ASC')
            ->findAll()->getData();
            $this->set('extra_arr', $extra_arr);
            $this->set('listing_extra_arr', pjListingExtraModel::factory()->where('t1.listing_id', $arr['id'])->findAll()->getDataPair(NULL, 'extra_id'));
            
            $country_arr = pjBaseCountryModel::factory()
            ->select('t1.*, t2.content AS name')
            ->join('pjMultiLang', sprintf("t2.model='pjBaseCountry' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
            ->where('status', 'T')
            ->orderBy('name ASC')
            ->findAll()->getData();
            $this->set('country_arr', $country_arr);
            
            $pjListingModel = pjListingModel::factory();
            if($this->isOwner())
            {
                $pjListingModel->where('t1.owner_id', $this->getUserId());
            }
            $listing_arr = $pjListingModel
            ->select('t1.*, t2.content AS title')
            ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale=%u", $this->getLocaleId()), 'left outer')
            ->where('t1.id <>', $arr['id'])
            ->orderBy('title ASC')
            ->findAll()->getData();
            $this->set('listing_arr', $listing_arr);
            
            $pjMultiLangModel = pjMultiLangModel::factory();
            $price_arr = pjPriceModel::factory()->where('listing_id', $arr['id'])->orderBy('t1.date_from ASC')->findAll()->getData();
            foreach ($price_arr as $k => $price)
            {
                $price_arr[$k]['i18n'] = $pjMultiLangModel->reset()->getMultiLang($price['id'], 'pjPrice');
            }
            $this->set('price_arr', $price_arr);
            
            $pjNotificationModel = pjNotificationModel::factory();
            $cnt = $pjNotificationModel->where('foreign_id', $arr['id'])->where('is_general', 0)->findCount()->getData();
            if($cnt == 0)
            {
                $notify_arr = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 0)->findAll()->getData();
                foreach($notify_arr as $notify)
                {
                    unset($notify['id']);
                    $notify['foreign_id'] = $arr['id'];             
                    $pjNotificationModel->reset()->setAttributes($notify)->insert();
                }
            }
            
            $this->set('reservation_arr', $this->pjActionGetReservations($arr['id'], 'backend'));
            $this->set('calendar', $this->pjActionGetCalendar($arr['o_price_based_on']));
            $this->set('price_raw_arr', $this->pjActionGetRawPrices($arr['id']));
            
            $user_type_arr = pjUserTypeModel::factory()
            ->select("t1.*, t2.content AS title")
            ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjUserType' AND t2.locale = %u AND t2.field = 'title'", $this->getLocaleId()), 'left')
            ->where('t1.listing_id',  $arr['id'])
            ->where('t1.status', 'T')
            ->orderBy("t2.content ASC")
            ->findAll()
            ->getData();
            $this->set('user_type_arr', $user_type_arr);
            
            # Gallery plugin
            $this->appendCss('pj-gallery.css', pjObject::getConstant('pjGallery', 'PLUGIN_CSS_PATH'));
            $this->appendJs('ajaxupload.js', PJ_THIRD_PARTY_PATH . 'ajaxupload/');
            $this->appendJs('jquery.gallery.js', pjObject::getConstant('pjGallery', 'PLUGIN_JS_PATH'));
            
            $this->appendCss('admin_calendar.css');
            $this->appendJs('jquery.multilang.js', $this->getConstant('pjBase', 'PLUGIN_JS_PATH'), false, false);
            $this->appendJs('tinymce.min.js', PJ_THIRD_PARTY_PATH . 'tinymce/');
            $api_key_str = isset($this->option_arr['o_google_maps_api_key']) && !empty($this->option_arr['o_google_maps_api_key']) ? 'key=' . $this->option_arr['o_google_maps_api_key'] . '&' : '';
            $this->appendJs('', 'https://maps.googleapis.com/maps/api/js?'.$api_key_str . 'libraries=places&region=uk&language=en', TRUE);
            $this->appendCss('awesome-bootstrap-checkbox.css', PJ_THIRD_PARTY_PATH . 'awesome_bootstrap_checkbox/');
            $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
            $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
            $this->appendCss('datepicker3.css', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
            $this->appendJs('bootstrap-datepicker.js', PJ_THIRD_PARTY_PATH . 'bootstrap_datepicker/');
            $this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
            $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
            $this->appendJs('pjAdminListings.js');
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
    public function pjActionPaymentOptions()
    {
        $this->checkLogin();
        
        $this->setAjax(true);
        
        $foreign_id = NULL;
        if($this->_get->check('listing_id') && $this->_get->toInt('listing_id') > 0)
        {
            $foreign_id = $this->_get->toInt('listing_id');
        }
        if($this->_post->check('options_update'))
        {
            if (pjObject::getPlugin('pjPayments') !== NULL && $this->_post->check('plugin_payment_options'))
            {
                $this->requestAction(array(
                    'controller' => 'pjPayments',
                    'action' => 'pjActionSaveOptions',
                    'params' => array(
                        'foreign_id' => $foreign_id,
                        'data' => $this->_post->toArray('plugin_payment_options'),
                    )
                ), array('return'));
            }
            if(in_array($this->_post->toString('payment_method'), array('cash', 'bank')))
            {
                $pjPaymentOptionModel = new pjPaymentOptionModel();
                
                if($pjPaymentOptionModel->reset()->where('foreign_id', $foreign_id)->where('`payment_method`', $this->_post->toString('payment_method'))->findCount()->getData() == 0)
                {
                    $pjPaymentOptionModel->reset()->setAttributes(array('foreign_id' => $foreign_id, 'payment_method' => $this->_post->toString('payment_method'), 'is_active' => $this->_post->toInt('is_active')))->insert();
                }else{
                    $pjPaymentOptionModel
                    ->reset()
                    ->where('foreign_id', $foreign_id)
                    ->where('`payment_method`', $this->_post->toString('payment_method'))
                    ->limit(1)
                    ->modifyAll(array('is_active' => $this->_post->toInt('is_active')));
                }
            }
            if ($this->_post->check('i18n'))
            {
                pjMultiLangModel::factory()->updateMultiLang($this->_post->toI18n('i18n'), $foreign_id, 'pjPayment', 'data');
            }
            if ($this->_post->check('i18n_options'))
            {
                pjMultiLangModel::factory()->updateMultiLang($this->_post->toI18n('i18n_options'), $foreign_id, 'pjOption', 'data');
            }
        }else{
            $this->set('i18n', pjMultiLangModel::factory()->getMultiLang($foreign_id, 'pjPayment'));
            $this->set('i18n_options', pjMultiLangModel::factory()->getMultiLang($foreign_id, 'pjOption'));
            
            $this->setLocalesData();
            
            $o_arr = pjOptionModel::factory()->getPairs($foreign_id);
            $this->set('o_arr', $o_arr);
        }
    }
    
    public function pjActionCopyTerms()
    {
        $this->checkLogin();
        
        $this->setAjax(true);
        if ( $this->_get->toInt('src_listing_id') > 0 && $this->_get->toInt('dst_listing_id') > 0)
        {
            $pjMultiLangModel = pjMultiLangModel::factory();
            $locale_id_arr = pjLocaleModel::factory()->findAll()->getDataPair(null, 'id');
            
            $i18n_arr = array();
            $tmp_i18n_arr = $pjMultiLangModel->getMultiLang($this->_get->toInt('src_listing_id'), 'pjListing');
            foreach($tmp_i18n_arr as $locale_id => $data)
            {
                if(in_array($locale_id, $locale_id_arr))
                {
                    $i18n_arr[$locale_id]['terms'] = $data['terms'];
                }
            }
            $pjMultiLangModel->reset()->updateMultiLang($i18n_arr, $this->_get->toInt('dst_listing_id'), 'pjListing');
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing, empty or invalid parameters.'));
        }
        exit;
    }
    
    public function pjActionCopyNotifications()
    {
        $this->checkLogin();
        
        $this->setAjax(true);
        if ( $this->_get->toInt('src_listing_id') > 0 && $this->_get->toInt('dst_listing_id') > 0)
        {
            $src_listing_id = $this->_get->toInt('src_listing_id');
            $dst_listing_id = $this->_get->toInt('dst_listing_id');
            
            $pjMultiLangModel = pjMultiLangModel::factory();
            $pjNotificationModel = pjNotificationModel::factory();
            
            $dst_id_arr = array();
            $dst_notification_arr = $pjNotificationModel->reset()->where('foreign_id', $dst_listing_id)->findAll()->getData();
            foreach($dst_notification_arr as $notify)
            {
                $slug = sprintf("%s_%s_%s", $notify['recipient'], $notify['transport'], $notify['variant']);
                $dst_id_arr[$slug] = $notify['id'];
            }
            
            $locale_id_arr = pjLocaleModel::factory()->findAll()->getDataPair(null, 'id');
            $src_notification_arr = $pjNotificationModel->reset()->where('foreign_id', $src_listing_id)->findAll()->getData();
            
            foreach($src_notification_arr as $notify)
            {
                $slug = sprintf("%s_%s_%s", $notify['recipient'], $notify['transport'], $notify['variant']);
                if(isset($dst_id_arr[$slug]))
                {
                    $dst_id = $dst_id_arr[$slug];
                    
                    $pjNotificationModel->reset()->set('id', $dst_id)->modify(array('is_active' => $notify['is_active']));
                    
                    $i18n_arr = array();
                    $tmp_i18n_arr = $pjMultiLangModel->reset()->getMultiLang($notify['id'], 'pjNotification');
                    
                    foreach($tmp_i18n_arr as $locale_id => $data)
                    {
                        if(in_array($locale_id, $locale_id_arr))
                        {
                            foreach($data as $field => $content)
                            {
                                $i18n_arr[$locale_id][$field] = $content;
                            }
                        }
                    }
                    $pjMultiLangModel->reset()->updateMultiLang($i18n_arr, $dst_id, 'pjNotification');
                }
            }
            
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing, empty or invalid parameters.'));
        }
        exit;
    }
    
    public function pjActionCopyPrices()
    {
        $this->checkLogin();
        
        $this->setAjax(true);
        if ( $this->_get->toInt('src_listing_id') > 0 && $this->_get->toInt('dst_listing_id') > 0)
        {
            $src_listing_id = $this->_get->toInt('src_listing_id');
            $dst_listing_id = $this->_get->toInt('dst_listing_id');
            
            $pjPriceModel = pjPriceModel::factory();
            $pjMultiLangModel = pjMultiLangModel::factory();
            
            $price_id_arr = $pjPriceModel->where('listing_id', $dst_listing_id)->findAll()->getDataPair(null, 'id');
            $pjPriceModel->reset()->where('listing_id', $dst_listing_id)->eraseAll();
            if(!empty($price_id_arr))
            {
                $pjMultiLangModel->reset()->where('model', 'pjPrice')->whereIn('foreign_id', $price_id_arr)->eraseAll();
            }
            
            $locale_id_arr = pjLocaleModel::factory()->findAll()->getDataPair(null, 'id');
            
            $src_price_arr = $pjPriceModel->reset()->where('listing_id', $src_listing_id)->findAll()->getDataPair('id');
            foreach ($src_price_arr as $idx => $price_data)
            {
                $price_data['listing_id'] = $dst_listing_id;
                $src_price_id = $price_data['id'];
                unset($price_data['id']);
                $price_id = $pjPriceModel->reset()->setAttributes($price_data)->insert()->getInsertId();
                if ($price_id !== false && (int) $price_id > 0)
                {
                    $i18n_arr = array();
                    $tmp_i18n_arr = $pjMultiLangModel->reset()->getMultiLang($src_price_id, 'pjPrice');
                    foreach($tmp_i18n_arr as $locale_id => $data)
                    {
                        if(in_array($locale_id, $locale_id_arr))
                        {
                            $i18n_arr[$locale_id]['price_notes'] = $data['price_notes'];
                        }
                    }
                    $pjMultiLangModel->reset()->updateMultiLang($i18n_arr, $price_id, 'pjPrice');
                }
            }
            
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing, empty or invalid parameters.'));
        }
        exit;
    }
    
    public function pjActionCopyBookingOptions()
    {
        $this->checkLogin();
        
        $this->setAjax(true);
        if ( $this->_get->toInt('src_listing_id') > 0 && $this->_get->toInt('dst_listing_id') > 0)
        {
            $src_listing_id = $this->_get->toInt('src_listing_id');
            $dst_listing_id = $this->_get->toInt('dst_listing_id');
            
            $pjListingModel = pjListingModel::factory();
            $src_data = $pjListingModel->select('o_accept_bookings, o_disable_payments, o_min_booking_lenght, o_max_booking_lenght, o_book_pending, o_default_status_if_paid, o_default_status_if_not_paid, o_price_based_on, o_deposit_payment, o_security_payment, o_tax_payment, o_tax_type, o_require_all_within_days, o_thankyou_page, o_cancel_page')->find($src_listing_id)->getData();
           
            $pjListingModel->reset()->where('id', $dst_listing_id)->limit(1)->modifyAll($src_data);
            
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing, empty or invalid parameters.'));
        }
        exit;
    }
    
    public function pjActionCopyContact()
    {
        $this->checkLogin();
        
        $this->setAjax(true);
        if ( $this->_get->toInt('src_listing_id') > 0 && $this->_get->toInt('dst_listing_id') > 0)
        {
            $src_listing_id = $this->_get->toInt('src_listing_id');
            $dst_listing_id = $this->_get->toInt('dst_listing_id');
            
            $pjListingModel = pjListingModel::factory();
            $src_data = $pjListingModel->select('contact_show, personal_title, personal_fname, personal_lname, contact_phone, contact_mobile, contact_email, contact_fax, contact_url')->find($src_listing_id)->getData();
            
            $pjListingModel->reset()->where('id', $dst_listing_id)->limit(1)->modifyAll($src_data);
            
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing, empty or invalid parameters.'));
        }
        exit;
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
        $arr = pjNotificationModel::factory()
        ->where('t1.recipient', $this->query['recipient'])
        ->where('t1.is_general', 0)
        ->where('t1.foreign_id', $this->_get->toInt('listing_id'))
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
        ->where('t1.foreign_id', $this->_get->toInt('listing_id'))
        ->where('t1.is_general', 0)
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
        
        if (!(isset($this->body['notify_id']) && pjValidation::pjActionNumeric($this->body['notify_id'])))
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
            ->set('id', $this->_post->toInt('notify_id'))
            ->modify(array('is_active' => $this->_post->toInt('is_active')));
        } elseif ($isFormSubmit) {
            pjBaseMultiLangModel::factory()->updateMultiLang($this->_post->toArray('i18n'), $this->_post->toInt('notify_id'), 'pjNotification');
        }
        
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Notification has been updated.'));
    }
    
    public function pjActionGetFeed()
    {
        $this->setAjax(true);
        
        if (!$this->isXHR())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
        }
        
        if (!self::isGet())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
        }
        
        $pjFeedModel = pjFeedModel::factory()
        ->join('pjListing', 't2.id=t1.listing_id', 'left outer')
        ->join('pjBaseMultiLang', sprintf("t3.foreign_id = t2.id AND t3.model = 'pjListing' AND t3.locale = '%u' AND t3.field = 'title'", $this->getLocaleId()), 'left outer');
        $pjFeedModel->where('listing_id', $this->_get->toInt('listing_id'));
        
        $column = 'property';
        $direction = 'ASC';
        $allowed_columns = array('property', 'provider_id', 'cnt');
        if (isset($this->query['direction']) && isset($this->query['column']) && in_array($this->query['column'], $allowed_columns) && in_array(strtoupper($this->query['direction']), array('ASC', 'DESC')))
        {
            $column = $this->query['column'];
            $direction = strtoupper($this->query['direction']);
        }
        
        $total = $pjFeedModel->findCount()->getData();
        $rowCount = $this->_get->toInt('rowCount') ?: 10;
        $pages = ceil($total / $rowCount);
        $page = $this->_get->toInt('page') ?: 1;
        $offset = ((int) $page - 1) * $rowCount;
        if ($page > $pages)
        {
            $page = $pages;
        }
        
        $data = array();
        if ($total)
        {
            $data = $pjFeedModel
            ->select(sprintf('t1.id, t1.provider_id, t1.listing_id, t3.content AS property,
    					(SELECT COUNT(*) FROM `%s` AS t3 WHERE t3.listing_id = t1.listing_id AND t3.provider_id = t1.provider_id AND t3.date_to >= "%s") AS `cnt`
    					', pjReservationModel::factory()->getTable(), date('Y-m-d')))
			->orderBy("$column $direction")
			->limit($rowCount, $offset)
			->findAll()
			->getData();
			
			$data = pjSanitize::clean($data);
			
			$providers = __('feed_providers', true);
			foreach($data as $k => $v)
			{
			    $data[$k]['provider'] = $providers[$v['provider_id']];
			}
        }
        self::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction', 'is_support', 'has_update', 'has_delete'));
    }
    
    public function pjActionSaveFeed()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            if($this->_post->isEmpty('url'))
            {
                self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('vr_feed_url_empty', true)));
            }
            include ( PJ_COMPONENTS_PATH . 'iCalEasyReader.php' );
            $valid = false;
            $feed_url = $this->_post->toString('url');
            $ical = new iCalEasyReader();
            $fead_contents = file_get_contents($feed_url);
            $lines = $ical->load( $fead_contents );
            
            if (!empty($lines)) {
                if(isset($lines['VEVENT']) && !empty($lines['VEVENT']))
                {
                    $valid = true;
                }
            }
            if (!$valid) {
                self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => __('pj_feed_error_msg', true)));
            }
            $provider_id = 1;
            if(strpos($feed_url, 'airbnb') !== false)
            {
                $provider_id = 2;
            }else if(strpos($feed_url, 'vrbo.com') !== false){
                $provider_id = 3;
            }else if(strpos($feed_url, 'homeaway') !== false){
                $provider_id = 4;
            }else if(strpos($feed_url, 'tripadvisor.com') !== false){
                $provider_id = 5;
            }else if(strpos($feed_url, 'booking.com') !== false){
                $provider_id = 6;
            }
            if($this->_post->toInt('feed_id') > 0)
            {
                $feed = pjFeedModel::factory()->find($this->_post->toInt('feed_id'))->getData();
                if (!$feed)
                {
                    self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Feed not found.'));
                }
                $data = array();
                $data['id'] = $this->_post->toInt('feed_id');
                $data['provider_id'] = $provider_id;
                $data['url'] = $feed_url;
                pjFeedModel::factory()->set('id', $this->_post->toInt('feed_id'))->modify($data);
                pjAppController::syncFeeds($this->_post->toInt('feed_id'));
            }else{
                $id = pjFeedModel::factory(array_merge($this->_post->raw(), array('provider_id' => $provider_id)))->insert()->getInsertId();
                if (!$id)
                {
                    self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Feed has not been added.'));
                }
                pjAppController::syncFeeds($id);
            }
            
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Feed has been added', 'provider_id' => $provider_id, 'listing_id' => $provider_id));
        }
        exit;
    }
    
    public function pjActionViewFeed()
    {
        if (!self::isGet())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
        }
        
        if (!(isset($this->query['id']) && pjValidation::pjActionNumeric($this->query['id'])))
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
        }
        
        $feed = pjFeedModel::factory()->find($this->query['id'])->getData();
        if (!$feed)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Feed not found.'));
        }
        
        pjUtil::redirect($feed['url']);
    }
    
    public function pjActionRefreshFeed()
    {
        $this->setAjax(true);
        
        if (!$this->isXHR())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
        }
        
        if (!self::isGet())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
        }
        
        if (!(isset($this->query['id']) && pjValidation::pjActionNumeric($this->query['id'])))
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
        }
        
        $response = pjAppController::syncFeeds($this->query['id']);
        self::jsonResponse($response);
    }
    
    public function pjActionDeleteFeed()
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
        if (!pjFeedModel::factory()->set('id', $this->_get->toInt('id'))->erase()->getAffectedRows())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => 'Feed has not been deleted.'));
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Feed has been deleted'));
        exit;
    }
    public function pjActionDeleteFeedBulk()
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
        pjFeedModel::factory()->whereIn('id', $record)->eraseAll();
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Feed(s) has been deleted.'));
        exit;
    }
    
    public function pjActionUpdateFeed()
    {
        $this->setAjax(true);
        
        if (!$this->isXHR())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
        }
        
        if (!self::isGet())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
        }
        if (!($this->_get->toInt('id')))
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
        }
        $feed = pjFeedModel::factory()->find($this->_get->toInt('id'))->getData();
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'feed' => $feed));
    }
    
    public function pjActionGetRating()
    {
        $this->setAjax(true);
        
        if (!$this->isXHR())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
        }
        
        if (!self::isGet())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
        }
        
        $pjRatingModel = pjRatingModel::factory()
        ->join('pjListing', 't2.id=t1.listing_id', 'left outer')
        ->join('pjBaseMultiLang', sprintf("t3.foreign_id = t2.id AND t3.model = 'pjListing' AND t3.locale = '%u' AND t3.field = 'title'", $this->getLocaleId()), 'left outer');
        $pjRatingModel->where('listing_id', $this->_get->toInt('listing_id'));
        if($this->_get->toInt('rating_type_id') > 0)
        {
            $pjRatingModel->where(sprintf("(t1.id IN(SELECT `TRUT`.rating_id FROM `%s` AS `TRUT` WHERE `TRUT`.user_type_id=%u))", pjRatingUserTypeModel::factory()->getTable(), $this->_get->toInt('rating_type_id')));
        }
        $column = 'created';
        $direction = 'DESC';
        $allowed_columns = array('name', 'email', 'created', 'user_types', 'rating', 'avg', 'status');
        if (isset($this->query['direction']) && isset($this->query['column']) && in_array($this->query['column'], $allowed_columns) && in_array(strtoupper($this->query['direction']), array('ASC', 'DESC')))
        {
            $column = $this->query['column'];
            $direction = strtoupper($this->query['direction']);
        }
        
        $total = $pjRatingModel->findCount()->getData();
        $rowCount = $this->_get->toInt('rowCount') ?: 10;
        $pages = ceil($total / $rowCount);
        $page = $this->_get->toInt('page') ?: 1;
        $offset = ((int) $page - 1) * $rowCount;
        if ($page > $pages)
        {
            $page = $pages;
        }
        
        $data = array();
        if ($total)
        {
            $data = $pjRatingModel
			->select("t1.*,
					  (SELECT (AVG(rate) * 10) / 5 FROM `".pjRatingRatingTypeModel::factory()->getTable()."` AS `TRRT` WHERE TRRT.rating_id=t1.id) AS avg,
                      (IF(CHAR_LENGTH(t1.overall) >= 80, CONCAT(SUBSTRING(t1.overall, 1, 80), ' ...'), t1.overall)) as rating,
					  (SELECT GROUP_CONCAT(TL.content SEPARATOR '~:~') FROM `".pjUserTypeModel::factory()->getTable()."` AS `TUT` LEFT JOIN `".pjMultiLangModel::factory()->getTable()."` AS `TL` ON `TL`.foreign_id=`TUT`.id AND `TL`.model='pjUserType' AND `TL`.locale=".$this->getLocaleId()." AND `TL`.field='title'  WHERE `TUT`.id IN(SELECT `TRUT`.user_type_id FROM `".pjRatingUserTypeModel::factory()->getTable()."` AS `TRUT` WHERE `TRUT`.rating_id=t1.id) ) AS user_types")
            ->orderBy("$column $direction")
            ->limit($rowCount, $offset)
            ->findAll()
            ->toArray("user_types", "~:~")
            ->getData();
            foreach($data as $k => $v)
            {
                $v['created'] = date($this->option_arr['o_date_format'] . ', ' . $this->option_arr['o_time_format'], strtotime($v['created']));
                $v['avg'] = number_format($v['avg'], 1);
                $v['user_types'] = join("<br/>", $v['user_types']);
                $v['rating'] = pjSanitize::html($v['rating']);
                $data[$k] = $v;
            }
        }
        self::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
    }
    
    public function pjActionDeleteRating()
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
        if (!pjRatingModel::factory()->set('id', $this->_get->toInt('id'))->erase()->getAffectedRows())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => 'Rating has not been deleted.'));
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Rating has been deleted'));
        exit;
    }
    
    public function pjActionDeleteRatingBulk()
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
        pjRatingModel::factory()->whereIn('id', $record)->eraseAll();
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Rating Type(s) has been deleted.'));
        exit;
    }
    
    public function pjActionSaveRating()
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
        
        if (!pjAuth::factory($this->_get->toString('controller'), 'pjActionUpdate')->hasAccess())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Access denied.'));
        }
        $pjRatingModel = pjRatingModel::factory();
        $arr = $pjRatingModel->find($this->_get->toInt('id'))->getData();
        if (!$arr)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Rating is not found.'));
        }
        $pjRatingModel->reset()->where('id', $this->_get->toInt('id'))->limit(1)->modifyAll(array($this->_post->toString('column') => $this->_post->toString('value')));
        self::jsonResponse(array('status' => 'OK', 'code' => 201, 'text' => 'Rating has been updated.'));
        
        exit;
    }
    
    public function pjActionUpdateRating()
    {
        $this->checkLogin();
        if (!pjAuth::factory()->hasAccess())
        {
            $this->sendForbidden();
            return;
        }
        
        if($this->_get->toInt('listing_id') > 0)
        {
            if(self::isPost() && $this->_post->check('rating_update'))
            {
                $post = $this->_post->raw();
                $rating_id = $this->_post->toInt('id');
                $data = array();
                $data['status'] = $this->_post->check('status') ? 'T' : 'F';
                $data['modified'] = date('Y-m-d H:i:s');
                pjRatingModel::factory()->where('id', $rating_id)->limit(1)->modifyAll(array_merge($this->_post->raw(), $data));
                
                $pjRatingRatingTypeModel = pjRatingRatingTypeModel::factory();
                $pjRatingRatingTypeModel->where('rating_id', $rating_id)->eraseAll();
                if (isset($post['rating']) && is_array($post['rating']) && count($post['rating']) > 0)
                {
                    $pjRatingRatingTypeModel->begin();
                    foreach ($post['rating'] as $rating_type_id => $rate)
                    {
                        $pjRatingRatingTypeModel
                        ->reset()
                        ->set('rating_id', $post['id'])
                        ->set('rating_type_id', $rating_type_id)
                        ->set('rate', $rate)
                        ->insert();
                    }
                    $pjRatingRatingTypeModel->commit();
                }
                $pjRatingUserTypeModel = pjRatingUserTypeModel::factory();
                $pjRatingUserTypeModel->where('rating_id', $post['id'])->eraseAll();
                if (isset($post['user_type']) && is_array($post['user_type']) && count($post['user_type']) > 0)
                {
                    $pjRatingUserTypeModel->begin();
                    foreach ($post['user_type'] as $user_type_id => $whatever)
                    {
                        $pjRatingUserTypeModel
                        ->reset()
                        ->set('rating_id', $post['id'])
                        ->set('user_type_id', $user_type_id)
                        ->insert();
                    }
                    $pjRatingUserTypeModel->commit();
                }
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionUpdate&id=" . $this->_get->toInt('listing_id') . '&tab=reviews');
            }
            $listing = pjListingModel::factory()
            ->select('t1.*, t2.content AS listing_title')
            ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='%u'", $this->getLocaleId()), 'left outer')
            ->find($this->_get->toInt('listing_id'))->getData();
            
            if (count($listing) === 0)
            {
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex&err=AL08");
            } elseif ($this->isOwner() && $listing['owner_id'] != $this->getUserId()) {
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex&err=AL09");
            }
            
            $this->set('listing', $listing);
            
            if($this->_get->toInt('id') > 0)
            {
                $arr = pjRatingModel::factory()->find($this->_get->toInt('id'))->getData();
                if(!empty($arr))
                {
                    $listing_id = $this->_get->toInt('listing_id');
                    $tb_rating = pjRatingModel::factory()->getTable();
                    $tb_rating_user_type = pjRatingUserTypeModel::factory()->getTable();
                    
                    $rating_type_arr = pjRatingTypeModel::factory()
                    ->select("t1.*, t2.content AS title, (SELECT AVG(TRRT.rate) FROM `".pjRatingRatingTypeModel::factory()->getTable()."` AS `TRRT` WHERE `TRRT`.rating_type_id=t1.id AND `TRRT`.rating_id IN (SELECT TR.id FROM `".$tb_rating."` AS `TR` WHERE TR.status='T' AND TR.listing_id = '$listing_id') ) AS avg_rate")
                    ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjRatingType' AND t2.locale = %u AND t2.field = 'title'", $this->getLocaleId()), 'left')
                    ->where('t1.listing_id', $listing_id)
                    ->where('t1.status', 'T')
                    ->orderBy("t2.content ASC")
                    ->findAll()
                    ->getData();
                    
                    $user_type_arr = pjUserTypeModel::factory()
                    ->select("t1.*, t2.content AS title")
                    ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjUserType' AND t2.locale = %u AND t2.field = 'title'", $this->getLocaleId()), 'left')
                    ->where('t1.listing_id', $listing_id)
                    ->where('t1.status', 'T')
                    ->orderBy("title ASC")
                    ->findAll()
                    ->getData();
                    
                    $arr['rating'] = pjRatingRatingTypeModel::factory()->where('t1.rating_id', $this->_get->toInt('id'))->findAll()->getDataPair('rating_type_id', 'rate');
                    $arr['user_type'] = pjRatingUserTypeModel::factory()->where('t1.rating_id', $this->_get->toInt('id'))->findAll()->getDataPair('user_type_id', 'user_type_id');
                    
                    $this->set('arr', $arr);
                    $this->set('user_type_arr', $user_type_arr);
                    $this->set('rating_type_arr', $rating_type_arr);
                    $this->set('status', 'OK');
                    
                    $this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
                    $this->appendJs('pjAdminListings.js');
                }else{
                    $this->set('status', 'ERR');
                }
            }else{
                $this->set('status', 'ERR');
            }
        }else{
            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex&err=AL08&");
        }
    }
    
    public function pjActionPayment()
    {
        $this->checkLogin();
        if (!pjAuth::factory()->hasAccess())
        {
            $this->sendForbidden();
            return;
        }
        if(self::isPost() && $this->_post->toInt('listing_id') > 0 && $this->_post->toInt('period_id') > 0 && $this->_post->toString('payment_method'))
        {
            $listing_id = $this->_post->toInt('listing_id');
            
            $listing = pjListingModel::factory()->find($listing_id)->getData();
            
            if ($listing['status'] == 'T' && empty($listing['expire']) && $package['type'] == 'publish') 
            {
                self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('listing_payment_arr_ARRAY_100')));
            }
            
            $pjPaymentModel = pjPaymentModel::factory();
            
            $period = pjPeriodModel::factory()->find($this->_post->toInt('period_id'))->getData();
            
            $date_from = date("Y-m-d");
            if (!empty($listing['expire']) && $listing['expire'] != '0000-00-00')
            {
                if(strtotime($listing['expire']) > time())
                {
                    $date_from = $listing['expire'];
                }
            }
            list($year, $month, $day) = explode("-", $date_from);
            $date_to = date("Y-m-d", mktime(0, 0, 0, $month, $day + $period['days'], $year));
            
            $data = array();
            $data['listing_id'] = $listing_id;
            $data['owner_id'] = $this->isOwner() ? $this->getUserId(): ':NULL';
            $data['date_from'] = $date_from;
            $data['date_to'] = $date_to;
            $data['price'] = $period['price'];
            $data['payment_method'] = $this->_post->toString('payment_method');
            $data['days'] = $period['days'];
            $data['created'] = date('Y-m-d H:i:s');
            
            $paymentId = $pjPaymentModel->reset()->setAttributes($data)->insert()->getInsertId();
            
            self::jsonResponse(array('status' => 'OK', 'payment_id' => $paymentId, 'text' => ''));
        }
        if($this->_get->toInt('id') > 0)
        {
            $arr = pjListingModel::factory()
            ->select('t1.*, t2.content AS listing_title')
            ->join('pjMultiLang', sprintf("t2.model='pjListing' AND t2.foreign_id=t1.id AND t2.field='title' AND t2.locale='%u'", $this->getLocaleId()), 'left outer')
            ->find($this->_get->toInt('id'))->getData();
            
            if (count($arr) === 0)
            {
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex&err=AL08");
            } elseif ($this->isOwner() && $arr['owner_id'] != $this->getUserId()) {
                pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex&err=AL09");
            }
            
            if(pjObject::getPlugin('pjPayments') !== NULL)
            {
                $this->set('payment_option_arr', pjPaymentOptionModel::factory()->getOptions($this->getForeignId()));
                $this->set('payment_titles', pjPayments::getPaymentTitles($this->getForeignId(), $this->getLocaleId()));
            }else{
                $this->set('payment_titles', __('payment_methods', true));
            }
            
            $this->set('arr', $arr);
            $this->set('period_arr', pjPeriodModel::factory()->orderBy('t1.days ASC')->findAll()->getData());
            $this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
            $this->appendJs('pjAdminListings.js');
        }else{
            pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex&err=AL08");
        }
    }
    
    public function pjActionGetPaymentForm()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            if($this->_get->toInt('payment_id') > 0)
            {
                $payment = pjPaymentModel::factory()->find($this->_get->toInt('payment_id'))->getData();
                $pjPlugin = pjPayments::getPluginName($payment['payment_method']);
                if (pjObject::getPlugin($pjPlugin) !== NULL && !empty($payment) && $payment['price'] > 0)
                {
                    $owner = pjOwnerModel::factory()->find($this->getUserId())->getData();
                    $this->set('params', $pjPlugin::getFormParams(array(
                        'payment_method' => $payment['payment_method']), array(
                        'locale_id'	 => $this->getLocaleId(),
                        'return_url'	=> PJ_INSTALL_URL . 'index.php?controller=pjAdminListings&action=pjActionIndex',
                        'id'			=> $payment['id'],
                        'foreign_id'	=> $this->getForeignId(),
                        'uuid'		  => $payment['id'],
                        'name'		  => $owner['name'],
                        'email'		 => $owner['email'],
                        'phone'		 => $owner['phone'],
                        'amount'		=> $payment['price'],
                        'cancel_hash'   => sha1($payment['id'].PJ_SALT),
                        'currency_code' => $this->option_arr['o_currency'],
                    )));
                    
                    $bank_account = pjMultiLangModel::factory()
                    ->select('t1.content')
                    ->where('t1.model','pjOption')
                    ->where('t1.locale', $this->getLocaleId())
                    ->where('t1.field', 'o_bank_account')
                    ->limit(1)
                    ->findAll()->getDataIndex(0);
                    $this->set('bank_account', $bank_account ? $bank_account['content'] : '');
                }
                $this->set('payment', $payment);
            }
        }
    }
    
    public function pjActionExtend()
    {
        $this->checkLogin();
        
        $this->checkLogin();
        if (!pjAuth::factory()->hasAccess())
        {
            $this->sendForbidden();
            return;
        }
        if(self::isPost() && $this->_post->toInt('id') > 0 && $this->_post->toInt('period_id') > 0)
        {
            $pjListingModel = pjListingModel::factory();
            $listing = $pjListingModel->find($this->_post->toInt('id'))->getData();
            $period = pjPeriodModel::factory()->find($this->_post->toInt('period_id'))->getData();
            
            if (!empty($period))
            {
                $current = time();
                if ($listing['last_extend'] == 'paid' && !empty($listing['expire']) && $listing['expire'] != '0000-00-00')
                {
                    $current = strtotime($listing['expire']);
                }
                $date_from = date("Y-m-d", $current);
                list($year, $month, $day) = explode("-", $date_from);
                $date_to = date("Y-m-d", mktime(0, 0, 0, $month, $day + $period['days'], $year));
                
                $pjListingModel->modify(array(
                    'last_extend' => 'free',
                    'expire' => $date_to
                ));
            }
        }
        pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminListings&action=pjActionIndex&err=AL10");
    }
}
?>