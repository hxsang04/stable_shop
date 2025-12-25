@extends('admin.layout.master')

@section('title','Tạo danh mục')

@section('body')
        
        <div class="details details2">
            <div class="recentOrders">
                <div class="cardHeader">
                    <h2>Tạo danh mục mới</h2>
                </div>
                <form class="formProduct" method="POST" action="admin/category/store" novalidate>
                    @csrf
                    <div class="row justify-content-center">
                        <div class="col-7">
                        @include('admin.component.alert')
                            <div class="form-group">
                                <label for="categoryname">Tên danh mục
                                    <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" type="text" name="categoryname" placeholder="Tên danh mục" id="categoryname" required>
                                <div class="invalid-feedback">Vui lòng nhập tên danh mục hợp lệ</div>
                                @error('categoryname')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="category">Danh mục
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="parent_id" id="category" >
                                    <option selected value="0">Danh mục cha</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id}}">{{$category->categoryname}}</option>
                                    @endforeach
                                </select>
                               
                            </div>
                            <div class="form-group">
                                <label for="description">Mô tả
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea class="textarea-category" name="description" id="description" cols="30" rows="10"></textarea>
                                <div class="invalid-feedback">Vui lòng nhập mô tả danh mục</div>
                                @error('description')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="active">Hoạt động
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="active" id="active" >
                                    <option selected value="1">Có</option>
                                    <option value="2">Không</option>
                                </select>
                                @error('active')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="btn btnAdd btnSaveProfile">Tạo</button>
                        </div>
                    </div>
                    
                </form>
            </div>

        </div>
            
@endsection
