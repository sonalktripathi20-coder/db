<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Public third-party Branch & Walk-In Visitor QR Check-In controller (accessible without login).
 */
class BranchVisitor extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->crm_model = new \App\Models\CrmOffice_model();
        $this->country_model = new \App\Models\Country_model();
    }

    public function index($branchId = 0)
    {
        $bid = (int)$branchId;
        $branch = null;
        if ($bid > 0) {
            $branch = $this->crm_model->getBranchById($bid);
            if (!$branch || (int)$branch['b_status'] !== 1) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }

        $data['title'] = $branch ? ('Visitor Check-In - ' . $branch['b_name']) : 'Visitor Check-In (QR Form)';
        $data['branch'] = $branch;
        $data['branch_id'] = $bid;
        $data['branches'] = $bid > 0 ? [] : $this->crm_model->getBranches(true);
        $data['staff_list'] = $this->crm_model->getStaff(true, $bid);
        $data['staff_types'] = $this->crm_model->getStaffTypes();
        $data['country_list'] = $this->country_model->getWhere([]);

        echo view('checkin/branch_form', ['data' => $data]);
    }

    public function submit($branchId = 0)
    {
        $bid = (int)$branchId;
        $branch = null;
        if ($bid > 0) {
            $branch = $this->crm_model->getBranchById($bid);
            if (!$branch || (int)$branch['b_status'] !== 1) {
                return $this->response->setJSON(['result' => 'fail', 'error' => 'Branch not found or inactive.']);
            }
        }

        $record = $this->request->getPost();
        $rules = [
            'name'        => 'required|trim',
            'companyname' => 'trim',
            'designation' => 'trim',
            'isdcode'     => 'required|trim',
            'mobile'      => 'required|trim',
            'purpose'     => 'trim',
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON($this->validator->getErrors());
        }

        $selectedBranchId = $bid > 0 ? $bid : (int)($record['branch_id'] ?? 0);
        if (!$branch && $selectedBranchId > 0) {
            $branch = $this->crm_model->getBranchById($selectedBranchId);
        }

        $staffId = (int)($record['staff_id'] ?? 0);
        $meetCustom = trim((string)($record['meetperson'] ?? ''));
        if ($staffId > 0 && $meetCustom === '') {
            foreach ($this->crm_model->getStaff(true) as $s) {
                if ((int)$s['st_id'] === $staffId) {
                    $meetCustom = $s['st_name'];
                    if ($selectedBranchId === 0 && (int)($s['branch_id'] ?? 0) > 0) {
                        $selectedBranchId = (int)$s['branch_id'];
                    }
                    break;
                }
            }
        }

        $branchName = $branch ? $branch['b_name'] : 'Walk-In';
        $res = $this->crm_model->saveOfficeVisit([
            'ov_date'            => date('Y-m-d'),
            'ov_name'            => trim((string)($record['name'] ?? '')),
            'ov_company'         => trim((string)($record['companyname'] ?? '')),
            'ov_designation'     => trim((string)($record['designation'] ?? '')),
            'ov_isdcode'         => preg_replace('/\D+/', '', (string)($record['isdcode'] ?? '91')) ?: '91',
            'ov_mobile'          => preg_replace('/\D+/', '', (string)($record['mobile'] ?? '')),
            'ov_email'           => '',
            'branch_id'          => $selectedBranchId,
            'staff_id'           => $staffId,
            'ov_meet_person'     => $meetCustom,
            'ov_purpose'         => trim((string)($record['purpose'] ?? '')),
            'ov_status'          => 'Logged',
            'ov_added_by'        => 'Visitor QR (' . $branchName . ')',
            'logged_by_staff_id' => 0,
        ]);

        if ($res) {
            return $this->response->setJSON([
                'result'      => 'success',
                'ov_id'       => $res,
                'branch_name' => $branchName,
                'welcome_msg' => 'Thank you! Your visit details have been submitted' . ($branch ? (' for ' . $branch['b_name']) : '') . '.',
            ]);
        }

        return $this->response->setJSON(['result' => 'fail']);
    }
}
