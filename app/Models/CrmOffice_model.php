<?php

namespace App\Models;

use CodeIgniter\Model;

class CrmOffice_model extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    // --- BRANCHES ---
    public function getBranches($onlyActive = false)
    {
        $b = $this->db->table('branches br')
            ->select('br.*, c.c_name as company_name, (SELECT COUNT(*) FROM staff st WHERE st.branch_id = br.b_id AND st.st_status = 1) as staff_count')
            ->join('companies c', 'c.c_id = br.c_id', 'left');
        if ($onlyActive) {
            $b->where('br.b_status', 1);
        }
        return $b->orderBy('br.b_name', 'ASC')->get()->getResultArray();
    }

    public function getBranchById($id)
    {
        return $this->db->table('branches br')
            ->select('br.*, c.c_name as company_name')
            ->join('companies c', 'c.c_id = br.c_id', 'left')
            ->where('br.b_id', (int)$id)
            ->get()->getRowArray();
    }

    public function getStaffTypes()
    {
        return [
            'Receptionist',
            'Branch Manager',
            'Business Development Officer',
            'Sales Executive',
            'Relationship Manager',
            'Coordinator',
            'Support Staff',
            'Other',
        ];
    }

    public function saveBranch(array $data, $id = 0)
    {
        $b = $this->db->table('branches');
        if ((int)$id > 0) {
            return $b->where('b_id', (int)$id)->update($data);
        }
        $b->insert($data);
        return $this->db->insertID();
    }

    public function toggleBranchStatus($id)
    {
        $row = $this->db->table('branches')->where('b_id', (int)$id)->get()->getRowArray();
        if (!$row) { return false; }
        $next = ((int)$row['b_status'] === 1) ? 0 : 1;
        return $this->db->table('branches')->where('b_id', (int)$id)->update(['b_status' => $next]);
    }

    // --- CRM STAFF ---
    public function getStaff($onlyActive = false, $branchId = 0)
    {
        $b = $this->db->table('staff st')
            ->select('st.*, br.b_name as branch_name')
            ->join('branches br', 'br.b_id = st.branch_id', 'left');
        if ($onlyActive) {
            $b->where('st.st_status', 1);
        }
        if ((int)$branchId > 0) {
            $b->where('st.branch_id', (int)$branchId);
        }
        return $b->orderBy('st.st_name', 'ASC')->get()->getResultArray();
    }

    public function saveStaff(array $data, $id = 0)
    {
        $b = $this->db->table('staff');
        if ($id > 0) {
            return $b->where('st_id', $id)->update($data);
        }
        $b->insert($data);
        return $this->db->insertID();
    }

    public function toggleStaffStatus($id)
    {
        $row = $this->db->table('staff')->where('st_id', $id)->get()->getRowArray();
        if (!$row) {
            return false;
        }
        $next = ((int)$row['st_status'] === 1) ? 0 : 1;
        return $this->db->table('staff')->where('st_id', $id)->update(['st_status' => $next]);
    }

    public function authenticateStaff($login, $password)
    {
        $cleanLogin = trim((string)$login);
        $cleanMobile = preg_replace('/\D+/', '', $cleanLogin);
        $b = $this->db->table('staff')
            ->where('st_status', 1)
            ->where('st_password', (string)$password);
        $b->groupStart()
            ->where('LOWER(st_email)', strtolower($cleanLogin));
        if ($cleanMobile !== '') {
            $b->orWhere('st_mobile', $cleanMobile);
        }
        $b->groupEnd();
        return $b->get()->getRowArray();
    }

    // --- OFFICE VISITORS (LOGGED BY STAFF) ---
    public function getOfficeVisits($dateFrom = null, $dateTo = null, $loggedByStaffId = 0)
    {
        $b = $this->db->table('office_visits ov')
            ->select('ov.*, s.st_name as staff_name, s.st_type as staff_type, s.st_email as staff_email, s.st_mobile as staff_mobile, br.b_name as branch_name')
            ->join('staff s', 's.st_id = ov.staff_id', 'left')
            ->join('branches br', 'br.b_id = ov.branch_id', 'left');
        if ($dateFrom) {
            $b->where('ov.ov_date >=', $dateFrom);
        }
        if ($dateTo) {
            $b->where('ov.ov_date <=', $dateTo);
        }
        if ((int)$loggedByStaffId > 0) {
            $b->where('ov.logged_by_staff_id', (int)$loggedByStaffId);
        }
        return $b->orderBy('ov.ov_date', 'DESC')->orderBy('ov.ov_id', 'DESC')->get()->getResultArray();
    }

    public function saveOfficeVisit(array $data)
    {
        $this->db->table('office_visits')->insert($data);
        return $this->db->insertID();
    }

    public function countTodayOfficeVisits()
    {
        $row = $this->db->table('office_visits')
            ->selectCount('ov_id', 'cnt')
            ->where('ov_date', date('Y-m-d'))
            ->get()->getRowArray();
        return $row ? (int)$row['cnt'] : 0;
    }

    // --- APPOINTMENTS / MEETINGS ---
    public function getAppointments($status = 'all', $staffId = 0)
    {
        $b = $this->db->table('appointments ap')
            ->select('ap.*, s.st_name as staff_name, s.st_email as staff_email, s.st_mobile as staff_mobile')
            ->join('staff s', 's.st_id = ap.staff_id', 'left');
        if ($status !== 'all') {
            $b->where('ap.ap_status', $status);
        }
        if ((int)$staffId > 0) {
            $b->where('ap.staff_id', (int)$staffId);
        }
        return $b->orderBy('ap.ap_date', 'ASC')->orderBy('ap.ap_start_time', 'ASC')->get()->getResultArray();
    }

    public function getAppointmentById($id)
    {
        return $this->db->table('appointments ap')
            ->select('ap.*, s.st_name as staff_name, s.st_email as staff_email, s.st_mobile as staff_mobile')
            ->join('staff s', 's.st_id = ap.staff_id', 'left')
            ->where('ap.ap_id', $id)
            ->get()->getRowArray();
    }

    public function saveAppointment(array $data)
    {
        $this->db->table('appointments')->insert($data);
        return $this->db->insertID();
    }

    public function updateAppointmentStatus($id, $status)
    {
        return $this->db->table('appointments')->where('ap_id', $id)->update(['ap_status' => $status]);
    }

    public function markAppointmentReminderSent($id)
    {
        return $this->db->table('appointments')->where('ap_id', $id)->update(['ap_reminder_sent' => 1]);
    }

    public function getPendingAppointmentsCount()
    {
        $row = $this->db->table('appointments')
            ->selectCount('ap_id', 'cnt')
            ->where('ap_status', 'Scheduled')
            ->get()->getRowArray();
        return $row ? (int)$row['cnt'] : 0;
    }

    // --- CRM TASKS ---
    public function getTasks($status = 'all', $staffId = 0)
    {
        $b = $this->db->table('crm_tasks t')
            ->select('t.*, s.st_name as staff_name, s.st_email as staff_email, s.st_mobile as staff_mobile, i.i_name as inquiry_name')
            ->join('staff s', 's.st_id = t.staff_id', 'left')
            ->join('inquiry i', 'i.i_id = t.i_id', 'left');
        if ($status !== 'all') {
            $b->where('t.tk_status', $status);
        }
        if ((int)$staffId > 0) {
            $b->where('t.staff_id', (int)$staffId);
        }
        return $b->orderBy('t.tk_due_date', 'ASC')->orderBy('t.tk_id', 'DESC')->get()->getResultArray();
    }

    public function saveTask(array $data)
    {
        $this->db->table('crm_tasks')->insert($data);
        return $this->db->insertID();
    }

    public function updateTaskStatus($id, $status)
    {
        return $this->db->table('crm_tasks')->where('tk_id', $id)->update(['tk_status' => $status]);
    }

    public function markTaskReminderSent($id)
    {
        return $this->db->table('crm_tasks')->where('tk_id', $id)->update(['tk_reminder_sent' => 1]);
    }

    public function getPendingTasksCount()
    {
        $row = $this->db->table('crm_tasks')
            ->selectCount('tk_id', 'cnt')
            ->whereIn('tk_status', ['Pending', 'In Progress'])
            ->get()->getRowArray();
        return $row ? (int)$row['cnt'] : 0;
    }

    // --- FOLLOW-UPS & REMINDERS ---
    public function getInquiryFollowups($staffId = 0)
    {
        $b = $this->db->table('inquiry i')
            ->select('i.*, ij.ij_name, isrc.is_name, s.st_name as staff_name, s.st_mobile as staff_mobile, s.st_email as staff_email')
            ->join('inquiryjourney ij', 'ij.ij_id = i.ij_id', 'left')
            ->join('inquirysource isrc', 'isrc.is_id = i.is_id', 'left')
            ->join('staff s', 's.st_id = i.staff_id', 'left')
            ->where('i.i_status', 1);
        if ((int)$staffId > 0) {
            $b->where('i.staff_id', (int)$staffId);
        }
        return $b->orderBy('i.i_followupdate', 'ASC')->get()->getResultArray();
    }

    // --- EXHIBITION STAFF ASSIGNMENT & TRACKING ---
    public function getExhibitionStaff($eid = 0, $status = 'all', $staffId = 0)
    {
        $b = $this->db->table('exhibition_staff es')
            ->select('es.*, e.e_name, e.e_location, e.e_sdate, e.e_edate, s.st_name as staff_name, s.st_role as staff_role, s.st_mobile as staff_mobile, s.st_email as staff_email, s.st_access_scope as staff_scope, (SELECT COUNT(*) FROM visitor v WHERE v.e_id = es.e_id AND v.v_addedId = es.staff_id AND v.v_status = 1) as visitors_captured')
            ->join('exhibition e', 'e.e_id = es.e_id', 'left')
            ->join('staff s', 's.st_id = es.staff_id', 'left');
        if ((int)$eid > 0) {
            $b->where('es.e_id', (int)$eid);
        }
        if ($status !== 'all') {
            $b->where('es.es_status', $status);
        }
        if ((int)$staffId > 0) {
            $b->where('es.staff_id', (int)$staffId);
        }
        return $b->orderBy('es.es_duty_date', 'DESC')->orderBy('es.es_id', 'DESC')->get()->getResultArray();
    }

    public function saveExhibitionStaff(array $data, $id = 0)
    {
        if ((int)$id > 0) {
            return $this->db->table('exhibition_staff')->where('es_id', (int)$id)->update($data);
        }
        $this->db->table('exhibition_staff')->insert($data);
        return $this->db->insertID();
    }

    public function updateExhibitionStaffStatus($id, $status, $staffIdOnly = 0)
    {
        $b = $this->db->table('exhibition_staff')->where('es_id', (int)$id);
        if ((int)$staffIdOnly > 0) {
            $b->where('staff_id', (int)$staffIdOnly);
        }
        return $b->update(['es_status' => $status]);
    }

    public function deleteExhibitionStaff($id)
    {
        return $this->db->table('exhibition_staff')->where('es_id', (int)$id)->delete();
    }

    public function syncExhibitionStaff($eid, array $staffIds, $role = 'Booth Duty', $dutyDate = null, $shift = 'Full Day', $notes = '')
    {
        $eid = (int)$eid;
        if ($eid <= 0) { return false; }
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $staffIds), function ($v) { return $v > 0; })));

        $existingRows = $this->db->table('exhibition_staff')->where('e_id', $eid)->get()->getResultArray();
        $existingMap = [];
        foreach ($existingRows as $row) {
            $existingMap[(int)$row['staff_id']] = $row;
        }

        // Remove unassigned staff
        foreach ($existingMap as $sid => $row) {
            if (!in_array($sid, $cleanIds, true)) {
                $this->db->table('exhibition_staff')->where('es_id', (int)$row['es_id'])->delete();
            }
        }

        // Add or update selected staff
        foreach ($cleanIds as $sid) {
            if (isset($existingMap[$sid])) {
                $this->db->table('exhibition_staff')->where('es_id', (int)$existingMap[$sid]['es_id'])->update([
                    'es_role'      => $role ?: ($existingMap[$sid]['es_role'] ?: 'Booth Duty'),
                    'es_duty_date' => $dutyDate ?: $existingMap[$sid]['es_duty_date'],
                    'es_shift'     => $shift ?: ($existingMap[$sid]['es_shift'] ?: 'Full Day'),
                    'es_notes'     => $notes !== '' ? $notes : $existingMap[$sid]['es_notes'],
                ]);
            } else {
                $this->db->table('exhibition_staff')->insert([
                    'e_id'         => $eid,
                    'staff_id'     => $sid,
                    'es_role'      => $role ?: 'Booth Duty',
                    'es_duty_date' => $dutyDate ?: date('Y-m-d'),
                    'es_shift'     => $shift ?: 'Full Day',
                    'es_status'    => 'Assigned',
                    'es_notes'     => $notes,
                ]);
            }
        }
        return true;
    }
}
