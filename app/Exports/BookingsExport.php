<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookingsExport implements FromArray, WithHeadings
{
    protected $maxQuestions = 0;
    protected $data;

    public function __construct()
    {
        $this->data = Booking::all();

        // calculate max questions here
        foreach ($this->data as $item) {
            $count = count($item->report ?? []);
            if ($count > $this->maxQuestions) {
                $this->maxQuestions = $count;
            }
        }
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->data as $item) {
            $row = [
                $item->name,
                $item->email,
                $item->phone,
                $item->address,
                $item->booking_type,
                $item->created_at,
            ];

            foreach ($item->report ?? [] as $report) {
                $row[] = $report['question'];

                $answer = is_array($report['answer'])
                    ? implode(', ', $report['answer'])
                    : $report['answer'];

                $row[] = $answer;
            }

            // fill empty cells
            $remaining = $this->maxQuestions - count($item->report ?? []);
            for ($i = 0; $i < $remaining; $i++) {
                $row[] = '';
                $row[] = '';
            }

            $rows[] = $row;
        }

        return $rows;
    }

    public function headings(): array
    {
        $headings = ['Name', 'Email', 'Phone', 'Address', 'Booking Type', 'Booked At'];

        for ($i = 1; $i <= $this->maxQuestions; $i++) {
            $headings[] = "Q$i";
            $headings[] = "A$i";
        }

        return $headings;
    }
}
