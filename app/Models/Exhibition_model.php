<?php
namespace App\Models;

use CodeIgniter\Model;

class Exhibition_model extends Model
{
  protected $table = 'exhibition';
  protected $allowedFields = ['e_id','c_id','e_name','e_sdate','e_edate','e_location','e_narration','e_msg1','e_msg2','e_msg3','e_msg4','e_status'];

  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->select('exhibition.*,c_name');
    $this->where($condition);
    $this->orderBY('e_id','DESC');
    $this->join('companies','companies.c_id = exhibition.c_id');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
    	return $result;
    }  
    else{
    	return 0;
    }
  }

  public function exhibitioninsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  }

  public function exhibitionupdate($id,$udpatedata)
  {    
    $this->where('e_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }

  public function getexhibitionname($id)
  {
    $this->where('e_id',$id);
    $this->where('e_status','1');
    $this->orderBY('e_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
      return $result[0]['e_name'];
    }  
    else{
      return 0;
    }
  }

  public function guestaccess($id)
  {
      $ex_id = explode(",",$id);
      $this->select('*,count(e_id) as footfall');
      $this->whereIn('e_id',$ex_id);
      $this->groupBY('exhibition.e_id');  
      $result = $this->get()->getResultArray();
      if(count($result)!=0)
      {
        return $result;
      }  
      else{
        return 0;
      }
  }


   public function exhibitionreport(){
    $this->select('count(e_id) as id');    
    $this->where('e_status=',1);   
    $query = $this->get()->getResultArray();
    if(count($query)!=0)
    {
      return $query[0]['id'];
    }  
    else{
      return 0;
    } 
  }

  public function guest_exhibition_visitor_count($e_id, $guest_id)
  {
    $db = \Config\Database::connect();
    $row = $db->table('visitor')
      ->selectCount('v_id', 'cnt')
      ->where('e_id', $e_id)
      ->where('v_status', '1')
      ->where('v_addedId', $guest_id)
      ->get()->getRowArray();
    return $row ? (int)$row['cnt'] : 0;
  }
  
  public function exhibitiondetails()
  {
    $this->select('exhibition.*,c_name'); 
    $this->where('e_status',1);   
    $this->orderBY('e_id','DESC');
    $this->join('companies','companies.c_id = exhibition.c_id');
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
