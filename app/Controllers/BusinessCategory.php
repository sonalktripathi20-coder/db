<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class BusinessCategory extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
            $this->businesscategory_model = new \App\Models\BusinessCategory_model();  
        }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Business Category';
                $data['businesscategory_list'] = $this->businesscategory_model->getWhere(array('bc_status'=>'1'));
                /*pre($data);
                exit();*/
                $view = 'businesscategory/viewbusinesscategory';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function trashbusinesscategory()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {            
                $data['title'] = 'Trash Business Category';
                $data['businesscategory_list'] = $this->businesscategory_model->getWhere(array('bc_status'=>'0'));
                $view = 'businesscategory/trashbusinesscategory';
                $this->admin($view,$data);
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function addbusinesscategory()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             // $this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Add Business Category';   
                $view = 'businesscategory/addbusinesscategory';          
                $this->admin($view,$data);             
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertbusinesscategory()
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
                    'bcname' => 'required|trim',
                    'bcstatus' => 'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                { 
                    $insertbusinesscategorydata = array(    
                        'bc_name'=>$record['bcname'],
                        'bc_status'=>$record['bcstatus'],                       
                      );

                    // $this->pre($insertproducttype);
                    // exit;
                    $res = $this->businesscategory_model->businesscategoryinsert($insertbusinesscategorydata);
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

        public function editbusinesscategory($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Business Category';
                $businesscategorydata =  $this->businesscategory_model->getWhere(array('bc_id'=>$id));
                /*echo $this->coursetype_model->getLastQuery();
                exit;*/
                if(is_array($businesscategorydata)):
                    $data['bc'] = $businesscategorydata[0];
                    $view = 'businesscategory/editbusinesscategory';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'businesscategory');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }   

        public function updatebusinesscategory($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $businesscategorydata =  $this->businesscategory_model->getWhere(array('bc_id'=>$id));               
                if(is_array($businesscategorydata)):
                    $record = $this->request->getPost();
                    /*$this->pre($record);
                    exit;*/                    
                    $rules = [
                        'bcname' => 'required|trim',
                        'bcstatus' => 'required|trim',
                    ];

                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {
                        $updatebusinesscategorydata = array(
                            'bc_name'=>$record['bcname'],
                            'bc_status'=>$record['bcstatus'],  
                          );
                        /*pre($udpatedata);
                        exit();*/                       
                        $res = $this->businesscategory_model->businesscategoryupdate($id,$updatebusinesscategorydata);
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
                    return redirect()->to(base_url().'businesscategory');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }

        }

    }
?>