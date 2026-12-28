<?php
namespace App\Models;

use CodeIgniter\Model;

class Services_model extends Model
{
  protected $table = 'services';
  protected $allowedFields = ['s_id','s_name','s_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->select('services.*');
    $this->where($condition); 
    $this->orderBY('s_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
    	return $result;
    }  
    else{
    	return 0;
    }
  }

  public function servicesinsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  }


  public function servicesupdate($id,$udpatedata)
  {    
    $this->where('s_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }

  public function getservicesname($id)
  {
    $this->where('s_id',$id);
    $this->where('s_status','1');
    $this->orderBY('s_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
      return $result[0]['s_name'];
    }  
    else{
      return 0;
    }
  }
  
}
