<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Companies extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
            $this->companies_model = new \App\Models\Companies_model();            
        }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Companies';
                $data['companies_list'] =  $this->companies_model->getWhere(array('c_status'=>'1'));
                /*pre($data);
                exit();*/
                $view = 'companies/viewcompanies';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function trashcompanies()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {            
                $data['title'] = 'Trash Companies';
                $data['companies_list'] =  $this->companies_model->getWhere(array('c_status'=>'0'));
                $view = 'companies/trashcompanies';
                $this->admin($view,$data);
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function addcompanies()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             // $this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Add Companies';                 
                $view = 'companies/addcompanies';          
                $this->admin($view,$data);             
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertcompanies()
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $record = $this->request->getPost();
                // pre($record);
                // exit;
                $rules = [
                    'cname' => 'required|trim',
                    'clink' => 'trim',
                    'cstatus' => 'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                { 
                    $insertcompanies = array(    
                        'c_name'=>$record['cname'],
                        'c_link'=>$record['clink'],
                        'c_status'=>$record['cstatus'],                       
                      );

                    // $this->pre($insertproducttype);
                    // exit;
                    $res = $this->companies_model->companiesinsert($insertcompanies);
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

        public function editcompanies($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Companies';
                $companiesdata =  $this->companies_model->getWhere(array('c_id'=>$id));
                /*echo $this->coursetype_model->getLastQuery();
                exit;*/
                if(is_array($companiesdata)):
                    $data['c'] = $companiesdata[0];
                    $view = 'companies/editcompanies';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'companies');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }   

        public function updatecompanies($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $companiesdata =  $this->companies_model->getWhere(array('c_id'=>$id));               
                if(is_array($companiesdata)):
                    $record = $this->request->getPost();
                    /*$this->pre($record);
                    exit;*/                    
                    $rules = [
                        'cname' => 'required|trim',
                        'clink' => 'trim',
                        'cstatus' => 'required|trim',
                    ];

                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {
                        $updatecompaniesdata = array(
                            'c_name'=>$record['cname'],
                            'c_link'=>$record['clink'],
                            'c_status'=>$record['cstatus'], 
                          );
                        /*pre($udpatedata);
                        exit();*/                       
                        $res = $this->companies_model->companiesupdate($id,$updatecompaniesdata);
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
                    return redirect()->to(base_url().'companies');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }

        }

    }
?>