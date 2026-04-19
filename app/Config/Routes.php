<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// วิ่งไปที่ Controller ชื่อ GreenOffice และเรียกฟังก์ชัน index
$routes->get('green-office', 'GreenOffice::index');
// วิ่งไปที่ Controller ชื่อ GreenOffice และเรียกฟังก์ชัน about_us
$routes->get('green-office/about', 'GreenOffice::about_us');
// วิ่งไปที่ Controller ชื่อ GreenOffice และเรียกฟังก์ชัน contact
$routes->get('green-office/contact', 'GreenOffice::contact');

// ถ้าผู้ใช้พิมพ์ /green-office/report/5 
// ระบบจะโยนเลข 5 ไปใส่แทนที่ $1
$routes->get('green-office/report/(:num)/(:any)', 'GreenOffice::view_report/$1/$2');

// 1. เส้นทางสำหรับเปิดหน้าฟอร์มให้กรอกข้อมูล
$routes->get('green-office/form', 'GreenOffice::show_form');

// 2. เส้นทางสำหรับรับข้อมูลที่ถูกส่งมาจากการกดปุ่ม Submit (สังเกตว่าใช้ ->post)
// $routes->post('green-office/save', 'GreenOffice::save_data');
$routes->post('green-office/save', 'GreenOffice::save_data_db');

// เส้นทางใหม่สำหรับรับข้อมูลแบบ AJAX
$routes->get('green-office/form-ajax', 'GreenOffice::show_form_ajax');
$routes->post('green-office/save-ajax', 'GreenOffice::save_data_ajax');

// 1. หน้าตารางแสดงข้อมูลทั้งหมด
$routes->get('green-office/list', 'GreenOffice::list_data');

// 2. หน้าฟอร์มสำหรับแก้ไขข้อมูล (ต้องส่ง ID ไปด้วย)
$routes->get('green-office/edit/(:num)', 'GreenOffice::edit_form/$1');

// 3. รับข้อมูลจากฟอร์มแก้ไขเพื่ออัปเดตลงฐานข้อมูล
$routes->post('green-office/update/(:num)', 'GreenOffice::update_data/$1');

// 4. ลบข้อมูล
$routes->get('green-office/delete/(:num)', 'GreenOffice::delete_data/$1');