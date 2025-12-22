<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Auction;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Verifica se o current guard admin é realmente um administrador (mesma lógica do AdminController)
     */
    private function isAdmin(): bool
    {
        if (!Auth::guard('admin')->check()) {
            return false;
        }

        $adminId = Auth::guard('admin')->id();
        return DB::table('administrator')->where('id', $adminId)->exists();
    }

    private function unauthorizedResponse(): RedirectResponse
    {
        return redirect('/')->with('error', 'You do not have administrative privileges.');
    }

    /**
     * Lista / pesquisa reports
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $query = $request->input('query');
        $query = is_string($query) ? $query : null;
        $status = $request->input('status');

        $reports = Report::with(['creator', 'analyser', 'auction'])
            ->search($query)
            ->when($status && $status !== 'all', function ($q) use ($status): void {
                $q->where('status', $status);
            })
            ->orderByRaw("
                CASE
                    WHEN status = 'Pending' THEN 0
                ELSE 1
                    END
            ")
            ->orderBy('date', 'desc')
            ->paginate(15)
            ->appends($request->only(['query', 'status']));

        return view('pages.admin.reports.index', ['reports' => $reports, 'query' => $query, 'status' => $status]);
    }

    /**
     * Mostra um report (página de detalhe)
     */
    public function show(Report $report): View|RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $report->load(['creator', 'analyser', 'auction']);

        /** @var view-string $viewPath */
        $viewPath = 'pages.admin.reports.show';
        return view($viewPath, ['report' => $report]);
    }

    /**
     * Actualiza o status (ex: Reviewed, Rejected, Open)
     */
    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'status' => 'required|string|max:50',
        ]);

        $report->update([
            'status' => $request->input('status'),
            'id_analyser' => Auth::guard('admin')->id(),
        ]);

        return redirect()->back()->with('success', "Report updated to '{$report->status}'.");
    }

    /**
     * Elimina um report
     */
    public function destroy(Report $report): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $report->delete();

        return redirect()->route('admin.reports.index')->with('success', "Report #{$report->id} eliminado.");
    }

    /**
     * Adiciona um report
     */
    public function store(Request $request, Auction $auction): RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        // Dono não pode reportar
        if ($auction->id_user === $user->id) {
            return redirect()->back()->with('error', 'You cannot report your own auction.');
        }

        // Validação
        $request->validate([
            'reason' => 'required|string|min:5|max:100',
        ]);

        // Garantia extra (UX + backend)
        $alreadyExists = Report::where('id_creator', $user->id)
            ->where('id_auction', $auction->id)
            ->exists();

        if ($alreadyExists) {
            return redirect()->back()->with('error', 'You already reported this auction.');
        }

        Report::create([
            'reason'      => $request->reason,
            'id_creator'  => $user->id,
            'id_auction'  => $auction->id,
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully.');
    }
}
