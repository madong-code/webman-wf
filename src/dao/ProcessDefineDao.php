<?php
/**
 *+------------------
 * madong
 *+------------------
 * Copyright (c) https://gitee.com/motion-code  All rights reserved.
 *+------------------
 * Author: Mr. April (405784684@qq.com)
 *+------------------
 * Official Website: http://www.madong.tech
 */

namespace madong\webman\wf\dao;

use madong\webman\wf\basic\BaseDao;
use madong\webman\wf\model\ProcessDefine;

/**
 * @method create($toArray)
 */
class ProcessDefineDao extends BaseDao
{

    protected function setModel(): string
    {
        return ProcessDefine::class;
    }
}
