<?php
if (!defined("ROOT_PATH"))
{
    header("HTTP/1.1 403 Forbidden");
    exit;
}
class pjAdminTypes extends pjAdmin
{
    public function pjActionDeleteType()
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
        if (!pjTypeModel::factory()->set('id', $this->_get->toInt('id'))->erase()->getAffectedRows())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => 'Type has not been deleted.'));
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Type has been deleted'));
        exit;
    }
    
    public function pjActionDeleteTypeBulk()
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
        pjMultiLangModel::factory()->where('model', 'pjType')->whereIn('foreign_id', $record)->eraseAll();
        pjTypeModel::factory()->whereIn('id', $record)->eraseAll();
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Type(s) has been deleted.'));
        exit;
    }
    
    public function pjActionGetType()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            $pjTypeModel = pjTypeModel::factory()
            ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjType' AND t2.locale = %u AND t2.field = 'name'", $this->getLocaleId()), 'left');
            if ($q = $this->_get->toString('q'))
            {
                $pjTypeModel->where("(t2.content LIKE '%$q%')");
            }
            if ($this->_get->toString('status'))
            {
                $status = $this->_get->toString('status');
                if(in_array($status, array('T', 'F')))
                {
                    $pjTypeModel->where('t1.status', $status);
                }
            }
            $column = 'name';
            $direction = 'ASC';
            $allowed_columns = array('name', 'status');
            if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
            {
                $column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
                $direction = strtoupper($this->_get->toString('direction'));
            }
            
            $total = $pjTypeModel->findCount()->getData();
            $rowCount = $this->_get->toInt('rowCount') ?: 10;
            $pages = ceil($total / $rowCount);
            $page = $this->_get->toInt('page') ?: 1;
            $offset = ((int) $page - 1) * $rowCount;
            if ($page > $pages)
            {
                $page = $pages;
            }
            
            $data = $pjTypeModel
            ->select("t1.*, t2.content AS name")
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
        
        $this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
        $this->appendJs('jquery.multilang.js', $this->getConstant('pjBase', 'PLUGIN_JS_PATH'), false, false);
        $this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
        $this->appendJs('pjAdminTypes.js');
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
        if (!$this->_post->toInt('type_create'))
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
        $pjTypeModel = pjTypeModel::factory();
        $id = $pjTypeModel->setAttributes(array_merge($post, $data))->insert()->getInsertId();
        if ($id !== false && (int) $id > 0)
        {
            if (isset($post['i18n']))
            {
                pjMultiLangModel::factory()->saveMultiLang($post['i18n'], $id, 'pjType', 'data');
            }
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Type has been added!'));
        } else {
            self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Type could not be added!'));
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
        if (!$this->_post->toInt('type_update'))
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
        $pjTypeModel = pjTypeModel::factory();
        $pjTypeModel->reset()->where('id', $id)->limit(1)->modifyAll(array_merge($post, $data));
        if (isset($post['i18n']))
        {
            pjMultiLangModel::factory()->updateMultiLang($post['i18n'], $post['id'], 'pjType', 'data');
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Category has been updated!'));
        exit;
    }
    
    public function pjActionSaveType()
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
        $pjTypeModel = pjTypeModel::factory();
        $arr = $pjTypeModel->find($this->_get->toInt('id'))->getData();
        if (!$arr)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Type is not found.'));
        }
        list($inline_value, $inline_err) = $this->cleanInlineValue($this->_post->toString('column'), $this->_post->toString('value'), array('name','status'));
        if ($inline_err !== null)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => $this->validationText($inline_err)));
        }
        if (!in_array($this->_post->toString('column'), $pjTypeModel->getI18n()))
        {
            $pjTypeModel->reset()->where('id', $this->_get->toInt('id'))->limit(1)->modifyAll(array($this->_post->toString('column') => $inline_value));
        } else {
            pjMultiLangModel::factory()->updateMultiLang(array($this->getLocaleId() => array($this->_post->toString('column') => $inline_value)), $this->_get->toInt('id'), 'pjType', 'data');
        }
        
        self::jsonResponse(array('status' => 'OK', 'code' => 201, 'text' => 'Type has been updated.'));
        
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
            $arr = pjTypeModel::factory()->find($id)->getData();
            if (count($arr) === 0)
            {
                self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Type is not found.'));
            }
            $arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($arr['id'], 'pjType');
            $this->set('arr', $arr);
            
            $this->setLocalesData();
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing parameters.'));
        }
    }
}
?>