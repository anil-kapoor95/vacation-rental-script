<?php
if (!defined("ROOT_PATH"))
{
    header("HTTP/1.1 403 Forbidden");
    exit;
}
class pjAppController extends pjBaseAppController
{
    public $models = array();

    /**
     * Generate (or return existing) CSRF token for the current session.
     */
    public static function getCsrfToken()
    {
    	if (empty($_SESSION['csrf_token']))
    	{
    		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    	}
    	return $_SESSION['csrf_token'];
    }

    /**
     * Validate CSRF token. pjInput nulls raw $_POST/$_GET, so read request objects first.
     */
    public static function validateCsrfToken()
    {
    	$token = '';
    	$reg = pjRegistry::getInstance();
    	$post = $reg->get('_post');
    	$get = $reg->get('_get');
    	if (is_object($post) && $post->check('csrf_token')) {
    		$token = (string) $post->toString('csrf_token');
    	} elseif (is_object($get) && $get->check('csrf_token')) {
    		$token = (string) $get->toString('csrf_token');
    	} elseif (!empty($_POST['csrf_token'])) {
    		$token = $_POST['csrf_token'];
    	} elseif (!empty($_GET['csrf_token'])) {
    		$token = $_GET['csrf_token'];
    	} elseif (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
    		$token = $_SERVER['HTTP_X_CSRF_TOKEN'];
    	}
    	if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $token))
    	{
    		header('HTTP/1.1 403 Forbidden');
    		exit('Invalid CSRF token.');
    	}
    }
    
    /**
     * Unicode-aware trim: also strips non-breaking / zero-width / BOM characters that PHP trim() keeps.
     */
    public static function trimValue($v)
    {
    	if (!is_string($v))
    	{
    		return $v;
    	}
    	$r = preg_replace('/^[\s\x{00A0}\x{1680}\x{180E}\x{2000}-\x{200F}\x{2028}-\x{202F}\x{205F}-\x{2064}\x{3000}\x{FEFF}]+|[\s\x{00A0}\x{1680}\x{180E}\x{2000}-\x{200F}\x{2028}-\x{202F}\x{205F}-\x{2064}\x{3000}\x{FEFF}]+$/u', '', $v);
    	return $r === null ? trim($v) : $r;
    }

    /**
     * Single-line text: trim ends, turn tabs/new lines into one space. Inner spaces are kept as typed.
     */
    public static function cleanText($v)
    {
    	if (!is_string($v))
    	{
    		return $v;
    	}
    	return self::trimValue(preg_replace('/[\t\r\n\x{0B}\x{0C}]+/u', ' ', $v));
    }

    /**
     * Front-end booking post: trims and normalises customer text, drops columns a visitor must never set.
     * Returns array(cleanPost, isValid).
     */
    public static function cleanBookingPost($post)
    {
        foreach (array('id', 'uuid', 'created', 'modified', 'ip', 'status', 'txn_id', 'processed_on', 'amount', 'deposit', 'tax', 'security', 'discount', 'voucher_id') as $protected)
        {
            unset($post[$protected]);
        }
        foreach (array('name', 'email', 'phone') as $k)
        {
            $post[$k] = isset($post[$k]) && !is_array($post[$k]) ? self::cleanText($post[$k]) : '';
        }
        if (isset($post['notes']))
        {
            $post['notes'] = is_array($post['notes']) ? '' : self::trimValue($post['notes']);
        }
        $ok = !self::isBlank($post['name']) && !self::isBlank($post['email'])
            && filter_var($post['email'], FILTER_VALIDATE_EMAIL) !== false
            && mb_strlen($post['name']) <= 255 && mb_strlen($post['email']) <= 255 && mb_strlen($post['phone']) <= 255;
        return array($post, $ok);
    }
    
    public static function isBlank($v)
    {
    	return !is_scalar($v) || self::trimValue((string) $v) === '';
    }

    /**
     * Trim every string in a (nested) POST array. Passwords and rich-text areas are only end-trimmed, never altered inside.
     */
    public static function cleanArray($arr)
    {
    	if (!is_array($arr))
    	{
    		return is_string($arr) ? self::trimValue($arr) : $arr;
    	}
    	foreach ($arr as $k => $v)
    	{
    		if (is_array($v))
    		{
    			$arr[$k] = self::cleanArray($v);
    		} elseif (is_string($v) && !preg_match('/pass|pswd|csrf/i', (string) $k)) {
    			$arr[$k] = self::trimValue($v);
    		}
    	}
    	return $arr;
    }

    /**
     * Shared validation for the small "named record" admin forms (extras, types, ...):
     * cleans every i18n text, the default-language name is required and not spaces-only. Returns a VAL code or NULL.
     */
    public function validateNamedForm(&$post, $field = 'name')
    {
    	$post = self::cleanArray($post);
    	if (!isset($post['i18n']) || !is_array($post['i18n']))
    	{
    		return 'VAL01';
    	}
    	$def = pjLocaleModel::factory()->where('t1.is_default', 1)->limit(1)->findAll()->getData();
    	$def_id = !empty($def) ? (int) $def[0]['id'] : 0;
    	foreach ($post['i18n'] as $lid => $fields)
    	{
    		if (!is_array($fields)) { continue; }
    		foreach ($fields as $k => $v)
    		{
    			if (!is_string($v)) { continue; }
    			$post['i18n'][$lid][$k] = self::cleanText($v);
    			if (mb_strlen($post['i18n'][$lid][$k]) > 255) { return 'VAL05'; }
    		}
    		if ((int) $lid === $def_id && self::isBlank(isset($fields[$field]) ? $fields[$field] : ''))
    		{
    			return 'VAL01';
    		}
    	}
    	return null;
    }
    
    public function validationText($code)
    {
    	$b = __('error_bodies', true);
    	return isset($b[$code]) ? $b[$code] : 'Invalid data.';
    }

    /**
     * Single value from an inline grid edit: only whitelisted columns; a name can never be blank.
     */
    public function cleanInlineValue($column, $value, $allowed, $name_columns = array('name'))
    {
    	if (!in_array($column, $allowed, true))
    	{
    		return array(false, 'VAL01');
    	}
    	$value = self::cleanText($value);
    	if (in_array($column, $name_columns, true))
    	{
    		if (self::isBlank($value)) { return array(false, 'VAL01'); }
    		if (mb_strlen($value) > 255) { return array(false, 'VAL05'); }
    	}
    	return array($value, null);
    }

    /**
     * True when the logged-in owner owns the listing (always true for admin/editor).
     */
    public function canAccessListing($listing_id)
    {
    	$listing_id = (int) $listing_id;
    	if ($listing_id <= 0)
    	{
    		return false;
    	}
    	$row = pjListingModel::factory()->find($listing_id)->getData();
    	if (empty($row))
    	{
    		return false;
    	}
    	return !$this->isOwner() || (int) $row['owner_id'] === (int) $this->getUserId();
    }

    public $defaultTheme = 'front_theme_id';
    
    public $defaultRandomSeed = 'front_random_seed';
        
    private $layoutRange = array(1, 2);
    
    public function pjActionCheckInstall()
    {
        $this->setLayout('pjActionEmpty');
        
        $result = array('status' => 'OK', 'code' => 200, 'text' => 'Operation succeeded', 'info' => array());
        $folders = array('app/web/upload');
        foreach ($folders as $dir)
        {
            if (!is_writable($dir))
            {
                $result['status'] = 'ERR';
                $result['code'] = 101;
                $result['text'] = 'Permission requirement';
                $result['info'][] = sprintf('Folder \'<span class="bold">%1$s</span>\' is not writable. You need to set write permissions (chmod 777) to directory located at \'<span class="bold">%1$s</span>\'', $dir);
            }
        }
        
        return $result;
    }
    
    public function getLayoutRange()
    {
        return $this->layoutRange;
    }
    
    public function beforeFilter()
    {
        parent::beforeFilter();
        
        if(!in_array($this->_get->toString('controller'), array('pjFront', 'pjFrontJs', 'pjInstaller')))
        {
            $base_option_arr = pjBaseOptionModel::factory()->getPairs($this->getForeignId());
            $script_option_arr = pjOptionModel::factory()->getPairs($this->getForeignId());
            $this->option_arr = array_merge($base_option_arr, $script_option_arr);
            $this->set('option_arr', $this->option_arr);
            
            $this->appendJs('pjAdminCore.js');
            
            if(in_array($this->_get->toString('controller'), array('pjAdminListings')) && in_array($this->_get->toString('action'), array('pjActionUpdate')))
            {
                $this->appendCss('pj-all.css', PJ_FRAMEWORK_LIBS_PATH . 'pj/css/');
                $this->appendJs('jquery-ui.min.js', PJ_THIRD_PARTY_PATH . 'jquery_ui/');
                $this->appendCss('jquery-ui.min.css', PJ_THIRD_PARTY_PATH . 'jquery_ui/');
            }
        }
        
        return true;
    }
    
    public function afterFilter()
    {
        parent::afterFilter();
        if(!in_array($this->_get->toString('controller'), array('pjFront', 'pjFrontJs', 'pjInstaller')))
        {
            $this->appendCss('admin.css');
        }
    }
    
    public function getForeignId()
    {
        return 1;
    }
    
    /**
     * Sets some predefined role permissions and grants full permissions to Admin.
     */
    public function pjActionAfterInstall()
    {
        $this->setLayout('pjActionEmpty');
        
        $result = array('status' => 'OK', 'code' => 200, 'text' => 'Operation succeeded', 'info' => array());
        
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
        
        pjAuthRoleModel::factory()->setAttributes(array('id' => 3, 'role' => 'Owner', 'is_backend' => 'T', 'is_admin' => 'F', 'status' => 'T', ))->insert();
        
        // Grant full permissions to Admin
        $user_id = 1; // Admin ID
        $pjAuthUserPermissionModel->reset()->where('user_id', $user_id)->eraseAll();
        foreach($permissions as $key => $permission_id)
        {
            $pjAuthUserPermissionModel->setAttributes(compact('user_id', 'permission_id'))->insert();
        }
        
        return $result;
    }
    
    public function isEditor()
    {
        return (int) $this->getRoleId() === 2;
    }
    
    public function isOwner()
    {
        return (int) $this->getRoleId() === 3;
    }
    public function getLocaleId()
    {
        return isset($_SESSION[$this->defaultLocale]) && (int) $_SESSION[$this->defaultLocale] > 0 ? (int) $_SESSION[$this->defaultLocale] : false;
    }
    
    public function setLocaleId($locale_id)
    {
        $_SESSION[$this->defaultLocale] = (int) $locale_id;
    }
    public function setTheme($theme)
    {
        $_SESSION[$this->defaultTheme] = $theme;
    }
    
    public function getTheme()
    {
        return isset($_SESSION[$this->defaultTheme]) && !empty($_SESSION[$this->defaultTheme]) ? $_SESSION[$this->defaultTheme] : false;
    }
    public function getDirection()
    {
        $dir = 'ltr';
        if($this->getLocaleId() != false)
        {
            $locale_arr = pjLocaleModel::factory()->find($this->getLocaleId())->getData();
            $dir = $locale_arr['dir'];
        }
        return $dir;
    }
    public static function jsonDecode($str)
    {
        $Services_JSON = new pjServices_JSON();
        return $Services_JSON->decode($str);
    }
    
    public static function jsonEncode($arr)
    {
        $Services_JSON = new pjServices_JSON();
        return $Services_JSON->encode($arr);
    }
    
    public static function jsonResponse($arr)
    {
        header("Content-Type: application/json; charset=utf-8");
        echo pjAppController::jsonEncode($arr);
        exit;
    }
    
    public function pjActionGetPrices($data)
    {
        $listing_arr = pjListingModel::factory()->find($data['listing_id'])->getData();
        $p_from = strtotime($data['date_from']);
        $p_to = strtotime($data['date_to']);
        
        $quote = pjPriceModel::factory()->getQuote($p_from, $p_to, $listing_arr['id'], $listing_arr['o_price_based_on']);
        $amount = $quote['amount'];
        $missing_dates = $quote['missing'];
        $rates_ok = empty($missing_dates) && $amount > 0;
        if (!$rates_ok)
        {
            # no (or only partial) pricing for the stay: never return a partial amount as if it were the price
            $amount = 0;
        }
        $total = $deposit = $security = $tax = 0;
        $amount_orig = $amount;
        $discount = 0;
        $voucher_id = NULL;
        $voucher_code = NULL;
        $voucher_status = NULL;
        if ($amount > 0 && isset($data['voucher_code']) && pjVoucherModel::normalize($data['voucher_code']) !== '')
        {
            # the discount is taken off the price of the stay; tax, total and deposit are then calculated from the discounted price
            $v = pjVoucherModel::check($listing_arr['id'], $data['voucher_code'], $amount, date('Y-m-d', $p_from));
            $voucher_status = $v['status'];
            if ($v['status'] == 'OK')
            {
                $discount = $v['discount'];
                $voucher_id = (int) $v['voucher']['id'];
                $voucher_code = $v['voucher']['code'];
                $amount = round($amount - $discount, 2);
            }
        }
        if ($amount_orig > 0)
        {
            $security = (float) $listing_arr['o_security_payment'];
            $tax = 0;
            switch ($listing_arr['o_tax_type'])
            {
                case 1:
                    $tax = $listing_arr['o_tax_payment'];
                    break;
                case 2:
                    $tax = ($amount * $listing_arr['o_tax_payment']) / 100;
                    break;
            }
            if (isset($listing_arr['o_require_all_within_days'])
                && (int) $listing_arr['o_require_all_within_days'] > 0
                && strtotime(date("Y-m-d")) + (int) $listing_arr['o_require_all_within_days'] * 86400 >= $p_from)
            {
                $deposit = $amount + $tax;
                $deposit_p = 100;
            } else {
                $deposit = (($amount + $tax) * $listing_arr['o_deposit_payment']) / 100;
                $deposit_p = $listing_arr['o_deposit_payment'];
            }
            $deposit += $security;
            $total = $amount + $tax;
        }
        if ((float) $amount_orig > 0)
        {
            $amount_f = pjCurrency::formatPrice($amount);
            $discount_f = pjCurrency::formatPrice($discount);
            $security_f = pjCurrency::formatPrice($security);
            $deposit_f = pjCurrency::formatPrice($deposit);
            $tax_f = pjCurrency::formatPrice($tax);
            $total_f = pjCurrency::formatPrice($total);
            
        } else {
            $amount_f = __('front_index_na', true);
            $security_f = $deposit_f = $tax_f = $deposit_p = $total_f = $discount_f = pjCurrency::formatPrice(0);
        }
        return compact('rates_ok', 'missing_dates', 'amount', 'amount_orig', 'discount', 'discount_f', 'voucher_id', 'voucher_code', 'voucher_status', 'deposit', 'security', 'tax', 'total', 'amount_f', 'deposit_f', 'security_f', 'tax_f', 'deposit_p', 'total_f');
    }
    
    public static function getReviews($listing_id, $user_type_id, $pjPage, $locale_id)
    {
        $tb_rating = pjRatingModel::factory()->getTable();
        $tb_rating_user_type = pjRatingUserTypeModel::factory()->getTable();
        
        $fitler_str = '';
        $where_str = '';
        if($user_type_id > 0)
        {
            $fitler_str = "AND TR.id IN(SELECT TRUT.rating_id FROM `".$tb_rating_user_type."` AS TRUT WHERE TRUT.user_type_id='".$user_type_id."')";
            $where_str = "t1.id IN(SELECT TRUT.rating_id FROM `".$tb_rating_user_type."` AS TRUT WHERE TRUT.user_type_id='".$user_type_id."')";
        }
        $thread_arr = pjListingModel::factory()
        ->select("t1.*, (SELECT COUNT(*) FROM `".$tb_rating."` AS TR WHERE TR.status='T' AND TR.listing_id=t1.id $fitler_str) AS cnt_ratings")
        ->find($listing_id)
        ->getData();
        
        if(empty($thread_arr))
        {
            return array('status' => 'ERR', 'code' => 'FR01');
        }else{
            if($thread_arr['status'] == 'F')
            {
                return array('status' => 'ERR', 'code' => 'FR02');
            }
        }
        $total_ratings = pjRatingModel::factory()
        ->where('t1.status', 'T')
        ->where('t1.listing_id', $listing_id)
        ->findCount()
        ->getData();
        $rating_type_arr = pjRatingTypeModel::factory()
        ->select("t1.*, t2.content AS title, (SELECT AVG(TRRT.rate) FROM `".pjRatingRatingTypeModel::factory()->getTable()."` AS `TRRT` WHERE `TRRT`.rating_type_id=t1.id AND `TRRT`.rating_id IN (SELECT TR.id FROM `".$tb_rating."` AS `TR` WHERE TR.status='T' AND TR.listing_id = '$listing_id' $fitler_str) ) AS avg_rate")
        ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjRatingType' AND t2.locale = %u AND t2.field = 'title'", $locale_id), 'left')
        ->where('t1.listing_id', $listing_id)
        ->where('t1.status', 'T')
        ->orderBy("t2.content ASC")
        ->findAll()
        ->getData();
        
        $score = 0;
        $sum = 0;
        if(!empty($rating_type_arr))
        {
            foreach($rating_type_arr as $k => $v)
            {
                $avg = $v['avg_rate'];
                $percentage = ($v['avg_rate'] * 100) / 5;
                $percentage_format = number_format($percentage / 10, 1);
                
                $sum += $percentage / 10;
                $v['percentage'] = $percentage;
                $v['percentage_format'] = $percentage_format;
                $rating_type_arr[$k] = $v;
            }
            $score = $sum / count($rating_type_arr);
        }
        $thread_arr['score'] = number_format($score, 1);
        
        $user_type_arr = pjUserTypeModel::factory()
        ->select("t1.*, t2.content AS title")
        ->join('pjMultiLang', sprintf("t2.foreign_id = t1.id AND t2.model = 'pjUserType' AND t2.locale = %u AND t2.field = 'title'", $locale_id), 'left')
        ->where('t1.listing_id', $listing_id)
        ->where('t1.status', 'T')
        ->orderBy("title ASC")
        ->findAll()
        ->getData();
        
        $pjRatingModel = pjRatingModel::factory();
        $pjRatingModel->where("t1.status", 'T');
        if($user_type_id > 0)
        {
            $pjRatingModel->where($where_str);
        }
        if (!empty($thread_arr))
        {
            $pjRatingModel->where('t1.listing_id', $listing_id);
        }
        $column = 'created';
        $direction = 'DESC';
        $total = $pjRatingModel->findCount()->getData();
        $rowCount = 5;
        $pages = ceil($total / $rowCount);
        $page = $pjPage;
        $offset = ((int) $page - 1) * $rowCount;
        if ($page > $pages)
        {
            $page = $pages;
        }
        $arr = $pjRatingModel
        ->select("t1.*,
					  (SELECT (AVG(rate) * 10) / 5 FROM `".pjRatingRatingTypeModel::factory()->getTable()."` AS `TRRT` WHERE TRRT.rating_id=t1.id) AS avg,
					  (SELECT GROUP_CONCAT(TL.content SEPARATOR '~:~') FROM `".pjUserTypeModel::factory()->getTable()."` AS `TUT` LEFT JOIN `".pjMultiLangModel::factory()->getTable()."` AS `TL` ON `TL`.foreign_id=`TUT`.id AND `TL`.model='pjUserType' AND `TL`.locale=".$locale_id." AND `TL`.field='title'  WHERE `TUT`.id IN(SELECT `TRUT`.user_type_id FROM `".pjRatingUserTypeModel::factory()->getTable()."` AS `TRUT` WHERE `TRUT`.rating_id=t1.id) ) AS user_types")
        ->orderBy("$column $direction")
        ->limit($rowCount, $offset)
        ->findAll()
        ->toArray("user_types", "~:~")
        ->getData();
        $paginator = array('pages' => $pages, 'total' => $total);
        $status = 'OK';
        return compact('status', 'arr', 'paginator', 'thread_arr', 'rating_type_arr', 'total_ratings', 'user_type_arr');
    }
    
    public static function saveRating($post, $captcha_session, $option_arr)
    {
        $err = '';
        if (!isset($post['name']))
        {
            $err = 'PR01';
        }
        if (isset($post['name']) && !pjValidation::pjActionNotEmpty($post['name']))
        {
            $err = 'PR02';
        }
        if (!isset($post['email']))
        {
            $err = 'PR03';
        }
        if (isset($post['email']) && !pjValidation::pjActionNotEmpty($post['email']))
        {
            $err = 'PR04';
        }
        if (isset($post['email']) && pjValidation::pjActionNotEmpty($post['email']) && !pjValidation::pjActionEmail($post['email']))
        {
            $err = 'PR05';
        }
        if (!isset($post['overall']))
        {
            $err = 'PR06';
        }
        if (isset($post['overall']) && !pjValidation::pjActionNotEmpty($post['overall']))
        {
            $err = 'PR07';
        }
        if (!isset($post['pros']))
        {
            $err = 'PR08';
        }
        if (isset($post['pros']) && !pjValidation::pjActionNotEmpty($post['pros']))
        {
            $err = 'PR09';
        }
        if (!isset($post['cons']))
        {
            $err = 'PR10';
        }
        if (isset($post['cons']) && !pjValidation::pjActionNotEmpty($post['cons']))
        {
            $err = 'PR11';
        }
        if (isset($post['user_type']) && empty($post['user_type']))
        {
            $err = 'PR12';
        }
        if($option_arr['o_captcha_type_front'] == 'system')
        {
            if (!isset($post['captcha']))
            {
                $err = 'PR13';
            }
            if (isset($post['captcha']) && !pjValidation::pjActionNotEmpty($post['captcha']))
            {
                $err = 'PR14';
            }
            if ($captcha_session=="" || $post['captcha']=="" || strtoupper($post['captcha']) != $captcha_session)
            {
                $err = 'PR15';
            }
        }
        
        if ($err != '')
        {
            return array('status' => 'ERR', 'code' => $err, 'clear' => 'true');
        }
        
        $data = array();
        $err = 'PR20';
        
        $pjRatingModel = pjRatingModel::factory();
        
        $data['listing_id'] = $post['thread_id'];
        $data['ip'] = pjUtil::getClientIp();
        
        $id = $pjRatingModel->setAttributes(array_merge($post, $data))->insert()->getInsertId();
        if ($id !== false && (int) $id > 0)
        {
            $pjRatingRatingTypeModel = pjRatingRatingTypeModel::factory();
            if (isset($post['rating']) && is_array($post['rating']) && count($post['rating']) > 0)
            {
                $pjRatingRatingTypeModel->begin();
                foreach ($post['rating'] as $rating_type_id => $rate)
                {
                    if((int) $rate > 0)
                    {
                        $pjRatingRatingTypeModel
                        ->reset()
                        ->set('rating_id', $id)
                        ->set('rating_type_id', $rating_type_id)
                        ->set('rate', $rate)
                        ->insert();
                    }
                }
                $pjRatingRatingTypeModel->commit();
            }
            $pjRatingUserTypeModel = pjRatingUserTypeModel::factory();
            if (isset($post['user_type']) && is_array($post['user_type']) && count($post['user_type']) > 0)
            {
                $pjRatingUserTypeModel->begin();
                foreach ($post['user_type'] as $user_type_id => $whatever)
                {
                    $pjRatingUserTypeModel
                    ->reset()
                    ->set('rating_id', $id)
                    ->set('user_type_id', $user_type_id)
                    ->insert();
                }
                $pjRatingUserTypeModel->commit();
            }
            
            return array('status' => 'OK', 'code' => $err, 'rating_id' => $id);
        }else{
            return array('status' => 'ERR', 'code' => '', 'clear' => 'false');
        }
    }
    
    public static function syncFeeds($feed_id, $include_component=true)
    {
        $feed = pjFeedModel::factory()->find($feed_id)->getData();
        
        if ($feed)
        {
            $pjReservationModel = pjReservationModel::factory();
            if (!empty($feed['url']))
            {
                if($include_component == true)
                {
                    if(!class_exists ('iCalEasyReader'))
                    {
                        include ( PJ_COMPONENTS_PATH . 'iCalEasyReader.php' );
                    }
                }
                $ical = new iCalEasyReader();
                $fead_contents = file_get_contents($feed['url']);
                $lines = $ical->load( $fead_contents );
                
                if (!empty($lines) && isset($lines['VEVENT']) && !empty($lines['VEVENT'])) 
                {
                    $pjReservationModel
                    ->reset()
                    ->where('listing_id', $feed['listing_id'])
                    ->where('provider_id', $feed['provider_id'])
                    ->eraseAll();
                    $pjReservationModel->reset()->begin();
                   
                    foreach($lines['VEVENT'] as $item)
                    {
                        $booking = array();
                        $booking['listing_id'] = $feed['listing_id'];
                        $booking['provider_id'] = $feed['provider_id'];
                        $booking['status'] = 'Confirmed';
                        
                        if(isset($item['UID']) && !empty($item['UID']))
                        {
                            $booking['uuid'] = $feed['listing_id'].$item['UID'];
                        }else{
                            $booking['uuid'] = pjUtil::uuid();
                        }
                        if(isset($item['DTSTART']))
                        {
                            if(is_array($item['DTSTART']))
                            {
                                if(isset($item['DTSTART']['value']) && !empty($item['DTSTART']['value']))
                                {
                                    $booking['date_from'] = substr($item['DTSTART']['value'],0,4) . '-' . substr($item['DTSTART']['value'],4,2) . '-' . substr($item['DTSTART']['value'],6,2);
                                }
                            }else if(!empty($item['DTSTART'])){
                                $booking['date_from'] = substr($item['DTSTART'],0,4) . '-' . substr($item['DTSTART'],4,2) . '-' . substr($item['DTSTART'],6,2);
                            }
                        }
                        if(isset($item['DTEND']))
                        {
                            if(is_array($item['DTEND']))
                            {
                                if(isset($item['DTEND']['value']) && !empty($item['DTEND']['value']))
                                {
                                    $booking['date_to'] = substr($item['DTEND']['value'],0,4) . '-' . substr($item['DTEND']['value'],4,2) . '-' . substr($item['DTEND']['value'],6,2);
                                }
                            }else if(!empty($item['DTEND'])){
                                $booking['date_to'] = substr($item['DTEND'],0,4) . '-' . substr($item['DTEND'],4,2) . '-' . substr($item['DTEND'],6,2);
                            }
                        }
                        if(isset($item['SUMMARY']) && !empty($item['SUMMARY']))
                        {
                            if (in_array($feed['provider_id'], array(2)))
                            {
                                $booking['status'] = (preg_match('/Cancelled|cancelled/i', $item['SUMMARY'])) ? 'Cancelled' : 'Confirmed';
                            }
                            if (strpos($item['SUMMARY'], '-') == true) {
                                $name = explode('-', $item['SUMMARY']);
                                $booking['name'] = (!empty($name) && $name[1]) ? trim($name[1]) : trim($item['SUMMARY']);
                            } else {
                                $booking['name'] = $item['SUMMARY'];
                            }
                        }
                        if (!empty($booking['date_to']) && $booking['date_to'] >= date('Y-m-d') && $booking['status'] != 'Cancelled')
                        {
                            $pjReservationModel->reset()->setAttributes($booking)->insert();
                        }
                    }
                    $pjReservationModel->commit();
                }
            }
        }
        
        return array('status' => 'OK', 'code' => 200);
    }
    
    public static function getSubjectMessage($notification, $locale_id)
    {
        $field = $notification['variant'] . '_tokens_' . $notification['recipient'];
        $pjMultiLangModel = pjMultiLangModel::factory();
        $lang_message = $pjMultiLangModel
        ->reset()
        ->select('t1.*')
        ->where('t1.foreign_id', $notification['id'])
        ->where('t1.model','pjNotification')
        ->where('t1.locale', $locale_id)
        ->where('t1.field', $field)
        ->limit(0, 1)
        ->findAll()
        ->getData();
        $field = $notification['variant'] . '_subject_' . $notification['recipient'];
        $lang_subject = $pjMultiLangModel
        ->reset()
        ->select('t1.*')
        ->where('t1.foreign_id',  $notification['id'])
        ->where('t1.model','pjNotification')
        ->where('t1.locale', $locale_id)
        ->where('t1.field', $field)
        ->limit(0, 1)
        ->findAll()
        ->getData();
        return compact('lang_message', 'lang_subject');
    }
    public static function getSmsMessage($notification, $locale_id)
    {
        $field = $notification['variant'] . '_sms_' . $notification['recipient'];
        $pjMultiLangModel = pjMultiLangModel::factory();
        $lang_message = $pjMultiLangModel
        ->reset()
        ->select('t1.*')
        ->where('t1.foreign_id', $notification['id'])
        ->where('t1.model','pjNotification')
        ->where('t1.locale', $locale_id)
        ->where('t1.field', $field)
        ->limit(0, 1)
        ->findAll()
        ->getData();
        return compact('lang_message');
    }
    
    
    public static function getTokens($reservation_id, $option_arr, $locale_id)
    {
        $reservation = pjReservationModel::factory()->find($reservation_id)->getData();
        $listing = pjListingModel::factory()->find($reservation['listing_id'])->getData();
        
        $payment_methods = pjObject::getPlugin('pjPayments') !== NULL? pjPayments::getPaymentTitles($reservation['listing_id'], $locale_id): __('payment_methods',true);
        
        $cancelURL = PJ_INSTALL_URL . 'index.php?controller=pjListings&action=pjActionCancel&id='.@$reservation['id'].'&hash='.sha1(@$reservation['id'].@$reservation['created'] . PJ_SALT);
        $cancelURL = '<a href="'.$cancelURL.'">' . $cancelURL . '</a>';
        
        $start_date = isset($reservation['date_from']) ? date($option_arr['o_date_format'], strtotime($reservation['date_from'])) : NULL;
        $end_date = isset($reservation['date_to']) ? date($option_arr['o_date_format'], strtotime($reservation['date_to'])) : NULL;
        
        $total =  @$reservation['amount'] + @$reservation['security'] + @$reservation['tax'];
        $search = array(
            '{Name}', '{Email}', '{Phone}', '{Notes}',
            '{PaymentMethod}', '{PropertyID}', '{PropertyRefID}',
            '{StartDate}', '{EndDate}', '{ReservationID}', '{ReservationUUID}',
            '{Deposit}', '{Price}', '{Tax}', 
            '{Security}', '{Total}', '{CancelURL}', '{VoucherCode}', '{Discount}');
        $replace = array(
            @$reservation['name'], @$reservation['email'], @$reservation['phone'], @$reservation['notes'],
            @$payment_methods[$reservation['payment_method']], @$reservation['listing_id'], @$listing['listing_refid'],
            $start_date, $end_date, @$reservation['id'], @$reservation['uuid'],
            pjCurrency::formatPrice($reservation['deposit']), pjCurrency::formatPrice($reservation['amount']), pjCurrency::formatPrice($reservation['tax']), 
            pjCurrency::formatPrice($reservation['security']), pjCurrency::formatPrice($total), $cancelURL,
            (string) @$reservation['voucher_code'], pjCurrency::formatPrice(@$reservation['discount'])
        );
        return compact('search', 'replace');
    }
    public function sendPropertyNotification($listing_id, $option_arr, $locale_id)
    {
        $Email = self::getMailer($option_arr);
        
        $listing =  pjListingModel::factory()->find($listing_id)->getData();
        
        $search = array('{PropertyID}', '{PropertyRefID}');
        $replace = array(@$listing['id'], @$listing['listing_refid']);
        $tokens = compact('search', 'replace');
        
        $pjNotificationModel = pjNotificationModel::factory();
        
        /*****Admin Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'email')->where('variant', 'new_property')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            $lang_subject = $resp['lang_subject'];
            
            if(!empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
            {
                $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'email');
                foreach($admin_arr as $email)
                {
                    if(!empty($email))
                    {
                        $Email
                        ->setTo($email)
                        ->setSubject($subject)
                        ->send($message);
                    }
                }
            }
        }
        
        /*****Admin SMS*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'sms')->where('variant', 'new_property')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSmsMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            
            if(!empty($lang_message[0]['content']))
            {
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                $params = array(
                    'text' => $message,
                    'type' => 'unicode',
                    'key' => md5($option_arr['private_key'] . PJ_SALT)
                );
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'phone');
                foreach($admin_arr as $phone)
                {
                    if(!empty($phone))
                    {
                        $params['number'] = $phone;
                        pjBaseSms::init($params)->pjActionSend();
                    }
                }
            }
        }
    }
    public function sendRegistrationNotification($owner_id, $option_arr, $locale_id)
    {
        $Email = self::getMailer($option_arr);
        
        $owner = pjOwnerModel::factory()->find($owner_id)->getData();
        
        $search = array('{Name}', '{Email}', '{Phone}', '{Password}');
        $replace = array(@$owner['name'], @$owner['email'], @$owner['phone'], @$owner['password']);
        $tokens = compact('search', 'replace');
        
        $pjNotificationModel = pjNotificationModel::factory();
        
        /*****Owner Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'owner')->where('transport', 'email')->where('variant', 'welcome_msg')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1 && !empty($owner['email']))
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            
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
        
        /*****Admin Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'email')->where('variant', 'new_user')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            $lang_subject = $resp['lang_subject'];
            
            if(!empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
            {
                $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'email');
                foreach($admin_arr as $email)
                {
                    if(!empty($email))
                    {
                        $Email
                        ->setTo($email)
                        ->setSubject($subject)
                        ->send($message);
                    }
                }
            }
        }
        
        /*****Admin SMS*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'sms')->where('variant', 'new_user')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSmsMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            
            if(!empty($lang_message[0]['content']))
            {
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                $params = array(
                    'text' => $message,
                    'type' => 'unicode',
                    'key' => md5($option_arr['private_key'] . PJ_SALT)
                );
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'phone');
                foreach($admin_arr as $phone)
                {
                    if(!empty($phone))
                    {
                        $params['number'] = $phone;
                        pjBaseSms::init($params)->pjActionSend();
                    }
                }
            }
        }
    }
    
    public function sendExtendPaymentNotification($listing_id, $option_arr, $locale_id)
    {
        $Email = self::getMailer($option_arr);
        
        $listing = pjListingModel::factory()->find($listing_id)->getData();
        $owner = pjOwnerModel::factory()->find($listing['owner_id'])->getData();
        
        $search = array('{Name}', '{Email}', '{Phone}', '{PropertyID}', '{PropertyRefID}');
        $replace = array(@$owner['name'], @$owner['email'], @$owner['phone'], @$listing['id'], @$listing['listing_refid']);
        $tokens = compact('search', 'replace');
        
        $pjNotificationModel = pjNotificationModel::factory();
        
        /*****Owner Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'owner')->where('transport', 'email')->where('variant', 'property_payment')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1 && !empty($owner['email']))
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            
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
        
        /*****Owner SMS*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'owner')->where('transport', 'sms')->where('variant', 'property_payment')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSmsMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            
            if(!empty($lang_message[0]['content']) && !empty($owner['phone']))
            {
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                $params = array(
                    'text' => $message,
                    'type' => 'unicode',
                    'key' => md5($option_arr['private_key'] . PJ_SALT)
                );
                $params['number'] = $owner['phone'];
                pjBaseSms::init($params)->pjActionSend();
            }
        }
        
        /*****Admin Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'email')->where('variant', 'property_payment')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            $lang_subject = $resp['lang_subject'];
            
            if(!empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
            {
                $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'email');
                foreach($admin_arr as $email)
                {
                    if(!empty($email))
                    {
                        $Email
                        ->setTo($email)
                        ->setSubject($subject)
                        ->send($message);
                    }
                }
            }
        }
        
        /*****Admin SMS*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'sms')->where('variant', 'property_payment')->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSmsMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            
            if(!empty($lang_message[0]['content']))
            {
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                $params = array(
                    'text' => $message,
                    'type' => 'unicode',
                    'key' => md5($option_arr['private_key'] . PJ_SALT)
                );
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'phone');
                foreach($admin_arr as $phone)
                {
                    if(!empty($phone))
                    {
                        $params['number'] = $phone;
                        pjBaseSms::init($params)->pjActionSend();
                    }
                }
            }
        }
    }
    
    public function sendReservationNotification($reservation_id, $option_arr, $locale_id, $variant)
    {
        $Email = self::getMailer($option_arr);
        
        $pjNotificationModel = pjNotificationModel::factory();
        
        $reservation = pjReservationModel::factory()->find($reservation_id)->getData();
        $listing = pjListingModel::factory()->find($reservation['listing_id'])->getData();
        $owner = pjOwnerModel::factory()->find($listing['owner_id'])->getData();
        
        $tokens = pjAppController::getTokens($reservation_id, $option_arr, $locale_id);
        
        /*****Client Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', $listing['id'])->where('is_general', 0)->where('recipient', 'client')->where('transport', 'email')->where('variant', $variant)->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1 && !empty($reservation['email']))
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            
            $lang_message = $resp['lang_message'];
            $lang_subject = $resp['lang_subject'];
            
            if(!empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
            {
                $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                
                $Email
                ->setTo($reservation['email'])
                ->setSubject($subject)
                ->send($message);
            }
        }
        
        /*****Client SMS*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', $listing['id'])->where('is_general', 0)->where('recipient', 'client')->where('transport', 'sms')->where('variant', $variant)->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSmsMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            
            if(!empty($lang_message[0]['content']) && !empty($reservation['phone']))
            {
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                $params = array(
                    'text' => $message,
                    'type' => 'unicode',
                    'key' => md5($option_arr['private_key'] . PJ_SALT)
                );
                $params['number'] = $reservation['phone'];
                pjBaseSms::init($params)->pjActionSend();
            }
        }
        
        /*****Owner Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', $listing['id'])->where('is_general', 0)->where('recipient', 'owner')->where('transport', 'email')->where('variant', $variant)->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1 && !empty($owner['email']))
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            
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
        
        /*****Owner SMS*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', $listing['id'])->where('is_general', 0)->where('recipient', 'owner')->where('transport', 'sms')->where('variant', $variant)->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSmsMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            
            if(!empty($lang_message[0]['content']) && !empty($owner['phone']))
            {
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                $params = array(
                    'text' => $message,
                    'type' => 'unicode',
                    'key' => md5($option_arr['private_key'] . PJ_SALT)
                );
                $params['number'] = $owner['phone'];
                pjBaseSms::init($params)->pjActionSend();
            }
        }
        
        /*****Admin Email*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'email')->where('variant', $variant)->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1 && !empty($owner['email']))
        {
            $resp = pjAppController::getSubjectMessage($notification, $locale_id);
            
            $lang_message = $resp['lang_message'];
            $lang_subject = $resp['lang_subject'];
            
            if(!empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
            {
                $subject = str_replace($tokens['search'], $tokens['replace'], $lang_subject[0]['content']);
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'email');
                foreach($admin_arr as $email)
                {
                    if(!empty($email))
                    {
                        $Email
                        ->setTo($email)
                        ->setSubject($subject)
                        ->send($message);
                    }
                }
            }
        }
        
        /*****Admin SMS*******/
        $notification = $pjNotificationModel->reset()->where('foreign_id', 0)->where('is_general', 1)->where('recipient', 'admin')->where('transport', 'sms')->where('variant', $variant)->findAll()->getDataIndex(0);
        if((int) $notification['id'] > 0 && $notification['is_active'] == 1)
        {
            $resp = pjAppController::getSmsMessage($notification, $locale_id);
            $lang_message = $resp['lang_message'];
            
            if(!empty($lang_message[0]['content']))
            {
                $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
                $message = stripcslashes($message);
                $params = array(
                    'text' => $message,
                    'type' => 'unicode',
                    'key' => md5($option_arr['private_key'] . PJ_SALT)
                );
                $admin_arr = pjAuthUserModel::factory()->where('role_id', 1)->where('status', 'T')->findAll()->getDataPair('id', 'phone');
                foreach($admin_arr as $phone)
                {
                    if(!empty($phone))
                    {
                        $params['number'] = $phone;
                        pjBaseSms::init($params)->pjActionSend();
                    }
                }
            }
        }
    }
    
    
    public function pjActionCriteria($get)
    {
        $pjListingModel = pjListingModel::factory()->where("(t1.status = 'T' AND (t1.active_until = 'unlimited' OR (t1.active_until = 'set_date' AND t1.expire >= CURDATE())))");
        
        if(isset($get['listing_search']))
        {
            $date_from = pjDateTime::formatDate(@$get['date_from'], $this->option_arr['o_date_format']);
            $date_to = pjDateTime::formatDate(@$get['date_to'], $this->option_arr['o_date_format']);
            
            $_SESSION[$this->defaultSearch] = array_merge($get, compact('date_from', 'date_to'));
            unset($_SESSION['front_prefill_used']);
            if(isset($get['previous_action']) && $get['previous_action'] == 'pjActionSearch')
            {
                $pjListingModel->where('t1.address_map', '1');
            }
            if (isset($get['date_from'], $get['date_to']) && !empty($get['date_from']) && !empty($get['date_to']))
            {
                $pjListingModel->where(sprintf("t1.id NOT IN (
					SELECT `listing_id`
					FROM `%s`
					WHERE (`status` = 'Confirmed' OR (t1.o_book_pending=0 AND `status`='Pending'))
					AND `date_from` < '%s'
					AND `date_to` > '%s'
				)", pjReservationModel::factory()->getTable(), $date_to, $date_from));
            }
            if (isset($get['type_id']) && (int) $get['type_id'] > 0)
            {
                $pjListingModel->where('t1.type_id', $get['type_id']);
            }
            if (isset($get['refid']) && !empty($get['refid']))
            {
                $refid = $pjListingModel->escapeStr($get['refid']);
                $refid = str_replace(array('%', '_'), array('\%', '\_'), trim($refid));
                $pjListingModel->where("t1.listing_refid LIKE '%" . $refid . "%'");
            }
            if (isset($get['bedrooms_from']) && (int) $get['bedrooms_from'] > 0)
            {
                $pjListingModel->where('t1.listing_bedrooms >=', $get['bedrooms_from']);
            }
            if (isset($get['bedrooms_to']) && (int) $get['bedrooms_to'] > 0)
            {
                $pjListingModel->where('t1.listing_bedrooms <=', $get['bedrooms_to']);
            }
            if (isset($get['bathrooms_from']) && (float) $get['bathrooms_from'] > 0)
            {
                $pjListingModel->where('t1.listing_bathrooms >=', $get['bathrooms_from']);
            }
            if (isset($get['bathrooms_to']) && (float) $get['bathrooms_to'] > 0)
            {
                $pjListingModel->where('t1.listing_bathrooms <=', $get['bathrooms_to']);
            }
            if (isset($get['adults_from']) && (int) $get['adults_from'] > 0)
            {
                $pjListingModel->where('t1.listing_adults >=', $get['adults_from']);
            }
            if (isset($get['adults_to']) && (int) $get['adults_to'] > 0)
            {
                $pjListingModel->where('t1.listing_adults <=', $get['adults_to']);
            }
            if (isset($get['children_from']) && (int) $get['children_from'] > 0)
            {
                $pjListingModel->where('t1.listing_children >=', $get['children_from']);
            }
            if (isset($get['children_to']) && (int) $get['children_to'] > 0)
            {
                $pjListingModel->where('t1.listing_children <=', $get['children_to']);
            }
            if (isset($get['location']) && !empty($get['location']))
            {
                $location = $pjListingModel->escapeStr($get['location']);
                $location = str_replace(array('%', '_'), array('\%', '\_'), trim($location));
                $or_str = " OR t1.country_id IN (SELECT TM.foreign_id FROM `".pjMultiLangModel::factory()->getTable()."` AS `TM` WHERE TM.model='pjBaseCountry' AND TM.locale='".$this->getLocaleId()."' AND TM.content LIKE '%".$location."%') ";
                $pjListingModel->where("(t1.address_city LIKE '%". $location ."%' OR t1.address_state LIKE '%". $location ."%' OR t1.address_content LIKE '%". $location ."%'$or_str)");
            }
            
            if (isset($get['data']) && !empty($get['data']) && strpos($get['data'], ",") !== false)
            {
                preg_match_all('/(\-?\d+(?:\.\d+)?),\s*(\-?\d+(?:\.\d+)?)/', $get['data'], $m);
                $data_str = preg_replace('/\((\-?\d+(?:\.\d+)?),\s*(\-?\d+(?:\.\d+)?)\)/', '\2 \1', $get['data']);
                $data_str .= sprintf(",%s %s", $m[2][0], $m[1][0]);
                $pjListingModel->where('t1.lat IS NOT NULL');
                $pjListingModel->where('t1.lng IS NOT NULL');
                
                $within = 'GISWithin';
                $r = $pjListingModel->prepare("SELECT VERSION() AS `version`;")->exec()->getDataIndex(0);
                if ($r !== FALSE)
                {
                    $version = preg_replace('/[^\d\.]/', '', $r['version']);
                    if ((version_compare($version, '5.3.3', '>=') && strpos($r['version'], 'MariaDB') !== FALSE) || version_compare($version, '5.6.1', '>='))
                    {
                        $within = 'ST_Within';
                    }
                }
                $pjListingModel->where("$within(Point(t1.lng, t1.lat), GeomFromText('POLYGON(($data_str))'))");
            }
        }
        
        switch ($this->option_arr['o_sort_by'])
        {
            case 'created_asc':
                $pjListingModel->orderBy("IF(is_featured = 'T' AND (featured_until = 'unlimited' OR (featured_until = 'set_date' AND featured_expire >= CURDATE())), '0', '1') ASC, created ASC, listing_title ASC", false);
                break;
            case 'created_desc':
                $pjListingModel->orderBy("IF(is_featured = 'T' AND (featured_until = 'unlimited' OR (featured_until = 'set_date' AND featured_expire >= CURDATE())), '0', '1') ASC, created DESC, listing_title ASC", false);
                break;
            case 'random':
                $ip=pjUtil::getClientIp();
                $ip=str_replace(".","",$ip);
                if(isset($_SESSION[$this->defaultRandomSeed]))
                {
                    $seed = $_SESSION[$this->defaultRandomSeed];
                }else{
                    $seed = $ip + rand(1, 99999);
                    $_SESSION[$this->defaultRandomSeed] = $seed;
                }
                $pjListingModel->orderBy("IF(is_featured = 'T' AND (featured_until = 'unlimited' OR (featured_until = 'set_date' AND featured_expire >= CURDATE())), '0', '1') ASC, RAND($seed)", false);
                break;
            case 'popularity':
            default:
                $pjListingModel->orderBy("IF(is_featured = 'T' AND (featured_until = 'unlimited' OR (featured_until = 'set_date' AND featured_expire >= CURDATE())), '0', '1') ASC, views DESC, listing_title ASC", false);
                break;
        }
        
        return $pjListingModel;
    }
    
    public function pjActionGetReservations($id, $source='frontend')
    {
        $listing_arr = pjListingModel::factory()->find($id)->getData();
        $where_str = "(t1.status='Confirmed')";
        if($listing_arr['o_book_pending'] == 0)
        {
            $where_str = "(t1.status='Confirmed' OR t1.status='Pending')";
        }
        $reservation_arr = pjReservationModel::factory()
        ->select('t1.*, t2.listing_refid')
        ->join('pjListing', "t2.id=t1.listing_id AND t2.status IN ('T','E')", 'inner')
        ->where('t1.listing_id', $id)
        ->where($where_str)
        ->orderBy('t1.date_from ASC, t1.date_to ASC')
        ->findAll()
        ->getData();
        foreach($reservation_arr as $k => $v)
        {
            if($listing_arr['o_book_pending'] == 0)
            {
                if($v['status'] == 'Pending')
                {
                    $v['status'] = 'Confirmed';
                }
            }
            if((int) $v['provider_id'] > 0)
            {
                $v['status'] = 'Pending';
            }
            $reservation_arr[$k] = $v;
        }
        
        $data = array();
        $bookings_per_day = 1;
        $nights_mode = false;
        if ($listing_arr['o_price_based_on'] == 2)
        {
            $nights_mode = true;
        }
        foreach ($reservation_arr as $res)
        {
            $dt_from = strtotime($res['date_from']);
            $dt_to = strtotime($res['date_to']);
            for($i = $dt_from; $i <= $dt_to; $i = strtotime('+1 day', $i))
            {
                $iso = date('Y-m-d', $i);
                if($i == $dt_from)
                {
                    if($nights_mode == true)
                    {
                        if(isset($data[$iso]))
                        {
                            if($data[$iso]['status_afternoon'] != 'Confirmed')
                            {
                                $data[$iso]['status_afternoon'] = $res['status'];
                            }
                            $data[$iso]['count_afternoon'] += 1;
                        }else{
                            $data[$iso]['status_morning'] = "Cancelled";
                            $data[$iso]['status_afternoon'] = $res['status'];
                            $data[$iso]['count_morning'] = 0;
                            $data[$iso]['count_afternoon'] = 1;
                        }
                    }else{
                        if(isset($data[$iso]))
                        {
                            if($data[$iso]['status_morning'] != 'Confirmed')
                            {
                                $data[$iso]['status_morning'] = $res['status'];
                            }
                            if($data[$iso]['status_afternoon'] != 'Confirmed')
                            {
                                $data[$iso]['status_afternoon'] = $res['status'];
                            }
                            $data[$iso]['count_morning'] += 1;
                            $data[$iso]['count_afternoon'] += 1;
                        }else{
                            $data[$iso]['status_morning'] = $res['status'];
                            $data[$iso]['status_afternoon'] = $res['status'];
                            $data[$iso]['count_morning'] = 1;
                            $data[$iso]['count_afternoon'] = 1;
                        }
                    }
                }
                if($i == $dt_to)
                {
                    if($nights_mode == true)
                    {
                        if(isset($data[$iso]))
                        {
                            if($data[$iso]['status_morning'] != 'Confirmed')
                            {
                                $data[$iso]['status_morning'] = $res['status'];
                            }
                            $data[$iso]['count_morning'] += 1;
                        }else{
                            $data[$iso]['status_morning'] = $res['status'];
                            $data[$iso]['status_afternoon'] = "Cancelled";
                            $data[$iso]['count_morning'] = 1;
                            $data[$iso]['count_afternoon'] = 0;
                        }
                    }else{
                        if(isset($data[$iso]))
                        {
                            if($data[$iso]['status_morning'] != 'Confirmed')
                            {
                                $data[$iso]['status_morning'] = $res['status'];
                            }
                            if($data[$iso]['status_afternoon'] != 'Confirmed')
                            {
                                $data[$iso]['status_afternoon'] = $res['status'];
                            }
                            $data[$iso]['count_morning'] += 1;
                            $data[$iso]['count_afternoon'] += 1;
                        }else{
                            $data[$iso]['status_morning'] = $res['status'];
                            $data[$iso]['status_afternoon'] = $res['status'];
                            $data[$iso]['count_morning'] = 1;
                            $data[$iso]['count_afternoon'] = 1;
                        }
                    }
                }
                if($i > $dt_from && $i < $dt_to)
                {
                    if(isset($data[$iso]))
                    {
                        if($data[$iso]['status_morning'] != 'Confirmed')
                        {
                            $data[$iso]['status_morning'] = $res['status'];
                        }
                        if($data[$iso]['status_afternoon'] != 'Confirmed')
                        {
                            $data[$iso]['status_afternoon'] = $res['status'];
                        }
                        $data[$iso]['count_morning'] += 1;
                        $data[$iso]['count_afternoon'] += 1;
                    }else{
                        $data[$iso]['status_morning'] = $res['status'];
                        $data[$iso]['status_afternoon'] = $res['status'];
                        $data[$iso]['count_morning'] = 1;
                        $data[$iso]['count_afternoon'] = 1;
                    }
                }
            }
        }
        
        $r_arr = array();
        foreach ($reservation_arr as $r)
        {
            $r_arr[$i]['date_from'] = strtotime($r['date_from']);
            $r_arr[$i]['date_to'] = strtotime($r['date_to']);
            $_from[] = $r_arr[$i]['date_from'];
            $_to[] = $r_arr[$i]['date_to'];
            $i++;
        }
        return array('map' => $data, 'bookings' => $r_arr);
    }
    
    public function pjActionGetCalendar($priceBasedOn=1)
    {
        $months = __('months', true);
        ksort($months);
        $dayNames = __('day_names', true);
        ksort($dayNames);
        
        return pjABCalendar::factory()
        ->setStartDay($this->option_arr['o_week_start'])
        ->setPriceBasedOn($priceBasedOn)
        ->setMonthNames(array_values($months))
        ->setDayNames($dayNames);
    }
    
    
    /**
     * One place that decides whether a stay can be requested/booked. Used by every front-end entry point
     * (detail page, price AJAX, Send Request) and by the admin booking form, so none of them can be bypassed.
     * $date_from / $date_to are ISO dates (Y-m-d). Returns 0 when the stay is fine, otherwise a status code:
     * 5 invalid date, 6 wrong order, 8 in the past, 9 shorter than the minimum, 10 longer than the maximum,
     * 3 already booked, 13 no (or incomplete) rates for the selected dates.
     */
    public static function validateStay($listing_arr, $date_from, $date_to, $exclude_reservation_id = 0, $check_past = true)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date_from) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date_to))
        {
            return 5;
        }
        $p_from = strtotime($date_from);
        $p_to = strtotime($date_to);
        if ($p_from === false || $p_to === false)
        {
            return 5;
        }
        if ($p_from > $p_to)
        {
            return 6;
        }
        if ($check_past && ($p_from < strtotime(date('Y-m-d'))))
        {
            return 8;
        }
        $based_on = (int) $listing_arr['o_price_based_on'];
        $numOfDays = ($p_to - $p_from) / 86400;
        if ($based_on === 1)
        {
            $numOfDays += 1;
        }
        if ($listing_arr['o_min_booking_lenght'] != '' && $numOfDays < (int) $listing_arr['o_min_booking_lenght'])
        {
            return 9;
        }
        if ($listing_arr['o_max_booking_lenght'] != '' && $numOfDays > (int) $listing_arr['o_max_booking_lenght'])
        {
            return 10;
        }
        if ($based_on === 2 && $p_from == $p_to)
        {
            return 3;
        }
        
        $where_str = "(t1.status='Confirmed')";
        if ($listing_arr['o_book_pending'] == 0)
        {
            $where_str = "(t1.status='Confirmed' OR t1.status='Pending')";
        }
        $model = pjReservationModel::factory()
            ->where('t1.listing_id', (int) $listing_arr['id'])
            ->where($where_str)
            ->where(sprintf("t1.date_from %s '%s'", $based_on === 2 ? '<' : '<=', $date_to))
            ->where(sprintf("t1.date_to %s '%s'", $based_on === 2 ? '>' : '>=', $date_from));
        if ((int) $exclude_reservation_id > 0)
        {
            $model->where('t1.id !=', (int) $exclude_reservation_id);
        }
        if ($model->findCount()->getData() > 0)
        {
            return 3;
        }
        
        $quote = pjPriceModel::factory()->getQuote($p_from, $p_to, (int) $listing_arr['id'], $based_on);
        if (!empty($quote['missing']) || $quote['amount'] <= 0)
        {
            return 13;
        }
        return 0;
    }
    
    /**
     * Prices for the calendar tooltip, keyed by day timestamp. Same rule as the stay price:
     * weekend days show the weekend rate (when one is set), other days the regular rate.
     * Each entry: the formatted rate only.
     */
    public function pjActionGetRawPrices($listing_id)
    {
        $listing_arr = pjListingModel::factory()->find($listing_id)->getData();
        $based_on = !empty($listing_arr['o_price_based_on']) ? (int) $listing_arr['o_price_based_on'] : 1;
        $price_arr = pjPriceModel::factory()
        ->where('t1.listing_id', $listing_id)
        ->findAll()
        ->getData();
        
        $pr_arr = array();
        foreach ($price_arr as $period)
        {
            $iso = $period['date_from'];
            while ($iso <= $period['date_to'])
            {
                $ts = strtotime($iso);
                if (!isset($pr_arr[$ts]))
                {
                    $day = pjPriceModel::rateForDay($price_arr, $iso, $based_on);
                    if ($day['rate'] > 0)
                    {
                        $pr_arr[$ts] = pjCurrency::formatPrice($day['rate']);
                    }
                }
                $iso = date('Y-m-d', strtotime($iso . ' + 1 day'));
            }
        }
        return $pr_arr;
    }
    
    public function getFeaturedListings($option_arr, $locale_id)
    {
        $pjListingModel = pjListingModel::factory()->where("(t1.status = 'T' AND (t1.active_until = 'unlimited' OR (t1.active_until = 'set_date' AND t1.expire >= CURDATE())) AND t1.is_featured='T' AND (t1.featured_until = 'unlimited' OR (t1.featured_until = 'set_date' AND t1.featured_expire >= CURDATE())) )");
        
        $limit = $option_arr['o_limit_featured_results'];
        switch ($option_arr['o_sort_by'])
        {
            case 'created_asc':
                $pjListingModel->orderBy("FIELD(is_featured, 'T', 'F') ASC, created ASC, listing_title ASC", false);
                break;
            case 'created_desc':
                $pjListingModel->orderBy("FIELD(is_featured, 'T', 'F') ASC, created DESC, listing_title ASC", false);
                break;
            case 'random':
                $ip=pjUtil::getClientIp();
                $ip=str_replace(".","",$ip);
                if(isset($_SESSION[$this->defaultRandomSeed]))
                {
                    $seed = $_SESSION[$this->defaultRandomSeed];
                }else{
                    $seed = $ip + rand(1, 99999);
                    $_SESSION[$this->defaultRandomSeed] = $seed;
                }
                $pjListingModel->orderBy("FIELD(is_featured, 'T', 'F') ASC, RAND($seed)", false);
                break;
            case 'popularity':
            default:
                $pjListingModel->orderBy("FIELD(is_featured, 'T', 'F') ASC, views DESC, listing_title ASC", false);
                break;
        }
        $arr = $pjListingModel
        ->select(sprintf("t1.*, t2.content AS type_title, t3.content AS country_title, t4.content AS listing_title, t5.content AS listing_description,
					(SELECT `medium_path` FROM `%1\$s` WHERE `foreign_id` = `t1`.`id` ORDER BY `sort` ASC LIMIT 1) AS `pic`,
					(SELECT MIN(`price`) FROM `%2\$s` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `price`,
					(SELECT MAX(`price`) FROM `%2\$s` WHERE `listing_id` = `t1`.`id` LIMIT 1) AS `max_price`
				", pjGalleryModel::factory()->getTable(), pjPriceModel::factory()->getTable()))
		->join('pjMultiLang', "t2.model='pjType' AND t2.foreign_id=t1.type_id AND t2.field='name' AND t2.locale='".$locale_id."'", 'left outer')
		->join('pjMultiLang', "t3.model='pjCountry' AND t3.foreign_id=t1.country_id AND t3.field='name' AND t3.locale='".$locale_id."'", 'left outer')
		->join('pjMultiLang', "t4.model='pjListing' AND t4.foreign_id=t1.id AND t4.field='title' AND t4.locale='".$locale_id."'", 'left outer')
		->join('pjMultiLang', "t5.model='pjListing' AND t5.foreign_id=t1.id AND t5.field='description' AND t5.locale='".$locale_id."'", 'left outer')
		->limit($limit)
		->findAll()
		->getData();
		
		return $arr;
    }
    
}
?>