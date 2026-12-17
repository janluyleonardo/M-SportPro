<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentDocument extends Model
{
    public const TYPES = [
        'registro_civil' => 'Registro civil',
        'consentimiento_informado' => 'Consentimiento informado',
        'recibo_servicio_publico' => 'Recibo de servicio público',
        'certificado_eps' => 'Certificado de EPS',
        'documento_acudiente' => 'Documento del acudiente',
        'otro' => 'Otro',
    ];

    public const STATUSES = [
        'pending' => 'Pendiente',
        'approved' => 'Aprobado',
        'rejected' => 'Rechazado',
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
        return self::TYPES[$this->document_type] ?? $this->document_type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
