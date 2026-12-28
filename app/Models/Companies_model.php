<?php
namespace App\Models;

use CodeIgniter\Model;

class Companies_model extends Model
{
  protected $table = 'companies';
  protected $allowedFields = ['c_id','c_name','c_link','c_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){

    $this->where($condition);
    $this->orderBY('c_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
    	return $result;
    }  
    else{
    	return 0;
    }
  }

  public function companiesinsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  }


  public function companiesupdate($id,$udpatedata)
  {    
    $this->where('c_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }
  
}
