<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $borrowings = Borrowing::with('book', 'user')->get();
        return Inertia::render('Borrowings/Index', ['borrowings' => $borrowings]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $books = Book::where('available_copies', '>', 0)->get();
        return Inertia::render('Borrowings/Create', ['books' => $books]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::find($request->book_id);
        if ($book->available_copies <= 0) {
            return back()->withErrors(['book_id' => 'Book not available']);
        }

        Borrowing::create([
            'user_id' => 1, // For demo
            'book_id' => $request->book_id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14), // 2 weeks
        ]);

        $book->decrement('available_copies');

        return redirect()->route('borrowings.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        return Inertia::render('Borrowings/Show', ['borrowing' => $borrowing->load('book', 'user')]);
    }

    /**
     * Return the book.
     */
    public function returnBook(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return back()->withErrors(['borrowing' => 'Already returned']);
        }

        $borrowing->update([
            'returned_at' => now(),
            'status' => 'returned',
        ]);

        $borrowing->book->increment('available_copies');

        // Check for fine
        if (now()->gt($borrowing->due_date)) {
            $daysOverdue = now()->diffInDays($borrowing->due_date);
            $fineAmount = $daysOverdue * 0.50; // $0.50 per day

            Fine::create([
                'borrowing_id' => $borrowing->id,
                'amount' => $fineAmount,
            ]);
        }

        return redirect()->route('borrowings.index');
    }
}
