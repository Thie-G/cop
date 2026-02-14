<?php

namespace App\Http\Controllers;
use App\Models\Estate;

use Illuminate\Http\Request;

class EstateController extends Controller
{
    //

    public function index(){
        $estates=Estate::all();
        return view('admin.estates.index',['estates'=>$estates]);

    }
    public function create(){
        return view('admin.estates.create');
    }

    public function store(Request $request){
        $data=$request->validate([
        'name'=>'required|string|unique:estates',
        'area'=>'required|string',
        'location'=>'required|string',
        'date_launched'=>'required|date',
        'description'=>'required|string',    
        'adminemail'=>'required|email',
        'useremail'=>'required|email',

        ]);

        $newEstate=Estate::create($data);
        return redirect(route('estates.index'))->with('success', 'estate Successfully Created');

    }
    public function edit(Estate $estate){
        return view('admin.estates.edit', ['estate'=>$estate]);
    }
     public function update(Request $request, Estate $estate){
        $data=$request->validate([
        'name'=>'required|string',
        'area'=>'required|string',
        'location'=>'required|string',
        'date_launched'=>'required|date',
        'description'=>'required|string',    
        'adminemail'=>'required|email',
        'useremail'=>'required|email',

        ]);

        $estate->update($data);
        return redirect(route('estates.index'))->with('success', 'estate Successfully Updated');   
    }
    public function delete(Estate $estate){
        $estate->delete();
        return redirect (route('estates.index'))->with('success', 'estate successfully Deleted');
    }

}
