<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Report;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reportable_type' => 'required|in:App\Models\Topic,App\Models\Post',
            'reportable_id' => 'required|integer',
            'reason' => 'required|string|max:1000',
        ]);

        $model = $data['reportable_type']::findOrFail($data['reportable_id']);

        $existing = Report::where('user_id', auth()->id())
            ->where('reportable_type', $data['reportable_type'])
            ->where('reportable_id', $data['reportable_id'])
            ->where('status', Report::STATUS_PENDING)
            ->exists();

        if ($existing) {
            return back()->with('error', 'You already reported this content.');
        }

        Report::create([
            'reportable_type' => $data['reportable_type'],
            'reportable_id' => $data['reportable_id'],
            'user_id' => auth()->id(),
            'reason' => $data['reason'],
        ]);

        return back()->with('status', 'Thank you. Your report has been submitted.');
    }

    public function index(): View
    {
        $this->authorizeAccess();

        $reports = Report::with(['user', 'handler', 'reportable'])
            ->latest()
            ->paginate(30);

        return view('admin.reports', compact('reports'));
    }

    public function show(int $id): View
    {
        $this->authorizeAccess();
        $report = Report::with(['user', 'handler', 'reportable'])->findOrFail($id);
        return view('admin.report-show', compact('report'));
    }

    public function resolve(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAccess();
        $report = Report::findOrFail($id);

        $report->update([
            'status' => Report::STATUS_RESOLVED,
            'handled_by' => auth()->id(),
            'handled_note' => $request->note,
            'handled_at' => now(),
        ]);

        if ($request->action === 'delete_content' && $report->reportable) {
            $report->reportable->delete();
        }

        return redirect()->route('admin.reports')
            ->with('status', 'Report resolved.');
    }

    public function dismiss(int $id): RedirectResponse
    {
        $this->authorizeAccess();
        $report = Report::findOrFail($id);

        $report->update([
            'status' => Report::STATUS_DISMISSED,
            'handled_by' => auth()->id(),
            'handled_at' => now(),
        ]);

        return redirect()->route('admin.reports')
            ->with('status', 'Report dismissed.');
    }

    protected function authorizeAccess(): void
    {
        if (!auth()->user()?->isStaff()) {
            abort(403);
        }
    }
}