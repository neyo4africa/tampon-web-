<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Lga;
use Intervention\Image\Laravel\Facades\Image;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::all();
        $lgas = Lga::all();
        return view('all-member', compact('members', 'lgas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $img = $request->file('avatar');
        $filename = $img->getClientOriginalName();
        $path = public_path('tampan-google/');
        $img->move($path, $filename);
        // $imgsize = Image::make($path.$filename)->resize(500, 500);
        // $imgsize->save();
        
        $lga = Lga::find($request->lga);

        $input = $request->all();
        $input['avatar'] = $filename;
        $input['country_id'] = $lga->state->country_id;
        $input['state_id'] = $lga->state->id;

        $member = Member::create($input);
        return redirect(route('members.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = Member::find($id);
        if(empty($member)){
            return redirect()->back();
        }
        return view('show-member', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = Member::find($id);
        if(empty($member)){
            return redirect()->back();
        }
        $lgas = Lga::all();
        return view('edit-member', compact('member', 'lgas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $member = Member::find($id);

        // if (empty($member)) {

        //     return redirect(route('members.index'));
        // }
        $member->delete($id);
        return redirect(route('members.index'));
    }
}
