<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Inquirysource extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
            $this->inquirysource_model = new \App\Models\Inquirysource_model();  
        }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Inquiry Sources';
                $data['source_list'] = $this->inquirysource_model->getWhere(array('is_status'=>'1'));
                /*pre($data);
                exit();*/
                $view = 'sources/viewsources';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function trashinquirysource()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {            
                $data['title'] = 'Trash Inquiry Source';
                $data['source_list'] = $this->inquirysource_model->getWhere(array('is_status'=>'0'));
                $view = 'sources/trashsources';
                $this->admin($view,$data);
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function addinquirysource()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             // $this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Add Inquiry Sources';              
                $view = 'sources/addsources';          
                $this->admin($view,$data);             
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertsource()
        {   
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $record = $this->request->getPost();
                $rules = [
                    'sourcename' => 'required|trim',
                    'status' => 'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                { 
                    $insertsource = array(    
                        'is_name'=>$record['sourcename'],
                        'is_status'=>$record['status'],                       
                      );
                    $res = $this->inquirysource_model->sourceinsert($insertsource);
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

        public function editinquirysource($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Sources';
                $sourcedata =  $this->inquirysource_model->getWhere(array('is_id'=>$id));
                /*pre($sourcedata);
                echo $this->coursetype_model->getLastQuery();
                exit;*/
                if(is_array($sourcedata)):
                    $data['is'] = $sourcedata[0];
                    $view = 'sources/editsources';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'inquirysource');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }   

        public function updatesource($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $sourcedata =  $this->inquirysource_model->getWhere(array('is_id'=>$id));            
                if(is_array($sourcedata)):
                    $record = $this->request->getPost();
                    /*pre($record);
                    exit; */                   
                    $rules = [
                        'sourcename' => 'required|trim',
                        'status' => 'required|trim',
                    ];

                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {
                        $updatesourcedata = array(
                            'is_name'=>$record['sourcename'],
                            'is_status'=>$record['status'],  
                          );
                        /*pre($udpatedata);
                        exit();*/                       
                        $res = $this->inquirysource_model->sourceupdate($id,$updatesourcedata);
                      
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
                    return redirect()->to(base_url().'inquirysource');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

    }
?>