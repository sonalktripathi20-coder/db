<?php
namespace App\Models;

use CodeIgniter\Model;

class InquiryRemarks_model extends Model
{
  protected $table = 'inquiryremarks';
  protected $allowedFields = ['ir_id','i_id','ij_id','ir_date','ir_description','ir_status'];
               
  protected function initialize()
  {
  }

  public function getWhere($condition)
  {
    $this->select('inquiryremarks.*,i_name,ij_name');
    $this->where($condition);
    $this->orderBY('ir_id','ASC');
    $this->join('inquiry','inquiry.i_id = inquiryremarks.i_id');
    $this->join('inquiryjourney','inquiryjourney.ij_id=inquiryremarks.ij_id');       
    $result = $this->get()->getResultArray();
    if(count($result)!=0)
    {
      return $result;
    }  
    else{
      return 0;
    }
  }

  public function inquiryremarksinsert($insertdata)
  {
    $this->set($insertdata);
    $this->insert();
    return $this->insertID();
  }

  public function inquiryremarksupdate($id,$updatedata)
  {
    $this->where('ir_id',$id);
    $this->set($updatedata);
    return $this->update();
  }
}
