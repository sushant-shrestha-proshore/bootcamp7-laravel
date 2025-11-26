<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index()
    {
        $users = [
            [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'role' => 'Administrator',
                'joined_date' => '2023-01-15'
            ],
            [
                'id' => 2,
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'role' => 'Developer',
                'joined_date' => '2023-03-22'
            ],
            [
                'id' => 3,
                'name' => 'Michael Johnson',
                'email' => 'michael.j@example.com',
                'role' => 'Designer',
                'joined_date' => '2023-06-10'
            ],
            [
                'id' => 4,
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'role' => 'Project Manager',
                'joined_date' => '2023-08-05'
            ],
            [
                'id' => 5,
                'name' => 'David Wilson',
                'email' => 'david.wilson@example.com',
                'role' => 'Developer',
                'joined_date' => '2023-09-18'
            ]
        ];

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        dd($request->all());
    }

    public function show($id)
    {
        dd('show user'.$id);
        return view('users.show', compact('user'));
    }

    public function edit($id)
    {
        // Get all users
        $users = [
            [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'role' => 'Administrator',
                'joined_date' => '2023-01-15'
            ],
            [
                'id' => 2,
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'role' => 'Developer',
                'joined_date' => '2023-03-22'
            ],
            [
                'id' => 3,
                'name' => 'Michael Johnson',
                'email' => 'michael.j@example.com',
                'role' => 'Designer',
                'joined_date' => '2023-06-10'
            ],
            [
                'id' => 4,
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'role' => 'Project Manager',
                'joined_date' => '2023-08-05'
            ],
            [
                'id' => 5,
                'name' => 'David Wilson',
                'email' => 'david.wilson@example.com',
                'role' => 'Developer',
                'joined_date' => '2023-09-18'
            ]
        ];

        // Find the user by ID
        $user = collect($users)->firstWhere('id', (int)$id);

        if (!$user) {
            abort(404, 'User not found');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        dd($request->all(), $id);
    }

    public function destroy($id)
    {
        dd('destroy user'. $id);
    }
}
