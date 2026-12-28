<?php
namespace App\Models;

use CodeIgniter\Model;

class BusinessCategory_model extends Model
{
  protected $table = 'businesscategory';
  protected $allowedFields = ['bc_id','bc_name','bc_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->select('businesscategory.*,');
    $this->where($condition); 
    $this->orderBY('bc_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
    	return $result;
    }  
    else{
    	return 0;
    }
  }

  public function businesscategoryinsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  }


  public function businesscategoryupdate($id,$udpatedata)
  {    
    $this->where('bc_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }
  
}
