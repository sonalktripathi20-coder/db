<?php
namespace App\Models;

use CodeIgniter\Model;

class Inquiryjourney_model extends Model
{
  protected $table = 'inquiryjourney';
  protected $allowedFields = ['ij_id','ij_name','ij_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->select('inquiryjourney.*');
    $this->where($condition); 
    $this->orderBY('ij_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
    	return $result;
    }  
    else{
    	return 0;
    }
  }

  public function journeyinsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  }


  public function journeyupdate($id,$udpatedata)
  {    
    $this->where('ij_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }
  
}
