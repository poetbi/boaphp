<?php
/*
Author  : poetbi (poetbi@163.com)
Document: http://boasoft.top/docs/api/boa.http.driver.html
Licenses: Apache-2.0 (http://apache.org/licenses/LICENSE-2.0)
*/
namespace boa\http;

use boa\base;

class driver extends base{
	protected $cfg = [];
	protected $result = [];

	public function get_posttype(){
		return $this->cfg['posttype'];
	}
	
	public function get_header(){
		return $this->result['head'];
	}
	
	public function get_body(){
		if(array_key_exists('body', $this->result)){
			return $this->result['body'];
		}else{
			return null;
		}
	}
	
	public function get_status(){
		return $this->result['code'];
	}
	
	public function get_error(){
		if(array_key_exists('msg', $this->result)){
			return $this->result['msg'];
		}else{
			return null;
		}
	}
}
?>