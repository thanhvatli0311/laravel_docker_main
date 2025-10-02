@extends('admin.layout.index')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    Tin tức
                    <small>Danh sách</small>
                </h1>
            </div>
            @if(count($errors) > 0)
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{$error}} <br>
                    @endforeach
                </div>
            @endif
            @if(session('thongbao'))
                <div class="alert alert-success">
                    {{session('thongbao')}}
                </div>
            @endif
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Tiêu Đề</th>
                        <th>Tóm Tắt</th>
                        <th>Thể Loại</th>
                        <th>Loại Tin</th>
                        <th>Số lượt xem</th>
                        <th>Nổi Bật</th>
                        <th>Delete</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tintuc as $val)
                        <tr class="odd gradeX" align="center">
                            <td>{{$val->id}}</td>
                            <td>
                                <p>{{$val->TieuDe}}</p>
                                <img width="100px" src="{{ asset('upload/tintuc/'.$val->Hinh) }}" alt="{{$val->TieuDe}}">
                            </td>
                            <td>{{$val->TomTat}}</td>
                            <td>{{$val->loaitin->theloai->Ten}}</td>
                            <td>{{$val->loaitin->Ten}}</td>
                            <td>{{$val->SoLuotXem}}</td>
                            <td>
                                @if($val->NoiBat==1)
                                    {{'Có'}}
                                @else
                                    {{'Không'}}
                                @endif
                            </td>
                            <td class="center">
                                <i class="fa fa-trash-o fa-fw"></i>
                                <a href="admin/tintuc/xoa/{{$val->id}}"> Delete</a>
                            </td>
                            <td class="center">
                                <i class="fa fa-pencil fa-fw"></i>
                                <a href="admin/tintuc/sua/{{$val->id}}">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection