<?php
if (!defined("ROOT_PATH"))
{
    header("HTTP/1.1 403 Forbidden");
    exit;
}
class pjAdminExtras extends pjAdmin
{
    public function pjActionDeleteExtra()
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
        if (!pjExtraModel::factory()->set('id', $this->_get->toInt('id'))->erase()->getAffectedRows())
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => 'Extra has not been deleted.'));
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Extra has been deleted'));
        exit;
    }
    
    public function pjActionDeleteExtraBulk()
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
        pjMultiLangModel::factory()->where('model', 'pjExtra')->whereIn('foreign_id', $record)->eraseAll();
        pjExtraModel::factory()->whereIn('id', $record)->eraseAll();
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Extra(s) has been deleted.'));
        exit;
    }
    
    public function pjActionGetExtra()
    {
        $this->setAjax(true);
        
        if ($this->isXHR())
        {
            $pjExtraModel = pjExtraModel::factory()
            ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjExtra' AND t2.locale = %u AND t2.field = 'name'", $this->getLocaleId()), 'left');
            if ($q = $this->_get->toString('q'))
            {
                $pjExtraModel->where("(t2.content LIKE '%$q%')");
            }
            if ($this->_get->toString('status'))
            {
                $status = $this->_get->toString('status');
                if(in_array($status, array('T', 'F')))
                {
                    $pjExtraModel->where('t1.status', $status);
                }
            }
            $column = 'name';
            $direction = 'ASC';
            $allowed_columns = array('name', 'type', 'status');
            if ($this->_get->toString('column') && in_array($this->_get->toString('column'), $allowed_columns) && in_array(strtoupper($this->_get->toString('direction')), array('ASC', 'DESC')))
            {
                $column = preg_replace('/[^A-Za-z0-9_.]/', '', $this->_get->toString('column'));
                $direction = strtoupper($this->_get->toString('direction'));
            }
            
            $total = $pjExtraModel->findCount()->getData();
            $rowCount = $this->_get->toInt('rowCount') ?: 10;
            $pages = ceil($total / $rowCount);
            $page = $this->_get->toInt('page') ?: 1;
            $offset = ((int) $page - 1) * $rowCount;
            if ($page > $pages)
            {
                $page = $pages;
            }
            
            $data = $pjExtraModel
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
        $this->appendJs('pjAdminExtras.js');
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
        if (!$this->_post->toInt('extra_create'))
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
        $pjExtraModel = pjExtraModel::factory();
        $id = $pjExtraModel->setAttributes(array_merge($post, $data))->insert()->getInsertId();
        if ($id !== false && (int) $id > 0)
        {
            if (isset($post['i18n']))
            {
                pjMultiLangModel::factory()->saveMultiLang($post['i18n'], $id, 'pjExtra', 'data');
            }
            self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Extra has been added!'));
        } else {
            self::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => 'Extra could not be added!'));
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
        if (!$this->_post->toInt('extra_update'))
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
        $pjExtraModel = pjExtraModel::factory();
        $pjExtraModel->reset()->where('id', $id)->limit(1)->modifyAll(array_merge($post, $data));
        if (isset($post['i18n']))
        {
            pjMultiLangModel::factory()->updateMultiLang($post['i18n'], $post['id'], 'pjExtra', 'data');
        }
        self::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => 'Category has been updated!'));
        exit;
    }
    
    public function pjActionSaveExtra()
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
        $pjExtraModel = pjExtraModel::factory();
        $arr = $pjExtraModel->find($this->_get->toInt('id'))->getData();
        if (!$arr)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Extra is not found.'));
        }
        list($inline_value, $inline_err) = $this->cleanInlineValue($this->_post->toString('column'), $this->_post->toString('value'), array('name','status','type'));
        if ($inline_err !== null)
        {
            self::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => $this->validationText($inline_err)));
        }
        if (!in_array($this->_post->toString('column'), $pjExtraModel->getI18n()))
        {
            $pjExtraModel->reset()->where('id', $this->_get->toInt('id'))->limit(1)->modifyAll(array($this->_post->toString('column') => $inline_value));
        } else {
            pjMultiLangModel::factory()->updateMultiLang(array($this->getLocaleId() => array($this->_post->toString('column') => $inline_value)), $this->_get->toInt('id'), 'pjExtra', 'data');
        }
        
        self::jsonResponse(array('status' => 'OK', 'code' => 201, 'text' => 'Extra has been updated.'));
        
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
            $arr = pjExtraModel::factory()->find($id)->getData();
            if (count($arr) === 0)
            {
                self::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Extra is not found.'));
            }
            $arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($arr['id'], 'pjExtra');
            $this->set('arr', $arr);
            
            $this->setLocalesData();
        }else{
            self::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => 'Missing parameters.'));
        }
    }
}
?>