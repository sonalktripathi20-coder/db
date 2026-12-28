<?php
namespace App\Models;

use CodeIgniter\Model;

class GuestLogin_model extends Model
{
  protected $table = 'guestlogin';
  protected $allowedFields = ['gl_id','gl_eid','gl_exname','gl_name','gl_isdcode','gl_mobile','gl_email','gl_password','gl_status'];

           
  protected function initialize()
  {
  }

  public function getWhere($condition){
    $this->where($condition);
    $this->orderBY('gl_id','ASC');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
    	return $result;
    }  
    else{
    	return 0;
    }
  }

  public function guestlogininsert($insert)
  {
    $this->set($insert);
    $this->insert();
    return $this->insertID();
  } 

  public function guestloginupdate($id,$udpatedata)
  {    
    $this->where('gl_id', $id);
    $this->set($udpatedata);
    return $this->update(); 
  }
    
  public function exhibitioncount()
  {
    $this->select('count(gl_eid) as footfall,gl_eid,gl_exname');
    $this->where('guestlogin.gl_status','1'); 
    $this->groupBY('guestlogin.gl_eid');  
    $this->orderBY('guestlogin.gl_eid','DESC'); 
    $this->join('exhibition','exhibition.e_id = guestlogin.gl_eid');      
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
