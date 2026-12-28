<?php
/* DIBC Authentication Model */
namespace App\Models;

use CodeIgniter\Model;

class Admin_model extends Model
{
  protected $table = 'adminmaster';
  protected $allowedFields = ['id','admin_name', 'admin_fullname', 'admin_password','admin_role','admin_status','status'];
  protected function initialize()
  {
  }

  public function getWhere($condition)
  {
    $this->where($condition);
    return $this->get()->getRowArray();  
  }

  public function adminmasterinsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  }


  public function adminmasterupdate($id,$udpatedata)
  {    
    $this->where('id', $id);
    $this->set($udpatedata);
    return $this->update();
  }
}
