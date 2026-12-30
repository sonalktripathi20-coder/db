<?php
namespace App\Models;

use CodeIgniter\Model;

class Visitor_model extends Model
{
  protected $table = 'visitor';
  protected $allowedFields = ['v_id','bc_id','e_id','branch_id','v_sid','v_name','v_companyname','v_isdcode','v_mobile','v_email','v_services','v_requirement','v_meet_person','v_chaptername','v_addedBy','v_addedId','v_addedDate','v_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->select('visitor.*,bc_name,e_name,e_msg1,c_name,branches.b_name');
    $this->where($condition); 
    $this->orderBY('v_id','DESC');
    $this->join('businesscategory','businesscategory.bc_id = visitor.bc_id','left');
    $this->join('exhibition','exhibition.e_id = visitor.e_id','left');
    $this->join('companies','companies.c_id = exhibition.c_id','left');
    $this->join('branches','branches.b_id = visitor.branch_id','left');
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
      $this->join('businesscategory','businesscategory.bc_id = visitor.bc_id','left');
      $this->join('exhibition','exhibition.e_id = visitor.e_id','left');
      $this->join('companies','companies.c_id = exhibition.c_id','left');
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
      return 0;
    }
  }

  public function today_visitor_count()
  {
    $this->select('count(v_id) as cnt');
    $this->where('v_status', 1);
    $this->where('DATE(v_addedDate)', date('Y-m-d'));
    $query = $this->get()->getResultArray();
    return count($query) ? (int)$query[0]['cnt'] : 0;
  }

  public function category_breakdown($limit = 6)
  {
    $this->select("COALESCE(NULLIF(bc_name, ''), 'Uncategorized') as bc_name, COUNT(v_id) as total");
    $this->where('visitor.v_status', '1');
    $this->join('businesscategory', 'businesscategory.bc_id = visitor.bc_id', 'left');
    $this->groupBy('visitor.bc_id');
    $this->orderBy('total', 'DESC');
    $this->limit($limit);
    return $this->get()->getResultArray();
  }

  public function recent_visitors($limit = 6)
  {
    $this->select('visitor.*, bc_name, e_name, e_msg1, c_name');
    $this->where('visitor.v_status', '1');
    $this->join('businesscategory', 'businesscategory.bc_id = visitor.bc_id', 'left');
    $this->join('exhibition', 'exhibition.e_id = visitor.e_id', 'left');
    $this->join('companies', 'companies.c_id = exhibition.c_id', 'left');
    $this->orderBy('v_id', 'DESC');
    $this->limit($limit);
    return $this->get()->getResultArray();
  }

  public function find_duplicate_mobile($e_id, $mobile)
  {
    $digits = preg_replace('/\D+/', '', (string)$mobile);
    if (strlen($digits) < 7) {
      return null;
    }
    $this->select('v_id, v_name, v_companyname, v_mobile, v_isdcode');
    $this->where('e_id', $e_id);
    $this->where('v_status', '1');
    $this->where('v_mobile', $digits);
    $this->orderBy('v_id', 'DESC');
    $res = $this->get()->getResultArray();
    return count($res) ? $res[0] : null;
  }
}
