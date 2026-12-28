<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Guest extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
            $this->country_model = new \App\Models\Country_model();
            $this->exhibition_model = new \App\Models\Exhibition_model();                       
            $this->guestlogin_model = new \App\Models\GuestLogin_model();                       
        }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            // pre($isAdmin);
            // exit();
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Exhibition GuestLogin';
                $data['guestlogin_list'] = $this->guestlogin_model->getWhere(array('gl_status'=>'1'));
                /*pre($data['visitors_list']);
                exit();*/
                $view = 'guests/viewguestlogin';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

       
        public function addguestlogin()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {               
                $data['title'] = 'Add GuestLogin';
                $data['country_list'] =  $this->country_model->getWhere(array()); 
                $data['exhibition_list'] = $this->exhibition_model->getWhere(array('e_status'=>'1'));   
                /*echo $this->staffdocument_model->getLastQuery();
                pre($data);
                exit;*/
                $view = 'guests/addguestlogin';
                $this->admin($view,$data);               
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }
        
        public function insertguestlogin()
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            // pre($isAdmin);exit;

            if(!empty($isAdmin))
            {   
                $record = $this->request->getPost();
              
                $rules = [
                    'name'=>'required|trim',
                    'isdcode' => 'required|trim',                    
                    'mobile' => 'required|trim',                    
                    'email'=>'trim',
                    'password'=>'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                {    
                    $exhibition = '';
                    $exhibition_name = array();
                    $exhibitionname = '';
                    if (array_key_exists('eid',$record))
                    {
                      $exhibition = implode(",",$record['eid']);
                      for ($i=0; $i <count($record['eid']) ; $i++) { 
                          $exhibition_name[$i] =  $this->exhibition_model->getexhibitionname($record['eid'][$i]);
                       

                      }
                      $exhibitionname = implode(" , ",$exhibition_name);
                    }
                    $insertguestlogindata = array(
                        'gl_eid'=>$exhibition,
                        'gl_exname'=>$exhibitionname,
                        'gl_name'=>$record['name'],                      
                        'gl_isdcode'=>$record['isdcode'],
                        'gl_mobile'=>$record['mobile'],   
                        'gl_email'=>$record['email'],
                        'gl_password'=>sha1($record['password']),
                        'gl_status'=>'1',
                    );
                    $res = $this->guestlogin_model->guestlogininsert($insertguestlogindata);
                    /*echo $this->visitors_model->getLastQuery();
                    pre($res);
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
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function editguestlogin($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
          // pre($isAdmin);
          // exit();
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit GuestLogin';
                $guestlogindata =  $this->guestlogin_model->getWhere(array('gl_id'=>$id));
                // echo $this->roles->getLastQuery();
                // exit;
                if(is_array($guestlogindata)):
                    $data['gl'] = $guestlogindata[0];
                    $data['country_list'] =  $this->country_model->getWhere(array());    
                    $data['exhibition_list'] = $this->exhibition_model->getWhere(array('e_status'=>'1')); 
                    /*pre($data);
                    exit();*/
                    $view = 'guests/editguestlogin';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'guests');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function updateguestlogin($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $guestlogindata =  $this->guestlogin_model->getWhere(array('gl_id'=>$id));               
                if(is_array($guestlogindata)):
                    $record = $this->request->getPost();
                    // pre($record);
                    //  exit;
                    $rules = [
                        'name'=>'required|trim',
                        'isdcode' => 'required|trim',                    
                        'mobile' => 'required|trim',                    
                        'email'=>'required|trim',
                        'status'=>'required|trim',
                    ];
                     
                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {   
                        $exhibition = '';
                        $exhibition_name = array();
                        $exhibitionname = '';
                        if (array_key_exists('eid',$record))
                        {
                          $exhibition = implode(",",$record['eid']);
                          for ($i=0; $i <count($record['eid']) ; $i++) { 
                              $exhibition_name[$i] =  $this->exhibition_model->getexhibitionname($record['eid'][$i]);
                          }
                          $exhibitionname = implode(" , ",$exhibition_name);
                        }

                        $updateguestlogindata = array(    
                            'gl_eid'=>$exhibition,
                            'gl_exname'=>$exhibitionname,                    
                            'gl_name'=>$record['name'],                      
                            'gl_isdcode'=>$record['isdcode'],
                            'gl_mobile'=>$record['mobile'],   
                            'gl_email'=>$record['email'],
                            'gl_status'=>$record['status'],
                          );
                        /*pre($updateguestlogindata);
                        exit();  */                    
                        $res = $this->guestlogin_model->guestloginupdate($id,$updateguestlogindata);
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
                    return redirect()->to(base_url().'guests');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function trashguestlogin()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {              
                $data['title'] = 'Exhibition GuestLogin';
                $data['guestlogin_list'] = $this->guestlogin_model->getWhere(array('gl_status'=>'0'));
                /*echo $this->staffdocument_model->getLastQuery();
                pre($data);
                exit;*/
                $view = 'guests/trashguestlogin';
                $this->admin($view,$data);                
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function changepasswordguestlogin($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
          // pre($isAdmin);
          // exit();
            if(!empty($isAdmin))
            {
                $data['title'] = 'Change Password GuestLogin';
                $guestlogindata =  $this->guestlogin_model->getWhere(array('gl_id'=>$id));
                // echo $this->roles->getLastQuery();
                // exit;
                if(is_array($guestlogindata)):
                    $data['gl'] = $guestlogindata[0];                    
                    /*pre($data);
                    exit();*/
                    $view = 'guests/changepasswordguest';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'guests');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function updatepasswordguest($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $guestlogindata =  $this->guestlogin_model->getWhere(array('gl_id'=>$id));               
                if(is_array($guestlogindata)):
                    $record = $this->request->getPost();
                    // pre($record);
                    // exit;
                    $rules = [
                        'newpassword'=>'required|trim',  
                        'confirmpassword'=>'required|trim|matches[newpassword]',                     
                    ];

                     
                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {   
                        $updateguestlogindata = array(    
                            'gl_password'=>sha1($record['newpassword']),
                            'gl_status'=>'1',
                          );
                        /*pre($updateguestlogindata);
                        exit();  */                    
                        $res = $this->guestlogin_model->guestloginupdate($id,$updateguestlogindata);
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
                    return redirect()->to(base_url().'guests');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

    }
?>

       
        
        
       
       
        