<?php
    namespace App\Controllers;
    use App\Controllers\BaseController;
    use Psr\Log\LoggerInterface;
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;

    class Exhibition extends BaseController
    {   
        public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
        {
            // Do Not Edit This Line
            parent::initController($request, $response, $logger);
            $this->exhibition_model = new \App\Models\Exhibition_model();    
            $this->companies_model = new \App\Models\Companies_model();        
            $this->crm_model = new \App\Models\CrmOffice_model();
        }

        public function index()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'View Exhibition';
                $data['exhibition_list'] = $this->exhibition_model->getWhere(array('e_status'=>'1'));
                $allAssigns = $this->crm_model->getExhibitionStaff(0, 'all');
                $staffMap = [];
                foreach ($allAssigns as $as) {
                    $staffMap[(int)$as['e_id']][] = $as;
                }
                $data['exhibition_staff_map'] = $staffMap;
                $view = 'exhibition/viewexhibition';
                $this->admin($view,$data);
            }
            else
            { 
                return redirect()->to(base_url().'/');
            }
        }

        public function trashexhibition()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {            
                $data['title'] = 'Trash Exhibition';
                $data['exhibition_list'] = $this->exhibition_model->getWhere(array('e_status'=>'0'));
                $view = 'exhibition/trashexhibition';
                $this->admin($view,$data);
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function addexhibition()
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             // $this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Add Exhibition';   
                $data['companies_list'] =  $this->companies_model->getWhere(array('c_status'=>'1'));               
                $data['staff_list'] = $this->crm_model->getStaff(true);
                $view = 'exhibition/addexhibition';          
                $this->admin($view,$data);             
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }

        public function insertexhibition()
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
                    'cid'=>'required|trim',
                    'sdate' => 'required|trim',
                    'edate' => 'required|trim',
                    'ename' => 'required|trim',
                    'elocations' => 'trim',
                    'enarration' => 'trim',
                    'emsg1' => 'trim',
                    'emsg2' => 'trim',
                    'emsg3' => 'trim',
                    'emsg4'=>'trim',
                    'estatus' => 'required|trim',
                ];

                if (!$this->validate($rules))
                {
                    return json_encode($this->validator->getErrors());
                }
                else
                { 
                    $insertexhibitiondata = array(    
                        'c_id'=>$record['cid'],
                        'e_sdate'=>$record['sdate'],
                        'e_edate'=>$record['edate'],  
                        'e_name'=>$record['ename'],
                        'e_location'=>$record['elocations'],  
                        'e_narration'=>$record['enarration'],
                        'e_msg1'=>$record['emsg1'],
                        'e_msg2'=>$record['emsg2'],  
                        'e_msg3'=>$record['emsg3'],
                        'e_msg4'=>$record['emsg4'],
                        'e_status'=>$record['estatus'],                       
                      );

                    // $this->pre($insertproducttype);
                    // exit;
                    $res = $this->exhibition_model->exhibitioninsert($insertexhibitiondata);
                    if($res): 
                        if (!empty($record['staff_ids']) && is_array($record['staff_ids'])) {
                            $this->crm_model->syncExhibitionStaff(
                                (int)$res,
                                $record['staff_ids'],
                                trim((string)($record['es_role'] ?? 'Booth Duty')),
                                $record['sdate'],
                                trim((string)($record['es_shift'] ?? 'Full Day')),
                                trim((string)($record['es_notes'] ?? ''))
                            );
                        }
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

        public function editexhibition($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
            //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $data['title'] = 'Edit Exhibition';
                $exhibitiondata =  $this->exhibition_model->getWhere(array('e_id'=>$id));
                /*echo $this->coursetype_model->getLastQuery();
                exit;*/
                if(is_array($exhibitiondata)):
                    $data['e'] = $exhibitiondata[0];
                    $data['companies_list'] =  $this->companies_model->getWhere(array('c_status'=>'1'));  
                    $data['staff_list'] = $this->crm_model->getStaff(true);
                    $assignedRows = $this->crm_model->getExhibitionStaff((int)$id, 'all');
                    $data['assigned_staff_ids'] = array_map(function($r) { return (int)$r['staff_id']; }, $assignedRows);
                    $data['assigned_meta'] = !empty($assignedRows) ? $assignedRows[0] : [];
                    $view = 'exhibition/editexhibition';           
                    $this->admin($view,$data);
                else:
                    return redirect()->to(base_url().'exhibition');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }
        }   

        public function updateexhibition($id)
        {
            $session = \Config\Services::session();
            $isAdmin = $session->get('isAdmin');
             //$this->pre($isAdmin);exit;
            if(!empty($isAdmin))
            {
                $exhibitiondata =  $this->exhibition_model->getWhere(array('e_id'=>$id));               
                if(is_array($exhibitiondata)):
                    $record = $this->request->getPost();
                    /*$this->pre($record);
                    exit;*/                    
                    $rules = [
                        'cid'=>'required|trim',
                        'sdate' => 'required|trim',
                        'edate' => 'required|trim',
                        'ename' => 'required|trim',
                        'elocations' => 'trim',
                        'enarration' => 'trim',
                        'emsg1' => 'trim',
                        'emsg2' => 'trim',
                        'emsg3' => 'trim',
                        'emsg4'=>'trim',
                        'estatus' => 'required|trim',
                    ];

                    if (!$this->validate($rules))
                    {
                        return json_encode($this->validator->getErrors());
                    }
                    else
                    {
                        $updateexhibitiondata = array(
                            'c_id'=>$record['cid'],
                            'e_sdate'=>$record['sdate'],
                            'e_edate'=>$record['edate'],  
                            'e_name'=>$record['ename'],
                            'e_location'=>$record['elocations'],  
                            'e_narration'=>$record['enarration'],
                            'e_msg1'=>$record['emsg1'],
                            'e_msg2'=>$record['emsg2'],  
                            'e_msg3'=>$record['emsg3'],
                            'e_msg4'=>$record['emsg4'],
                            'e_status'=>$record['estatus'],  
                          );
                        /*pre($udpatedata);
                        exit();*/                       
                        $res = $this->exhibition_model->exhibitionupdate($id,$updateexhibitiondata);
                        $this->crm_model->syncExhibitionStaff(
                            (int)$id,
                            is_array($record['staff_ids'] ?? null) ? $record['staff_ids'] : [],
                            trim((string)($record['es_role'] ?? 'Booth Duty')),
                            $record['sdate'],
                            trim((string)($record['es_shift'] ?? 'Full Day')),
                            trim((string)($record['es_notes'] ?? ''))
                        );
                        if($res !== false):                       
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
                    return redirect()->to(base_url().'exhibition');
                endif;
            }
            else
            {
                return redirect()->to(base_url().'/');
            }

        }

    }
?>