<?php
namespace App\Http\Controllers;
use App\Models\ReadingHistory;
use App\Models\Book;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Carbon;

// For PDF generation we'll attempt to use barryvdh/laravel-dompdf if available
use Barryvdh\DomPDF\Facade\Pdf as DomPdfFacade;
class ReportController extends Controller
{
    public function monthlyUsage()
    {
        $startOfMonth = now()->startOfMonth();
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_books' => Book::count(),
            'readings_started_month' => ReadingHistory::where('started_at', '>=', $startOfMonth)->count(),
            'active_users_month' => ReadingHistory::where('started_at', '>=', $startOfMonth)->distinct('user_id')->count('user_id'),
        ];
        $top_books = Book::orderByDesc('times_read')->limit(10)->get();
        return view('admin.reports.monthly', compact('stats', 'top_books'));
    }

    // Return JSON data for charts
    public function statsData(Request $request)
    {
        // optional date range filter: start_date and end_date (Y-m-d)
        $start = $request->query('start_date') ? Carbon::parse($request->query('start_date'))->startOfDay() : null;
        $end = $request->query('end_date') ? Carbon::parse($request->query('end_date'))->endOfDay() : null;

        $booksQuery = Book::query();
        if ($start || $end) {
            // filter by readings in the period: join with reading_histories
            $bookIds = ReadingHistory::when($start, fn($q) => $q->where('started_at', '>=', $start))
                ->when($end, fn($q) => $q->where('started_at', '<=', $end))
                ->select('book_id')
                ->groupBy('book_id')
                ->pluck('book_id');
            $booksQuery->whereIn('id', $bookIds);
        }

        $topBooks = $booksQuery->orderByDesc('times_read')->limit(10)->get(['title', 'times_read']);

        $usersQuery = \App\Models\User::query();
        $roles = \App\Models\User::selectRaw('role, COUNT(*) as count')->groupBy('role');
        // roles can't easily be filtered by reading date here without complex joins; keep overall roles count
        $roles = $roles->get();

        return Response::json([
            'top_books' => $topBooks->map(fn($b)=>['title'=>$b->title,'times_read'=>$b->times_read]),
            'roles' => $roles->map(fn($u)=>['role'=>$u->role,'count'=>$u->count]),
        ]);
    }

    // Generate PDF report for top books and usage
    public function downloadReport(Request $request)
    {
        $start = $request->query('start_date') ? Carbon::parse($request->query('start_date'))->startOfDay() : null;
        $end = $request->query('end_date') ? Carbon::parse($request->query('end_date'))->endOfDay() : null;

        // Get top books optionally filtered by readings in date range
        $top_books = Book::when($start || $end, function($q) use ($start, $end) {
            $bookIds = ReadingHistory::when($start, fn($q2)=>$q2->where('started_at','>=',$start))
                ->when($end, fn($q2)=>$q2->where('started_at','<=',$end))
                ->select('book_id')
                ->groupBy('book_id')
                ->pluck('book_id');
            $q->whereIn('id', $bookIds);
        })->orderByDesc('times_read')->limit(50)->get();

        $most_active_user = ReadingHistory::when($start, fn($q)=>$q->where('started_at','>=',$start))
            ->when($end, fn($q)=>$q->where('started_at','<=',$end))
            ->select('user_id', \DB::raw('COUNT(*) as reads'))
            ->groupBy('user_id')
            ->orderByDesc('reads')
            ->with('user')
            ->first();

        $data = compact('top_books', 'most_active_user', 'start', 'end');

        if (class_exists(DomPdfFacade::class)) {
            $pdf = DomPdfFacade::loadView('admin.reports.pdf.report', $data);
            return $pdf->download('report.pdf');
        }

        // If dompdf is not installed, return HTML view as fallback (useful in dev)
        return View::make('admin.reports.pdf.report', $data);
    }

    // Export CSV for reports (top_books, logs)
    public function exportCsv(Request $request)
    {
        $type = $request->query('type', 'top_books');
        $start = $request->query('start_date') ? Carbon::parse($request->query('start_date'))->startOfDay() : null;
        $end = $request->query('end_date') ? Carbon::parse($request->query('end_date'))->endOfDay() : null;

        if ($type === 'top_books') {
            $books = Book::when($start || $end, function($q) use ($start, $end) {
                $bookIds = ReadingHistory::when($start, fn($q2)=>$q2->where('started_at','>=',$start))
                    ->when($end, fn($q2)=>$q2->where('started_at','<=',$end))
                    ->select('book_id')
                    ->groupBy('book_id')
                    ->pluck('book_id');
                $q->whereIn('id', $bookIds);
            })->orderByDesc('times_read')->get();

            $filename = 'top_books_' . now()->format('Ymd_His') . '.csv';
            $columns = ['Title','Author','Times Read','Times Searched'];

            $callback = function() use ($books, $columns) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, $columns);
                foreach ($books as $b) {
                    fputcsv($handle, [$b->title, $b->author, $b->times_read, $b->times_searched ?? 0]);
                }
                fclose($handle);
            };
            return Response::stream($callback, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename={$filename}",
            ]);
        }

        if ($type === 'downloads') {
            $q = Download::with(['user','book'])->orderByDesc('downloaded_at');
            $q->when($start, fn($q2)=>$q2->where('downloaded_at','>=',$start));
            $q->when($end, fn($q2)=>$q2->where('downloaded_at','<=',$end));
            $rows = $q->get();

            $filename = 'downloads_' . now()->format('Ymd_His') . '.csv';
            $columns = ['Downloaded At','User','Book','IP','User Agent'];

            $callback = function() use ($rows, $columns) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, $columns);
                foreach ($rows as $r) {
                    fputcsv($handle, [
                        $r->downloaded_at,
                        $r->user?->email ?? ($r->user_id ?? 'guest'),
                        $r->book?->title ?? ($r->book_id ?? ''),
                        $r->ip_address,
                        str_replace(["\r", "\n"], ' ', $r->user_agent ?? ''),
                    ]);
                }
                fclose($handle);
            };
            return Response::stream($callback, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename={$filename}",
            ]);
        }

        return Response::json(['error'=>'Tipo no soportado'], 400);
    }
}
