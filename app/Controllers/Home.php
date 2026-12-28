<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use Psr\Log\LoggerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);
        $this->admin_model = new \App\Models\Admin_model();
        $this->visitor_model = new \App\Models\Visitor_model();
        $this->inquiry_model = new \App\Models\Inquiry_model(); 
    }

    public function index()
    {
        $session = \Config\Services::session();
        $isAdmin = $session->get('isAdmin');
        if (!empty($isAdmin)) {
            return redirect()->to(base_url().'dashboard');
        }
        else{
            $data['title'] = 'Admin Login';
            $view = 'adminlogin';
            $this->adminlogin($view,$data);
        }
    }

    public function login()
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
                $conditionArray = array('admin_name'=>strtolower($record['username']),'admin_password'=>$record['userpassword']);
                $logindata = $this->admin_model->getWhere($conditionArray);
                if(!empty($logindata) && is_array($logindata)):
                    $adminSession = array(
                        'isAdmin' => 1,
                        'userid' => $logindata['id'],
                        'adminStatus'=> $logindata['admin_status'],
                        'adminName'=>strtolower($logindata['admin_name']),
                        'adminFullName'=>strtoupper($logindata['admin_fullname']),
                        'adminRole'=>$logindata['admin_role']
                    );
                    $session->set($adminSession);
                    echo 1;
                else:
                    echo 2;
                endif;
            }

        }
    }

    public function dashboard()
    {
        $session = \Config\Services::session();
        $isAdmin = $session->get('isAdmin');
        // $this->pre($isAdmin);exit;
        if(!empty($isAdmin))
        {   
            $data['title'] = 'Dashboard';
            $data['visitors'] = $this->visitor_model->visitor_count();
            $data['inquiry'] = $this->inquiry_model->inquiry_count();
            $view = 'admin/dashboard';
            $this->admin($view,$data);
        }
        else
        {
            return redirect()->to(base_url().'/');
        }
    }

    public function logout()
    {
        $session = \Config\Services::session();
        $isAdmin = $session->get('isAdmin');
        // $this->pre($isAdmin);exit;
        if(!empty($isAdmin))
        {
            $adminSession = array('isAdmin','userid','adminStatus','adminName','adminRole');
            $session->destroy($adminSession);
            return redirect()->to(base_url().'');
        }
        else
        {
            return redirect()->to(base_url().'dashboard');
        }
    }

    public function changepassword(){
        $session = \Config\Services::session();
        $isAdmin = $session->get('isAdmin');
        // $this->pre($isAdmin);exit;
        if(!empty($isAdmin))
        {
            $data['title'] = 'Dashboard';
            $view = 'admin/passchange';
            $this->admin($view,$data);
        }
        else
        {
            return redirect()->to(base_url().'/');
        }
    }

    public function changepass(){
        $session = \Config\Services::session();
        $adminSession = $session->get('userid');
        if(empty($adminSession) || $session->get('adminStatus')=='2')
        {
            return redirect()->to(base_url().'/');
        }
        else
        {
        // $this->pre($adminSession);exit;
            // $user = $this->admin_model->update();
            // $this->pre($user);exit();
            if ($this->request->getPost('isAjax')=='1') {
                $rules = [
                'opass' => 'required|trim',
                'npass' => 'required|trim',
                'cpass' => 'required|trim|matches[npass]'
                ];

                if (!$this->validate($rules)) {
                    return json_encode($this->validator->getErrors());
                }
                else{
                    $username = $session->get('adminName');
                    $record = $this->request->getPost();
                    $opass = sha1($record['opass']);

                    $npass = sha1($record['npass']);
                    $user_details = $this->admin_model->getWhere(array('admin_name'=>$username,'admin_password'=>$opass));
                    if (is_array($user_details)):
                        $data = [
                            'admin_password'=> $npass,
                            'updated_date'=> date('Y-m-d h:i:s'),
                            'admin_status' => 1
                        ];
                        $res = $this->admin_model->adminmasterupdate($session->get('userid'),$data);

                        $data['result'] = 'success';
                        $json = json_encode($data);
                        echo $json;
                    else:
                        $data['result'] = 'fail';
                        $json = json_encode($data);
                        echo $json;
                    endif;
                }

            }
        }
    }
}
?>