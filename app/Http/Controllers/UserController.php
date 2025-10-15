<?php

namespace App\Http\Controllers;

use App\Repositoryinterface\UserRepositoryInreface;

use Illuminate\Http\Request;

class UserController extends Controller
{
    private $userRepository;
    public function __construct(UserRepositoryInreface $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function index()
    {
        $users = $this->userRepository->all();


        return view('welcome', compact('users'));
    }
    public function store(Request $request)
    {
        $user = $this->userRepository->create($request->all());
        return redirect()->back()->with('success', 'User created successfully!');
    }
}
