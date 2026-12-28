<?php
namespace App\Models;

use CodeIgniter\Model;

class Country_model extends Model
{
  protected $table = 'country';
  protected $allowedFields = ['country_id','country_name','country_code','country_status'];
  protected function initialize()
  {

  }
  public function getWhere($condition){
    $this->where($condition); 
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
      return $result;
    }  
    else{
      return 0;
    }
  }

}
?>
