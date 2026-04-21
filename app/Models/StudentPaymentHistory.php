<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPaymentHistory extends Model
{
    protected $fillable = [
        "paid_amount",
        "student_application_id",
        "paid_date",
        "document_path",
        "payment_date"
    ];

    public function application()
    {
        return $this->belongsTo(StudentApplication::class, 'student_application_id', 'id');
    }
}