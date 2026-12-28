<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use Psr\Log\LoggerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Guestlogin extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);
        $this->guestlogin_model = new \App\Models\GuestLogin_model();
        $this->visitor_model = new \App\Models\Visitor_model();  
        $this->businesscategory_model = new \App\Models\BusinessCategory_model();     
        $this->exhibition_model = new \App\Models\Exhibition_model();
        $this->services_model = new \App\Models\Services_model(); 
        $this->companies_model = new \App\Models\Companies_model();   
        $this->country_model = new \App\Models\Country_model();
    }

    public function index()
    {
        $session = \Config\Services::session();
        $isGuest = $session->get('isGuest');
        if (!empty($isGuest)) {
            return redirect()->to(base_url().'guestdashboard');
        }
        else{
            $data['title'] = 'Guest Login';
            $view = 'guestlogin';
            $this->guestlogin($view,$data);
        }
    }

    public function loginguest()
    {
        $record = $this->request->getPost();
        if ($this->request->getPost('isAjax')=='1') {
            $rules = [
            'username' => 'required',
            'userpassword' => 'required'
            ];

            if (!$this->validate($rules)) {
                return json_encode($this->validator->getErrors());
            }
            else{
                $session = \Config\Services::session();
                $conditionArray = array('gl_mobile'=>strtolower($record['username']),'gl_password'=>$record['userpassword'],'gl_status'=>'1');
                $logindata = $this->guestlogin_model->getWhere($conditionArray);
                /*echo $this->guestlogin_model->getLastQuery();
                exit();*/
                if(!empty($logindata) && is_array($logindata)):
                    $guestSession = array(
                        'isGuest' => 1,
                        'userid' => $logindata[0]['gl_id'],
                        'exhibition' => $logindata[0]['gl_eid'],
                        'guestStatus'=> $logindata[0]['gl_status'],
                        'guestName'=>strtolower($logindata[0]['gl_name']),
                      );
                    /*pre($guestSession);
                    echo $this->guestlogin_model->getLastQuery();
                    exit();*/
                    $session->set($guestSession);
                    echo 1;
                else:
                    echo 2;
                endif;
            }

        }
    }

    public function guestdashboard()
    {
        $session = \Config\Services::session();
        $isGuest = $session->get('isGuest');
        // $this->pre($isAdmin);exit;
        if(!empty($isGuest))
        {   
            $data['title'] = 'Guest Dashboard';
           
            /*echo $this->guestlogin_model->getLastQuery();
            pre($data);
            exit();*/
            $view = 'guest/guestdashboard';
            $this->guest($view,$data);
        }
        else
        {
            return redirect()->to(base_url().'guestlogin');
        }
    }

    public function guestlogout()
    {
        $session = \Config\Services::session();
        $isGuest = $session->get('isGuest');
        // $this->pre($isAdmin);exit;
        if(!empty($isGuest))
        {
            $guestSession = array('isGuest','userid','exhibition','guestStatus','guestName');
            $session->destroy($guestSession);
            return redirect()->to(base_url().'guestlogin');
        }
        else
        {
            return redirect()->to(base_url().'guestdashboard');
        }
    }

    //exhibitions
    public function guestexhibitions()    
    {
        $session = \Config\Services::session();
        $isGuest = $session->get('isGuest');        
        if(!empty($isGuest))
        {         
            $data['title'] = 'View Exhibition'; 
            $exhibitonaccess = $this->exhibition_model->guestaccess($session->get('exhibition'));
            if(is_array($exhibitonaccess)):
                $data['exhibition'] = $exhibitonaccess;
                /*pre($exhibitonaccess);
                exit();*/
                $view = 'guest/guestexhibitions';           
                $this->guest($view,$data); 
            else:
                return redirect()->to(base_url().'guest');
            endif;          
        }
        else
        {
            return redirect()->to(base_url().'/');
        }
    }

    //visitor
    public function guestvisitors($id)    
    {
        $session = \Config\Services::session();
        $isGuest = $session->get('isGuest');        
        if(!empty($isGuest))
        {           
            $data['title'] = 'View Visitor ';          
            $exhibitonaccess = $this->exhibition_model->guestaccess($session->get('exhibition'));           
            /*pre($exhibitonaccess);
            echo $this->exhibition_model->getLastQuery();
            exit();*/
            if(is_array($exhibitonaccess)):
                $data['e'] = $exhibitonaccess[0]; 
                $data['visitor_list'] = $this->visitor_model->getWhere(array('v_status'=>'1','visitor.e_id' =>$id,'v_addedId'=>$session->get('userid'),'v_addedBy'=>'guest'));
                /*echo $this->visitor_model->getLastQuery();
                pre($data);
                exit();*/
                $view = 'guest/guestvisitors';           
                $this->guest($view,$data);
            else:
                return redirect()->to(base_url().'guest');
            endif;
        }
        else
        {
            return redirect()->to(base_url().'/');
        }
    }

    public function addguestvisitor($id)    
    {
        $session = \Config\Services::session();
        $isGuest = $session->get('isGuest');        
        if(!empty($isGuest))
        {           
            $data['title'] = 'View Visitor ';          
            $exhibitonaccess = $this->exhibition_model->guestaccess($session->get('exhibition'));           
            /*pre($exhibitonaccess);
            echo $this->exhibition_model->getLastQuery();
            exit();*/
            if(is_array($exhibitonaccess)):
                $data['e'] = $exhibitonaccess[0]; 
                $data['businesscategory_list'] = $this->businesscategory_model->getWhere(array('bc_status'=>'1'));          
                $data['services_list'] = $this->services_model->getWhere(array('s_status'=>'1'));
                $data['country_list'] =  $this->country_model->getWhere(array()); 
                // echo $this->visitor_model->getLastQuery();
                // pre($data);
                // exit();
                $view = 'guest/addguestvisitor';           
                $this->guest($view,$data);
            else:
                return redirect()->to(base_url().'guest');
            endif;
        }
        else
        {
            return redirect()->to(base_url().'/');
        }
    }   

    public function insertguestvisitor($id)
    {   
        $session = \Config\Services::session();
        $isGuest = $session->get('isGuest');
        // pre($isAdmin);exit;

        if(!empty($isGuest))
        {   
            $exhibitonaccess = $this->exhibition_model->guestaccess($id);
            /*echo $this->exhibition_model->getLastQuery();
            pre($exhibitonaccess);
            exit();*/
            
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
                    $insertvisitorsdata = array(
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
                        'e_id'=>$exhibitonaccess[0]['e_id'],
                        'v_addedDate'=>date('Y-m-d'),
                        'v_addedId'=>$session->get('userid'),
                        'v_addedBy'=>$session->get('guestName'),                       
                    );
                /*pre($insertvisitorsdata);
                exit;*/
                $res = $this->visitor_model->visitorinsert($insertvisitorsdata);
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



}
?>