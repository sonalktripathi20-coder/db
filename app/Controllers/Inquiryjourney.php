<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Inquiryjourney extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
            $this->inquiryjourney_model = new \App\Models\Inquiryjourney_model();  
        }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Inquiry Journey';
                $data['journey_list'] = $this->inquiryjourney_model->getWhere(array('ij_status'=>'1'));
                /*pre($data);
                exit();*/
                $view = 'journey/viewjourney';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function trashinquiryjourney()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {            
                $data['title'] = 'Trash Inquiry Journey';
                $data['journey_list'] = $this->inquiryjourney_model->getWhere(array('ij_status'=>'0'));
                $view = 'journey/trashjourney';
                $this->admin($view,$data);
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function addinquiryjourney()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             // $this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Add Inquiry journey';              
                $view = 'journey/addinquiryjourney';          
                $this->admin($view,$data);             
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertjourney()
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $record = $this->request->getPost();
                $rules = [
                    'journeyname' => 'required|trim',
                    'status' => 'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                { 
                    $insertsource = array(    
                        'ij_name'=>$record['journeyname'],
                        'ij_status'=>$record['status'],                       
                      );

                    $res = $this->inquiryjourney_model->journeyinsert($insertsource);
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

        public function editinquiryjourney($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Sources';
                $journeydata =  $this->inquiryjourney_model->getWhere(array('ij_id'=>$id));
                if(is_array($journeydata)):
                    $data['ij'] = $journeydata[0];
                    $view = 'journey/editinquiryjourney';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'inquiryjourney');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }   

        public function updatejourney($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $journeydata =  $this->inquiryjourney_model->getWhere(array('ij_id'=>$id));            
                if(is_array($journeydata)):
                    $record = $this->request->getPost();
                    /*pre($record);
                    exit; */                   
                    $rules = [
                        'journeyname' => 'required|trim',
                        'status' => 'required|trim',
                    ];

                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {
                        $updatesourcedata = array(
                            'ij_name'=>$record['journeyname'],
                            'ij_status'=>$record['status'],  
                          );
                        /*pre($udpatedata);
                        exit();*/                       
                        $res = $this->inquiryjourney_model->journeyupdate($id,$updatesourcedata);
                      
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
                    return redirect()->to(base_url().'inquiryjourney');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

    }
?>