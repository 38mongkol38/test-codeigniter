<?php

namespace App\Models;

use CodeIgniter\Model;

class ElectricityModel extends Model
{
    // บอกว่า Model นี้จัดการกับตารางอะไร
    protected $table = 'electricity_records';
    
    // คีย์หลักของตารางคืออะไร
    protected $primaryKey = 'id';
    
    // สำคัญมาก! บอก CI4 ว่าอนุญาตให้บันทึกข้อมูลลงคอลัมน์ไหนได้บ้าง (กันแฮกเกอร์แอบยัดข้อมูล)
    protected $allowedFields = ['month_name', 'electricity_unit'];
}

?>