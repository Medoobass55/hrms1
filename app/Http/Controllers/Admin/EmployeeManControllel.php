<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Manmodel;
use App\Http\Requests\Manrequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class EmployeeManControllel extends Controller
{
    public function index()
    {
        $com_code = auth()->user()->com_code;
        $data = Manmodel::select("*")->orderby("id", "ASC")->get();
       // return view('admin.Test.index',['data']);
        return view('admin.Test.index', ['data' => $data]);
    }


    public function create()
    {
        return view('admin.Test.create');
    }


    public function store(Manrequest $request)
    {
        try {
            $CheckExsists = get_cols_where_row(new Manmodel(), array('id'), array('name' => $request->name));
            if (!empty($CheckExsists)) {
                return redirect()->back()->with(['error' => 'عفوا اسم الادارة مسجل من قبل !'])->withInput();
            }
            DB::beginTransaction();
            $dataToinsert['name'] = $request->name;
            $dataToinsert['addrees'] = $request->addrees;
            $dataToinsert['salrey'] = $request->salrey;
            // Manmodel::created($dataToinsert);
            insert(new Manmodel(), $dataToinsert);
            DB::commit();
            return  redirect()->route('Medo.index')->with(['success' => 'تم ادخال البيانات بنجاح']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
        }
}


public function edit($id){

    $data= get_cols_where_row(new Manmodel(),array('*'),array( 'id' => $id));
    if (empty($data)) {
        return redirect()->route('Medo.index')->with(['error' => 'عفوا غير قادر الي الوصول الي البيانات المطلوبة']);
      }
    return view('admin.Test.edit',['data' => $data]);
}



    public function update($id, Manrequest $request)
    {

        try {
            $CheckExsists = Manmodel::select("id")->where('name', '=', $request->name)->where('id', '!=', $id)->first();
            if (!empty($CheckExsists)) {
                return redirect()->back()->with(['error' => 'عفوا  اسم الوظيفة مسجل من قبل ! '])->withInput();
            }
            DB::beginTransaction();
            $data['name'] = $request->name;
            $data['addrees'] = $request->addrees;
            $data['salrey'] = $request->salrey;
            update(new Manmodel(), $data, array('id' => $id));
            DB::commit();
            return Redirect()->route('Medo.index')->with(['success' => 'تم تحديث البيانات بنجاح']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطا ' . $ex->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $data = get_cols_where_row(new Manmodel(), array('*'), array('id' => $id));
            if (empty($data)) {
                return redirect()->back()->with(['error' => 'عفوا  اسم الوظيفة مسجل من قبل ! '])->withInput();
            }
            DB::beginTransaction();
            destroy(new Manmodel(), array('id' => $id));
            DB::commit();
            return redirect()->route('Medo.index')->with(['success' => 'تم الحذف بنجاح']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->route('Medo.index')->with(['error' => 'عفوا حدث خطا ' . $ex->getMessage()]);
        }
    }

}
