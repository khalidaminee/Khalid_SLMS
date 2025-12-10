<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\District;
use App\Models\Village;
use App\Models\User;
use Session;
class ProvinceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $provinces = Province::all();
        return view('home.province.index', compact('provinces'));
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
            'name' => 'required'
        ]);
        $province = new Province;
        $province->name = $request->name;
        $province->save();
        Session::flash('success', 'Province name created successfully.');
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
    public function edit($province_id)
    {
        $province = Province::find($province_id);
        return response()->json(['province' => $province]);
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
            'province_name' => 'required'
        ]);
        $province =Province::find($id);
        $province->name = $request->province_name;
        $province->save();
        Session::flash('success', 'Province information updated successfully.');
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
        $province = Province::find($id);
        //remove related districts
        $districts = District::where('province_id', '=', $id)->get();
        if(count($districts) > 0){
            foreach($districts as $district){
                 // remove related villages
                $villages = Village::where('district_id', '=', $district->id)->get();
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
                //remove district
                $district->delete();
            }
        }
        // delete province
        $province->delete();
        Session::flash('success', 'Province name deleted successfully.');
        return redirect()->back();
    }
}
