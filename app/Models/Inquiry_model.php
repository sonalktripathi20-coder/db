<?php
namespace App\Models;

use CodeIgniter\Model;

class Inquiry_model extends Model
{
  protected $table = 'inquiry';
  protected $allowedFields = ['i_id','ij_id','is_id','staff_id','branch_id','i_date','i_name','i_isdcode','i_mobile','i_email','i_address','i_pincode','i_desc','i_asked','i_services','i_reference','i_followupdate','i_status'];

  protected function initialize()
  {
  }

  public function getWhere($condition)
  {
    $this->select('inquiry.*,ij_name,is_name,s_name,staff.st_name,staff.st_mobile,staff.st_email,branches.b_name');
    $this->where($condition);
    $this->orderBY('i_id','DESC');    
    $this->join('inquiryjourney','inquiryjourney.ij_id=inquiry.ij_id','left');     
    $this->join('inquirysource','inquirysource.is_id=inquiry.is_id','left'); 
    $this->join('services','services.s_id=inquiry.i_services','left');
    $this->join('staff','staff.st_id=inquiry.staff_id','left');
    $this->join('branches','branches.b_id=inquiry.branch_id','left');
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
      return $result;
    }  
    else{
      return 0;
    }
  }

  public function inquiryinsert($insertdata)
  {
    $this->set($insertdata);
    $this->insert();
    return $this->insertID();
  }

  public function inquiryupdate($id,$udpatedata)
  {    
    $this->where('i_id', $id);
    $this->set($udpatedata);
    return $this->update();
  }

  public function inquiryreportlist($fdate,$ldate,$ijid)
  {
      $this->select('inquiry.*,ij_name,is_name,s_name,staff.st_name');
      if($ijid!='all')
      {          
      $this->where('inquiryjourney.ij_id',$ijid);   
      }  
      $this->where('inquiry.i_status', '1');
      $this->where('inquiry.i_date>=',$fdate);
      $this->where('inquiry.i_date<=',$ldate);  
      $this->join('inquiryjourney','inquiryjourney.ij_id=inquiry.ij_id','left');     
      $this->join('inquirysource','inquirysource.is_id=inquiry.is_id','left'); 
      $this->join('services','services.s_id=inquiry.i_services','left'); 
      $this->join('staff','staff.st_id=inquiry.staff_id','left');
      $result = $this->get()->getResultArray();
      if(count($result)!=0)
      {
        return $result;
      }  
      else{
        return 0;
      }
  }

   public function inquiry_count(){
    $this->select('count(i_id) as id');
    $this->where('i_status=',1);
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
