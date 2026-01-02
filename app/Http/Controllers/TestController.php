<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;

class TestController extends Controller
{
    public function addList($id){
    	return "add list product ".$id;
    }
    public function addProduct(){
    	return "add product";
    }
    public function update(){
    	return "updated data";
    }
    public function get(Request $request){
    	return $request->all();
    }
    public function data(){
        $data = "Hassan";
        return view('test',['name'=>$data]);
    }
    public function product(){
        $ary = ['ali','hassan','ahmad','wasif'];
        $data = 'mobile company';
        $user = 'Admin';
        $usertype = $user == 'Admin' ? true:false;
        return view('product',['mobile'=>$data,'usertype'=>$usertype , 'arry'=>$ary]);
    }
}
