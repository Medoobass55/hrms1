@extends('layouts.admin')
@section('title')
فئات الوظائف
@endsection
@section('contentheader')
قائمة الضبط
@endsection
@section('contentheaderactivelink')
<a href="{{ route('jobs_categories.index') }}">   الوظائف</a>
@endsection
@section('contentheaderactive')
تعديل
@endsection
@section('content')
<div class="col-12">
   <div class="card">
      <div class="card-header">
         <h3 class="card-title card_title_center">  تعديل بيانات وظيفة
         </h3>
      </div>
      <div class="card-body">
         <form action="{{ route('Medo.update',$data['id']) }}" method="post">
            @csrf
            <div class="col-md-12">
               <div class="form-group">
                  <label>     اسم الوظيفة</label>
                  <input type="text" name="name" id="name" class="form-control" value="{{ old('name',$data['name']) }}"  >
                  @error('name')
                  <span class="text-danger">{{ $message }}</span> 
                  @enderror
               </div>
            </div>

            <div class="col-md-12">
               <div class="form-group">
                  <label>     اسم الوظيفة</label>
                  <input type="text" name="addrees" id="addrees" class="form-control" value="{{ old('addrees',$data['addrees']) }}"  >
                  @error('addrees')
                  <span class="text-danger">{{ $message }}</span> 
                  @enderror
               </div>
            </div>
         
            <div class="col-md-12">
               <div class="form-group">
                  <label>     اسم الوظيفة</label>
                  <input type="text" name="salrey" id="salrey" class="form-control" value="{{ old('salrey',$data['salrey']) }}"  >
                  @error('salrey')
                  <span class="text-danger">{{ $message }}</span> 
                  @enderror
               </div>
            </div>

            <div class="col-md-12">
               <div class="form-group text-center">
                  <button class="btn btn-sm btn-success" type="submit" name="submit">تعديل الوظيفة </button>
                  <a href="{{ route('Medo.index') }}" class="btn btn-danger btn-sm">الغاء</a>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>
@endsection