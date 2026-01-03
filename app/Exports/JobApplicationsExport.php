<?php

namespace App\Exports;

use App\Models\JobApplication;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class JobApplicationsExport implements FromCollection, WithMapping, WithHeadings
{
    protected $jobId;

    public function __construct($jobId = null)
    {
        $this->jobId = $jobId;
    }

    // kembalikan collection JobApplication (akan diexport)
    public function collection()
    {
        $query = JobApplication::with(['user', 'job']);
        if ($this->jobId) {
            $query->where('job_id', $this->jobId);
        }
        return $query->get();
    }

    // mapping tiap baris (urut sesuai headings)
  public function map($application): array
{
    return [
        $application->application_id ?? '',
        $application->user->name ?? '',
        $application->user->email ?? '',
        $application->user->no_hp ?? '',
        $application->job->judul ?? $application->job_id,
        $application->status,
        $application->cv_path ? url('storage/' . $application->cv_path) : '',
        $application->coverletter_path ? url('storage/' . $application->coverletter_path) : '',
        optional($application->created_at)->format('Y-m-d H:i:s'),
    ];
}


    // header kolom di Excel
    public function headings(): array
    {
        return [
            'Application ID',
            'Nama',
            'Email',
            'No HP',
            'Lowongan',
            'Status',
            'CV Path',
            'Coverletter Path',
            'Applied At',
        ];
    }
}