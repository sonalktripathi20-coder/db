<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class StaffPortal extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->crm_model = new \App\Models\CrmOffice_model();
        $this->visitor_model = new \App\Models\Visitor_model();
        $this->exhibition_model = new \App\Models\Exhibition_model();
        $this->businesscategory_model = new \App\Models\BusinessCategory_model();
        $this->services_model = new \App\Models\Services_model();
        $this->country_model = new \App\Models\Country_model();
    }

    private function requireStaff()
    {
        $session = \Config\Services::session();
        return !empty($session->get('isStaff')) && (int)$session->get('staff_id') > 0;
    }

    public function index()
    {
        if ($this->requireStaff()) {
            return redirect()->to(base_url().'staffdashboard');
        }
        $data['title'] = 'Staff Login - Drishya Solutions';
        $this->renderStaffLogin('stafflogin', $data);
    }

    public function authenticate()
    {
        $post = $this->request->getPost();
        $login = trim((string)($post['login'] ?? ''));
        $password = (string)($post['password'] ?? '');
        if ($login === '' || $password === '') {
            return redirect()->to(base_url().'stafflogin')->with('staff_error', 'Please enter Mobile/Gmail and Password.');
        }
        $staff = $this->crm_model->authenticateStaff($login, $password);
        if (!$staff) {
            return redirect()->to(base_url().'stafflogin')->with('staff_error', 'Invalid credentials or inactive staff account.');
        }
        $session = \Config\Services::session();
        $session->set([
            'isStaff'      => 1,
            'staff_id'     => (int)$staff['st_id'],
            'staff_name'   => $staff['st_name'],
            'staff_role'   => $staff['st_role'] ?: 'Staff Member',
            'staff_email'  => $staff['st_email'],
            'staff_mobile' => $staff['st_mobile'],
        ]);
        return redirect()->to(base_url().'staffdashboard');
    }

    public function logout()
    {
        $session = \Config\Services::session();
        $session->remove(['isStaff', 'staff_id', 'staff_name', 'staff_role', 'staff_email', 'staff_mobile']);
        return redirect()->to(base_url().'stafflogin');
    }

    public function dashboard()
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $sid = (int)session('staff_id');
        $data['title'] = 'Staff Portal Dashboard';
        $data['my_office_visitors'] = $this->crm_model->getOfficeVisits(null, null, $sid);
        $data['my_appointments'] = $this->crm_model->getAppointments('Scheduled', $sid);
        $data['my_tasks'] = $this->crm_model->getTasks('Pending', $sid);
        $data['my_inquiries'] = $this->crm_model->getInquiryFollowups($sid);
        $data['exhibitions'] = $this->exhibition_model->exhibitiondetails();
        $this->renderStaff('staff/dashboard', $data);
    }

    // --- OFFICE VISITORS ADDED BY STAFF ---
    public function visitors()
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $sid = (int)session('staff_id');
        $scope = $this->request->getGet('scope') ?: 'mine';
        $data['title'] = 'Office Visitors';
        $data['scope'] = $scope;
        $data['visits'] = $this->crm_model->getOfficeVisits(null, null, $scope === 'all' ? 0 : $sid);
        $data['staff_list'] = $this->crm_model->getStaff(true);
        $data['branches'] = $this->crm_model->getBranches(true);
        $this->renderStaff('staff/visitors', $data);
    }

    public function saveVisitor()
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $post = $this->request->getPost();
        $name = trim((string)($post['ov_name'] ?? ''));
        if ($name === '') {
            return redirect()->to(base_url().'staffvisitors')->with('crm_error', 'Visitor name is required.');
        }

        $meetStaffId = (int)($post['staff_id'] ?? 0);
        $meetCustom = trim((string)($post['ov_meet_person'] ?? ''));
        if ($meetStaffId > 0 && $meetCustom === '') {
            foreach ($this->crm_model->getStaff(false) as $s) {
                if ((int)$s['st_id'] === $meetStaffId) {
                    $meetCustom = $s['st_name'];
                    break;
                }
            }
        }

        $this->crm_model->saveOfficeVisit([
            'ov_date'            => trim((string)($post['ov_date'] ?? '')) ?: date('Y-m-d'),
            'ov_name'            => $name,
            'ov_company'         => trim((string)($post['ov_company'] ?? '')),
            'ov_designation'     => trim((string)($post['ov_designation'] ?? '')),
            'ov_isdcode'         => preg_replace('/\D+/', '', (string)($post['ov_isdcode'] ?? '91')) ?: '91',
            'ov_mobile'          => preg_replace('/\D+/', '', (string)($post['ov_mobile'] ?? '')),
            'ov_email'           => trim((string)($post['ov_email'] ?? '')),
            'staff_id'           => $meetStaffId,
            'branch_id'          => (int)($post['branch_id'] ?? 0),
            'ov_meet_person'     => $meetCustom,
            'ov_purpose'         => trim((string)($post['ov_purpose'] ?? '')),
            'ov_status'          => 'Logged',
            'ov_added_by'        => (string)session('staff_name'),
            'logged_by_staff_id' => (int)session('staff_id'),
        ]);

        return redirect()->to(base_url().'staffvisitors')->with('crm_msg', 'Visitor details saved under '.esc(session('staff_name')).'.');
    }

    // --- EXHIBITION VISITORS & CARD SCANNING BY STAFF ---
    public function exhibitions()
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $sid = (int)session('staff_id');
        $data['title'] = 'Exhibitions - Staff Visitor Entry';
        $data['my_assignments'] = $this->crm_model->getExhibitionStaff(0, 'all', $sid);
        $data['exhibitions'] = $this->exhibition_model->exhibitiondetails();
        $this->renderStaff('staff/exhibitions', $data);
    }

    public function markExhibitionAttendance($esId, $status)
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $sid = (int)session('staff_id');
        $map = ['attended' => 'Attended', 'completed' => 'Completed'];
        $key = strtolower((string)$status);
        if (isset($map[$key])) {
            $this->crm_model->updateExhibitionStaffStatus((int)$esId, $map[$key], $sid);
        }
        return redirect()->to(base_url().'staffexhibitions')->with('crm_msg', 'Exhibition attendance updated.');
    }

    public function addExhibitionVisitor($eid)
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $ex = $this->exhibition_model->getwhere(['e_id' => (int)$eid]);
        if (!is_array($ex) || empty($ex)) {
            return redirect()->to(base_url().'staffexhibitions');
        }
        $data['title'] = 'Add Exhibition Visitor';
        $data['e'] = $ex[0];
        $data['businesscategory_list'] = $this->businesscategory_model->getWhere(['bc_status' => '1']);
        $data['services_list'] = $this->services_model->getWhere(['s_status' => '1']);
        $data['country_list'] = $this->country_model->getWhere([]);
        $data['staff_list'] = $this->crm_model->getStaff(true);
        $data['branches'] = $this->crm_model->getBranches(true);
        $this->renderStaff('staff/addvisitor', $data);
    }

    public function insertExhibitionVisitor($eid)
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $ex = $this->exhibition_model->getwhere(['e_id' => (int)$eid]);
        if (!is_array($ex) || empty($ex)) {
            return redirect()->to(base_url().'staffexhibitions');
        }
        $post = $this->request->getPost();
        $name = trim((string)($post['name'] ?? ''));
        $mobile = trim((string)($post['mobile'] ?? ''));
        if ($name === '' || $mobile === '') {
            return redirect()->to(base_url().'staffaddvisitor/'.(int)$eid)->with('crm_error', 'Visitor Name and Mobile Number are required.');
        }

        $serviceIds = '';
        $serviceNames = '';
        if (!empty($post['service']) && is_array($post['service'])) {
            $serviceIds = implode(',', $post['service']);
            $names = [];
            foreach ($post['service'] as $sid) {
                $names[] = $this->services_model->getservicesname($sid);
            }
            $serviceNames = implode(' , ', array_filter($names));
        }

        $bcId = trim((string)($post['bcid'] ?? ''));
        if ($bcId === 'Others' && trim((string)($post['others'] ?? '')) !== '') {
            $bcId = $this->businesscategory_model->businesscategoryinsert([
                'bc_name'   => trim((string)$post['others']),
                'bc_status' => '1',
            ]);
        }

        $this->visitor_model->visitorinsert([
            'v_name'        => $name,
            'v_isdcode'     => trim((string)($post['isdcode'] ?? '91')) ?: '91',
            'v_mobile'      => $mobile,
            'v_email'       => trim((string)($post['email'] ?? '')),
            'v_companyname' => trim((string)($post['companyname'] ?? '')),
            'v_sid'         => $serviceIds,
            'v_services'    => $serviceNames,
            'bc_id'         => $bcId,
            'v_chaptername' => trim((string)($post['chaptername'] ?? '')),
            'v_requirement' => trim((string)($post['requirement'] ?? '')),
            'v_meet_person' => trim((string)($post['meetperson'] ?? '')),
            'branch_id'     => (int)($post['branch_id'] ?? 0),
            'v_status'      => '1',
            'e_id'          => (int)$eid,
            'v_addedDate'   => date('Y-m-d'),
            'v_addedId'     => (int)session('staff_id'),
            'v_addedBy'     => (string)session('staff_name'),
        ]);

        return redirect()->to(base_url().'staffviewvisitors/'.(int)$eid)->with('crm_msg', 'Exhibition visitor added successfully.');
    }

    public function viewExhibitionVisitors($eid)
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $ex = $this->exhibition_model->getwhere(['e_id' => (int)$eid]);
        if (!is_array($ex) || empty($ex)) {
            return redirect()->to(base_url().'staffexhibitions');
        }
        $data['title'] = 'Exhibition Visitors - Staff Portal';
        $data['e'] = $ex[0];
        $data['visitors_list'] = $this->visitor_model->getWhere(['visitor.e_id' => (int)$eid, 'v_status' => '1']);
        $this->renderStaff('staff/viewvisitors', $data);
    }

    // --- STAFF APPOINTMENTS / TASKS / FOLLOWUPS ---
    public function appointments()
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $sid = (int)session('staff_id');
        $status = $this->request->getGet('status') ?: 'all';
        $data['title'] = 'My Appointments & Google Calendar';
        $data['filter_status'] = $status;
        $data['appointments'] = $this->crm_model->getAppointments($status, $sid);
        $this->renderStaff('staff/appointments', $data);
    }

    public function setAppointmentStatus($id, $status)
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $map = ['done' => 'Done', 'missed' => 'Missed', 'scheduled' => 'Scheduled'];
        $key = strtolower((string)$status);
        if (isset($map[$key])) {
            $this->crm_model->updateAppointmentStatus((int)$id, $map[$key]);
        }
        return redirect()->to(base_url().'staffappointments')->with('crm_msg', 'Appointment updated.');
    }

    public function tasks()
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $sid = (int)session('staff_id');
        $status = $this->request->getGet('status') ?: 'all';
        $data['title'] = 'My Tasks';
        $data['filter_status'] = $status;
        $data['tasks'] = $this->crm_model->getTasks($status, $sid);
        $this->renderStaff('staff/tasks', $data);
    }

    public function setTaskStatus($id, $status)
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $map = ['pending' => 'Pending', 'inprogress' => 'In Progress', 'completed' => 'Completed'];
        $key = strtolower((string)$status);
        if (isset($map[$key])) {
            $this->crm_model->updateTaskStatus((int)$id, $map[$key]);
        }
        return redirect()->to(base_url().'stafftasks')->with('crm_msg', 'Task updated.');
    }

    public function followups()
    {
        if (!$this->requireStaff()) {
            return redirect()->to(base_url().'stafflogin');
        }
        $sid = (int)session('staff_id');
        $data['title'] = 'My Inquiry Follow-Ups';
        $data['inquiry_followups'] = $this->crm_model->getInquiryFollowups($sid);
        $this->renderStaff('staff/followups', $data);
    }
}
