<?php
namespace App\Http\Controllers;
use App\Models\ReadingHistory;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class ReadingHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Update or create reading history for the authenticated user.
     * Also update/create profile.last_page_read and attach the book to user's books if relation exists.
     */
    public function updateHistory(Request $request)
    {
        $request->validate([
            'book_id' => 'required|integer|exists:books,id',
            'last_page_read' => 'required|integer|min:1',
            'finished' => 'nullable|boolean',
        ]);
        $user = $request->user();
        $bookId = $request->input('book_id');
        $lastPage = (int)$request->input('last_page_read');
        $finished = (bool)$request->input('finished', false);
        DB::beginTransaction();
        try {
            // Update or create reading history record
            $history = ReadingHistory::firstWhere([
                'user_id' => $user->id,
                'book_id' => $bookId
            ]);
            if ($history) {
                if ($lastPage !== null) {
                    $history->last_page_read = $lastPage;
                }
                if (!$history->started_at) {
                    $history->started_at = now();
                }
                $history->finished_at = $finished ? Carbon::now() : null;
                $history->save();
            } else {
                $history = ReadingHistory::create([
                    'user_id' => $user->id,
                    'book_id' => $bookId,
                    'last_page_read' => $lastPage,
                    'started_at' => now(),
                    'finished_at' => $finished ? Carbon::now() : null,
                ]);
            }
            // Update or create profile.last_page_read (if profile relation exists)
            if (method_exists($user, 'profile')) {
                $profile = $user->profile()->first();
                if ($profile) {
                    if ($lastPage !== null) {
                        $profile->last_page_read = $lastPage;
                        $profile->save();
                    }
                } else {
                    // create profile if model exists
                    try {
                        $user->profile()->create([
                            'last_page_read' => $lastPage,
                        ]);
                    } catch (\Throwable $e) {
                        // ignore creation failure if profile isn't set up
                    }
                }
            }
            // Add book to user's books collection if relation exists (many-to-many)
            if (method_exists($user, 'books')) {
                try {
                    $user->books()->syncWithoutDetaching([$bookId]);
                } catch (\Throwable $e) {
                    // ignore if relation doesn't accept attach
                }
            }
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Progress saved',
                'last_page' => $history->last_page_read,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('updateHistory error: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Could not save progress'], 500);
        }
    }
}
