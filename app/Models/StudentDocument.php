<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentDocument extends Model
{
    public const TYPES = [
        'registro_civil' => 'Civil registry',
        'consentimiento_informado' => 'Informed consent',
        'recibo_servicio_publico' => 'Utility bill',
        'certificado_eps' => 'Health insurance certificate',
        'documento_acudiente' => 'Guardian identification document',
        'otro' => 'Other',
    ];

    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'student_id',
        'document_type',
        'other_detail',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'uploaded_by',
        'status',
        'review_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getDocumentTypeLabelAttribute(): string
    {
        return __(self::TYPES[$this->document_type] ?? $this->document_type);
    }

    public function getStatusLabelAttribute(): string
    {
        return __(self::STATUSES[$this->status] ?? $this->status);
    }
}
