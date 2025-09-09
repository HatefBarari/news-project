<?php 

namespace Admin;
use database\DataBase;

class Web_Setting extends Admin{
    public function index(){
        $db = new DataBase();
        $webSetting = $db->select('SELECT * FROM websetting ORDER BY `id` DESC')->fetch();
        require_once(BASE_PATH . '/template/admin/web-setting/index.php');
    }

    public function edit(){
        $db = new DataBase();
        $webSetting = $db->select('SELECT * FROM websetting;')->fetch();
        require_once(BASE_PATH . '/template/admin/web-setting/edit.php');
    }

    public function update($request){
        $db = new DataBase();
        $setting = $db->select('SELECT * FROM websetting')->fetch();
        if ($request['logo']['tmp_name'] != '') {
            $request['logo'] = $this->saveImage($request['logo'], 'setting' , 'logo');
            $this->removeImage($request['image']);
        } else {
            unset($request['logo']);
        }
        if ($request['icon']['tmp_name'] != '') {
            $request['icon'] = $this->saveImage($request['icon'], 'setting' , 'icon');
            $this->removeImage($request['image']);
        } else {
            unset($request['icon']);
        }

        if(!empty($setting)){
            $db->update('websetting', $setting['id'], array_keys($request), $request);
        }else{
            $db->insert('websetting', array_keys($request), $request);
        }
        
        $this->redirect('admin/web-setting');
    }
    
}