<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\StudySession;
use App\Models\Subject;
use App\Services\ScheduleGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = auth()->user()->exams()->with('subjects')->get();
        return view('exams.index', compact('exams'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'exam_date' => 'required|date',
        ]);

        $exam = auth()->user()->exams()->create($data);

        return redirect()->route('exams.show', $exam);
    }

    public function destroy(Exam $exam)
    {
        abort_if($exam->user_id !== auth()->id(), 403);
        $exam->delete();

        return redirect()->route('dashboard');
    }

    public function show(Exam $exam)
    {
        abort_if($exam->user_id !== auth()->id(), 403);

        $sessions = $exam->studySessions()
            ->with('subject')
            ->get()
            ->groupBy('scheduled_date');

        // Monta a grade do calendário mensal (Segunda a Domingo)
        $refDate = Carbon::parse($exam->exam_date);
        $startOfMonth = $refDate->copy()->startOfMonth();
        $endOfMonth = $refDate->copy()->endOfMonth();

        // Ajusta início da grade para começar na Segunda-feira (como na imagem)
        $calendarStart = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $endOfMonth->copy()->endOfWeek(Carbon::SUNDAY);

        $calendarDays = [];
        $current = $calendarStart->copy();
        while ($current->lte($calendarEnd)) {
            $calendarDays[] = $current->copy();
            $current->addDay();
        }

        return view('exams.show', compact('exam', 'sessions', 'calendarDays', 'refDate'));
    }

public function addSubject(Request $request, Exam $exam, ScheduleGeneratorService $generator)
{
    abort_if($exam->user_id !== auth()->id(), 403);

    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:weekly,single',
        'days_of_week' => 'required_if:type,weekly|array',
        'days_of_week.*' => 'integer|between:0,6',
        'specific_date' => 'required_if:type,single|nullable|date',
    ]);

    $exam->subjects()->create([
        'name' => $request->name,
        'days_of_week' => $request->type === 'weekly' ? array_map('intval', $request->days_of_week ?? []) : null,
        'specific_date' => $request->type === 'single' ? $request->specific_date : null,
    ]);

    // Gera/atualiza o calendário automaticamente na mesma hora!
    $generator->generate($exam);

    return back()->with('status', 'Adicionado e calendário atualizado!');
}

public function destroySubject(Exam $exam, Subject $subject, ScheduleGeneratorService $generator)
{
    abort_if($exam->user_id !== auth()->id(), 403);
    $subject->delete();

    // Atualiza o calendário automaticamente ao remover
    $generator->generate($exam);

    return back()->with('status', 'Removido e calendário atualizado!');
}

    public function generateSchedule(Exam $exam, ScheduleGeneratorService $generator)
    {
        abort_if($exam->user_id !== auth()->id(), 403);
        $generator->generate($exam);

        return back()->with('status', 'Calendário gerado com sucesso!');
    }

    public function toggleSession(StudySession $session)
    {
        abort_if($session->exam->user_id !== auth()->id(), 403);
        $session->update(['completed' => !$session->completed]);

        return back();
    }
}