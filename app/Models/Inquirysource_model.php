<?php
namespace App\Models;

use CodeIgniter\Model;

class Inquirysource_model extends Model
{
  protected $table = 'inquirysource';
  protected $allowedFields = ['is_id','is_name','is_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->select('inquirysource.*');
    $this->where($condition); 
    $this->orderBY('is_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
    	return $result;
    }  
    else{
    	return 0;
    }
  }

  public function sourceinsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  }


  public function sourceupdate($id,$udpatedata)
  {    
    $this->where('is_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }
  
}
