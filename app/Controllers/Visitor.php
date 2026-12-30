<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Visitor extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
        $this->visitor_model = new \App\Models\Visitor_model();  
        $this->businesscategory_model = new \App\Models\BusinessCategory_model();     
        $this->exhibition_model = new \App\Models\Exhibition_model();
        $this->services_model = new \App\Models\Services_model(); 
        $this->companies_model = new \App\Models\Companies_model();   
        $this->country_model = new \App\Models\Country_model();
        $this->crm_model = new \App\Models\CrmOffice_model();
    }

    public function checkduplicate($id)
    {
        $session = \Config\Services::session();
        if (empty($session->get('isAdmin')) && empty($session->get('isGuest'))) {
            return $this->response->setJSON(['duplicate' => false]);
        }
        $mobile = $this->request->getPost('mobile') ?? $this->request->getGet('mobile');
        $match = $this->visitor_model->find_duplicate_mobile($id, $mobile);
        return $this->response->setJSON([
            'duplicate' => !empty($match),
            'visitor' => $match
        ]);
    }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Visitor by Exhibition';
                $exhibition = $this->exhibition_model->exhibitiondetails();
                if(is_array($exhibition)):
                    for ($i=0; $i <count($exhibition); $i++) { 
                        $count = $this->visitor_model->exhibitionwisecountmembers($exhibition[$i]['e_id']);                   
                        $exhibition[$i]['footfall'] = $count;                   
                    }
                endif;
                $data['exhibition_list'] = $exhibition;
                $view = 'visitor/viewexhibition';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function viewvisitors($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $exhibition =  $this->exhibition_model->getWhere(array('e_id'=>$id));
                /*echo $this->staff_model->getLastQuery();
                pre($batchdetails);
                exit;*/
                if(is_array($exhibition)):
                    $data['title'] = 'View Visitor';
                    $data['e'] = $exhibition[0];
                    $data['visitors_list'] = $this->visitor_model->getWhere(array('visitor.e_id'=>$id,'v_status'=>'1'));
                    /*echo $this->staffdocument_model->getLastQuery();
                    pre($data);
                    exit;*/
                    $view = 'visitor/viewvisitors';
                    $this->admin($view,$data);
                else:

                return redirect()->to(base_url());
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function addvisitor($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $exhibition =  $this->exhibition_model->getWhere(array('e_id'=>$id));
                /*echo $this->staff_model->getLastQuery();
                pre($batchdetails);
                exit;*/
                if(is_array($exhibition)):
                    $data['title'] = 'Add Visitor';
                    $data['e'] = $exhibition[0];
                    $data['businesscategory_list'] = $this->businesscategory_model->getWhere(array('bc_status'=>'1'));          
                    $data['services_list'] = $this->services_model->getWhere(array('s_status'=>'1'));
                    $data['country_list'] =  $this->country_model->getWhere(array());
                    $data['branches'] = $this->crm_model->getBranches(true);
                    $data['staff_list'] = $this->crm_model->getStaff(true);
                    /*echo $this->staffdocument_model->getLastQuery();
                    pre($data);
                    exit;*/
                    $view = 'visitor/addvisitor';
                    $this->admin($view,$data);
                else:
                return redirect()->to(base_url());
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }
        
        public function insertvisitor($id)
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            // pre($isAdmin);exit;

            if(!empty($isAdmin))
            {   
                $exhibition =  $this->exhibition_model->getWhere(array('e_id'=>$id));
                /*pre($exhibition);
                exit;
                */
                $record = $this->request->getPost();
              
                if(($record['bcid'] ?? '') == 'Others')
                {
                    $rules = [
                    'name' => 'required|trim',
                    'isdcode' => 'required|trim',                    
                    'mobile' => 'required|trim',                    
                    'others'=>'required|trim',      
                    'email' => 'trim',
                    'companyname' => 'required|trim',
                    'bcid' => 'trim',
                    'chaptername' => 'trim',
                    'requirement' => 'trim',
                    'vstatus' => 'required|trim',             
                    ];
                }
                else{
                    $rules = [
                    'name' => 'required|trim',
                    'isdcode' => 'required|trim',                    
                    'mobile' => 'required|trim',
                    'email' => 'trim',
                    'companyname' => 'required|trim',
                    'bcid' => 'trim',
                    'chaptername' => 'trim',
                    'requirement' => 'trim',
                    'vstatus' => 'required|trim',               
                    ];
                }
                /*pre($rules);
                  exit;*/
                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                {       
                    $service = '';
                    $services_name = array();
                    $servicesname = '';
                    $category = '';
                    if (array_key_exists('service',$record))
                    {
                        $service = implode(",",$record['service']);
                        for ($i=0; $i <count($record['service']) ; $i++) { 
                            $services_name[$i] =  $this->services_model->getservicesname($record['service'][$i]);
                        }   
                        $servicesname = implode(" , ",$services_name);
                    }
                    if(($record['bcid'] ?? '') == 'Others')
                    {
                        $insertbusinesscategorydata = array(    
                        'bc_name'=>$record['others'],
                        'bc_status'=>'1',                       
                      );
                      $category = $this->businesscategory_model->businesscategoryinsert($insertbusinesscategorydata);
                    }
                    else{
                        $category = $record['bcid'] ?? '';
                    }
                    $insertvisitorsdata = array(
                        'e_id'=>$id,
                        'v_name'=>$record['name'],                      
                        'v_isdcode'=>$record['isdcode'],
                        'v_mobile'=>$record['mobile'],
                        'v_email'=>$record['email'],
                        'v_companyname'=>$record['companyname'],
                        'v_sid'=>$service,
                        'v_services'=>$servicesname,
                        'bc_id'=>$category,
                        'v_chaptername'=>$record['chaptername'],
                        'v_requirement'=>$record['requirement'],
                        'v_meet_person'=>trim((string)($record['meetperson'] ?? '')),
                        'branch_id'=>(int)($record['branch_id'] ?? 0),
                        'v_status'=>$record['vstatus'],
                        'v_addedDate'=>date('Y-m-d'),
                        'v_addedId'=>$exhibition[0]['c_id'],
                        'v_addedBy'=>'admin',                        
                    );
                
                    $res = $this->visitor_model->visitorinsert($insertvisitorsdata);
                    if($res): 
                        $data['result'] = 'success';
                        $data['v_id'] = $res;
                        $data['exhibition_name'] = $exhibition[0]['e_name'];
                        $data['message1'] = $exhibition[0]['e_msg1'];
                        $data['message2'] = $exhibition[0]['e_msg2'];
                        $data['message3'] = $exhibition[0]['e_msg3'];
                        $json = json_encode($data);
                        echo $json;
                        exit;
                    else:
                        $data['result'] = 'fail';
                        $json = json_encode($data);
                        echo $json;
                        exit;
                    endif;
                }
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function editvisitor($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
          // pre($isAdmin);
          // exit();
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Visitors';
                $visitorsdata =  $this->visitor_model->getWhere(array('v_id'=>$id));
                // echo $this->roles->getLastQuery();
                // exit;
                if(is_array($visitorsdata)):
                    $data['v'] = $visitorsdata[0];
                    $data['businesscategory_list'] = $this->businesscategory_model->getWhere(array('bc_status'=>'1'));          
                    $data['services_list'] = $this->services_model->getWhere(array('s_status'=>'1'));
                    $data['country_list'] =  $this->country_model->getWhere(array());
                    $data['branches'] = $this->crm_model->getBranches(true);
                    $data['staff_list'] = $this->crm_model->getStaff(true); 
                    /*pre($data);
                    exit();*/
                    $view = 'visitor/editvisitor';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'visitor');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

         public function updatevisitor($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $visitorsdata =  $this->visitor_model->getWhere(array('v_id'=>$id));               
                if(is_array($visitorsdata)):
                    $record = $this->request->getPost();
                    /*pre($record);
                    exit;*/
                    if($record['bcid'] == 'Others')
                    {
                        $rules = [
                        'name' => 'required|trim',
                        'isdcode' => 'required|trim',                    
                        'mobile' => 'required|trim',                    
                        'others'=>'required|trim',      
                        'email' => 'trim',
                        'companyname' => 'required|trim',
                        'bcid' => 'trim',
                        'chaptername' => 'trim',
                        'requirement' => 'trim',
                        'vstatus' => 'required|trim',             
                        ];
                    }
                    else{
                        $rules = [
                        'name' => 'required|trim',
                        'isdcode' => 'required|trim',                    
                        'mobile' => 'required|trim',
                        'email' => 'trim',
                        'companyname' => 'required|trim',
                        'bcid' => 'trim',
                        'chaptername' => 'trim',
                        'requirement' => 'trim',
                        'vstatus' => 'required|trim',               
                        ];
                    }
                    
                     
                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {       $category = '';
                            $service = '';
                            $services_name = array();
                            $servicesname = '';

                            if (array_key_exists('service',$record))
                            {
                                $service = implode(",",$record['service']);
                                for ($i=0; $i <count($record['service']) ; $i++) { 
                                    $services_name[$i] =  $this->services_model->getservicesname($record['service'][$i]);
                                }   
                                $servicesname = implode(" , ",$services_name);
                            }  

                            if($record['bcid'] == 'Others')
                            {
                                $insertbusinesscategorydata = array(    
                                'bc_name'=>$record['others'],
                                'bc_status'=>'1',                       
                              );
                              $category = $this->businesscategory_model->businesscategoryinsert($insertbusinesscategorydata);
                            }
                            else{
                                $category = $record['bcid'];
                            } 

                            $updatevisitorsdata = array(                               
                                'v_name'=>$record['name'],                      
                                'v_isdcode'=>$record['isdcode'],
                                'v_mobile'=>$record['mobile'],
                                'v_email'=>$record['email'],
                                'v_companyname'=>$record['companyname'],
                                'v_sid'=>$service,
                                'v_services'=>$servicesname,
                                'bc_id'=>$category,
                                'v_chaptername'=>$record['chaptername'],
                                'v_requirement'=>$record['requirement'],
                                'v_status'=>$record['vstatus'],
                                'v_addedDate'=>date('Y-m-d'),                                
                              );
                            /*pre($updatevisitorsdata);
                            exit(); */                          
                            $res = $this->visitor_model->visitorupdate($id,$updatevisitorsdata);
                            /*echo $this->roles->getLASTQUERY();
                            exit;*/
                            if($res):                           
                                $data['result'] = 'success';
                                $json = json_encode($data);
                                echo $json;
                                exit;
                            else:
                                $data['result'] = 'fail';
                                $json = json_encode($data);
                                echo $json;
                                exit;
                            endif;
                    }
                else:
                    return redirect()->to(base_url().'visitors');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function trashvisitor($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $exhibition =  $this->exhibition_model->getWhere(array('e_id'=>$id));
                /*echo $this->staff_model->getLastQuery();
                pre($batchdetails);
                exit;*/
                if(is_array($exhibition)):
                    $data['title'] = 'Trash Visitor';
                    $data['e'] = $exhibition[0];
                    $data['visitors_list'] = $this->visitor_model->getWhere(array('e_id'=>$id,'v_status'=>'0'));
                    /*echo $this->staffdocument_model->getLastQuery();
                    pre($data);
                    exit;*/
                    $view = 'visitor/trashvisitor';
                    $this->admin($view,$data);
                else:

                return redirect()->to(base_url());
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }
        

    }
?>