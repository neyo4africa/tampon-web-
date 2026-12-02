<?php

namespace App\Http\Controllers;

use App\Models\Allmember;
use App\Models\Administrator;
use App\Models\Event;
use App\Models\Blog;
use App\Models\Country;
use App\Models\State;
use App\Models\Member;
use App\Models\Office;
use App\Models\Guild;
use App\Models\Lga;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    
    public function welcome(){
        $members = Member::whereNotNull('avatar')->inRandomOrder()->limit(8)->get();
        $botOfficeFilter = function ($query) {
            $query->where(function ($query) {
                $query->whereRaw('LOWER(title) LIKE ?', ['%bot%'])
                    ->orWhereRaw('LOWER(title) LIKE ?', ['%trustee%']);
            });
        };
        $trustees = Member::query()
            ->whereHas('offices', $botOfficeFilter)
            ->with(['offices' => $botOfficeFilter])
            ->orderBy('name')
            ->get();
        $executiveGroups = Administrator::query()
            ->whereIn('name', ['National Excos', 'Central Excos'])
            ->with(['members' => function ($query) {
                $query->whereNotNull('avatar')->with('offices');
            }])
            ->get()
            ->keyBy('name');
        $national = $executiveGroups->get('National Excos')?->members ?? collect();
        $central = $executiveGroups->get('Central Excos')?->members ?? collect();
        $states = State::query()
            ->whereHas('members', function ($query) {
                $query->whereNotNull('avatar')->whereHas('offices');
            })
            ->with(['members' => function ($query) {
                $query->whereNotNull('avatar')->whereHas('offices')->with('offices');
            }])
            ->orderBy('name')
            ->get();
        $mix = [
            'events' => Event::latest('start_date')->limit(2)->get(),
            'blogs' => Blog::latest()->limit(2)->get(),
        ];
        $memberMetrics = [
            ['key' => 'members', 'value' => Member::count(), 'label' => 'Registered members'],
            ['key' => 'states', 'value' => Member::query()->whereNotNull('state_id')->distinct()->count('state_id'), 'label' => 'States represented'],
            ['key' => 'countries', 'value' => Member::query()->whereNotNull('country_id')->distinct()->count('country_id'), 'label' => 'Countries represented'],
            ['key' => 'bot-members', 'value' => $trustees->count(), 'label' => 'BOT members'],
        ];

        return view('welcome', compact('members', 'trustees', 'memberMetrics', 'national', 'central', 'states', 'mix'));
    }
    
    public function about(){
        $admin = Administrator::query()
            ->where('name', 'National Excos')
            ->with(['members' => function ($query) {
                $query->whereNotNull('avatar')->with('offices');
            }])
            ->first();
        $national = $admin?->members ?? collect();

       return view('about', compact('national'));
    }
    
    public function history(){
       return view('history');
    }
    
    public function original(){
       $originals = Member::whereNotNull('avatar')->get();
     // Shuffle the results and take the minimum between 15 and the total available
        $originals = $originals->shuffle()->take(min(16, $originals->count()));
       return view('original', compact('originals'));
    }
    
    public function blog(){
        $blogs = Blog::latest();
       return view('blogs', compact('blogs'));
    }
    
    public function member(){
        $members = Member::paginate(18);
       return view('member', compact('members'));
    }
    
    public function countries(){
        $countries = Country::whereHas('members')
    ->whereHas('states', function($query) {
        $query->whereHas('lgas', function($subQuery) {
            $subQuery->whereHas('members');
        });
    })
    ->with(['states.lgas.members'])
    ->get();
       return view('country', compact('countries'));
    }
    
     public function countryName(string $name){
        $country = Country::where('name', $name)->first();
         // Check if country exists
        if (!$country) {
            return response()->json(['message' => 'Country not found'], 404);
        }
    
        // Get states that have members
        $states = $country->states->filter(function ($state) {
            return $state->members->isNotEmpty();
        });
        //dd($states);
       return view('state', compact('states'));
    }
    
    public function stateName(string $name){
        $state = State::where('name', $name)->first();
         // Check if country exists
        if (!$state) {
            return response()->json(['message' => 'State not found'], 404);
        }
    
        // Get states that have members
        $lgas = $state->lgas->filter(function ($lga) {
            return $lga->members->isNotEmpty();
        });
       return view('lga', compact('lgas'));
    }
    
    
    public function memberDetail($id){
        $member = Member::find($id);
       return view('member-details', compact('member'));
    }
    
    public function cmember(string $member){
        $country = Country::where('name', $member)->first();
        $members = Member::where('country_id', $country->id)->paginate(18);
        if($members->count() < 1){
            return redirect(url('/'));
        }
       return view('member', compact('members'));
    }
    
    public function smember(string $member){
        $members = Member::where('state', $member)->paginate(18);
        if($members->count() < 1){
            return redirect(url('/'));
        }
       return view('member', compact('members'));
    }
    
    
    public function lmember(string $name){
        $lga = Lga::where('name', $name)->first();
         if (!$lga) {
            return response()->json(['message' => 'Local Government Area not found'], 404);
        }
        
        $members = $lga->members;
       return view('member-cat', compact('members'));
    }
    
     public function guild(string $guild){
        $guild = Guild::where('name', $guild)->first();
        if($guild->count() < 1){
            return redirect(url('/'));
        }
        $guilds = $guild->members;
        //dd($guilds);
         return view('guild', compact('guilds', 'guild'));
    }
    
    public function administrator(string $admin){
        $member = Administrator::where('name', $admin)->first();
        
         return view('admin', compact('member'));  
    }
    
    public function search(Request $request){
        $name = $request->name;
        $members = Member::where('name', 'like', '%'.$name.'%')->get();
        //dd($members);
        
         return view('search', compact('members'));
    }
    
    public function admin(Request $request){
        $member = Member::find($request['member_id']);
        //dd($request['office_id']);
        $post = Allmember::where('name', $member->name)->first();
        $member->offices()->attach($request['office_id'], array('post' => $post->post));
        $office = Office::find($request['office_id']);
         return redirect(route('Administrators', $office->title));
    }
    
    public function contact(){
         return view('contact');
    }
    
    public function ttest(){
        $states = DB::table('states')
            ->join('members', 'states.id', '=', 'members.state_id')
            ->select('states.*')
            ->groupBy('states.name')
            ->get();
            dd($states);
         return ($states);
    }
      
    
    public function import(){
        $members = Allmember::where('name', "Rose Odika")->get();
         //$memb = Allmember::where('name', "AMUSAN BOLAJI LATIN")->get();
        //dd($members->count());
        foreach($members as $member){
            $creat = Member::create([
                'country_id' => 1,
                    'state_id' => 31,
                    'lga_id' => 605,
                    'name' => $member->name,
                    'email' => $member->email,
                    'gender' => $member->gender,
                    'status => 1',
                    'tampan_id' => $member->membershipno,
                    'phone' => $member->phone,
                    'avatar' => $member->photo,
                    'marital' =>$member->marital,
                    'biography' => '',
                    'address' => $member->address,
                    'year_of_registration' => $member->joinedyear,
                ]);
        }
       dd('done');
    }
}
