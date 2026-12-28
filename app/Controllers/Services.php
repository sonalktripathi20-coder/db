<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Services extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
            $this->services_model = new \App\Models\Services_model();                   
        }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Services';
                $data['services_list'] = $this->services_model->getWhere(array('s_status'=>'1'));
                /*pre($data);
                exit();*/
                $view = 'services/viewservices';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function trashservices()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {            
                $data['title'] = 'Trash Services';
                $data['services_list'] = $this->services_model->getWhere(array('s_status'=>'0'));
                $view = 'services/trashservices';
                $this->admin($view,$data);
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function addservices()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             // $this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Add Services';              
                $view = 'services/addservices';          
                $this->admin($view,$data);             
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertservices()
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $record = $this->request->getPost();
                $rules = [
                    'sname' => 'required|trim',
                    'sstatus' => 'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                { 
                    $insertservices = array(   
                        's_name'=>$record['sname'],
                        's_status'=>$record['sstatus'],                       
                      );

                    // $this->pre($insertproducttype);
                    // exit;
                    $res = $this->services_model->servicesinsert($insertservices);
                    //  $this->pre($res);
                    // exit();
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

        public function editservices($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Services';
                $servicesdata =  $this->services_model->getWhere(array('s_id'=>$id));
                /*echo $this->coursetype_model->getLastQuery();
                exit;*/
                if(is_array($servicesdata)):
                    $data['s'] = $servicesdata[0];
                    $view = 'services/editservices';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'services');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }   

        public function updateservices($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $servicesdata =  $this->services_model->getWhere(array('s_id'=>$id));               
                if(is_array($servicesdata)):
                    $record = $this->request->getPost();
                    /*$this->pre($record);
                    exit;*/                    
                    $rules = [
                        'sname' => 'required|trim',
                        'sstatus' => 'required|trim',
                    ];

                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {
                        $updateservicesdata = array(
                            's_name'=>$record['sname'],
                            's_status'=>$record['sstatus'],  
                          );
                        /*pre($udpatedata);
                        exit();*/                       
                        $res = $this->services_model->servicesupdate($id,$updateservicesdata);
                        /*echo $this->coursetype_model->getLASTQUERY();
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
                    return redirect()->to(base_url().'services');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }

        }

    }
?>