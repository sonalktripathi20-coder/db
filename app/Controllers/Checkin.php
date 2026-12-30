<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Checkin extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->visitor_model = new \App\Models\Visitor_model();
        $this->businesscategory_model = new \App\Models\BusinessCategory_model();
        $this->exhibition_model = new \App\Models\Exhibition_model();
        $this->services_model = new \App\Models\Services_model();
        $this->country_model = new \App\Models\Country_model();
    }

    public function index($id)
    {
        $exhibition = $this->exhibition_model->getWhere(['exhibition.e_id' => $id, 'e_status' => '1']);
        if (!is_array($exhibition) || !count($exhibition)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['title'] = 'Visitor Check-In - ' . $exhibition[0]['e_name'];
        $data['e'] = $exhibition[0];
        $data['businesscategory_list'] = $this->businesscategory_model->getWhere(['bc_status' => '1']);
        $data['services_list'] = $this->services_model->getWhere(['s_status' => '1']);
        $data['country_list'] = $this->country_model->getWhere([]);

        echo view('checkin/form', ['data' => $data]);
    }

    public function submit($id)
    {
        $exhibition = $this->exhibition_model->getWhere(['exhibition.e_id' => $id, 'e_status' => '1']);
        if (!is_array($exhibition) || !count($exhibition)) {
            return $this->response->setJSON(['result' => 'fail', 'error' => 'Exhibition not found.']);
        }

        $record = $this->request->getPost();
        $rules = [
            'name'        => 'required|trim',
            'companyname' => 'required|trim',
            'isdcode'     => 'required|trim',
            'mobile'      => 'required|trim',
            'email'       => 'trim',
            'bcid'        => 'trim',
            'requirement' => 'trim',
        ];
        if (($record['bcid'] ?? '') === 'Others') {
            $rules['others'] = 'required|trim';
        }

        if (!$this->validate($rules)) {
            return $this->response->setJSON($this->validator->getErrors());
        }

        $service = '';
        $servicesname = '';
        if (!empty($record['service']) && is_array($record['service'])) {
            $service = implode(',', $record['service']);
            $names = [];
            foreach ($record['service'] as $sid) {
                $n = $this->services_model->getservicesname($sid);
                if ($n) {
                    $names[] = $n;
                }
            }
            $servicesname = implode(' , ', $names);
        }

        $category = $record['bcid'] ?? '';
        if ($category === 'Others') {
            $category = $this->businesscategory_model->businesscategoryinsert([
                'bc_name'   => $record['others'],
                'bc_status' => '1',
            ]);
        }

        $insertData = [
            'e_id'          => $id,
            'v_name'        => $record['name'],
            'v_isdcode'     => $record['isdcode'],
            'v_mobile'      => preg_replace('/\D+/', '', (string)$record['mobile']),
            'v_email'       => $record['email'] ?? '',
            'v_companyname' => $record['companyname'],
            'v_sid'         => $service,
            'v_services'    => $servicesname,
            'bc_id'         => $category ?: 0,
            'v_chaptername' => $record['chaptername'] ?? '',
            'v_requirement' => $record['requirement'] ?? '',
            'v_status'      => '1',
            'v_addedDate'   => date('Y-m-d'),
            'v_addedId'     => $exhibition[0]['c_id'],
            'v_addedBy'     => 'qr_kiosk',
        ];

        $res = $this->visitor_model->visitorinsert($insertData);
        if ($res) {
            return $this->response->setJSON([
                'result'          => 'success',
                'v_id'            => $res,
                'exhibition_name' => $exhibition[0]['e_name'],
                'welcome_msg'     => $exhibition[0]['e_msg1'] ?: 'Thank you for visiting our stall! Our team will connect with you shortly.',
            ]);
        }

        return $this->response->setJSON(['result' => 'fail']);
    }
}
