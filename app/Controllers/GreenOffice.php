<?php

namespace App\Controllers;

class GreenOffice extends BaseController
{
    public function index(): string
    {
        return view('green_office_view');
    }

    public function about_us(): string
    {
        return view('green_office_about_view');
    }

    public function contact(): string
    {
        return view('green_office_contact_view');
    }

    public function view_report($report_id, $report_name): string
    {
        // ในที่นี้เราจะส่งข้อมูล report_id ไปยัง view เพื่อแสดงผล
        $data['report_id'] = $report_id;
        $data['report_name'] = $report_name;
        return view('green_office_report_view', $data);
    }

    // ฟังก์ชันที่ 1: หน้าที่แค่เรียกแสดงผลหน้าฟอร์ม
    public function show_form()
    {
        return view('green_office_form');
    }

    // ฟังก์ชันที่ 2: หน้าที่รับข้อมูลที่ส่งมาจากฟอร์ม
    public function save_data()
    {
        // ใช้คำสั่ง getPost() และใส่ 'ชื่อของ input' ในหน้าฟอร์ม (name="")
        $month = $this->request->getPost('month_name');
        $unit = $this->request->getPost('electricity_unit');

        // ในการทำงานจริง ตรงนี้คุณจะเขียนโค้ดเพื่อบันทึกตัวแปร $month และ $unit ลงฐานข้อมูล

        // แต่เพื่อการทดสอบ เราจะลองให้มันแสดงผลลัพธ์ออกมาก่อนครับ
        // ฟังก์ชัน esc() ใช้ครอบตัวแปรเพื่อป้องกันผู้ใช้พิมพ์โค้ดอันตราย (XSS) เข้ามา
        // echo "<h3>ระบบได้รับข้อมูลเรียบร้อยแล้ว!</h3>";
        // echo "เดือนประเมิน: " . esc($month) . "<br>";
        // echo "หน่วยไฟฟ้าที่ใช้: " . esc($unit) . " kWh";
        $data['month'] = esc($month);
        $data['unit'] = esc($unit);

        return view('green_office_form_save', $data);
    }

    public function save_data_db_v1()
    {
        // 1. รับค่าจากฟอร์ม (เหมือนเดิม)
        $month = $this->request->getPost('month_name');
        $unit = $this->request->getPost('electricity_unit');

        // 2. เรียกใช้งาน Model ที่เราเพิ่งสร้าง
        $model = new \App\Models\ElectricityModel();

        // 3. จัดเตรียมข้อมูลเป็น Array ให้ตรงกับชื่อคอลัมน์ในตาราง
        $data = [
            'month_name'       => $month,
            'electricity_unit' => $unit
        ];

        // 4. สั่งบันทึกลงฐานข้อมูลด้วยคำสั่ง insert() สั้นๆ แค่นี้เลย!
        if ($model->insert($data)) {
            echo "<h3>บันทึกข้อมูลลงฐานข้อมูลเรียบร้อยแล้ว! 🥳</h3>";
            echo "<a href='" . base_url('green-office/form') . "'>กลับไปหน้าฟอร์ม</a>";
        } else {
            echo "<h3>เกิดข้อผิดพลาดในการบันทึกข้อมูล</h3>";
        }
    }

    public function save_data_db()
    {
        $month = $this->request->getPost('month_name');
        $unit = $this->request->getPost('electricity_unit');

        $model = new \App\Models\ElectricityModel();

        $data = [
            'month_name'       => $month,
            'electricity_unit' => $unit
        ];

        // ตรวจสอบว่าบันทึกสำเร็จหรือไม่
        if ($model->insert($data)) {
            // 1. สร้างข้อความแจ้งเตือนชั่วคราว (Flashdata) เก็บไว้ใน Session
            session()->setFlashdata('success', 'บันทึกข้อมูลการใช้ไฟฟ้าประจำเดือน ' . $month . ' เรียบร้อยแล้ว!');

            // 2. สั่งให้กระโดดกลับไปที่หน้าฟอร์ม (หรือจะเปลี่ยนเป็นหน้า Dashboard ก็ได้)
            return redirect()->to(base_url('green-office/form'));
        } else {
            // กรณีบันทึกไม่สำเร็จ
            session()->setFlashdata('error', 'เกิดข้อผิดพลาด ไม่สามารถบันทึกข้อมูลได้');
            return redirect()->to(base_url('green-office/form'));
        }
    }

