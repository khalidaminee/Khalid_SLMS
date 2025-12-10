<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\District;
use App\Models\Village;
use App\Models\User;
use Session;
use DataTables;

class VillageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $provinces = Province::all();
        $villages = Village::all();
        
        return view('home.village.index', compact('provinces', 'villages'));
    }

    public function get_district(Request $request){
        $province_id = $request->id;
        $districts = District::where('province_id', '=', $province_id)->get();
        $x = '';
        foreach($districts as $district){
            $x.='
                <option value="'.$district->id.'">'.$district->name.'</option>
            ';
        }
        return '<option value="">Select District</option>'.$x;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'district' => 'required',
            'name'=> 'required'
        ]);

        $village =new Village;
        $village->district_id = $request->district;
        $village->village = $request->name;
        $village->save();
        Session::flash('success', 'Village name created successfully.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'edit_district' => 'required',
            'edit_village'=> 'required'
        ]);

        $village = Village::find($id);
        $village->district_id = $request->edit_district;
        $village->village = $request->edit_village;
        $village->save();
        Session::flash('success', 'Village information updated successfully.');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $village = Village::find($id);
        //remove relationship with users if this is main address
        $usersMainVillage = User::where('village_id', '=', $id)->get();
        if(count($usersMainVillage) > 0){
            foreach($usersMainVillage as $mainVillage){
                $mainVillage->village_id = null;
                $mainVillage->save();
            }
        }
        //remove relationship with users if this is current address
        $usersCurrentVilage = User::where('current_village_id', '=', $id)->get();
        if(count($usersCurrentVilage) > 0){
            foreach($usersCurrentVilage as $currentVillage){
                $currentVillage->current_village_id = null;
                $currentVillage->save();
            }
        }
        // remove village
        $village->delete();
        Session::flash('success', "Village name deleted successfully.");
        return redirect()->back();
    }
}
