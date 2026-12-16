<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\StudySession;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ScheduleGeneratorService
{
    public function generate(Exam $exam): void
    {
        $exam->studySessions()->delete();

        $subjects = $exam->subjects;
        if ($subjects->isEmpty()) {
            return;
        }

        $refDate = Carbon::parse($exam->exam_date);
        $startOfMonth = $refDate->copy()->startOfMonth();
        $endOfMonth = $refDate->copy()->endOfMonth();

        // 1. Primeiro, insere as Provas / Entregas de Projeto (data única, não se repete)
        foreach ($subjects as $subject) {
            if ($subject->specific_date) {
                $eventDate = Carbon::parse($subject->specific_date);
                if ($eventDate->between($startOfMonth, $endOfMonth)) {
                    StudySession::create([
                        'exam_id' => $exam->id,
                        'subject_id' => $subject->id,
                        'scheduled_date' => $eventDate->format('Y-m-d'),
                        'duration_minutes' => 60,
                        'completed' => false,
                    ]);
                }
            }
        }

        // 2. Depois, distribui as Aulas Recorrentes nos dias da semana marcados
        $period = CarbonPeriod::create($startOfMonth, $endOfMonth);
        foreach ($period as $date) {
            foreach ($subjects as $subject) {
                if (!$subject->specific_date && in_array($date->dayOfWeek, $subject->days_of_week ?? [])) {
                    StudySession::create([
                        'exam_id' => $exam->id,
                        'subject_id' => $subject->id,
                        'scheduled_date' => $date->format('Y-m-d'),
                        'duration_minutes' => 60,
                        'completed' => false,
                    ]);
                }
            }
        }
    }
}