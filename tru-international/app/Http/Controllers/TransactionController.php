<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display user's transaction history
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $transactions = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // If AJAX request, return only the table and pagination
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('pages.transactions.partials.table', [
                    'transactions' => $transactions
                ])->render(),
                'pagination' => view('pages.transactions.partials.pagination', [
                    'transactions' => $transactions
                ])->render(),
                'pagination_info' => view('pages.transactions.partials.pagination_info', [
                    'transactions' => $transactions
                ])->render()
            ]);
        }

        return view('pages.transactions.index', [
            'title' => 'Transaction History - TradersUnited',
            'transactions' => $transactions,
            'user' => $user
        ]);
    }

    /**
     * Display specific transaction details
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $transaction = Transaction::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('pages.transactions.show', [
            'title' => 'Transaction Details - TradersUnited',
            'transaction' => $transaction,
            'user' => $user
        ]);
    }

    /**
     * Get transaction data for API
     */
    public function getTransactions(Request $request)
    {
        $user = Auth::user();
        
        $query = Transaction::where('user_id', $user->id);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by plan
        if ($request->has('plan')) {
            $query->where('plan_name', $request->plan);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $transactions,
            'total' => $transactions->count()
        ]);
    }

    /**
     * Get user's current subscription status
     */
    public function getCurrentSubscription()
    {
        $user = Auth::user();
        
        $activeTransaction = Transaction::where('user_id', $user->id)
            ->where('status', 'completed')
            ->where('subscription_end', '>', now())
            ->orderBy('subscription_end', 'desc')
            ->first();

        return response()->json([
            'success' => true,
            'has_active_subscription' => $activeTransaction ? true : false,
            'subscription' => $activeTransaction,
            'user_membership' => [
                'type' => $user->membership_type,
                'created' => $user->membership_created,
                'ends' => $user->membership_end,
            ]
        ]);
    }
}
