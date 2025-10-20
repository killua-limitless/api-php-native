<?php
namespace src\Controllers;
use src\Controllers\BaseController;

class HealthController extends BaseController{
    public function show(){ $this->ok(['status'=>'ok','time'=>date('c')]); }
}