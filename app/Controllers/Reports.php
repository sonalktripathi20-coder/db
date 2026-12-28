<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use Psr\Log\LoggerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Reports extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->exhibition_model = new \App\Models\Exhibition_model();    
        $this->companies_model = new \App\Models\Companies_model(); 
        $this->inquiry_model = new \App\Models\Inquiry_model(); 
        $this->guestlogin_model = new \App\Models\GuestLogin_model();   
        $this->country_model = new \App\Models\Country_model();   
        $this->inquiryremarks_model = new \App\Models\InquiryRemarks_model(); 
        $this->inquirysource_model = new \App\Models\Inquirysource_model();
        $this->inquiryjourney_model = new \App\Models\Inquiryjourney_model();
        $this->services_model = new \App\Models\Services_model(); 
        $this->visitor_model = new \App\Models\Visitor_model();  
    }

    public function exhibitionsreport() 
    {
        $session = \Config\Services::session();
        $adminSession = $session->get('userid');
        if(empty($adminSession) || $session->get('adminStatus')=='2')
        {
            return redirect()->to(base_url().'/');
        }
        else
        {
            $exhibition_report = $this->visitor_model->exhibitionreport();
            $data['exhibition_report'] = $exhibition_report; 
            /*pre($data);
            exit(); */
            $data['title'] = ' Exhibition Reports - 3Solutions';
            $view  = 'report/exhibitionsreport';  
            $this->admin($view,$data);                 
                
        }
    }

    public function viewvisitorsreport($id) 
    {
        $session = \Config\Services::session();
        $adminSession = $session->get('userid');
        if(empty($adminSession) || $session->get('adminStatus')=='2')
        {
            return redirect()->to(base_url().'/');
        }
        else
        {
           $exhibition = $this->exhibition_model->getwhere(array('e_id'=>$id));                         
            if(is_array($exhibition)):               
                $data['exhibition'] = $exhibition[0];
                $data['visitor_report']  = $this->visitor_model->visitorreport($id);
                $data['title'] = 'Exhibition Visitor Reports - 3Solutions';
                $view = 'report/visitorreport';
                // pre($data);
                // exit;
                $this->admin($view,$data);
            endif;     
        }
    }
    
    public function inquiryreport($fdate,$ldate,$ijid)
    {
        $session = \Config\Services::session();
        $adminSession = $session->get('userid');
        if(empty($adminSession) || $session->get('adminStatus')=='2')
        {
            return redirect()->to(base_url().'/');
        }
        else
        {
            $data['inquiry_report']  = $this->inquiry_model->inquiryreportlist($fdate,$ldate,$ijid); 
            /*echo $this->inquiry_model->getLastQuery();
            pre($data);
            exit();*/    
            $data['service_list'] = $this->services_model->getwhere(array('s_status'=>'1'));            
            $data['inquiryjourney_list'] = $this->inquiryjourney_model->getwhere(array('ij_status'=>'1'));
            $data['inquirysource_list'] = $this->inquirysource_model->getwhere(array('is_status'=>'1'));
            $data['sd'] = $fdate;
            $data['ld'] = $ldate;
            $data['ijid'] = $ijid;
            /*pre($data);
            exit;*/
            $data['title'] = 'Inquiry Report';
            $view = 'report/inquiryreport';
            $this->admin($view,$data);
        }
    }


}