<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function store($book_id){
        $book = Book::findOrFail($book_id);

        if($book->stok <1){
            return back()->with('error', 'stok buku habis!');

        }

        $book->decrement('stok');

        Loan::create([
           'user_id' => Auth::id(),
           'book_id' => Auth::id(),
           'tanggal_pinjam' => Carbon::now(),
           'batas_kembali' => Carbon::now()->addDays(7),

        ]);
    }

    public function index(){
        $loans = Loan::with('book')->where('user_id', Auth::id())->get();
        return view ('loans.index', compact('loans'));


    }

    public function returnBook($loan_id){
        $loan = Loan::findOrFail($loan_id);
        
        if($loan->tanggal_dikembalikan){
            return back()->with('error', 'buku sudah dikembalikan sebelumnya');
        }

        $loan->update([
            'tanggal_dikebalikan' => Carbon::now()
        ]);

        $loan->book->increment('stok');

        return back()->with('sukses', 'buku berhasil dikembalikan');
    }
}
