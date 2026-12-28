<?php
namespace App\Models;

use CodeIgniter\Model;

class Visitor_model extends Model
{
  protected $table = 'visitor';
  protected $allowedFields = ['v_id','bc_id','e_id','v_sid','v_name','v_companyname','v_isdcode','v_mobile','v_email','v_services','v_requirement','v_chaptername','v_addedBy','v_addedId','v_addedDate','v_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->select('visitor.*,bc_name,e_name,c_name');
    $this->where($condition); 
    $this->orderBY('v_id','DESC');
    $this->join('businesscategory','businesscategory.bc_id = visitor.bc_id');
    $this->join('exhibition','exhibition.e_id = visitor.e_id');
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

  public function visitorinsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  } 

  public function visitorupdate($id,$udpatedata)
  {    
    $this->where('v_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }
  
  public function visitorreport($id)
  {
      $this->select('*,bc_name,e_name,c_name');
      $this->where('visitor.v_status','1');    
      $this->where('visitor.e_id',$id);    
      $this->join('businesscategory','businesscategory.bc_id = visitor.bc_id');
      $this->join('exhibition','exhibition.e_id = visitor.e_id');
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

  public function exhibitionreport(){
    $this->select('count(v_id) as footfall,e_name,c_name,visitor.e_id');
    $this->where('visitor.v_status','1'); 
    $this->groupBY('visitor.e_id');  
    $this->orderBY('visitor.e_id','DESC'); 
    $this->join('exhibition','exhibition.e_id = visitor.e_id','LEFT');  
    $this->join('companies','companies.c_id = exhibition.c_id','LEFT');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
      return $result;
    }  
    else{
      return 0;
    } 
  }

   public function visitor_count(){
    $this->select('count(v_id) as id');
    $this->where('v_status=',1);
    $query = $this->get()->getResultArray();
    if(count($query)!=0)
    {
      return $query[0]['id'];
    }  
    else{
      return 1;
    } 
  }
  
  public function exhibitionwisecountmembers($id)
  {
    $this->select('count(v_id) as id');
    $this->where('v_status=',1);
     $this->where('e_id=',$id);
    $query = $this->get()->getResultArray();
    if(count($query)!=0)
    {
      return $query[0]['id'];
    }  
    else{
      return 1;
    }
  }
}
