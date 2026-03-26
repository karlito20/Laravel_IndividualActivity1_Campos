<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::query();

        if (request()->has('search')) {
            $candidates = $candidates->where('party', 'like', '%' . request()->input('search', '') . '%');
        }

        $candidates = $candidates->paginate(5);
        return view('index', compact('candidates'));
    }

    public function add()
    {
        Candidate::create([
            'first_name' => request('first_name'),
            'middle_name' => request('middle_name') ? request('middle_name') : '',
            'last_name' => request('last_name'),
            'gender' => request('gender'),
            'address' => request('address'),
            'position' => request('position'),
            'party' => request('party'),
        ]);
        return redirect('/');
    }

    public function edit($id)
    {
        $candidate = Candidate::findOrFail($id);
        return view('edit', compact('candidate'));
    }

    public function update($id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->update([
            'first_name' => request('first_name'),
            'middle_name' => request('middle_name'),
            'last_name' => request('last_name'),
            'gender' => request('gender'),
            'address' => request('address'),
            'position' => request('position'),
            'party' => request('party')
        ]);
        return redirect('/');
    }

    public function delete($id)
    {
        Candidate::findOrFail($id)->delete();
        return redirect('/');

    }
}
