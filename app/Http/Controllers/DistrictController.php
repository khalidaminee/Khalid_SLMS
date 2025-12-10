<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\District;
use App\Models\Village;
use App\Models\User;
use Session;


class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $provinces = Province::all();
        $districts = District::all();
        return view('home.district.index', compact('provinces', 'districts'));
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
            'name' => 'required',
            'province'=> 'required'
        ]);
        $district = new District;
        $district->province_id = $request->province;
        $district->name = $request->name;
        $district->save();
        Session::flash('success', 'District name created successfully.');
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
        $district = District::find($id);
        $provinces = Province::all();
        return view('home.district.edit', compact('district', 'provinces'));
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
            'edit_province' => 'required',
            'edit_district'=> 'required'
        ]);

        $district = District::find($id);
        $district->province_id = $request->edit_province;
        $district->name = $request->edit_district;
        $district->save();
        Session::flash('success', 'District information updated successfully.');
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
        $district = District::find($id);
        // remove related villages
        $villages = Village::where('district_id', '=', $id)->get();
        if(count($villages) > 0){
            foreach($villages as $village){
                $usersMainVillage = User::where('village_id', '=', $village->id)->get();
                if(count($usersMainVillage) > 0){
                    foreach($usersMainVillage as $mainVillage){
                        $mainVillage->village_id = null;
                        $mainVillage->save();
                    }
                }
                //remove relationship with users if this is current address
                $usersCurrentVilage = User::where('current_village_id', '=', $village->id)->get();
                if(count($usersCurrentVilage) > 0){
                    foreach($usersCurrentVilage as $currentVillage){
                        $currentVillage->current_village_id = null;
                        $currentVillage->save();
                    }
                }
                // remove village
                $village->delete();
            }
        }
        //delete district
        $district->delete();
        Session::flash('success', 'District name deleted successfully.');
        return redirect()->back();
    }
}
