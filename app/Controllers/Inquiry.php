<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Inquiry extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);            
            $this->inquiry_model = new \App\Models\Inquiry_model(); 
            $this->guestlogin_model = new \App\Models\GuestLogin_model();   
            $this->country_model = new \App\Models\Country_model();   
            $this->inquiryremarks_model = new \App\Models\InquiryRemarks_model(); 
            $this->inquirysource_model = new \App\Models\Inquirysource_model();
            $this->inquiryjourney_model = new \App\Models\Inquiryjourney_model();
            $this->services_model = new \App\Models\Services_model();
            $this->visitor_model = new \App\Models\Visitor_model();
            $this->crm_model = new \App\Models\CrmOffice_model();
        }

        public function index()
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            // pre($isAdmin);
            // exit();
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Inquiry';
                $data['inquiry_list'] =  $this->inquiry_model->getWhere(array('i_status'=>'1'));
                // echo $this->inquiry_model->getLastQuery();
                // pre($data);
                // exit();
                $view = 'inquiry/viewinquiry';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function trashinquiry()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {            
                $data['title'] = 'Trash Inquiry';
                $data['inquiry_list'] = $this->inquiry_model->getWhere(array('i_status'=>'0'));
                // pre($data);
                // exit;
                $view = 'inquiry/trashinquiry';
                $this->admin($view,$data);
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }
        
        public function addinquiry()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            // pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Add Inquiry';               
                $data['inquirysource_list'] =  $this->inquirysource_model->getWhere(array('is_status'=>'1'));
                $data['services_list'] =  $this->services_model->getWhere(array('s_status'=>'1'));
                $data['country_list'] =  $this->country_model->getWhere(array());
                $data['staff_list'] = $this->crm_model->getStaff(true);
                $data['branches'] = $this->crm_model->getBranches(true);
                $data['inquiryjourney_list'] = $this->inquiryjourney_model->getWhere(array('ij_status'=>'1'));
                $vid = (int)$this->request->getGet('vid');
                $data['prefill_visitor'] = null;
                if ($vid > 0) {
                    $vRows = $this->visitor_model->getWhere(array('visitor.v_id' => $vid));
                    if (is_array($vRows) && count($vRows)) {
                        $data['prefill_visitor'] = $vRows[0];
                    }
                }
                // pre($data);
                // exit();
                $view = 'inquiry/addinquiry';           
                $this->admin($view,$data);             
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertinquiry()
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            // pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $record = $this->request->getPost();
                /*pre($record);
                exit;*/
                $services = '';

                $rules = [
                    'idate' => 'required|trim',
                    'iname'=>'required|trim',
                    'isdcode' => 'required|trim',
                    'imobile' => 'required|trim',
                    'iemail' => 'trim',
                    'isid'=>'required|trim',
                    'references'=>'trim',
                    'address'=>'trim',
                    'pincode'=>'trim',
                    'narration'=>'trim',
                    'status'=>'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                { 
                    if (array_key_exists('services',$record))
                    {
                      $services = implode(" , ",$record['services']);
                    }

                    $followUpDate = trim((string)($record['followupdate'] ?? '')) ?: date('Y-m-d',strtotime($record['idate'].'+ 3 days'));
                    $stageId = trim((string)($record['ijid'] ?? '')) ?: '1';
                    $insertinquirydata = array(
                        'i_date'=>$record['idate'],
                        'i_name'=>$record['iname'],
                        'i_isdcode'=>$record['isdcode'],
                        'i_mobile'=>$record['imobile'],
                        'i_email'=>$record['iemail'],                         
                        'i_services'=>$services, 
                        'is_id'=>$record['isid'],
                        'staff_id'=>(int)($record['staffid'] ?? 0),
                        'branch_id'=>(int)($record['branch_id'] ?? 0),
                        'i_reference'=>$record['references'],
                        'i_address'=>$record['address'],                         
                        'i_pincode'=>$record['pincode'],                    
                        'i_desc'=>$record['narration'],
                        'i_asked'=>trim((string)($record['iasked'] ?? '')),
                        'i_status'=>$record['status'], 
                        'i_followupdate'=>$followUpDate,                        
                        'ij_id'=>$stageId,
                       );
                    /*pre($insertinquirydata);
                    exit;*/
                    $res = $this->inquiry_model->inquiryinsert($insertinquirydata);
                    /*echo $this->inquiry_model->getLastQuery();
                    pre($res);
                    exit;*/
                    if($res): 

                        $inquiryremarks = array(
                        'i_id'=>$res,
                        'ij_id'=>'1',
                        'ir_date'=>$record['idate'],
                        'ir_description'=>'Inquiry For '.$record['narration'],
                        'ir_status'=>'1',
                        );
                        /*pre($inquiryremarks);
                        exit();*/
                        $this->inquiryremarks_model->inquiryremarksinsert($inquiryremarks);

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
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function editinquiry($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
              // pre($isAdmin);
              // exit();
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Inquiry';
                $inquirydata =  $this->inquiry_model->getWhere(array('i_id'=>$id));
                // echo $this->roles->getLastQuery();
                // exit;
                if(is_array($inquirydata)):
                    $data['inq'] = $inquirydata[0];
                    $data['inquirysource_list'] =  $this->inquirysource_model->getWhere(array('is_status'=>'1'));
                    $data['services_list'] =  $this->services_model->getWhere(array('s_status'=>'1'));
                    $data['country_list'] =  $this->country_model->getWhere(array());
                    $data['staff_list'] = $this->crm_model->getStaff(true);
                    $data['branches'] = $this->crm_model->getBranches(true);
                    $data['inquiryjourney_list'] = $this->inquiryjourney_model->getWhere(array('ij_status'=>'1'));                 
                    // pre($data);
                    // exit();
                    $view = 'inquiry/editinquiry';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'inquiry');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function updateinquiry($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $inquirydata = $this->inquiry_model->getWhere(array('i_id'=>$id));
               
                if(is_array($inquirydata)):

                    $record = $this->request->getPost();
                    /*pre($record);
                    exit;*/
                    $rules = [
                        'idate' => 'required|trim',
                        'iname'=>'required|trim',
                        'isdcode' => 'required|trim',
                        'imobile' => 'required|trim',
                        'iemail' => 'trim',
                        'isid'=>'required|trim',
                        'references'=>'trim',
                        'address'=>'trim',
                        'pincode'=>'trim',
                        'narration'=>'trim',
                        'status'=>'required|trim',
                    ];
                     
                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {   
                        $services = '';

                        if (array_key_exists('services',$record))
                        {
                          $services = implode(" , ",$record['services']);                           
                        }

                        $followUpDate = trim((string)($record['followupdate'] ?? '')) ?: $inquirydata[0]['i_followupdate'];
                        $stageId = trim((string)($record['ijid'] ?? '')) ?: ($inquirydata[0]['ij_id'] ?: '1');
                        $udpateinquirydata = array(
                            'i_date'=>$record['idate'],
                            'i_name'=>$record['iname'],
                            'i_isdcode'=>$record['isdcode'],
                            'i_mobile'=>$record['imobile'],
                            'i_email'=>$record['iemail'],                         
                            'i_services'=>$services, 
                            'is_id'=>$record['isid'],
                            'staff_id'=>(int)($record['staffid'] ?? $inquirydata[0]['staff_id']),
                            'branch_id'=>(int)($record['branch_id'] ?? ($inquirydata[0]['branch_id'] ?? 0)),
                            'i_reference'=>$record['references'],
                            'i_address'=>$record['address'],                         
                            'i_pincode'=>$record['pincode'],                    
                            'i_desc'=>$record['narration'],
                            'i_asked'=>trim((string)($record['iasked'] ?? '')),
                            'i_status'=>$record['status'], 
                            'i_followupdate'=>$followUpDate,                        
                            'ij_id'=>$stageId,
                            );
                            /*pre($udpateinquirydata);
                            exit(); */                      
                            $res = $this->inquiry_model->inquiryupdate($id,$udpateinquirydata);
                            // echo $this->inquiry_model->getLASTQUERY();
                            // exit;
                            if($res):
                                $inquiryremarksupdate = array(
                                    'i_id'=>$id,     
                                    'ij_id'=>$stageId,
                                    'ir_date'=>$record['idate'],
                                    'ir_description'=>'Updated Inquiry: '.($record['iasked'] ?? $record['narration']),
                                    'ir_status'=>'1',
                                );  
                                // pre($inquiryremarksupdate);
                                // exit();
                               $this->inquiryremarks_model->inquiryremarksinsert($inquiryremarksupdate);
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
                    return redirect()->to(base_url().'/inquiry');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        //inquiry journey As Status View
        public function inquiryjourney($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            // pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $inquiry =  $this->inquiry_model->getWhere(array('i_status'=>'1','i_id'=>$id));
                /*echo $this->inquiry_model->getLastQuery();
                pre($inquiry);
                exit;*/
                if(is_array($inquiry)):
                    $data['title'] = $inquiry[0]['i_name'].' Inquiry History';
                    $data['inq'] = $inquiry[0];
                    $data['inquiry'] = $this->inquiry_model->getWhere(array('inquiry.i_id'=>'1','i_status'=>'1'));
                    $data['inquirysource_list'] =  $this->inquirysource_model->getWhere(array('is_status'=>'1'));
                    $data['services_list'] =  $this->services_model->getWhere(array('s_status'=>'1'));
                    $data['inquiry_journey'] =  $this->inquiryjourney_model->getWhere(array('ij_status'=>'1'));
                    $data['inquiry_remarks'] =  $this->inquiryremarks_model->getWhere(array('ir_status'=>'1','inquiryremarks.i_id'=>$id));
                    $data['country_list'] =  $this->country_model->getWhere(array());   
                    /*pre($data);
                    exit;*/
                    $view = 'inquiry/inquiryjourney';
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'inquiry');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        //inquiry remarks 
        public function viewinquirystatus($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $inquiry =  $this->inquiry_model->getWhere(array('i_status'=>'1','i_id'=>$id));
                if(is_array($inquiry)):
                    $data['title'] = $inquiry[0]['i_name'].' Inquiry History';
                    $data['inq'] = $inquiry[0];
                    $data['inquiry_remarks'] =  $this->inquiryremarks_model->getWhere(array('ir_status'=>'1'));
                    $data['inquiry_journey'] =  $this->inquiryjourney_model->getWhere(array('ij_status'=>'1'));
                    // pre($data);
                    // exit;
                    $view = 'inquiry/viewinquirystatus';
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'/inquiry');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertinquirystatus($id)
        {        
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             // $this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $inquiry =  $this->inquiry_model->getWhere(array('i_status'=>'1','i_id'=>$id));
                /*pre($inquiry);
                echo $this->inquiry_model->getLastQuery();
                exit;*/
                if(is_array($inquiry)):

                        $record = $this->request->getPost();
                        /*pre($record);
                        exit;*/
                        $rules = [
                            'date' => 'required|trim',
                            'ijid' => 'required|trim',
                            'remark' => 'required|trim',
                        ];

                        if (!$this->validate($rules))
                        {
                            return json_encode($this->validator->getErrors());
                        }
                        else
                        { 
                            $updateinquirystatusdata = array(
                            'i_id'=>$id,
                            'ij_id'=>esc($record['ijid']),   
                            'ir_date'=>esc($record['date']),
                            'ir_description'=>esc($record['remark']),
                            'ir_status'=>'1',
                            );
                            /*pre($updateinquirystatusdata);
                            exit;*/
                            $res = $this->inquiryremarks_model->inquiryremarksinsert($updateinquirystatusdata);
                            //  pre($res);
                            //  echo $this->inquiryremarks_model->getLastQuery();
                            // exit;
                            $updateinquirydata = array(                            
                            'ij_id'=>esc($record['ijid']),                                                                                 
                            );
                            $response = $this->inquiry_model->inquiryupdate($id,$updateinquirydata);
                            // pre($response);
                            // echo $this->inquiry_model->getLastQuery();
                            // exit;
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
                    return redirect()->to(base_url().'inquiry');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

      





    }
?>

       
        
        
       
       
        