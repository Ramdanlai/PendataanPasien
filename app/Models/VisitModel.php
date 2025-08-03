<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitModel extends Model
{
    protected $table            = 'visits';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'patient_id', 
        'user_id', 
        'purpose_of_visit', 
        'diagnosis', 
        'actions_taken', 
        'next_visit_date',
        'created_at' // Tambahkan created_at ke allowedFields
    ];

    // Dates
    protected $useTimestamps = false; // Nonaktifkan timestamps otomatis
    
    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
}