    public function show_form_ajax()
    {
        return view('green_office_form_ajax');
    }

    public function save_data_ajax()
    {
        // 1. ตรวจสอบก่อนว่ามีการส่งข้อมูลมาแบบ AJAX จริงๆ ใช่ไหม (ป้องกันคนแอบเข้าผ่าน URL)
        if ($this->request->isAJAX()) {

            $month = $this->request->getPost('month_name');
            $unit = $this->request->getPost('electricity_unit');

            $model = new \App\Models\ElectricityModel();
            $data = [
                'month_name'       => $month,
                'electricity_unit' => $unit
            ];

            // 2. บันทึกข้อมูล และเตรียมข้อมูลส่งกลับเป็น JSON
            if ($model->insert($data)) {
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'บันทึกข้อมูลของเดือน ' . esc($month) . ' สำเร็จแล้ว! 🎉',
                    // ส่ง CSRF Token ใหม่กลับไป เพื่อให้ฟอร์มทำงานซ้ำได้โดยไม่ต้องรีเฟรชหน้า
                    'csrf'    => csrf_hash()
                ]);
            } else {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'เกิดข้อผิดพลาด ไม่สามารถบันทึกข้อมูลได้ ❌'
                ]);
            }
        }
    }

    // ---------------------------------------------------------
    // 1. ดึงข้อมูลทั้งหมดมาแสดงในตาราง (Read)
    // ---------------------------------------------------------
    public function list_data()
    {
        $model = new \App\Models\ElectricityModel();

        // ดึงข้อมูลทั้งหมด เรียงจากใหม่ไปเก่า
        $data['records'] = $model->orderBy('id', 'DESC')->findAll();

        return view('green_office_list', $data);
    }

    // ---------------------------------------------------------
    // 2. เปิดหน้าฟอร์มแก้ไข (ดึงข้อมูลเก่ามาโชว์)
    // ---------------------------------------------------------
    public function edit_form($id)
    {
        $model = new \App\Models\ElectricityModel();
        $data['record'] = $model->find($id); // ดึงข้อมูลเฉพาะ ID ที่เลือก

        // ถ้าหาข้อมูลไม่เจอ ให้เด้งกลับไปหน้าตาราง
        if (empty($data['record'])) {
            return redirect()->to(base_url('green-office/list'))->with('error', 'ไม่พบข้อมูลที่ต้องการแก้ไข');
        }

        return view('green_office_edit', $data);
    }

    // ---------------------------------------------------------
    // 3. อัปเดตข้อมูลลงฐานข้อมูล (Update)
    // ---------------------------------------------------------
    public function update_data($id)
    {
        $model = new \App\Models\ElectricityModel();

        $data = [
            'month_name'       => $this->request->getPost('month_name'),
            'electricity_unit' => $this->request->getPost('electricity_unit')
        ];

        $model->update($id, $data); // อัปเดตเฉพาะ ID ที่ระบุ

        // เด้งกลับหน้าตารางพร้อมแจ้งเตือน
        return redirect()->to(base_url('green-office/list'))->with('success', 'แก้ไขข้อมูลเรียบร้อยแล้ว');
    }

    // ---------------------------------------------------------
    // 4. ลบข้อมูล (Delete)
    // ---------------------------------------------------------
    public function delete_data($id)
    {
        $model = new \App\Models\ElectricityModel();

        $model->delete($id); // สั่งลบข้อมูลตาม ID

        return redirect()->to(base_url('green-office/list'))->with('success', 'ลบข้อมูลเรียบร้อยแล้ว');
    }
}
