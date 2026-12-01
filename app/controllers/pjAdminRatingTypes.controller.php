<?php
if (!defined("ROOT_PATH"))
{
    header("HTTP/1.1 403 Forbidden");
    exit;
}
class pjAdminRatingTypes extends pjAdmin
{
    public function pjActionDeleteRatingType()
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
        if (!pjRatingTypeModel::factory()->set('id', $this->_get->toInt('id'))->erase()->getAffectedRows())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => 'Rating Type has not been deleted.'));
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Rating Type has been deleted'));
        exit;
    }
    
    public function pjActionDeleteRatingTypeBulk()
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
        pjMultiLangModel::factory()->where('model', 'pjRatingType')->whereIn('foreign_id', $record)->eraseAll();
        pjRatingTypeModel::factory()->whereIn('id', $record)->eraseAll();
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Rating Type(s) has been deleted.'));
        exit;
    }
    
    public function pjActionGetRatingType()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            $pjRatingTypeModel = pjRatingTypeModel::factory()
            ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjRatingType' AND t2.locale = %u AND t2.field = 'title'", $this->getLocaleId()), 'left')
            ->join('pjMultiLang', sprintf("t3.model='pjListing' AND t3.foreign_id=t1.listing_id AND t3.field='title' AND t3.locale=%u", $this->getLocaleId()), 'left outer');
            if ($this->isOwner())
            {
                $pjRatingTypeModel->where("(t1.listing_id IN(SELECT `id` FROM `%s` WHERE `owner_id` = %u))", pjListingModel::factory()->getTable(), $this->getUserId());
            }
            if ($q = $this->_get->toString('q'))
            {
                $pjRatingTypeModel->where("(t2.content LIKE '%$q%')");
            }
            if ($this->_get->toString('status'))
            {
                $status = $this->_get->toString('status');
                if(in_array($status, array('T', 'F')))
                {
                    $pjRatingTypeModel->where('t1.status', $status);
                }
            }
            $column = 'title';
            $direction = 'ASC';
            $allowed_columns = array('title', 'property_title', 'status');
            if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
            {
                $column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
                $direction = strtoupper($this->_get->toString('direction'));
            }
            
            $total = $pjRatingTypeModel->findCount()->getData();
            $rowCount = $this->_get->toInt('rowCount') ?: 10;
            $pages = ceil($total / $rowCount);
            $page = $this->_get->toInt('page') ?: 1;
            $offset = ((int) $page - 1) * $rowCount;
            if ($page > $pages)
            {
                $page = $pages;
            }
            
            $data = $pjRatingTypeModel
            ->select("t1.*, t2.content AS title, t3.content property_title")
            ->orderBy("$column $direction")
            ->limit($rowCount, $offset)
            ->findAll()
            ->getData();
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
        $this->setLocalesData();

        $this->appendCss('css/select2.min.css', PJ_THIRD_PARTY_PATH . 'select2/');
        $this->appendJs('js/select2.full.min.js', PJ_THIRD_PARTY_PATH . 'select2/');
        $this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
        $this->appendJs('jquery.multilang.js', $this->getConstant('pjBase', 'PLUGIN_JS_PATH'), false, false);
        $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
        $this->appendJs('pjAdminRatingTypes.js');
    }
    
    public function pjActionCreate()
    {
        $this->setAjax(true);
        if (!pjAuth::factory()->hasAccess())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Access denied.'));
        }
        if (!$this->isXHR())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
        }
        if (!self::isPost())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
        }
        if (!$this->_post->toInt('rating_type_create'))
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
        }
        $post = $this->_post->raw();
        $val_err = $this->validateNamedForm($post);
        if ($val_err !== null)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => $this->validationText($val_err)));
        }
        $data = array();
        $data['status'] = $this->_post->check('status') ? 'T' : 'F';
        $pjRatingTypeModel = pjRatingTypeModel::factory();
        $id = $pjRatingTypeModel->setAttributes(array_merge($post, $data))->insert()->getInsertId();
        if ($id !== false && (int) $id > 0)
        {
            if (isset($post['i18n']))
            {
                pjMultiLangModel::factory()->saveMultiLang($post['i18n'], $id, 'pjRatingType', 'data');
            }
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Rating Type has been added!'));
        } else {
            self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'RatingType could not be added!'));
        }
        exit;
    }
    
    public function pjActionUpdate()
    {
        $this->setAjax(true);
        if (!pjAuth::factory()->hasAccess())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Access denied.'));
        }
        if (!$this->isXHR())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Missing headers.'));
        }
        if (!self::isPost())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'HTTP method not allowed.'));
        }
        if (!$this->_post->toInt('rating_type_update'))
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Missing, empty or invalid parameters.'));
        }
        if (!$this->_post->toInt('id'))
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Missing, empty or invalid parameters.'));
        }
        $post = $this->_post->raw();
        $val_err = $this->validateNamedForm($post);
        if ($val_err !== null)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => $this->validationText($val_err)));
        }
        $id = $this->_post->toInt('id');
        $data = array();
        $data['status'] = $this->_post->check('status') ? 'T' : 'F';
        $pjRatingTypeModel = pjRatingTypeModel::factory();
        $pjRatingTypeModel->reset()->where('id', $id)->limit(1)->modifyAll(array_merge($post, $data));
        if (isset($post['i18n']))
        {
            pjMultiLangModel::factory()->updateMultiLang($post['i18n'], $post['id'], 'pjRatingType', 'data');
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Rating type has been updated!'));
        exit;
    }
    
    public function pjActionSaveRatingType()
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
        $pjRatingTypeModel = pjRatingTypeModel::factory();
        $arr = $pjRatingTypeModel->find($this->_get->toInt('id'))->getData();
        if (!$arr)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Rating Type is not found.'));
        }
        list($inline_value, $inline_err) = $this->cleanInlineValue($this->_post->toString('column'), $this->_post->toString('value'), array('name','status'));
        if ($inline_err !== null)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => $this->validationText($inline_err)));
        }
        if (!in_array($this->_post->toString('column'), $pjRatingTypeModel->getI18n()))
        {
            $pjRatingTypeModel->reset()->where('id', $this->_get->toInt('id'))->limit(1)->modifyAll(array($this->_post->toString('column') => $inline_value));
        } else {
            pjMultiLangModel::factory()->updateMultiLang(array($this->getLocaleId() => array($this->_post->toString('column') => $inline_value)), $this->_get->toInt('id'), 'pjRatingType', 'data');
        }
        
        self::jsonResponse(array('status' => 'OK', 'code' => 201, 'text' => 'Rating Type has been updated.'));
        
        exit;
    }
    
    public function pjActionCreateForm()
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
        
        $this->setLocalesData();
    }
    public function pjActionUpdateForm()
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
        if ($this->_get->toInt('id'))
        {
            $id = $this->_get->toInt('id');
            $arr = pjRatingTypeModel::factory()->find($id)->getData();
            if (count($arr) === 0)
            {
                self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Rating Type is not found.'));
            }
            $arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($arr['id'], 'pjRatingType');
            $this->set('arr', $arr);
            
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
            
            $this->setLocalesData();
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing parameters.'));
        }
    }
}
?>