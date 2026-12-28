<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    private function getItems()
    {
        return [
            1 => [
                'name' => 'DSLR Camera',
                'owner' => 'Raka Pratama',
                'price' => 'Rp30.000',
                'deposit' => 'Rp100.000',
                'condition' => 'Good',
                'availability' => 'Available',
                'image' => 'Camera.jpg',
                'description' => 'Well-maintained camera suitable for events, projects, and content creation.',
                'rules' => 'Return on time and handle equipment carefully.',
            ],
            2 => [
                'name' => 'Arduino Starter Kit',
                'owner' => 'Nadia Salsabila',
                'price' => 'Rp15.000',
                'deposit' => 'Rp50.000',
                'condition' => 'Good',
                'availability' => 'Available',
                'image' => 'Arduino Starter Kit.jpg',
                'description' => 'Arduino starter kit suitable for electronics projects and learning.',
                'rules' => 'Return all components after use.',
            ],
            3 => [
                'name' => 'Graphic Tablet',
                'owner' => 'Alya Putri',
                'price' => 'Rp25.000',
                'deposit' => 'Rp75.000',
                'condition' => 'Good',
                'availability' => 'Booked',
                'image' => 'Graphic Tablet.jpg',
                'description' => 'Graphic tablet suitable for digital illustration and creative projects.',
                'rules' => 'Keep the tablet and stylus in good condition.',
            ],
            4 => [
                'name' => 'Calculus Textbook',
                'owner' => 'Dimas Rahman',
                'price' => 'Free',
                'deposit' => 'None',
                'condition' => 'Good',
                'availability' => 'Available',
                'image' => 'Calculus Textbook.jpg',
                'description' => 'Calculus textbook for university mathematics courses.',
                'rules' => 'Return the book in its original condition.',
            ],
        ];
    }

    // User: Item List
    public function index()
    {
        $items = $this->getItems();

        return view('user.borrowing.index', compact('items'));
    }

    // User: Add Item Page
    public function create()
    {
        return view('user.borrowing.create');
    }

    // User: Item Details
    public function show($id)
    {
        $items = $this->getItems();

        abort_unless(isset($items[$id]), 404);

        $item = $items[$id];

        return view('user.borrowing.show', compact('item', 'id'));
    }

    // User: Borrow Request Form
    public function request($id)
    {
        $items = $this->getItems();

        abort_unless(isset($items[$id]), 404);

        $item = $items[$id];

        return view('user.borrowing.request', compact('item', 'id'));
    }

    // User: Submit Borrow Request
    public function storeRequest(Request $request, $id)
    {
        $items = $this->getItems();

        abort_unless(isset($items[$id]), 404);

        $validated = $request->validate([
            'borrow_start' => 'required|date|after_or_equal:today',
            'borrow_end' => 'required|date|after_or_equal:borrow_start',
        ]);

        $item = $items[$id];

        $price = (int) preg_replace('/[^0-9]/', '', $item['price']);
        $deposit = (int) preg_replace('/[^0-9]/', '', $item['deposit']);

        $days = (new \DateTime($validated['borrow_start']))
            ->diff(new \DateTime($validated['borrow_end']))->days + 1;

        $borrowRequest = [
            'user_id' => auth()->id(),
            'user' => auth()->user()->name,
            'owner' => $item['owner'],
            'item' => $item['name'],
            'item_id' => $id,
            'status' => 'Pending',
            'requested_at' => now()->format('M d, Y'),
            'borrow_period' => $validated['borrow_start'] . ' - ' . $validated['borrow_end'],
            'item_price' => $item['price'] . ' / day',
            'deposit' => $item['deposit'],
            'total_estimate' => 'Rp' . number_format(
                ($price * $days) + $deposit,
                0,
                ',',
                '.'
            ),
        ];

        $requests = session()->get('borrowing_requests', []);

        $requests[] = $borrowRequest;

        session()->put('borrowing_requests', $requests);

        return redirect()
            ->route('borrowing.my')
            ->with('success', 'Borrowing request submitted successfully!');
    }

    // User: My Borrowings
    public function myBorrowings()
    {
        $requests = session()->get('borrowing_requests', []);

        $myRequests = collect($requests)
            ->filter(function ($request) {
                return ($request['user_id'] ?? null) == auth()->id();
            })
            ->map(function ($request, $index) {
                $request['request_index'] = $index;

                return $request;
            })
            ->sortByDesc('request_index')
            ->values();

        return view('user.borrowing.my-borrowings', compact('myRequests'));
    }

    // Admin: Borrowing Requests List
    public function adminRequests()
    {
        $requests = session()->get('borrowing_requests', []);

        $borrowRequests = collect($requests)
            ->map(function ($request, $index) {
                $request['request_index'] = $index;

                return $request;
            })
            ->sortByDesc('request_index')
            ->values();

        return view('admin.borrowing-requests', compact('borrowRequests'));
    }
}