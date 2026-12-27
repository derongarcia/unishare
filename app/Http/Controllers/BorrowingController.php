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

    public function index()
    {
        $items = $this->getItems();

        return view('user.borrowing.index', compact('items'));
    }

    public function create()
    {
        return view('user.borrowing.create');
    }

    public function show($id)
    {
        $items = $this->getItems();

        abort_unless(isset($items[$id]), 404);

        $item = $items[$id];

        return view('user.borrowing.show', compact('item', 'id'));
    }

    public function request($id)
    {
        $borrowRequest = [
            'user' => 'User',
            'item' => 'DSLR Camera',
            'status' => 'Pending',
            'requested_at' => 'Oct 3, 2026',
            'borrow_period' => 'Oct 5 – Oct 7',
            'item_price' => 'Rp 30.000 / day',
            'deposit' => 'Rp 100.000',
            'total_estimate' => 'Rp 160.000',
        ];

        return view('user.borrowing.request', compact('borrowRequest'));
    }
}