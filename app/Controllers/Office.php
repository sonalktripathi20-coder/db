<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Office extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->crm_model = new \App\Models\CrmOffice_model();
        $this->inquiry_model = new \App\Models\Inquiry_model();
        $this->exhibition_model = new \App\Models\Exhibition_model();
        $this->companies_model = new \App\Models\Companies_model();
    }

    private function requireAdmin()
    {
        $session = \Config\Services::session();
        return !empty($session->get('isAdmin'));
    }

    // --- SEPARATE VISITOR QR HUB ---
    public function visitorQr()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $data['title'] = 'Visitor QR Codes';
        $data['branches'] = $this->crm_model->getBranches(true);
        $this->admin('office/visitor_qr', $data);
    }

    // --- BRANCHES ---
    public function branches()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $data['title'] = 'Branches Management';
        $data['branches'] = $this->crm_model->getBranches(false);
        $data['companies_list'] = $this->companies_model->getWhere(['c_status' => '1']);
        $this->admin('office/branches', $data);
    }

    public function saveBranch()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $post = $this->request->getPost();
        $name = trim((string)($post['b_name'] ?? ''));
        if ($name === '') {
            return redirect()->to(base_url().'branches')->with('crm_error', 'Branch name is required.');
        }
        $id = (int)($post['b_id'] ?? 0);
        $this->crm_model->saveBranch([
            'c_id'      => (int)($post['c_id'] ?? 0),
            'b_name'    => $name,
            'b_city'    => trim((string)($post['b_city'] ?? '')),
            'b_address' => trim((string)($post['b_address'] ?? '')),
            'b_phone'   => preg_replace('/\D+/', '', (string)($post['b_phone'] ?? '')),
            'b_email'   => trim((string)($post['b_email'] ?? '')),
            'b_status'  => 1,
        ], $id);
        return redirect()->to(base_url().'branches')->with('crm_msg', $id > 0 ? 'Branch updated.' : 'Branch added successfully.');
    }

    public function toggleBranch($id)
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $this->crm_model->toggleBranchStatus((int)$id);
        return redirect()->to(base_url().'branches')->with('crm_msg', 'Branch status updated.');
    }

    // --- CRM STAFF ---
    public function staff()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $branchFilter = (int)($this->request->getGet('branch') ?: 0);
        $data['title'] = 'Staff Directory';
        $data['filter_branch'] = $branchFilter;
        $data['staff_list'] = $this->crm_model->getStaff(false, $branchFilter);
        $data['branches'] = $this->crm_model->getBranches(true);
        $data['staff_types'] = $this->crm_model->getStaffTypes();
        $this->admin('office/staff', $data);
    }

    public function saveStaff()
    {
        if (!$this->requireAdmin()) {
            return $this->response->setJSON(['result' => 'fail']);
        }
        $post = $this->request->getPost();
        $name = trim((string)($post['st_name'] ?? ''));
        if ($name === '') {
            return redirect()->to(base_url().'staff')->with('crm_error', 'Staff name is required.');
        }
        $id = (int)($post['st_id'] ?? 0);
        $pwd = trim((string)($post['st_password'] ?? ''));
        $payload = [
            'st_name'   => $name,
            'st_type'   => trim((string)($post['st_type'] ?? '')),
            'st_role'   => trim((string)($post['st_role'] ?? '')),
            'branch_id' => (int)($post['branch_id'] ?? 0),
            'st_mobile' => preg_replace('/\D+/', '', (string)($post['st_mobile'] ?? '')),
            'st_email'  => trim((string)($post['st_email'] ?? '')),
            'st_status' => 1,
        ];
        if ($id === 0) {
            $payload['st_password'] = $pwd !== '' ? $pwd : '123456';
        } elseif ($pwd !== '') {
            $payload['st_password'] = $pwd;
        }
        $this->crm_model->saveStaff($payload, $id);
        return redirect()->to(base_url().'staff')->with('crm_msg', $id > 0 ? 'Staff member updated.' : 'Staff member added.');
    }

    public function toggleStaff($id)
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $this->crm_model->toggleStaffStatus((int)$id);
        return redirect()->to(base_url().'staff')->with('crm_msg', 'Staff status updated.');
    }

    // --- OFFICE VISITORS (LOGGED BY STAFF) ---
    public function visits()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $from = $this->request->getGet('from');
        $to = $this->request->getGet('to');
        $data['title'] = 'Office Visitors';
        $data['visits'] = $this->crm_model->getOfficeVisits($from, $to);
        $data['staff_list'] = $this->crm_model->getStaff(true);
        $data['branches'] = $this->crm_model->getBranches(true);
        $data['from'] = $from ?: '';
        $data['to'] = $to ?: '';
        $this->admin('office/visits', $data);
    }

    public function saveVisit()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $post = $this->request->getPost();
        $name = trim((string)($post['ov_name'] ?? ''));
        if ($name === '') {
            return redirect()->to(base_url().'officevisits')->with('crm_error', 'Visitor name is required.');
        }

        $branchId = (int)($post['branch_id'] ?? 0);
        $staffId = (int)($post['staff_id'] ?? 0);
        $meetCustom = trim((string)($post['ov_meet_person'] ?? ''));
        if ($staffId > 0 && $meetCustom === '') {
            foreach ($this->crm_model->getStaff(false) as $s) {
                if ((int)$s['st_id'] === $staffId) {
                    $meetCustom = $s['st_name'];
                    if ($branchId === 0 && (int)($s['branch_id'] ?? 0) > 0) {
                        $branchId = (int)$s['branch_id'];
                    }
                    break;
                }
            }
        }

        $addedBy = trim((string)($post['ov_added_by'] ?? ''));
        $loggedById = (int)($post['logged_by_staff_id'] ?? 0);
        if ($loggedById > 0) {
            foreach ($this->crm_model->getStaff(false) as $s) {
                if ((int)$s['st_id'] === $loggedById) {
                    $addedBy = $s['st_name'];
                    break;
                }
            }
        }
        if ($addedBy === '') {
            $addedBy = ucwords(session('adminName') ?: 'Admin');
        }

        $this->crm_model->saveOfficeVisit([
            'ov_date'            => trim((string)($post['ov_date'] ?? '')) ?: date('Y-m-d'),
            'ov_name'            => $name,
            'ov_company'         => trim((string)($post['ov_company'] ?? '')),
            'ov_designation'     => trim((string)($post['ov_designation'] ?? '')),
            'ov_isdcode'         => preg_replace('/\D+/', '', (string)($post['ov_isdcode'] ?? '91')) ?: '91',
            'ov_mobile'          => preg_replace('/\D+/', '', (string)($post['ov_mobile'] ?? '')),
            'ov_email'           => trim((string)($post['ov_email'] ?? '')),
            'branch_id'          => $branchId,
            'staff_id'           => $staffId,
            'ov_meet_person'     => $meetCustom,
            'ov_purpose'         => trim((string)($post['ov_purpose'] ?? '')),
            'ov_status'          => 'Logged',
            'ov_added_by'        => $addedBy,
            'logged_by_staff_id' => $loggedById,
        ]);

        return redirect()->to(base_url().'officevisits')->with('crm_msg', 'Office visitor details saved.');
    }

    // --- STAFF APPOINTMENTS & GOOGLE CALENDAR (GMAIL) ---
    public function appointments()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $status = $this->request->getGet('status') ?: 'all';
        $data['title'] = 'Staff Appointments & Google Calendar';
        $data['appointments'] = $this->crm_model->getAppointments($status);
        $data['staff_list'] = $this->crm_model->getStaff(true);
        $data['filter_status'] = $status;
        $data['prefill'] = [
            'name'   => $this->request->getGet('name') ?: '',
            'mobile' => $this->request->getGet('mobile') ?: '',
            'email'  => $this->request->getGet('email') ?: '',
            'staff'  => (int)($this->request->getGet('staff') ?: 0),
        ];
        $this->admin('office/appointments', $data);
    }

    public function saveAppointment()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $post = $this->request->getPost();
        $title = trim((string)($post['ap_title'] ?? ''));
        if ($title === '') {
            return redirect()->to(base_url().'appointments')->with('crm_error', 'Meeting title is required.');
        }

        $start = trim((string)($post['ap_start_time'] ?? '10:00'));
        $end = trim((string)($post['ap_end_time'] ?? ''));
        if ($end === '') {
            $end = date('H:i', strtotime($start.' +30 minutes'));
        }

        $this->crm_model->saveAppointment([
            'staff_id'         => (int)($post['staff_id'] ?? 0),
            'ap_title'         => $title,
            'ap_client_name'   => trim((string)($post['ap_client_name'] ?? '')),
            'ap_client_mobile' => preg_replace('/\D+/', '', (string)($post['ap_client_mobile'] ?? '')),
            'ap_client_email'  => trim((string)($post['ap_client_email'] ?? '')),
            'ap_date'          => trim((string)($post['ap_date'] ?? '')) ?: date('Y-m-d'),
            'ap_start_time'    => $start,
            'ap_end_time'      => $end,
            'ap_location'      => trim((string)($post['ap_location'] ?? 'Office / Google Meet')),
            'ap_notes'         => trim((string)($post['ap_notes'] ?? '')),
            'ap_status'        => 'Scheduled',
        ]);

        return redirect()->to(base_url().'appointments')->with('crm_msg', 'Appointment scheduled. Click "Add to Google Calendar" to sync with Gmail.');
    }

    public function setAppointmentStatus($id, $status)
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $map = [
            'done'      => 'Done',
            'missed'    => 'Missed',
            'scheduled' => 'Scheduled',
            'cancelled' => 'Cancelled',
        ];
        $key = strtolower((string)$status);
        if (isset($map[$key])) {
            $this->crm_model->updateAppointmentStatus((int)$id, $map[$key]);
        }
        return redirect()->to(base_url().'appointments')->with('crm_msg', 'Meeting marked as '.($map[$key] ?? $status).'.');
    }

    public function markAppointmentReminded($id)
    {
        if (!$this->requireAdmin()) {
            return $this->response->setJSON(['ok' => false]);
        }
        $this->crm_model->markAppointmentReminderSent((int)$id);
        return $this->response->setJSON(['ok' => true]);
    }

    public function appointmentIcs($id)
    {
        $session = \Config\Services::session();
        if (!$this->requireAdmin() && empty($session->get('isStaff'))) {
            return redirect()->to(base_url().'/');
        }
        $ap = $this->crm_model->getAppointmentById((int)$id);
        if (!$ap) {
            return redirect()->to(base_url().'appointments');
        }
        $dtStart = date('Ymd\THis', strtotime($ap['ap_date'].' '.$ap['ap_start_time']));
        $endTime = $ap['ap_end_time'] ?: date('H:i:s', strtotime($ap['ap_start_time'].' +30 minutes'));
        $dtEnd = date('Ymd\THis', strtotime($ap['ap_date'].' '.$endTime));
        $summary = str_replace(["\r", "\n"], ' ', $ap['ap_title']);
        $desc = str_replace(["\r", "\n"], '\\n', trim("Client: {$ap['ap_client_name']} ({$ap['ap_client_mobile']})\nStaff: {$ap['staff_name']}\nNotes: {$ap['ap_notes']}"));
        $loc = str_replace(["\r", "\n"], ' ', $ap['ap_location'] ?: 'Office');

        $ics = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Drishya Solutions//ExpoLogbook CRM//EN\r\nBEGIN:VEVENT\r\n"
             . "UID:ap-{$ap['ap_id']}@drishyasolutions.com\r\n"
             . "DTSTAMP:".gmdate('Ymd\THis\Z')."\r\n"
             . "DTSTART:{$dtStart}\r\n"
             . "DTEND:{$dtEnd}\r\n"
             . "SUMMARY:{$summary}\r\n"
             . "LOCATION:{$loc}\r\n"
             . "DESCRIPTION:{$desc}\r\n"
             . "BEGIN:VALARM\r\nTRIGGER:-PT30M\r\nACTION:DISPLAY\r\nDESCRIPTION:Meeting Reminder\r\nEND:VALARM\r\n"
             . "END:VEVENT\r\nEND:VCALENDAR\r\n";

        return $this->response
            ->setHeader('Content-Type', 'text/calendar; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="meeting_'.$ap['ap_id'].'.ics"')
            ->setBody($ics);
    }

    // --- CRM TASKS ---
    public function tasks()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $status = $this->request->getGet('status') ?: 'all';
        $data['title'] = 'Staff Tasks';
        $data['tasks'] = $this->crm_model->getTasks($status);
        $data['staff_list'] = $this->crm_model->getStaff(true);
        $data['inquiries'] = $this->inquiry_model->getWhere(['i_status' => '1']);
        $data['filter_status'] = $status;
        $this->admin('office/tasks', $data);
    }

    public function saveTask()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $post = $this->request->getPost();
        $title = trim((string)($post['tk_title'] ?? ''));
        if ($title === '') {
            return redirect()->to(base_url().'tasks')->with('crm_error', 'Task title is required.');
        }

        $this->crm_model->saveTask([
            'tk_title'       => $title,
            'tk_description' => trim((string)($post['tk_description'] ?? '')),
            'staff_id'       => (int)($post['staff_id'] ?? 0),
            'i_id'           => ((int)($post['i_id'] ?? 0)) ?: null,
            'tk_due_date'    => trim((string)($post['tk_due_date'] ?? '')) ?: date('Y-m-d'),
            'tk_priority'    => trim((string)($post['tk_priority'] ?? 'Medium')),
            'tk_status'      => 'Pending',
        ]);

        return redirect()->to(base_url().'tasks')->with('crm_msg', 'Staff task assigned.');
    }

    public function setTaskStatus($id, $status)
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $map = [
            'pending'    => 'Pending',
            'inprogress' => 'In Progress',
            'completed'  => 'Completed',
        ];
        $key = strtolower((string)$status);
        if (isset($map[$key])) {
            $this->crm_model->updateTaskStatus((int)$id, $map[$key]);
        }
        return redirect()->to(base_url().'tasks')->with('crm_msg', 'Task updated.');
    }

    public function markTaskReminded($id)
    {
        if (!$this->requireAdmin()) {
            return $this->response->setJSON(['ok' => false]);
        }
        $this->crm_model->markTaskReminderSent((int)$id);
        return $this->response->setJSON(['ok' => true]);
    }

    // --- UNIFIED FOLLOW-UPS & REMINDERS REPORT ---
    public function followups()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $data['title'] = 'Follow-Ups & Reminders';
        $data['inquiry_followups'] = $this->crm_model->getInquiryFollowups();
        $data['appointments'] = $this->crm_model->getAppointments('Scheduled');
        $data['pending_tasks'] = $this->crm_model->getTasks('Pending');
        $data['office_visits'] = $this->crm_model->getOfficeVisits(date('Y-m-d'), date('Y-m-d'));
        $this->admin('office/followups', $data);
    }

    // --- EXHIBITION STAFF ASSIGNMENT & TRACKING ---
    public function exhibitionStaff()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $eid = (int)($this->request->getGet('eid') ?: 0);
        $status = $this->request->getGet('status') ?: 'all';
        $data['title'] = 'Exhibition Staff Duty & Tracking';
        $data['filter_eid'] = $eid;
        $data['filter_status'] = $status;
        $data['assignments'] = $this->crm_model->getExhibitionStaff($eid, $status);
        $data['exhibitions'] = $this->exhibition_model->exhibitiondetails();
        $data['staff_list'] = $this->crm_model->getStaff(true);
        $this->admin('office/exhibition_staff', $data);
    }

    public function saveExhibitionStaff()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $post = $this->request->getPost();
        $eid = (int)($post['e_id'] ?? 0);
        $staffId = (int)($post['staff_id'] ?? 0);
        if ($eid <= 0 || $staffId <= 0) {
            return redirect()->to(base_url().'exhibitionstaff')->with('crm_error', 'Please select both Exhibition and Staff Member.');
        }

        $this->crm_model->saveExhibitionStaff([
            'e_id'         => $eid,
            'staff_id'     => $staffId,
            'es_role'      => trim((string)($post['es_role'] ?? '')) ?: 'Booth Duty',
            'es_duty_date' => trim((string)($post['es_duty_date'] ?? '')) ?: date('Y-m-d'),
            'es_shift'     => trim((string)($post['es_shift'] ?? '')) ?: 'Full Day',
            'es_status'    => 'Assigned',
            'es_notes'     => trim((string)($post['es_notes'] ?? '')),
        ]);

        return redirect()->to(base_url().'exhibitionstaff'.($eid ? '?eid='.$eid : ''))->with('crm_msg', 'Staff assigned to exhibition successfully.');
    }

    public function setExhibitionStaffStatus($id, $status)
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $map = [
            'assigned'  => 'Assigned',
            'attended'  => 'Attended',
            'completed' => 'Completed',
            'absent'    => 'Absent',
        ];
        $key = strtolower((string)$status);
        if (isset($map[$key])) {
            $this->crm_model->updateExhibitionStaffStatus((int)$id, $map[$key]);
        }
        return redirect()->to(base_url().'exhibitionstaff')->with('crm_msg', 'Exhibition staff status updated to '.($map[$key] ?? $status).'.');
    }

    public function deleteExhibitionStaff($id)
    {
        if (!$this->requireAdmin()) {
            return redirect()->to(base_url().'/');
        }
        $this->crm_model->deleteExhibitionStaff((int)$id);
        return redirect()->to(base_url().'exhibitionstaff')->with('crm_msg', 'Exhibition assignment removed.');
    }
}
